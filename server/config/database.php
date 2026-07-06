<?php
// 数据库配置
return [
    // 默认连接
    'default' => env('DB_CONNECTION', 'mysql'),

    // 连接配置
    'connections' => [
        'mysql' => [
            // 服务器地址
            'hostname' => env('DB_HOST', '127.0.0.1'),
            // 数据库名
            'database' => env('DB_NAME', 'scrm_v2_open'),
            // 用户名
            'username' => env('DB_USER', 'root'),
            // 密码
            'password' => env('DB_PASSWORD', ''),
            // 端口
            'hostport' => env('DB_PORT', '3306'),
            // 数据库连接参数
            'params' => [],
            // 数据库编码默认采用 utf8mb4
            'charset' => 'utf8mb4',
            // 数据库表前缀
            'prefix' => env('DB_PREFIX', 'scrm_open_'),
            // 数据库部署方式:0 集中式(单一服务器),1 分布式(主从服务器)
            'deploy' => 0,
            // 数据库读写是否分离 主从式有效
            'rw_separate' => false,
            // 读写分离后 主服务器数量
            'master_num' => 1,
            // 指定从服务器序号
            'slave_no' => '',
            // 是否严格检查字段是否存在
            'fields_strict' => true,
            // 是否需要断线重连
            'break_reconnect' => false,
            // 监听SQL
            'trigger_sql' => env('DB_DEBUG', false),
            // 开启字段缓存
            'fields_cache' => false,
            // 字段缓存路径
            'schema_cache_path' => app()->getRuntimePath() . 'schema' . DIRECTORY_SEPARATOR,
        ],
    ],
];
