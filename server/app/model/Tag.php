<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

/**
 * 标签模型
 *
 * 字段：
 *   id, name, color, sort, create_time, update_time
 */
class Tag extends Model
{
    protected $name = 'tag';
    protected $pk = 'id';

    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    protected $field = [
        'id', 'name', 'color', 'sort',
        'create_time', 'update_time'
    ];

    protected $type = [
        'id' => 'integer',
        'sort' => 'integer',
        'create_time' => 'integer',
        'update_time' => 'integer',
    ];

    /**
     * 默认颜色列表
     */
    public const COLORS = [
        '#409EFF', '#67C23A', '#E6A23C', '#F56C6C',
        '#909399', '#5D4FFF', '#13C2C2', '#722ED1'
    ];
}
