<?php
declare(strict_types=1);

namespace app\service;

use app\model\Welcome;
use app\FailException;

/**
 * 欢迎语服务
 */
class WelcomeService
{
    /**
     * 获取所有
     */
    public function getAll(): array
    {
        return Welcome::order('priority', 'desc')
            ->order('id', 'desc')
            ->select()
            ->toArray();
    }

    /**
     * 详情
     */
    public function getDetail(int $id): array
    {
        $welcome = Welcome::find($id);
        if (!$welcome) {
            throw FailException::notFound('欢迎语不存在');
        }
        return $welcome->toArray();
    }

    /**
     * 创建
     */
    public function create(array $data): int
    {
        $welcome = new Welcome();
        $welcome->save([
            'name' => $data['name'] ?? '',
            'content' => $data['content'] ?? '',
            'trigger_type' => (int) ($data['trigger_type'] ?? Welcome::TRIGGER_CUSTOMER_ADD),
            'match_rule' => $data['match_rule'] ?? '',
            'priority' => (int) ($data['priority'] ?? 0),
            'status' => (int) ($data['status'] ?? Welcome::STATUS_ACTIVE),
        ]);

        return (int) $welcome->id;
    }

    /**
     * 更新
     */
    public function update(int $id, array $data): bool
    {
        $welcome = Welcome::find($id);
        if (!$welcome) {
            throw FailException::notFound('欢迎语不存在');
        }

        $update = [];
        if (isset($data['name'])) $update['name'] = $data['name'];
        if (isset($data['content'])) $update['content'] = $data['content'];
        if (isset($data['trigger_type'])) $update['trigger_type'] = (int) $data['trigger_type'];
        if (isset($data['match_rule'])) $update['match_rule'] = $data['match_rule'];
        if (isset($data['priority'])) $update['priority'] = (int) $data['priority'];
        if (isset($data['status'])) $update['status'] = (int) $data['status'];

        return $welcome->save($update) !== false;
    }

    /**
     * 删除
     */
    public function delete(int $id): bool
    {
        $welcome = Welcome::find($id);
        if (!$welcome) {
            throw FailException::notFound('欢迎语不存在');
        }
        return $welcome->delete() !== false;
    }
}
