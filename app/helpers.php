<?php

declare(strict_types=1);

if (! function_exists('baseUrl')) {
	/**
	 * The public area's host, e.g. `my-app.test`. Also the base every other area's host is built on.
	 */
	function baseUrl(): string
	{
		return strtolower((string)config('hosts.base_url'));
	}
}

if (! function_exists('adminUrl')) {
	/**
	 * The admin's host: `hosts.admin_host` when it's filled, else `<admin_subdomain>.<base_url>`.
	 *
	 * Every admin host check goes through here: the route domain in bootstrap/app.php, the
	 * `isAdmin()` macro, the Fortify guard and RobotsController. So setting `APP_ADMIN_HOST` moves
	 * the whole admin and nothing else has to change.
	 *
	 * Lower-cased, because the request's host always is and `isAdmin()` compares exactly: written
	 * `Demo-Admin.…`, the routes would still match but sign-in would use the public guard.
	 */
	function adminUrl(): string
	{
		$adminHost = config('hosts.admin_host');

		if (filled($adminHost)) {
			return strtolower((string)$adminHost);
		}

		return strtolower(config('hosts.admin_subdomain') . '.' . baseUrl());
	}
}
