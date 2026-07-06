<?php
declare(strict_types=1);

namespace app\controller;

use app\service\CustomerService;
use think\Response;

/**
 * 客户控制器
 */
class Customer extends BaseController
{
    protected CustomerService $customerService;

    public function __construct(\think\App $app, CustomerService $customerService)
    {
        parent::__construct($app);
        $this->customerService = $customerService;
    }

    /**
     * 分页列表
     */
    public function list(): Response
    {
        [$page, $pageSize] = $this->getPageParams();
        $params = array_merge($this->request->param(), [
            'page' => $page,
            'page_size' => $pageSize,
        ]);

        $result = $this->customerService->getPage($params);
        return $this->success($result);
    }

    /**
     * 详情
     */
    public function detail(int $id): Response
    {
        $data = $this->customerService->getDetail($id);
        return $this->success($data);
    }

    /**
     * 创建
     */
    public function create(): Response
    {
        $data = $this->request->only([
            'name', 'phone', 'wechat', 'gender',
            'source', 'tag', 'remark', 'avatar',
        ]);

        $this->validate([
            'name'  => 'require|max:50',
            'phone' => 'require|mobile',
        ], $data);

        $id = $this->customerService->create($data);
        return $this->success(['id' => $id], '创建成功');
    }

    /**
     * 更新
     */
    public function update(int $id): Response
    {
        $data = $this->request->only([
            'name', 'phone', 'wechat', 'gender',
            'source', 'tag', 'remark', 'avatar', 'status',
        ]);

        $ok = $this->customerService->update($id, $data);
        return $ok ? $this->success(null, '更新成功') : $this->fail('更新失败');
    }

    /**
     * 删除
     */
    public function delete(int $id): Response
    {
        $ok = $this->customerService->delete($id);
        return $ok ? $this->success(null, '删除成功') : $this->fail('删除失败');
    }
}
