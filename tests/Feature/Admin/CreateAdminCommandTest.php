<?php

declare(strict_types=1);

use Domain\Shared\Models\Admin;
use Illuminate\Support\Facades\Hash;

test('admin:create creates an admin who can sign in', function (): void {
	$this->artisan('admin:create', [
		'--name'     => 'Jane Doe',
		'--email'    => 'Jane@Example.com',
		'--password' => 'Sup3r-Secret!',
	])->assertSuccessful();

	$admin = Admin::query()->sole();

	expect($admin->email)->toBe('jane@example.com')
		->and(Hash::check('Sup3r-Secret!', $admin->password))->toBeTrue();
});

test('admin:create holds the password to the same rule as every form', function (): void {
	$this->artisan('admin:create', [
		'--name'     => 'Jane Doe',
		'--email'    => 'jane@example.com',
		'--password' => 'short',
	])->assertFailed();

	expect(Admin::query()->count())->toBe(0);
});

test('admin:create refuses an email already taken', function (): void {
	Admin::factory()->create(['email' => 'jane@example.com']);

	$this->artisan('admin:create', [
		'--name'     => 'Jane Doe',
		'--email'    => 'jane@example.com',
		'--password' => 'Sup3r-Secret!',
	])->assertFailed();

	expect(Admin::query()->count())->toBe(1);
});
