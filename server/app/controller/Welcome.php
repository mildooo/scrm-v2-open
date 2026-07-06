<?php
declare(strict_types=1);

namespace app\controller;

use app\service\WelcomeService;
use think\Response;

/**
 * 欢迎语控制器
 */
class Welcome extends BaseController
{
    protected WelcomeService $welcomeService;

    public function __construct(\think\App $app, WelcomeService $welcomeService)
    {
        parent::__construct($app);
        $this->welcomeService = $welcomeService;
    }

    /**
     * 全部
     */
    public function all(): Response
    {
        return $this->success($this->welcomeService->getAll());
    }

    /**
     * 详情
     */
    public function detail(int $id): Response
    {
        return $this->success($this->welcomeService->getDetail($id));
    }

    /**
     * 创建
     */
    public function create(): Response
    {
        $data = $this->request->only(['name', 'content', 'trigger_type', 'match_rule', 'priority', 'status']);
        $id = $this->welcomeService->create($data);
        return $this->success(['id' => $id], '创建成功');
    }

    /**
     * 更新
     */
    public function update(int $id): Response
    {
        $data = $this->request->only(['name', 'content', 'trigger_type', 'match_rule', 'priority', 'status']);
        $ok = $this->welcomeService->update($id, $data);
        return $ok ? $this->success(null, '更新成功') : $this->fail('更新失败');
    }

    /**
     * 删除
     */
    public function delete(int $id): Response
    {
        $ok = $this->welcomeService->delete($id);
        return $ok ? $this->success(null, '删除成功') : $this->fail('删除失败');
    }
}
