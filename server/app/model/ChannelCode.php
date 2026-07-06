<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

/**
 * 渠道活码模型
 *
 * 字段：
 *   id, name, code, type, staff_id, welcome_id,
 *   scan_count, customer_count, status, create_time, update_time
 */
class ChannelCode extends Model
{
    protected $name = 'channel_code';
    protected $pk = 'id';

    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    protected $field = [
        'id', 'name', 'code', 'type', 'staff_id', 'welcome_id',
        'scan_count', 'customer_count', 'status',
        'create_time', 'update_time'
    ];

    protected $type = [
        'id' => 'integer',
        'type' => 'integer',
        'staff_id' => 'integer',
        'welcome_id' => 'integer',
        'scan_count' => 'integer',
        'customer_count' => 'integer',
        'status' => 'integer',
        'create_time' => 'integer',
        'update_time' => 'integer',
    ];

    // 类型枚举
    public const TYPE_SINGLE = 1;  // 单人
    public const TYPE_MULTI = 2;   // 多人

    public const TYPE_MAP = [
        self::TYPE_SINGLE => '单人',
        self::TYPE_MULTI => '多人',
    ];

    // 状态枚举
    public const STATUS_DISABLED = 0;
    public const STATUS_ACTIVE = 1;

    /**
     * 关联欢迎语
     */
    public function welcome()
    {
        return $this->belongsTo(Welcome::class, 'welcome_id', 'id')
            ->bind(['welcome_content' => 'content']);
    }

    /**
     * 生成唯一 code
     */
    public static function generateCode(): string
    {
        return strtoupper(substr(md5(uniqid((string) mt_rand(), true)), 0, 12));
    }
}
