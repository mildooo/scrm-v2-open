<?php
declare(strict_types=1);

namespace app\controller;

use app\service\TagService;
use app\FailException;
use think\Response;

/**
 * 标签控制器
 */
class Tag extends BaseController
{
    protected TagService $tagService;

    public function __construct(\think\App $app, TagService $tagService)
    {
        parent::__construct($app);
        $this->tagService = $tagService;
    }

    /**
     * 全部标签（前端下拉用）
     */
    public function all(): Response
    {
        return $this->success($this->tagService->getAll());
    }

    /**
     * 详情
     */
    public function detail(int $id): Response
    {
        return $this->success($this->tagService->getDetail($id));
    }

    /**
     * 创建
     */
    public function create(): Response
    {
        $data = $this->request->only(['name', 'color', 'sort']);

        if (empty($data['name'])) {
            throw FailException::invalidParam('标签名必填');
        }

        $id = $this->tagService->create($data);
        return $this->success(['id' => $id], '创建成功');
    }

    /**
     * 更新
     */
    public function update(int $id): Response
    {
        $data = $this->request->only(['name', 'color', 'sort']);
        $ok = $this->tagService->update($id, $data);
        return $ok ? $this->success(null, '更新成功') : $this->fail('更新失败');
    }

    /**
     * 删除
     */
    public function delete(int $id): Response
    {
        $ok = $this->tagService->delete($id);
        return $ok ? $this->success(null, '删除成功') : $this->fail('删除失败');
    }
}
