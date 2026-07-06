<?php
declare(strict_types=1);

namespace app;

/**
 * 统一响应辅助函数
 * 配合控制器使用，所有接口返回统一格式
 */

if (!function_exists('success')) {
    /**
     * 成功响应
     *
     * @param mixed $data 业务数据
     * @param string $msg 提示信息
     * @return \think\Response
     */
    function success($data = null, string $msg = 'success'): \think\Response
    {
        return json([
            'code' => 0,
            'msg' => $msg,
            'data' => $data,
            'timestamp' => time(),
        ]);
    }
}

if (!function_exists('fail')) {
    /**
     * 失败响应
     *
     * @param string $msg 错误信息
     * @param int $code 错误码
     * @param mixed $data 附加数据
     * @return \think\Response
     */
    function fail(string $msg = 'fail', int $code = 1000, $data = null): \think\Response
    {
        return json([
            'code' => $code,
            'msg' => $msg,
            'data' => $data,
            'timestamp' => time(),
        ]);
    }
}

if (!function_exists('paginate')) {
    /**
     * 分页响应
     *
     * @param array $list 列表
     * @param int $total 总数
     * @param int $page 当前页
     * @param int $pageSize 每页大小
     * @return \think\Response
     */
    function paginate(array $list, int $total, int $page, int $pageSize): \think\Response
    {
        return success([
            'list' => $list,
            'total' => $total,
            'page' => $page,
            'page_size' => $pageSize,
            'total_pages' => (int) ceil($total / max($pageSize, 1)),
        ]);
    }
}
