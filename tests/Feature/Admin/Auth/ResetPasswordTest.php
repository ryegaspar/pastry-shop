<?php

declare(strict_types=1);

use Domain\Shared\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;
use function Pest\Laravel\postJson;

beforeEach(function (): void {
	bootAdminFortify();
});

test('the reset page renders with its token and email', function (): void {
	get(route('admin.password.reset', ['token' => 'a-token', 'email' => 'admin@example.com']))
		->assertOk()
		->assertInertia(fn(AssertableInertia $page) => $page->component('Admin/Auth/ResetPassword')
			->where('token', 'a-token')
			->where('email', 'admin@example.com'));
});

test('a valid token sets the new password', function (): void {
	$admin = Admin::factory()->create();
	$token = Password::broker('admins')->createToken($admin);

	postJson(route('admin.password.update'), [
		'token'                 => $token,
		'email'                 => $admin->email,
		'password'              => 'Sup3r-Secret!',
		'password_confirmation' => 'Sup3r-Secret!',
	])->assertOk();

	expect(Hash::check('Sup3r-Secret!', $admin->refresh()->password))->toBeTrue();
});

test('a weak password is refused', function (): void {
	$admin = Admin::factory()->create();
	$token = Password::broker('admins')->createToken($admin);

	postJson(route('admin.password.update'), [
		'token'                 => $token,
		'email'                 => $admin->email,
		'password'              => 'short',
		'password_confirmation' => 'short',
	])
		->assertStatus(422)
		->assertJsonValidationErrors('password');
});
