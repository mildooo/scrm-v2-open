<?php
// 鉴权配置
return [
    // JWT 签名密钥（生产环境必须修改）
    'jwt_secret' => env('JWT_SECRET', 'scrm-v2-open-development-secret-change-me'),

    // JWT 过期时间（秒），默认 24 小时
    'jwt_expire' => env('JWT_EXPIRE', 86400),

    // 允许的 CORS 源（生产环境改为具体域名）
    'allowed_origins' => explode(',', env('CORS_ORIGIN', 'http://localhost:5173,http://localhost:8080')),
];
