<?php

declare(strict_types=1);

use Domain\Shared\Models\Customer;

use function Pest\Laravel\get;

/*
 * Each area answers only on its own host, and each guard only signs in to its own area. The
 * route groups in bootstrap/app.php and the guest/auth redirects there are what these pin down.
 */

test('a guest is sent to the admin sign-in page, not the public one', function (): void {
	get(route('admin.dashboard'))
		->assertRedirect(route('admin.login'));
});

test('a signed-in customer is not an admin', function (): void {
	actingAsCustomer()
		->get(route('admin.dashboard'))
		->assertRedirect(route('admin.login'));
});

test('a signed-in admin reaches the dashboard', function (): void {
	actingAsAdmin()
		->get(route('admin.dashboard'))
		->assertOk();
});

test('an unverified customer still reaches the public home page', function (): void {
	actingAsCustomer(Customer::factory()->unverified()->create())
		->get(route('public.home'))
		->assertOk();
});

test('public-only routes do not answer on the admin host', function (): void {
	get('http://' . adminUrl() . '/register')->assertNotFound();
	get('http://' . adminUrl() . '/email/verify')->assertNotFound();
});

test('the hosts are lower-cased whatever the config says', function (): void {
	config()->set('hosts.admin_host', 'Demo-Admin.Example.TEST');

	expect(adminUrl())->toBe('demo-admin.example.test');
});
