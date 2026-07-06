<?php
declare(strict_types=1);

namespace app\service;

use app\model\Customer;
use app\model\ChannelCode;
use app\model\Tag;
use app\model\Welcome;

/**
 * 数据看板服务
 *
 * 负责首页统计：
 *   - 客户总数、今日新增
 *   - 来源分布
 *   - 标签分布
 *   - 活码统计
 */
class DashboardService
{
    /**
     * 完整看板数据
     */
    public function getOverview(): array
    {
        $todayStart = strtotime('today');
        $todayEnd = strtotime('tomorrow') - 1;

        return [
            // 顶部 4 个核心数字
            'customer_total' => Customer::count(),
            'customer_today' => Customer::where('create_time', 'between', [$todayStart, $todayEnd])->count(),
            'channel_total' => ChannelCode::where('status', ChannelCode::STATUS_ACTIVE)->count(),
            'tag_total' => Tag::count(),

            // 来源分布（Top 10）
            'source_distribution' => $this->getSourceDistribution(),

            // 标签分布（Top 10）
            'tag_distribution' => $this->getTagDistribution(),

            // 活码排行
            'channel_ranking' => $this->getChannelRanking(),

            // 7 日新增趋势
            'trend_7days' => $this->get7DaysTrend(),
        ];
    }

    /**
     * 来源分布
     */
    protected function getSourceDistribution(int $limit = 10): array
    {
        return Customer::field('source, COUNT(*) as count')
            ->group('source')
            ->order('count', 'desc')
            ->limit($limit)
            ->select()
            ->toArray();
    }

    /**
     * 标签分布
     * （简化：客户表的 tag 字段是逗号分隔字符串，需要解析）
     */
    protected function getTagDistribution(int $limit = 10): array
    {
        $all = Customer::field('tag')->where('tag', '<>', '')->select()->toArray();
        $tagCount = [];

        foreach ($all as $item) {
            $ids = array_filter(explode(',', $item['tag']));
            foreach ($ids as $id) {
                $tagCount[$id] = ($tagCount[$id] ?? 0) + 1;
            }
        }

        if (empty($tagCount)) return [];

        arsort($tagCount);
        $topIds = array_slice(array_keys($tagCount), 0, $limit, true);
        $tags = Tag::whereIn('id', $topIds)->column('name,color', 'id');

        $result = [];
        foreach ($topIds as $id) {
            $result[] = [
                'tag_id' => (int) $id,
                'name' => $tags[$id]['name'] ?? '未知',
                'color' => $tags[$id]['color'] ?? '#909399',
                'count' => $tagCount[$id],
            ];
        }

        return $result;
    }

    /**
     * 活码排行
     */
    protected function getChannelRanking(int $limit = 10): array
    {
        return ChannelCode::where('status', ChannelCode::STATUS_ACTIVE)
            ->order('customer_count', 'desc')
            ->limit($limit)
            ->field('id,name,code,scan_count,customer_count')
            ->select()
            ->toArray();
    }

    /**
     * 7 日趋势
     */
    protected function get7DaysTrend(): array
    {
        $result = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} day"));
            $start = strtotime($date);
            $end = $start + 86400 - 1;

            $count = Customer::where('create_time', 'between', [$start, $end])->count();
            $result[] = [
                'date' => $date,
                'count' => $count,
            ];
        }
        return $result;
    }
}
