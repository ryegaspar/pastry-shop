<?php

declare(strict_types=1);

use Domain\Shared\Models\Admin;

/*
 * The sign-in limiter carries two limits, each catching what the other cannot: one identifier from
 * one address, and one identifier from anywhere. The sizes are fixture values set here, not the
 * shipped ones in config/fortify.php, so a retune never breaks these tests.
 */

beforeEach(function (): void {
	config()->set('fortify.rate_limits.login.identifier_ip', ['attempts' => 2, 'minutes' => 1]);
	config()->set('fortify.rate_limits.login.identifier', ['attempts' => 4, 'minutes' => 1]);

	bootAdminFortify();
	Admin::factory()->create(['email' => 'operator@example.com']);
});

test('the per-address limit trips once one machine spends its allowance', function (): void {
	attemptLoginFrom('admin', '203.0.113.7', 'operator@example.com')->assertStatus(422);
	attemptLoginFrom('admin', '203.0.113.7', 'operator@example.com')->assertStatus(422);

	attemptLoginFrom('admin', '203.0.113.7', 'operator@example.com')->assertStatus(429);
});

test('the address-free limit stops a spread-out attack on one account', function (): void {
	/* Every attempt from a different address, so only the address-free limit can trip. */
	collect(range(1, 4))->each(fn(int $i) => attemptLoginFrom('admin', "203.0.113.{$i}", 'operator@example.com')->assertStatus(422));

	attemptLoginFrom('admin', '203.0.113.99', 'operator@example.com')->assertStatus(429);
});

test('one account being held out leaves other accounts reachable', function (): void {
	Admin::factory()->create(['email' => 'colleague@example.com']);

	collect(range(1, 4))->each(fn(int $i) => attemptLoginFrom('admin', "203.0.113.{$i}", 'operator@example.com')->assertStatus(422));

	attemptLoginFrom('admin', '203.0.113.99', 'operator@example.com')->assertStatus(429);
	attemptLoginFrom('admin', '203.0.113.99', 'colleague@example.com')->assertStatus(422);
});
