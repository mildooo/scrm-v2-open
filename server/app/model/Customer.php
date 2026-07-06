<?php
declare(strict_types=1);

namespace app\model;

use think\Model;
use think\model\concern\SoftDelete;

/**
 * 客户模型
 *
 * 字段：
 *   id, name, phone, wechat, gender, avatar, source, tag, remark,
 *   status, create_time, update_time, delete_time
 *
 * @property int $id
 * @property string $name
 * @property string $phone
 * @property string $wechat
 * @property int $gender
 * @property string $avatar
 * @property string $source
 * @property string $tag
 * @property string $remark
 * @property int $status
 * @property int $create_time
 * @property int $update_time
 * @property int|null $delete_time
 */
class Customer extends Model
{
    use SoftDelete;

    protected $name = 'customer';
    protected $pk = 'id';

    // 自动写入时间戳
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';
    protected $deleteTime = 'delete_time';

    // 允许批量赋值的字段
    protected $field = [
        'id', 'name', 'phone', 'wechat', 'gender', 'avatar',
        'source', 'tag', 'remark', 'status',
        'create_time', 'update_time', 'delete_time'
    ];

    // 类型转换
    protected $type = [
        'id' => 'integer',
        'gender' => 'integer',
        'status' => 'integer',
        'create_time' => 'integer',
        'update_time' => 'integer',
        'delete_time' => 'integer',
    ];

    // 性别枚举
    public const GENDER_UNKNOWN = 0;
    public const GENDER_MALE = 1;
    public const GENDER_FEMALE = 2;

    public const GENDER_MAP = [
        self::GENDER_UNKNOWN => '未知',
        self::GENDER_MALE => '男',
        self::GENDER_FEMALE => '女',
    ];

    // 状态枚举
    public const STATUS_DISABLED = 0;
    public const STATUS_ACTIVE = 1;

    public const STATUS_MAP = [
        self::STATUS_DISABLED => '禁用',
        self::STATUS_ACTIVE => '正常',
    ];

    /**
     * 关联标签（多对多，通过 tag 字段字符串解析）
     * 注意：开源版为了简化，标签存为逗号分隔的字符串
     */
    public function tags()
    {
        // 实际场景用独立关联表，开源版简化
        return $this->belongsToMany(
            Tag::class,
            '',
            'customer_id',
            'tag_id'
        );
    }

    /**
     * 关联渠道（通过 source 字段）
     */
    public function channel()
    {
        return $this->belongsTo(ChannelCode::class, 'source', 'code')
            ->bind(['channel_name' => 'name']);
    }

    /**
     * 获取器：性别文本
     */
    public function getGenderTextAttr($value, $data): string
    {
        return self::GENDER_MAP[$data['gender']] ?? '未知';
    }
}
