<?php
declare(strict_types=1);

namespace app\middleware;

use app\FailException;
use think\Response;

/**
 * CORS 跨域中间件
 */
class Cors
{
    public function handle($request, \Closure $next): Response
    {
        $origin = $request->header('Origin', '*');
        $allowedOrigins = config('cors.allowed_origins', ['*']);

        if (!in_array('*', $allowedOrigins) && !in_array($origin, $allowedOrigins)) {
            $origin = $allowedOrigins[0] ?? '*';
        }

        $headers = [
            'Access-Control-Allow-Origin' => $origin,
            'Access-Control-Allow-Methods' => 'GET, POST, PUT, DELETE, OPTIONS, PATCH',
            'Access-Control-Allow-Headers' => 'Content-Type, Authorization, X-Requested-With',
            'Access-Control-Max-Age' => '86400',
            'Access-Control-Allow-Credentials' => 'true',
        ];

        if ($request->method() === 'OPTIONS') {
            return response('', 204)->header($headers);
        }

        $response = $next($request);
        return $response->header($headers);
    }
}
