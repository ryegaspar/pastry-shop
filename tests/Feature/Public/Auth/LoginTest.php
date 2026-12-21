<?php

declare(strict_types=1);

use Domain\Shared\Models\Admin;
use Domain\Shared\Models\Customer;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;
use function Pest\Laravel\postJson;

/*
 * Customers sign in through Fortify's AuthenticatedSessionController on the `web` guard.
 * bootPublicFortify() is the arrange step: see tests/Helpers/Auth.php.
 */

beforeEach(function (): void {
	bootPublicFortify();
});

test('the sign-in page renders, carrying a one-shot status', function (): void {
	$this->withSession(['status' => 'Your password has been reset.'])
		->get(route('public.login'))
		->assertOk()
		->assertInertia(fn(AssertableInertia $page) => $page->component('Public/Auth/Login')
			->where('status', 'Your password has been reset.'));

	get(route('public.login'))
		->assertInertia(fn(AssertableInertia $page) => $page->where('status', null));
});

test('a customer signs in and is sent home', function (): void {
	$customer = Customer::factory()->create();

	postJson(route('public.login.store'), [
		'email'    => $customer->email,
		'password' => 'password',
	])
		->assertOk()
		->assertJson(['redirect' => route('public.home')]);

	$this->assertAuthenticatedAs($customer, 'web');
});

test('the email is matched whatever its case', function (): void {
	$customer = Customer::factory()->create(['email' => 'jane@example.com']);

	postJson(route('public.login.store'), [
		'email'    => 'Jane@Example.com',
		'password' => 'password',
	])->assertOk();

	$this->assertAuthenticatedAs($customer, 'web');
});

test('a wrong password is refused on the email field', function (): void {
	$customer = Customer::factory()->create();

	postJson(route('public.login.store'), [
		'email'    => $customer->email,
		'password' => 'not-the-password',
	])
		->assertStatus(422)
		->assertJsonValidationErrors('email');

	$this->assertGuest('web');
});

test('an admin cannot sign in to the public area with their admin credentials', function (): void {
	$admin = Admin::factory()->create();

	postJson(route('public.login.store'), [
		'email'    => $admin->email,
		'password' => 'password',
	])->assertStatus(422);

	$this->assertGuest('web');
});

test('a signed-in customer is sent away from the sign-in page', function (): void {
	actingAsCustomer()
		->get(route('public.login'))
		->assertRedirect(route('public.home'));
});
