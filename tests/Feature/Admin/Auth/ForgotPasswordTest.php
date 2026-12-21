<?php

declare(strict_types=1);

use Domain\Shared\Models\Admin;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;
use function Pest\Laravel\postJson;

beforeEach(function (): void {
	bootAdminFortify();
});

test('the forgot-password page renders', function (): void {
	get(route('admin.password.request'))
		->assertOk()
		->assertInertia(fn(AssertableInertia $page) => $page->component('Admin/Auth/ForgotPassword'));
});

test('the reset link points at the admin host, not the public one', function (): void {
	Notification::fake();
	$admin = Admin::factory()->create();

	postJson(route('admin.password.email'), ['email' => $admin->email])->assertOk();

	Notification::assertSentTo($admin, ResetPassword::class, function (ResetPassword $notification) use ($admin): bool {
		$url = $notification->toMail($admin)->actionUrl;

		return parse_url($url, PHP_URL_HOST) === adminUrl()
			&& str_contains($url, '/reset-password/');
	});
});

test('an address with no admin behind it gets no mail', function (): void {
	Notification::fake();

	postJson(route('admin.password.email'), ['email' => 'nobody@example.com'])->assertStatus(422);

	Notification::assertNothingSent();
});
