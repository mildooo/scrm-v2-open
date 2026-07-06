<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

/**
 * 欢迎语模型
 *
 * 字段：
 *   id, name, content, trigger_type, match_rule, priority,
 *   status, send_count, create_time, update_time
 */
class Welcome extends Model
{
    protected $name = 'welcome';
    protected $pk = 'id';

    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    protected $field = [
        'id', 'name', 'content', 'trigger_type', 'match_rule', 'priority',
        'status', 'send_count',
        'create_time', 'update_time'
    ];

    protected $type = [
        'id' => 'integer',
        'trigger_type' => 'integer',
        'priority' => 'integer',
        'status' => 'integer',
        'send_count' => 'integer',
        'create_time' => 'integer',
        'update_time' => 'integer',
    ];

    // 触发类型
    public const TRIGGER_CUSTOMER_ADD = 1;  // 客户添加
    public const TRIGGER_CHANNEL_CODE = 2;  // 渠道活码

    public const TRIGGER_MAP = [
        self::TRIGGER_CUSTOMER_ADD => '客户添加',
        self::TRIGGER_CHANNEL_CODE => '渠道活码',
    ];

    public const STATUS_DISABLED = 0;
    public const STATUS_ACTIVE = 1;
}
