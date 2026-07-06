<?php
/**
 * 路由配置
 * 统一以 /api 前缀暴露接口
 */

use app\middleware\Auth;
use app\middleware\Cors;
use think\facade\Route;

// 全局中间件：CORS
Route::group('api', function () {

    // ========== 不需要鉴权 ==========
    Route::group('auth', function () {
        Route::post('login', 'Auth/login');
    });

    // ========== 需要鉴权 ==========
    Route::group('', function () {

        // 当前用户
        Route::group('auth', function () {
            Route::get('userinfo', 'Auth/userinfo');
            Route::post('logout', 'Auth/logout');
            Route::post('password', 'Auth/password');
        });

        // 客户
        Route::group('customer', function () {
            Route::get('list', 'Customer/list');
            Route::get('detail/:id', 'Customer/detail');
            Route::post('create', 'Customer/create');
            Route::post('update/:id', 'Customer/update');
            Route::delete('delete/:id', 'Customer/delete');
        });

        // 标签
        Route::group('tag', function () {
            Route::get('all', 'Tag/all');
            Route::get('detail/:id', 'Tag/detail');
            Route::post('create', 'Tag/create');
            Route::post('update/:id', 'Tag/update');
            Route::delete('delete/:id', 'Tag/delete');
        });

        // 渠道活码
        Route::group('channel', function () {
            Route::get('list', 'ChannelCode/list');
            Route::get('all', 'ChannelCode/all');
            Route::get('detail/:id', 'ChannelCode/detail');
            Route::post('create', 'ChannelCode/create');
            Route::post('update/:id', 'ChannelCode/update');
            Route::delete('delete/:id', 'ChannelCode/delete');
        });

        // 欢迎语
        Route::group('welcome', function () {
            Route::get('all', 'Welcome/all');
            Route::get('detail/:id', 'Welcome/detail');
            Route::post('create', 'Welcome/create');
            Route::post('update/:id', 'Welcome/update');
            Route::delete('delete/:id', 'Welcome/delete');
        });

        // 数据看板
        Route::group('dashboard', function () {
            Route::get('overview', 'Dashboard/overview');
        });
    })->middleware(Auth::class);

})->middleware(Cors::class);

// 默认首页
Route::get('/', function () {
    return json([
        'name' => 'SCRM V2 Open API',
        'version' => '1.0.0',
        'docs' => 'https://github.com/3mw/scrm-v2-open',
    ]);
});
