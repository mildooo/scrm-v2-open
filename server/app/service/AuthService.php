<?php
declare(strict_types=1);

namespace app\service;

use app\model\Admin;
use app\FailException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * 鉴权服务
 *
 * 实现：
 *   - 账号密码登录
 *   - JWT token 生成 / 校验
 *   - 当前用户信息获取
 */
class AuthService
{
    protected string $jwtSecret;
    protected int $jwtExpire = 86400;  // 24 小时

    public function __construct()
    {
        $this->jwtSecret = config('auth.jwt_secret', 'please-change-this-secret-in-production');
        $this->jwtExpire = (int) config('auth.jwt_expire', 86400);
    }

    /**
     * 登录
     */
    public function login(string $username, string $password): array
    {
        $admin = Admin::where('username', $username)->find();
        if (!$admin) {
            throw FailException::invalidParam('账号或密码错误');
        }

        if ($admin->status !== Admin::STATUS_ACTIVE) {
            throw FailException::forbidden('账号已被禁用');
        }

        if (!Admin::verifyPassword($password, $admin->password)) {
            throw FailException::invalidParam('账号或密码错误');
        }

        // 更新登录信息
        $admin->last_login_time = time();
        $admin->last_login_ip = request()->ip();
        $admin->save();

        // 生成 token
        $token = $this->generateToken([
            'id' => (int) $admin->id,
            'username' => $admin->username,
            'role' => $admin->role,
        ]);

        return [
            'token' => $token,
            'user' => [
                'id' => (int) $admin->id,
                'username' => $admin->username,
                'name' => $admin->name,
                'role' => $admin->role,
                'role_text' => Admin::ROLE_MAP[$admin->role] ?? $admin->role,
            ],
        ];
    }

    /**
     * 生成 token
     */
    public function generateToken(array $payload): string
    {
        $now = time();
        $token = JWT::encode([
            'iss' => 'scrm-v2-open',
            'iat' => $now,
            'exp' => $now + $this->jwtExpire,
            'data' => $payload,
        ], $this->jwtSecret, 'HS256');

        return $token;
    }

    /**
     * 校验 token，返回 payload
     */
    public function verifyToken(string $token): array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->jwtSecret, 'HS256'));
            return (array) $decoded->data;
        } catch (\Throwable $e) {
            throw FailException::unauthorized('登录已过期，请重新登录');
        }
    }

    /**
     * 获取当前登录用户
     */
    public function getCurrentUser(int $id): array
    {
        $admin = Admin::find($id);
        if (!$admin) {
            throw FailException::unauthorized('用户不存在');
        }

        return [
            'id' => (int) $admin->id,
            'username' => $admin->username,
            'name' => $admin->name,
            'role' => $admin->role,
            'role_text' => Admin::ROLE_MAP[$admin->role] ?? $admin->role,
            'last_login_time' => $admin->last_login_time,
            'last_login_ip' => $admin->last_login_ip,
        ];
    }

    /**
     * 修改密码
     */
    public function changePassword(int $id, string $oldPassword, string $newPassword): bool
    {
        $admin = Admin::find($id);
        if (!$admin) {
            throw FailException::unauthorized('用户不存在');
        }

        if (!Admin::verifyPassword($oldPassword, $admin->password)) {
            throw FailException::invalidParam('原密码错误');
        }

        $admin->password = Admin::hashPassword($newPassword);
        return $admin->save() !== false;
    }
}
