<?php
declare(strict_types=1);

namespace app\controller;

use app\FailException;
use think\App;
use think\exception\ValidateException;
use think\Response;

/**
 * 基础控制器
 * 所有业务 Controller 继承此类
 *
 * 提供：
 *   - 统一异常处理
 *   - JSON 响应快捷方法
 *   - 公共参数获取
 */
abstract class BaseController
{
    protected App $app;
    protected \think\Request $request;

    public function __construct(App $app)
    {
        $this->app = $app;
        $this->request = $app->request;
    }

    /**
     * 成功响应
     */
    protected function success($data = null, string $msg = 'success'): Response
    {
        return \app\success($data, $msg);
    }

    /**
     * 失败响应
     */
    protected function fail(string $msg = 'fail', int $code = 1000, $data = null): Response
    {
        return \app\fail($msg, $code, $data);
    }

    /**
     * 分页响应
     */
    protected function paginate(array $list, int $total, int $page, int $pageSize): Response
    {
        return \app\paginate($list, $total, $page, $pageSize);
    }

    /**
     * 获取分页参数
     */
    protected function getPageParams(): array
    {
        $page = (int) $this->request->param('page', 1);
        $pageSize = (int) $this->request->param('page_size', 20);

        $page = max(1, $page);
        $pageSize = max(1, min(100, $pageSize));

        return [$page, $pageSize];
    }

    /**
     * 校验参数
     *
     * @param string|array $validate 校验器名或规则
     * @param array $data 待校验数据
     * @throws ValidateException
     */
    protected function validate($validate, array $data): void
    {
        $v = is_string($validate)
            ? new $validate()
            : (is_array($validate) ? \think\facade\Validate::rule($validate) : $validate);

        $v->failException(true)->check($data);
    }
}
