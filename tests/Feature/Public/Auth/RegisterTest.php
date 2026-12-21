<?php

declare(strict_types=1);

use Domain\Shared\Models\Customer;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;
use function Pest\Laravel\postJson;

beforeEach(function (): void {
	bootPublicFortify();
});

/**
 * A registration payload that passes every rule; a test overrides the one field it is about.
 *
 * @param array<string, mixed> $overrides
 * @return array<string, mixed>
 */
function validRegistrationParams(array $overrides = []): array
{
	return [
		'name'                  => 'Jane Doe',
		'email'                 => 'jane@example.com',
		'password'              => 'Sup3r-Secret!',
		'password_confirmation' => 'Sup3r-Secret!',
		...$overrides,
	];
}

test('the registration page renders', function (): void {
	get(route('public.register'))
		->assertOk()
		->assertInertia(fn(AssertableInertia $page) => $page->component('Public/Auth/Register'));
});

test('a visitor registers, is signed in, and is sent to verify their email', function (): void {
	Notification::fake();

	postJson(route('public.register.store'), validRegistrationParams())
		->assertCreated()
		->assertJson(['redirect' => route('public.verification.notice')]);

	$customer = Customer::query()->where('email', 'jane@example.com')->sole();

	$this->assertAuthenticatedAs($customer, 'web');
	expect($customer->hasVerifiedEmail())->toBeFalse();
	Notification::assertSentTo($customer, VerifyEmail::class);
});

test('the email is stored lower-cased', function (): void {
	postJson(route('public.register.store'), validRegistrationParams(['email' => 'Jane@Example.com']))
		->assertCreated();

	expect(Customer::query()->sole()->email)->toBe('jane@example.com');
});

describe('validation', function (): void {
	test('an email already registered is refused', function (): void {
		Customer::factory()->create(['email' => 'jane@example.com']);

		postJson(route('public.register.store'), validRegistrationParams())
			->assertStatus(422)
			->assertJsonValidationErrors('email');
	});

	test('a weak password is refused', function (): void {
		postJson(route('public.register.store'), validRegistrationParams([
			'password'              => 'short',
			'password_confirmation' => 'short',
		]))
			->assertStatus(422)
			->assertJsonValidationErrors('password');
	});

	test('a breached password is refused', function (): void {
		breachEveryPassword();

		postJson(route('public.register.store'), validRegistrationParams())
			->assertStatus(422)
			->assertJsonValidationErrors('password');
	});
});
