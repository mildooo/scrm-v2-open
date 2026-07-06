<?php
declare(strict_types=1);

namespace app\middleware;

use app\service\AuthService;
use app\FailException;
use think\Response;

/**
 * JWT 鉴权中间件
 *
 * 使用：
 *   Route::group('api', function () {
 *       // 需要鉴权的接口
 *   })->middleware(\app\middleware\Auth::class);
 */
class Auth
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * 处理请求
     */
    public function handle($request, \Closure $next): Response
    {
        $token = $this->extractToken($request);

        if (empty($token)) {
            throw FailException::unauthorized('请先登录');
        }

        $payload = $this->authService->verifyToken($token);

        // 把用户信息挂到 request 上下文中
        $request->userPayload = $payload;

        return $next($request);
    }

    /**
     * 提取 token
     */
    protected function extractToken($request): string
    {
        // 1. 从 Authorization 头
        $auth = $request->header('Authorization', '');
        if (preg_match('/Bearer\s+(.+)/i', $auth, $matches)) {
            return trim($matches[1]);
        }

        // 2. 从 query 参数（备用）
        $token = $request->param('token', '');
        if (!empty($token)) {
            return trim($token);
        }

        return '';
    }
}
