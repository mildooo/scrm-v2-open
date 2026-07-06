<?php
// CORS 配置
return [
    'allowed_origins' => explode(',', env('CORS_ORIGIN', '*')),
];
