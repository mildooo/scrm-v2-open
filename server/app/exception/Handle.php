<?php
declare(strict_types=1);

namespace app;

use app\FailException;
use think\exception\ValidateException;
use think\Response;

/**
 * 全局异常处理
 *
 * 注册：
 *   // config/exception.php
 *   'handle' => \app\exception\Handle::class,
 *
 * 把所有异常统一转换为 {code, msg, data, timestamp} 格式
 */
class exception\Handle
{
    public function render($e): Response
    {
        // 业务异常
        if ($e instanceof FailException) {
            return json([
                'code' => $e->getErrorCode(),
                'msg' => $e->getMessage(),
                'data' => $e->getData(),
                'timestamp' => time(),
            ]);
        }

        // 验证异常
        if ($e instanceof ValidateException) {
            return json([
                'code' => 1001,
                'msg' => $e->getError(),
                'data' => null,
                'timestamp' => time(),
            ]);
        }

        // HTTP 异常
        if (method_exists($e, 'getStatusCode')) {
            $code = $e->getStatusCode();
            return json([
                'code' => $code >= 500 ? 5000 : $code,
                'msg' => $e->getMessage() ?: '请求失败',
                'data' => null,
                'timestamp' => time(),
            ]);
        }

        // 其他异常
        $debug = config('app.show_error_msg', false);
        return json([
            'code' => 5000,
            'msg' => $debug ? $e->getMessage() : '服务器内部错误',
            'data' => $debug ? [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ] : null,
            'timestamp' => time(),
        ]);
    }
}
