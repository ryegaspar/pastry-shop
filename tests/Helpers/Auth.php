<?php

declare(strict_types=1);

/*
 * Signing in, and pointing Fortify at the admin or public host. Loaded by tests/Pest.php.
 */

use App\Providers\FortifyServiceProvider;
use Domain\Shared\Models\Admin;
use Domain\Shared\Models\Customer;
use Illuminate\Testing\TestResponse;

use function Pest\Laravel\actingAs;

function actingAsAdmin(?Admin $admin = null): Tests\TestCase
{
	return actingAs($admin ?? Admin::factory()->create(), 'admin');
}

function actingAsCustomer(?Customer $customer = null): Tests\TestCase
{
	return actingAs($customer ?? Customer::factory()->create(), 'web');
}

/**
 * Re-run FortifyServiceProvider as a request on the admin host would.
 *
 * The provider sets Fortify's guard, broker and features from `request()->isAdmin()`, which it reads
 * once, at boot. The suite boots on APP_URL's host (the public one), so under PHPUnit the admin
 * configures itself for nobody: `fortify.guard` stays `web`, and a login POST authenticates against
 * the wrong provider. Setting the host header and running the provider again reproduces what a real
 * request on the admin host sees. Call it in the arrange step of any test that exercises an admin
 * auth route.
 *
 * The routes need no help: routes/admin_fortify.php writes its guard literally and gates nothing on
 * per-host config, so what registered at boot is already what the admin host serves.
 */
function bootAdminFortify(): void
{
	request()->headers->set('HOST', adminUrl());

	$provider = new FortifyServiceProvider(app());
	$provider->register();
	$provider->boot();
}

/**
 * The counterpart of {@see bootAdminFortify()} for the public host. Call it in any test that
 * exercises a public auth route, so the test does not depend on which host the suite booted on.
 */
function bootPublicFortify(): void
{
	request()->headers->set('HOST', baseUrl());

	$provider = new FortifyServiceProvider(app());
	$provider->register();
	$provider->boot();
}

/**
 * A sign-in attempt from a given client address. The app reads REMOTE_ADDR (no proxy is trusted),
 * so that is what varies the address; a forged X-Forwarded-For would be ignored and every request
 * would share one counter, silently testing the wrong limit.
 *
 * @param 'admin'|'public' $area
 */
function attemptLoginFrom(string $area, string $ip, string $email, string $password = 'not-the-password'): TestResponse
{
	return test()
		->withServerVariables(['REMOTE_ADDR' => $ip])
		->postJson(route("{$area}.login.store"), [
			'email'    => $email,
			'password' => $password,
		]);
}
