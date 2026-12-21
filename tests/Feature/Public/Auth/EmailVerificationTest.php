<?php

declare(strict_types=1);

use Domain\Shared\Models\Customer;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Inertia\Testing\AssertableInertia;

beforeEach(function (): void {
	bootPublicFortify();
});

/**
 * The signed link the verification mail carries, built the same way FortifyServiceProvider does.
 */
function verificationUrlFor(Customer $customer, ?string $email = null): string
{
	return URL::temporarySignedRoute('public.verification.verify', now()->addMinutes(60), [
		'id'   => $customer->getKey(),
		'hash' => sha1($email ?? $customer->email),
	]);
}

test('an unverified customer sees the verification notice', function (): void {
	actingAsCustomer(Customer::factory()->unverified()->create())
		->get(route('public.verification.notice'))
		->assertOk()
		->assertInertia(fn(AssertableInertia $page) => $page->component('Public/Auth/VerifyEmail')
			->where('linkSent', false));
});

test('the link in the mail verifies the email', function (): void {
	$customer = Customer::factory()->unverified()->create();

	actingAsCustomer($customer)
		->get(verificationUrlFor($customer))
		->assertRedirect();

	expect($customer->refresh()->hasVerifiedEmail())->toBeTrue();
});

test('a link for a different email does not verify', function (): void {
	$customer = Customer::factory()->unverified()->create();

	actingAsCustomer($customer)
		->get(verificationUrlFor($customer, 'someone-else@example.com'))
		->assertForbidden();

	expect($customer->refresh()->hasVerifiedEmail())->toBeFalse();
});

test('the verification mail links to the public host', function (): void {
	Notification::fake();
	$customer = Customer::factory()->unverified()->create();

	actingAsCustomer($customer)
		->postJson(route('public.verification.send'))
		->assertStatus(202);

	Notification::assertSentTo($customer, VerifyEmail::class, function (VerifyEmail $notification) use ($customer): bool {
		return parse_url($notification->toMail($customer)->actionUrl, PHP_URL_HOST) === baseUrl();
	});
});
