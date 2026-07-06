<?php
declare(strict_types=1);

namespace app\controller;

use app\service\AuthService;
use app\FailException;
use think\Response;

/**
 * 鉴权控制器
 *
 * 接口：
 *   POST /api/auth/login         登录
 *   POST /api/auth/logout        登出
 *   GET  /api/auth/userinfo      当前用户
 *   POST /api/auth/password      修改密码
 */
class Auth extends BaseController
{
    protected AuthService $authService;

    public function __construct(\think\App $app, AuthService $authService)
    {
        parent::__construct($app);
        $this->authService = $authService;
    }

    /**
     * 登录
     */
    public function login(): Response
    {
        $username = trim((string) $this->request->param('username', ''));
        $password = (string) $this->request->param('password', '');

        if (empty($username) || empty($password)) {
            throw FailException::invalidParam('请输入账号和密码');
        }

        $result = $this->authService->login($username, $password);
        return $this->success($result, '登录成功');
    }

    /**
     * 当前用户信息
     */
    public function userinfo(): Response
    {
        $payload = $this->request->userPayload ?? [];
        $user = $this->authService->getCurrentUser((int) ($payload['id'] ?? 0));
        return $this->success($user);
    }

    /**
     * 退出登录（前端清除 token 即可，这里只做记录）
     */
    public function logout(): Response
    {
        return $this->success(null, '已退出');
    }

    /**
     * 修改密码
     */
    public function password(): Response
    {
        $payload = $this->request->userPayload ?? [];

        $oldPassword = (string) $this->request->param('old_password', '');
        $newPassword = (string) $this->request->param('new_password', '');

        if (empty($oldPassword) || empty($newPassword)) {
            throw FailException::invalidParam('请填写完整');
        }

        if (strlen($newPassword) < 6) {
            throw FailException::invalidParam('新密码至少 6 位');
        }

        $ok = $this->authService->changePassword(
            (int) ($payload['id'] ?? 0),
            $oldPassword,
            $newPassword
        );

        return $ok ? $this->success(null, '密码已修改') : $this->fail('修改失败');
    }
}
