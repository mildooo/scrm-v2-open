<?php
declare(strict_types=1);

namespace app;

/**
 * 业务异常类
 * 用于 Service 层抛出业务错误，由异常处理中间件统一捕获
 *
 * 错误码约定：
 *   0    成功
 *   1xxx 通用错误（参数错误、未登录等）
 *   2xxx 业务错误（客户不存在、库存不足等）
 *   5xxx 服务器错误（数据库、第三方接口等）
 */
class FailException extends \RuntimeException
{
    protected int $errorCode = 1000;
    protected array $data = [];

    public function __construct(string $message = '', int $code = 1000, array $data = [])
    {
        parent::__construct($message, $code);
        $this->errorCode = $code;
        $this->data = $data;
    }

    public function getErrorCode(): int
    {
        return $this->errorCode;
    }

    public function getData(): array
    {
        return $this->data;
    }

    /**
     * 快捷创建：参数错误
     */
    public static function invalidParam(string $message = '参数错误', array $data = []): self
    {
        return new self($message, 1001, $data);
    }

    /**
     * 快捷创建：未登录
     */
    public static function unauthorized(string $message = '请先登录'): self
    {
        return new self($message, 1002);
    }

    /**
     * 快捷创建：无权限
     */
    public static function forbidden(string $message = '无权限操作'): self
    {
        return new self($message, 1003);
    }

    /**
     * 快捷创建：资源不存在
     */
    public static function notFound(string $message = '资源不存在'): self
    {
        return new self($message, 2001);
    }

    /**
     * 快捷创建：数据冲突（如重复）
     */
    public static function conflict(string $message = '数据已存在'): self
    {
        return new self($message, 2002);
    }

    /**
     * 快捷创建：服务器错误
     */
    public static function serverError(string $message = '服务器内部错误'): self
    {
        return new self($message, 5000);
    }
}
