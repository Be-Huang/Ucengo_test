<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckUserLevel;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))  // 配置应用基础路径
    ->withRouting(
        web: __DIR__.'/../routes/web.php',   // 配置 web 路由
        api: __DIR__.'/../routes/api.php',   // 配置 API 路由
        commands: __DIR__.'/../routes/console.php', // 配置 console 路由
        health: '/up', // 配置健康檢查路由
        then: function () {
            // 自定义 admin 路由
            Route::middleware('web')  // 加入 web 中介層
                ->namespace('Admin')
                ->prefix('admin')
                ->group(base_path('routes/admin.php')); // 加載 admin 路由
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        // 將 CheckUserLevel 中間件添加到全局中間件線中
        $middleware->append(CheckUserLevel::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // 在這裡可以配置自定義異常處理邏輯
        // 例如： $exceptions->handle(SomeException::class, 'customHandler');
    })
    ->create(); // 創建應用實例
