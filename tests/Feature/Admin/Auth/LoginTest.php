<?php

declare(strict_types=1);

use Domain\Shared\Models\Admin;
use Domain\Shared\Models\Customer;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;
use function Pest\Laravel\postJson;

/*
 * The admin signs in through Fortify's AuthenticatedSessionController on the `admin` guard.
 * bootAdminFortify() is the arrange step: see tests/Helpers/Auth.php.
 */

beforeEach(function (): void {
	bootAdminFortify();
});

test('the sign-in page renders, carrying a one-shot status', function (): void {
	$this->withSession(['status' => 'Your password has been reset.'])
		->get(route('admin.login'))
		->assertOk()
		->assertInertia(fn(AssertableInertia $page) => $page->component('Admin/Auth/Login')
			->where('status', 'Your password has been reset.'));

	get(route('admin.login'))
		->assertInertia(fn(AssertableInertia $page) => $page->where('status', null));
});

test('outside production the sign-in page lists every admin for quick sign-in', function (): void {
	Admin::factory()->create(['name' => 'Zed', 'email' => 'zed@example.com']);
	Admin::factory()->create(['name' => 'Amy', 'email' => 'amy@example.com']);

	get(route('admin.login'))
		->assertInertia(fn(AssertableInertia $page) => $page->where('testAccounts', [
			['name' => 'Amy', 'email' => 'amy@example.com'],
			['name' => 'Zed', 'email' => 'zed@example.com'],
		]));
});

test('in production the sign-in page lists no admins', function (): void {
	Admin::factory()->create();
	app()['env'] = 'production';

	get(route('admin.login'))
		->assertInertia(fn(AssertableInertia $page) => $page->where('testAccounts', null));
});

test('an admin signs in and is sent to the dashboard', function (): void {
	$admin = Admin::factory()->create();

	postJson(route('admin.login.store'), [
		'email'    => $admin->email,
		'password' => 'password',
	])
		->assertOk()
		->assertJson(['redirect' => route('admin.dashboard')]);

	$this->assertAuthenticatedAs($admin, 'admin');
});

test('a wrong password is refused on the email field', function (): void {
	$admin = Admin::factory()->create();

	postJson(route('admin.login.store'), [
		'email'    => $admin->email,
		'password' => 'not-the-password',
	])
		->assertStatus(422)
		->assertJsonValidationErrors('email');

	$this->assertGuest('admin');
});

test('a customer cannot sign in to the admin area with their own credentials', function (): void {
	$customer = Customer::factory()->create();

	postJson(route('admin.login.store'), [
		'email'    => $customer->email,
		'password' => 'password',
	])->assertStatus(422);

	$this->assertGuest('admin');
	$this->assertGuest('web');
});

test('a signed-in admin is sent away from the sign-in page', function (): void {
	actingAsAdmin()
		->get(route('admin.login'))
		->assertRedirect(route('admin.dashboard'));
});
