<?php
declare(strict_types=1);

namespace app\service;

use app\model\ChannelCode;
use app\FailException;

/**
 * 渠道活码服务
 */
class ChannelCodeService
{
    /**
     * 分页查询
     */
    public function getPage(array $params): array
    {
        $page = max(1, (int) ($params['page'] ?? 1));
        $pageSize = max(1, min(100, (int) ($params['page_size'] ?? 20)));

        $query = ChannelCode::order('id', 'desc');

        if (!empty($params['keyword'])) {
            $keyword = trim($params['keyword']);
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->whereOr('code', 'like', "%{$keyword}%");
            });
        }

        if (isset($params['status']) && $params['status'] !== '') {
            $query->where('status', (int) $params['status']);
        }

        $total = $query->count();
        $list = $query->page($page, $pageSize)->select()->toArray();

        return [
            'list' => $list,
            'total' => $total,
            'page' => $page,
            'page_size' => $pageSize,
            'total_pages' => (int) ceil($total / $pageSize),
        ];
    }

    /**
     * 获取所有（不分页，下拉用）
     */
    public function getAllActive(): array
    {
        return ChannelCode::where('status', ChannelCode::STATUS_ACTIVE)
            ->order('id', 'desc')
            ->field('id,name,code,scan_count,customer_count')
            ->select()
            ->toArray();
    }

    /**
     * 详情
     */
    public function getDetail(int $id): array
    {
        $code = ChannelCode::find($id);
        if (!$code) {
            throw FailException::notFound('活码不存在');
        }
        return $code->toArray();
    }

    /**
     * 根据 code 查找
     */
    public function getByCode(string $code): array
    {
        $item = ChannelCode::where('code', $code)->find();
        if (!$item) {
            throw FailException::notFound('活码不存在');
        }
        return $item->toArray();
    }

    /**
     * 创建
     */
    public function create(array $data): int
    {
        $code = new ChannelCode();
        $code->save([
            'name' => $data['name'] ?? '',
            'code' => $data['code'] ?? ChannelCode::generateCode(),
            'type' => (int) ($data['type'] ?? ChannelCode::TYPE_SINGLE),
            'staff_id' => (int) ($data['staff_id'] ?? 0),
            'welcome_id' => (int) ($data['welcome_id'] ?? 0),
            'status' => (int) ($data['status'] ?? ChannelCode::STATUS_ACTIVE),
        ]);

        return (int) $code->id;
    }

    /**
     * 更新
     */
    public function update(int $id, array $data): bool
    {
        $code = ChannelCode::find($id);
        if (!$code) {
            throw FailException::notFound('活码不存在');
        }

        $update = [];
        if (isset($data['name'])) $update['name'] = $data['name'];
        if (isset($data['code'])) $update['code'] = $data['code'];
        if (isset($data['type'])) $update['type'] = (int) $data['type'];
        if (isset($data['welcome_id'])) $update['welcome_id'] = (int) $data['welcome_id'];
        if (isset($data['status'])) $update['status'] = (int) $data['status'];

        return $code->save($update) !== false;
    }

    /**
     * 删除
     */
    public function delete(int $id): bool
    {
        $code = ChannelCode::find($id);
        if (!$code) {
            throw FailException::notFound('活码不存在');
        }
        return $code->delete() !== false;
    }

    /**
     * 扫码 +1
     */
    public function incrementScan(string $code): bool
    {
        return ChannelCode::where('code', $code)
            ->inc('scan_count')
            ->update() !== false;
    }
}
