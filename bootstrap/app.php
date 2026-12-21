<?php

use App\Http\Middleware\EnforceCrawlPolicy;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\PreventSearchIndexing;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        /*
         * One group per area, each pinned to its host and carrying its name prefix, so nothing in
         * routes/admin.php or routes/public.php writes either. PreventSearchIndexing covers every
         * response by construction; public pages opt out one by one. EnforceCrawlPolicy is
         * outermost on the public group, so responses other middleware builds itself carry it too.
         */
        then: function (): void {
            Route::middleware(['web', PreventSearchIndexing::class])
                ->domain(adminUrl())
                ->name('admin.')
                ->group(base_path('routes/admin.php'));

            Route::middleware(['web', EnforceCrawlPolicy::class, PreventSearchIndexing::class])
                ->domain(baseUrl())
                ->name('public.')
                ->group(base_path('routes/public.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Written by the browser (useColorMode and the admin layout) and read by the Blade root views, so they stay plain text.
        $middleware->encryptCookies(except: ['theme', 'sidebar_state']);

        $middleware->web(append: [
            HandleInertiaRequests::class,
        ]);

        // Route names carry the area prefix, so Laravel's default `route('login')` doesn't exist.
        $middleware->redirectGuestsTo(fn (Request $request): string => $request->isAdmin()
            ? route('admin.login')
            : route('public.login'));

        $middleware->redirectUsersTo(fn (Request $request): string => $request->isAdmin()
            ? route('admin.dashboard')
            : route('public.home'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
