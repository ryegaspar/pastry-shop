<?php

declare(strict_types=1);

use Domain\Shared\Models\Customer;

/*
 * The public sign-in carries the admin's two identifier limits plus two without one, against a
 * visitor walking a list of emails. Fixture sizes, not the shipped ones.
 */

beforeEach(function (): void {
	config()->set('fortify.rate_limits.login.identifier_ip', ['attempts' => 50, 'minutes' => 1]);
	config()->set('fortify.rate_limits.login.identifier', ['attempts' => 50, 'minutes' => 1]);
	config()->set('fortify.rate_limits.login.session', ['attempts' => 50, 'minutes' => 1]);
	config()->set('fortify.rate_limits.login.ip', ['attempts' => 3, 'minutes' => 1]);

	bootPublicFortify();
});

test('one address walking a list of emails is stopped', function (): void {
	collect(range(1, 3))->each(fn(int $i) => attemptLoginFrom('public', '203.0.113.7', "person{$i}@example.com")->assertStatus(422));

	attemptLoginFrom('public', '203.0.113.7', 'person4@example.com')->assertStatus(429);
});

test('another address is unaffected', function (): void {
	Customer::factory()->create(['email' => 'jane@example.com']);

	collect(range(1, 3))->each(fn(int $i) => attemptLoginFrom('public', '203.0.113.7', "person{$i}@example.com")->assertStatus(422));

	attemptLoginFrom('public', '198.51.100.1', 'jane@example.com', 'password')->assertOk();
});
