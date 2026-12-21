<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Laravel\Fortify\Http\Controllers\NewPasswordController;
use Laravel\Fortify\Http\Controllers\PasswordResetLinkController;
use Laravel\Fortify\RoutePath;

/*
 * The admin area's Fortify routes. Required from routes/admin.php, so every name here is bare
 * (`login`, `password.request`) and gains its `admin.` prefix and the admin host from the group
 * bootstrap/app.php mounts that file in. That is what lets routes/public_fortify.php list the same
 * shapes under its own prefix without colliding.
 *
 * The guard is written as `admin` and every route is listed outright rather than gated on
 * `Features::enabled()`, because FortifyServiceProvider::register() sets those per host and
 * `route:cache` registers this file once, in the console, where the host comes from APP_URL.
 * Reading them here would freeze the cached table with whichever area APP_URL names.
 *
 * Paths go through RoutePath::for(), which reads `config('fortify.paths.<name>')` and falls back to
 * the literal, so a path can move from config.
 *
 * Admins have no registration and no email verification: they are created with `admin:create`.
 */
Route::middleware(config('fortify.middleware', ['web']))->group(function (): void {
	$loginLimiter = config('fortify.limiters.login');
	$passwordLimiter = config('fortify.limiters.password-reset');

	Route::get(RoutePath::for('login', '/login'), [AuthenticatedSessionController::class, 'create'])
		->middleware(['guest:admin'])
		->name('login');

	Route::post(RoutePath::for('login', '/login'), [AuthenticatedSessionController::class, 'store'])
		->middleware(['guest:admin', "throttle:{$loginLimiter}"])
		->name('login.store');

	Route::post(RoutePath::for('logout', '/logout'), [AuthenticatedSessionController::class, 'destroy'])
		->middleware(['auth:admin'])
		->name('logout');

	/*
	 * The two POSTs and the token-bearing GET share one allowance; the broker's own throttle only
	 * counts requests per address, so it does nothing against someone spraying many addresses or
	 * walking the token space. The bare forgot-password GET is left open: it renders an empty form.
	 */
	Route::get(RoutePath::for('password.request', '/forgot-password'), [PasswordResetLinkController::class, 'create'])
		->middleware(['guest:admin'])
		->name('password.request');

	Route::post(RoutePath::for('password.email', '/forgot-password'), [PasswordResetLinkController::class, 'store'])
		->middleware(['guest:admin', "throttle:{$passwordLimiter}"])
		->name('password.email');

	Route::get(RoutePath::for('password.reset', '/reset-password/{token}'), [NewPasswordController::class, 'create'])
		->middleware(['guest:admin', "throttle:{$passwordLimiter}"])
		->name('password.reset');

	Route::post(RoutePath::for('password.update', '/reset-password'), [NewPasswordController::class, 'store'])
		->middleware(['guest:admin', "throttle:{$passwordLimiter}"])
		->name('password.update');
});
