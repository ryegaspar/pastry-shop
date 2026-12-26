<?php

declare(strict_types=1);

use Domain\Shared\Models\Price;
use Domain\Shared\Models\Product;
use Domain\Shared\Models\Variant;

use function Pest\Laravel\postJson;

/**
 * @param array<string, mixed> $overrides
 *
 * @return array<string, mixed>
 */
function validPriceParams(array $overrides = []): array
{
	return [
		'amount'      => 750,
		'description' => null,
		'active'      => true,
		...$overrides,
	];
}

beforeEach(function (): void {
	$this->regular = Variant::factory()
		->for(Product::factory())
		->has(Price::factory()->active()->state(['amount' => 700]))
		->create(['name' => 'Regular']);
});

test('a guest cannot add a price', function (): void {
	postJson(route('admin.variants.prices.store', $this->regular), validPriceParams())->assertUnauthorized();

	expect($this->regular->prices()->count())->toBe(1);
});

test('a new active price replaces the current one, which stays as history', function (): void {
	actingAsAdmin()
		->postJson(
			route('admin.variants.prices.store', $this->regular),
			validPriceParams(['description' => '2027 increase']),
		)
		->assertCreated()
		->assertJsonPath('message', 'Price added.')
		->assertJsonPath('data.amount', 750)
		->assertJsonPath('data.description', '2027 increase')
		->assertJsonPath('data.active', true);

	expect($this->regular->prices()->pluck('active', 'amount')->all())->toBe([700 => false, 750 => true])
		->and($this->regular->activePrice()->sole()->description)->toBe('2027 increase');
});

test('a new inactive price leaves the current one active', function (): void {
	actingAsAdmin()
		->postJson(
			route('admin.variants.prices.store', $this->regular),
			validPriceParams(['amount' => 800, 'active' => false]),
		)
		->assertCreated()
		->assertJsonPath('data.active', false);

	expect($this->regular->prices()->pluck('active', 'amount')->all())->toBe([700 => true, 800 => false]);
});

test('a new active price leaves the product\'s other variants alone', function (): void {
	$large = Variant::factory()
		->for($this->regular->product)
		->has(Price::factory()->active()->state(['amount' => 1650]))
		->create(['name' => 'Large']);

	actingAsAdmin()
		->postJson(route('admin.variants.prices.store', $this->regular), validPriceParams())
		->assertCreated();

	expect($large->activePrice()->sole()->amount)->toBe(1650);
});

test('a price must be at least one cent', function (): void {
	actingAsAdmin()
		->postJson(route('admin.variants.prices.store', $this->regular), validPriceParams(['amount' => 0]))
		->assertUnprocessable()
		->assertOnlyJsonValidationErrors('amount');

	expect($this->regular->prices()->count())->toBe(1);
});

test('a price can be as high as the limit', function (): void {
	actingAsAdmin()
		->postJson(route('admin.variants.prices.store', $this->regular), validPriceParams(['amount' => 99_999_999]))
		->assertCreated()
		->assertJsonPath('data.amount', 99_999_999);
});

test('a price over the limit is refused with the limit in dollars', function (): void {
	actingAsAdmin()
		->postJson(route('admin.variants.prices.store', $this->regular), validPriceParams(['amount' => 100_000_000]))
		->assertUnprocessable()
		->assertOnlyJsonValidationErrors(['amount' => 'The price can be at most $999,999.99.']);

	expect($this->regular->prices()->count())->toBe(1);
});
