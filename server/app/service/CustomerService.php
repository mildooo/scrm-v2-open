<?php
declare(strict_types=1);

namespace app\service;

use app\model\Customer;
use app\model\Tag;
use app\model\ChannelCode;
use app\FailException;

/**
 * 客户服务
 *
 * 负责：
 *   - 客户 CRUD
 *   - 列表分页 + 多条件查询
 *   - 标签管理
 *   - 渠道统计
 */
class CustomerService
{
    /**
     * 分页查询
     *
     * @param array $params {
     *     page: int, page_size: int,
     *     keyword: string, tag: int, source: string,
     *     start_time: int, end_time: int
     * }
     */
    public function getPage(array $params): array
    {
        $page = max(1, (int) ($params['page'] ?? 1));
        $pageSize = max(1, min(100, (int) ($params['page_size'] ?? 20)));

        $query = Customer::order('id', 'desc');

        // 关键词搜索：姓名 / 手机号 / 微信
        if (!empty($params['keyword'])) {
            $keyword = trim($params['keyword']);
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->whereOr('phone', 'like', "%{$keyword}%")
                  ->whereOr('wechat', 'like', "%{$keyword}%");
            });
        }

        // 标签筛选
        if (!empty($params['tag'])) {
            $tagId = (int) $params['tag'];
            $query->where('tag', 'like', "%{$tagId}%");
        }

        // 来源筛选
        if (!empty($params['source'])) {
            $query->where('source', $params['source']);
        }

        // 时间范围
        if (!empty($params['start_time'])) {
            $query->where('create_time', '>=', (int) $params['start_time']);
        }
        if (!empty($params['end_time'])) {
            $query->where('create_time', '<=', (int) $params['end_time']);
        }

        $total = $query->count();
        $list = $query->page($page, $pageSize)->select()->toArray();

        // 补充：tag id 转 name
        $this->fillTagNames($list);
        // 补充：source code 转 channel name
        $this->fillChannelNames($list);

        return [
            'list' => $list,
            'total' => $total,
            'page' => $page,
            'page_size' => $pageSize,
            'total_pages' => (int) ceil($total / $pageSize),
        ];
    }

    /**
     * 详情
     */
    public function getDetail(int $id): array
    {
        $customer = Customer::find($id);
        if (!$customer) {
            throw FailException::notFound('客户不存在');
        }

        $data = $customer->toArray();
        $this->fillTagNames([&$data]);
        $this->fillChannelNames([&$data]);

        return $data;
    }

    /**
     * 创建
     */
    public function create(array $data): int
    {
        // 校验手机号唯一
        $exists = Customer::where('phone', $data['phone'])->find();
        if ($exists) {
            throw FailException::conflict('手机号已存在');
        }

        $customer = new Customer();
        $customer->save([
            'name' => $data['name'] ?? '',
            'phone' => $data['phone'] ?? '',
            'wechat' => $data['wechat'] ?? '',
            'gender' => (int) ($data['gender'] ?? 0),
            'avatar' => $data['avatar'] ?? '',
            'source' => $data['source'] ?? '',
            'tag' => is_array($data['tag'] ?? null) ? implode(',', $data['tag']) : ($data['tag'] ?? ''),
            'remark' => $data['remark'] ?? '',
            'status' => Customer::STATUS_ACTIVE,
        ]);

        // 如果有来源渠道，更新渠道客户数
        if (!empty($data['source'])) {
            ChannelCode::where('code', $data['source'])
                ->inc('customer_count')
                ->update();
        }

        return (int) $customer->id;
    }

    /**
     * 更新
     */
    public function update(int $id, array $data): bool
    {
        $customer = Customer::find($id);
        if (!$customer) {
            throw FailException::notFound('客户不存在');
        }

        $update = [];
        if (isset($data['name'])) $update['name'] = $data['name'];
        if (isset($data['phone'])) $update['phone'] = $data['phone'];
        if (isset($data['wechat'])) $update['wechat'] = $data['wechat'];
        if (isset($data['gender'])) $update['gender'] = (int) $data['gender'];
        if (isset($data['avatar'])) $update['avatar'] = $data['avatar'];
        if (isset($data['source'])) $update['source'] = $data['source'];
        if (isset($data['tag'])) {
            $update['tag'] = is_array($data['tag']) ? implode(',', $data['tag']) : $data['tag'];
        }
        if (isset($data['remark'])) $update['remark'] = $data['remark'];
        if (isset($data['status'])) $update['status'] = (int) $data['status'];

        return $customer->save($update) !== false;
    }

    /**
     * 删除（软删）
     */
    public function delete(int $id): bool
    {
        $customer = Customer::find($id);
        if (!$customer) {
            throw FailException::notFound('客户不存在');
        }
        return $customer->delete() !== false;
    }

    /**
     * 补充标签名
     */
    protected function fillTagNames(array &$list): void
    {
        if (empty($list)) return;

        // 收集所有 tag id
        $tagIds = [];
        foreach ($list as &$item) {
            if (!empty($item['tag'])) {
                $ids = array_filter(explode(',', (string) $item['tag']));
                $tagIds = array_merge($tagIds, $ids);
            }
        }
        $tagIds = array_unique(array_map('intval', $tagIds));

        if (empty($tagIds)) return;

        $tags = Tag::whereIn('id', $tagIds)->column('name,color', 'id');

        foreach ($list as &$item) {
            $item['tag_names'] = [];
            if (!empty($item['tag'])) {
                $ids = array_filter(explode(',', (string) $item['tag']));
                foreach ($ids as $tid) {
                    if (isset($tags[$tid])) {
                        $item['tag_names'][] = [
                            'id' => (int) $tid,
                            'name' => $tags[$tid]['name'],
                            'color' => $tags[$tid]['color'],
                        ];
                    }
                }
            }
        }
    }

    /**
     * 补充渠道名
     */
    protected function fillChannelNames(array &$list): void
    {
        $codes = array_filter(array_unique(array_column($list, 'source')));
        if (empty($codes)) return;

        $channels = ChannelCode::whereIn('code', $codes)
            ->column('name', 'code');

        foreach ($list as &$item) {
            $item['source_name'] = $channels[$item['source']] ?? '未知来源';
        }
    }
}
