<?php

declare(strict_types=1);

use Domain\Shared\Models\Customer;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;
use function Pest\Laravel\postJson;

beforeEach(function (): void {
	bootPublicFortify();
});

test('the forgot-password page renders', function (): void {
	get(route('public.password.request'))
		->assertOk()
		->assertInertia(fn(AssertableInertia $page) => $page->component('Public/Auth/ForgotPassword'));
});

test('the reset link points at the public host', function (): void {
	Notification::fake();
	$customer = Customer::factory()->create();

	postJson(route('public.password.email'), ['email' => $customer->email])->assertOk();

	Notification::assertSentTo($customer, ResetPassword::class, function (ResetPassword $notification) use ($customer): bool {
		$url = $notification->toMail($customer)->actionUrl;

		return parse_url($url, PHP_URL_HOST) === baseUrl()
			&& str_contains($url, '/reset-password/');
	});
});
