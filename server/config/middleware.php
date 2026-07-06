<?php
// 中间件配置
return [
    // 默认中间件命名空间
    'default_namespace' => 'app\\middleware\\',

    // 全局中间件
    'global' => [
        // CORS（路由层也有，这里作为兜底）
        \app\middleware\Cors::class,
    ],
];
