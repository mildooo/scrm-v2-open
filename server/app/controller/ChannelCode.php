<?php
declare(strict_types=1);

namespace app\controller;

use app\service\ChannelCodeService;
use think\Response;

/**
 * 渠道活码控制器
 */
class ChannelCode extends BaseController
{
    protected ChannelCodeService $channelCodeService;

    public function __construct(\think\App $app, ChannelCodeService $channelCodeService)
    {
        parent::__construct($app);
        $this->channelCodeService = $channelCodeService;
    }

    /**
     * 分页
     */
    public function list(): Response
    {
        [$page, $pageSize] = $this->getPageParams();
        $params = array_merge($this->request->param(), [
            'page' => $page,
            'page_size' => $pageSize,
        ]);
        return $this->success($this->channelCodeService->getPage($params));
    }

    /**
     * 全部（启用）
     */
    public function all(): Response
    {
        return $this->success($this->channelCodeService->getAllActive());
    }

    /**
     * 详情
     */
    public function detail(int $id): Response
    {
        return $this->success($this->channelCodeService->getDetail($id));
    }

    /**
     * 创建
     */
    public function create(): Response
    {
        $data = $this->request->only(['name', 'code', 'type', 'welcome_id', 'status']);
        $id = $this->channelCodeService->create($data);
        return $this->success(['id' => $id], '创建成功');
    }

    /**
     * 更新
     */
    public function update(int $id): Response
    {
        $data = $this->request->only(['name', 'code', 'type', 'welcome_id', 'status']);
        $ok = $this->channelCodeService->update($id, $data);
        return $ok ? $this->success(null, '更新成功') : $this->fail('更新失败');
    }

    /**
     * 删除
     */
    public function delete(int $id): Response
    {
        $ok = $this->channelCodeService->delete($id);
        return $ok ? $this->success(null, '删除成功') : $this->fail('删除失败');
    }
}
