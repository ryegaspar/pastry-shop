<?php

declare(strict_types=1);

use Laravel\Fortify\Features;

/*
 * Fortify serves two areas from one config. The values here are the public area's and the union of
 * features either area uses; FortifyServiceProvider::register() overrides guard, broker, domain and
 * features per host on each request. Shipped by the template instead of `fortify:install`, which
 * would also scaffold a User model and actions this app doesn't use.
 */
return [
	'guard' => 'web',

	'passwords' => 'customers',

	'username' => 'email',

	'email' => 'email',

	'lowercase_usernames' => true,

	'home' => '/',

	'prefix' => '',

	'domain' => null,

	'middleware' => ['web'],

	/*
	 * Each name is registered as a rate limiter in FortifyServiceProvider, which reads its sizes
	 * from `rate_limits` below.
	 */
	'limiters' => [
		'login'          => 'login',
		'password-reset' => 'password-reset',
		'verification'   => '6,1',
	],

	/*
	 * Attempts per window for each limiter, so they can be retuned without touching code. Tests
	 * set their own values (config()->set) rather than asserting these numbers.
	 */
	'rate_limits' => [
		'login' => [
			// One identifier from one address. Fortify's own default.
			'identifier_ip' => ['attempts' => 5, 'minutes' => 1],
			// One identifier from anywhere: a lockout vector by construction, so the window is a
			// minute and no genuine sign-in reaches it.
			'identifier'    => ['attempts' => 20, 'minutes' => 1],
			// Public only: one visitor walking a list of emails.
			'session'       => ['attempts' => 10, 'minutes' => 1],
			'ip'            => ['attempts' => 30, 'minutes' => 1],
		],
		'password-reset' => [
			'ip'      => ['attempts' => 10, 'minutes' => 60],
			// Public link request only.
			'session' => ['attempts' => 5, 'minutes' => 60],
		],
		'register' => [
			'email'   => ['attempts' => 10, 'minutes' => 60],
			'session' => ['attempts' => 10, 'minutes' => 60],
			'ip'      => ['attempts' => 20, 'minutes' => 60],
		],
	],

	'views' => true,

	'features' => [
		Features::registration(),
		Features::resetPasswords(),
		Features::emailVerification(),
		Features::updateProfileInformation(),
		Features::updatePasswords(),
	],
];
