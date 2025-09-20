<?php
use App\Http\Middleware\CheckRole;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->withMiddleware(function (Middleware $middleware) {
    // ميدلوير عام على كل الروتات
    // $middleware->append(CheckRole::class);

    // ميدلوير تقدر تستدعيه بالاسم في routes/web.php
    $middleware->alias([
        'CheckRole' => CheckRole::class,
    ]);
})->create();
