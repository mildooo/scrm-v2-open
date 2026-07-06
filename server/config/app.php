<?php
// 应用配置
return [
    // 应用地址
    'app_host'         => env('APP_HOST', ''),
    // 应用Trace
    'app_trace'        => false,
    // 是否启用路由
    'with_route'       => true,
    // 默认应用
    'default_app'      => 'index',
    // 默认时区
    'default_timezone' => 'Asia/Shanghai',

    // 应用映射（自动多应用）
    'app_map'          => [],
    // 域名绑定（自动多应用）
    'domain_bind'      => [],
    // 禁止URL访问的应用列表
    'deny_app_list'    => [],

    // 异常页面的模板文件
    'exception_tmpl'   => app()->getThinkPath() . 'tpl' . DIRECTORY_SEPARATOR . 'think_exception.tpl',

    // 错误显示信息
    'show_error_msg'   => env('APP_DEBUG', true),
];
