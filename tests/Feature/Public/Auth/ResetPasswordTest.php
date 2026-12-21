<?php

declare(strict_types=1);

use Domain\Shared\Models\Admin;
use Domain\Shared\Models\Customer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;
use function Pest\Laravel\postJson;

beforeEach(function (): void {
	bootPublicFortify();
});

test('the reset page renders with its token and email', function (): void {
	get(route('public.password.reset', ['token' => 'a-token', 'email' => 'jane@example.com']))
		->assertOk()
		->assertInertia(fn(AssertableInertia $page) => $page->component('Public/Auth/ResetPassword')
			->where('token', 'a-token')
			->where('email', 'jane@example.com'));
});

test('a valid token sets the new password', function (): void {
	$customer = Customer::factory()->create();
	$token = Password::broker('customers')->createToken($customer);

	postJson(route('public.password.update'), [
		'token'                 => $token,
		'email'                 => $customer->email,
		'password'              => 'Sup3r-Secret!',
		'password_confirmation' => 'Sup3r-Secret!',
	])->assertOk();

	expect(Hash::check('Sup3r-Secret!', $customer->refresh()->password))->toBeTrue();
});

test('an admin token cannot reset a customer password', function (): void {
	$customer = Customer::factory()->create(['email' => 'shared@example.com']);
	$admin = Admin::factory()->create(['email' => 'shared@example.com']);
	$adminToken = Password::broker('admins')->createToken($admin);

	postJson(route('public.password.update'), [
		'token'                 => $adminToken,
		'email'                 => $customer->email,
		'password'              => 'Sup3r-Secret!',
		'password_confirmation' => 'Sup3r-Secret!',
	])->assertStatus(422);

	expect(Hash::check('Sup3r-Secret!', $customer->refresh()->password))->toBeFalse();
});
