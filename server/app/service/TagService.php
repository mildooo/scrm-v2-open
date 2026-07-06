<?php
declare(strict_types=1);

namespace app\service;

use app\model\Tag;
use app\FailException;

/**
 * 标签服务
 */
class TagService
{
    /**
     * 获取所有标签
     */
    public function getAll(): array
    {
        return Tag::order('sort', 'desc')
            ->order('id', 'asc')
            ->select()
            ->toArray();
    }

    /**
     * 详情
     */
    public function getDetail(int $id): array
    {
        $tag = Tag::find($id);
        if (!$tag) {
            throw FailException::notFound('标签不存在');
        }
        return $tag->toArray();
    }

    /**
     * 创建
     */
    public function create(array $data): int
    {
        // 校验名称唯一
        $exists = Tag::where('name', $data['name'])->find();
        if ($exists) {
            throw FailException::conflict('标签名已存在');
        }

        $tag = new Tag();
        $tag->save([
            'name' => $data['name'],
            'color' => $data['color'] ?? Tag::COLORS[array_rand(Tag::COLORS)],
            'sort' => (int) ($data['sort'] ?? 0),
        ]);

        return (int) $tag->id;
    }

    /**
     * 更新
     */
    public function update(int $id, array $data): bool
    {
        $tag = Tag::find($id);
        if (!$tag) {
            throw FailException::notFound('标签不存在');
        }

        $update = [];
        if (isset($data['name'])) $update['name'] = $data['name'];
        if (isset($data['color'])) $update['color'] = $data['color'];
        if (isset($data['sort'])) $update['sort'] = (int) $data['sort'];

        return $tag->save($update) !== false;
    }

    /**
     * 删除
     */
    public function delete(int $id): bool
    {
        $tag = Tag::find($id);
        if (!$tag) {
            throw FailException::notFound('标签不存在');
        }
        return $tag->delete() !== false;
    }
}
