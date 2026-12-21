<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Laravel\Fortify\Http\Controllers\EmailVerificationNotificationController;
use Laravel\Fortify\Http\Controllers\EmailVerificationPromptController;
use Laravel\Fortify\Http\Controllers\NewPasswordController;
use Laravel\Fortify\Http\Controllers\PasswordController;
use Laravel\Fortify\Http\Controllers\PasswordResetLinkController;
use Laravel\Fortify\Http\Controllers\ProfileInformationController;
use Laravel\Fortify\Http\Controllers\RegisteredUserController;
use Laravel\Fortify\Http\Controllers\VerifyEmailController;
use Laravel\Fortify\RoutePath;

/*
 * The public area's Fortify routes. The same shapes as routes/admin_fortify.php: names are bare and
 * take their `public.` prefix and the public host from the group in bootstrap/app.php, paths go
 * through RoutePath::for(), and the guard is written as `web` rather than read from `fortify.guard`,
 * for the `route:cache` reason given there.
 */
Route::middleware(config('fortify.middleware', ['web']))->group(function (): void {
	$loginLimiter = config('fortify.limiters.login');
	$passwordLimiter = config('fortify.limiters.password-reset');
	$verificationLimiter = config('fortify.limiters.verification', '6,1');

	// Authentication...
	Route::get(RoutePath::for('login', '/login'), [AuthenticatedSessionController::class, 'create'])
		->middleware(['guest:web'])
		->name('login');

	Route::post(RoutePath::for('login', '/login'), [AuthenticatedSessionController::class, 'store'])
		->middleware(['guest:web', "throttle:{$loginLimiter}"])
		->name('login.store');

	Route::post(RoutePath::for('logout', '/logout'), [AuthenticatedSessionController::class, 'destroy'])
		->middleware(['auth:web'])
		->name('logout');

	// Registration...
	Route::get(RoutePath::for('register', '/register'), [RegisteredUserController::class, 'create'])
		->middleware(['guest:web'])
		->name('register');

	Route::post(RoutePath::for('register', '/register'), [RegisteredUserController::class, 'store'])
		->middleware(['guest:web', 'throttle:register'])
		->name('register.store');

	/*
	 * Password reset. The same per-host allowance as the admin's recovery routes. The link POST
	 * also counts per session: behind a load balancer every visitor would share one address.
	 */
	Route::get(RoutePath::for('password.request', '/forgot-password'), [PasswordResetLinkController::class, 'create'])
		->middleware(['guest:web'])
		->name('password.request');

	Route::post(RoutePath::for('password.email', '/forgot-password'), [PasswordResetLinkController::class, 'store'])
		->middleware(['guest:web', "throttle:{$passwordLimiter}", 'throttle:password-reset-session'])
		->name('password.email');

	Route::get(RoutePath::for('password.reset', '/reset-password/{token}'), [NewPasswordController::class, 'create'])
		->middleware(['guest:web', "throttle:{$passwordLimiter}"])
		->name('password.reset');

	Route::post(RoutePath::for('password.update', '/reset-password'), [NewPasswordController::class, 'store'])
		->middleware(['guest:web', "throttle:{$passwordLimiter}"])
		->name('password.update');

	// Email verification...
	Route::get(RoutePath::for('verification.notice', '/email/verify'), [EmailVerificationPromptController::class, '__invoke'])
		->middleware(['auth:web'])
		->name('verification.notice');

	Route::get(RoutePath::for('verification.verify', '/email/verify/{id}/{hash}'), [VerifyEmailController::class, '__invoke'])
		->middleware(['auth:web', 'signed', "throttle:{$verificationLimiter}"])
		->name('verification.verify');

	Route::post(RoutePath::for('verification.send', '/email/verification-notification'), [EmailVerificationNotificationController::class, 'store'])
		->middleware(['auth:web', "throttle:{$verificationLimiter}"])
		->name('verification.send');

	// Profile information and password, for a signed-in customer (no page yet: build one when needed)...
	Route::put(RoutePath::for('user-profile-information.update', '/user/profile-information'), [ProfileInformationController::class, 'update'])
		->middleware(['auth:web'])
		->name('user-profile-information.update');

	Route::put(RoutePath::for('user-password.update', '/user/password'), [PasswordController::class, 'update'])
		->middleware(['auth:web'])
		->name('user-password.update');
});
