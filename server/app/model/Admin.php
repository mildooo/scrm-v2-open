<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

/**
 * 管理员模型
 *
 * 字段：
 *   id, username, password, name, role, last_login_time,
 *   last_login_ip, status, create_time, update_time
 */
class Admin extends Model
{
    protected $name = 'admin';
    protected $pk = 'id';

    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    protected $field = [
        'id', 'username', 'password', 'name', 'role',
        'last_login_time', 'last_login_ip', 'status',
        'create_time', 'update_time'
    ];

    protected $type = [
        'id' => 'integer',
        'last_login_time' => 'integer',
        'status' => 'integer',
        'create_time' => 'integer',
        'update_time' => 'integer',
    ];

    // 角色
    public const ROLE_ADMIN = 'admin';
    public const ROLE_OPERATOR = 'operator';

    public const ROLE_MAP = [
        self::ROLE_ADMIN => '超级管理员',
        self::ROLE_OPERATOR => '操作员',
    ];

    public const STATUS_DISABLED = 0;
    public const STATUS_ACTIVE = 1;

    /**
     * 密码加密
     */
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    /**
     * 校验密码
     */
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }
}
