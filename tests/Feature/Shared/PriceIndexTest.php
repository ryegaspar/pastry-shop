<?php

declare(strict_types=1);

use Domain\Shared\Models\Price;
use Domain\Shared\Models\Variant;
use Illuminate\Database\UniqueConstraintViolationException;

/*
 * The database is the last guard on "one active price per variant". Without it a second active price
 * would silently give a variant two prices, and no endpoint test would notice.
 */

test('a variant cannot have two active prices', function (): void {
	$variant = Variant::factory()->create();

	expect(fn() => Price::factory()->for($variant)->active()->create())
		->toThrow(UniqueConstraintViolationException::class);
});

test('a variant can have any number of inactive prices beside its active one', function (): void {
	$variant = Variant::factory()->create();

	Price::factory()->count(2)->for($variant)->create();

	expect($variant->prices()->count())->toBe(3)
		->and($variant->activePrice()->count())->toBe(1);
});
