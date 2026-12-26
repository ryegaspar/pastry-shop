<?php

declare(strict_types=1);

use Domain\Admin\Actions\Catalog\SavePrice;
use Domain\Shared\Models\Price;
use Domain\Shared\Models\Variant;

use function Pest\Laravel\putJson;

/**
 * The price's current details, as the edit form sends them when nothing was changed.
 *
 * @param array<string, mixed> $overrides
 *
 * @return array<string, mixed>
 */
function validPriceUpdateParams(Price $price, array $overrides = []): array
{
	return [
		'amount'      => $price->amount,
		'description' => $price->description,
		'active'      => $price->active,
		...$overrides,
	];
}

beforeEach(function (): void {
	$regular = Variant::factory()
		->has(Price::factory()->state(['amount' => 700]))
		->has(Price::factory()->active()->state(['amount' => 750]))
		->create(['name' => 'Regular']);

	$this->oldPrice = $regular->prices()->where('amount', 700)->sole();
	$this->activePrice = $regular->prices()->where('amount', 750)->sole();
});

test('a guest cannot update a price', function (): void {
	putJson(
		route('admin.prices.update', $this->activePrice),
		validPriceUpdateParams($this->activePrice, ['amount' => 760]),
	)->assertUnauthorized();

	expect($this->activePrice->refresh()->amount)->toBe(750);
});

test('making an older price active switches the current one off', function (): void {
	actingAsAdmin()
		->putJson(
			route('admin.prices.update', $this->oldPrice),
			validPriceUpdateParams($this->oldPrice, ['active' => true]),
		)
		->assertOk()
		->assertJsonPath('message', 'Price updated.')
		->assertJsonPath('data.active', true);

	expect($this->oldPrice->refresh()->active)->toBeTrue()
		->and($this->activePrice->refresh()->active)->toBeFalse();
});

test('the active price can be corrected and stays active', function (): void {
	actingAsAdmin()
		->putJson(
			route('admin.prices.update', $this->activePrice),
			validPriceUpdateParams($this->activePrice, ['amount' => 760, 'description' => 'Typo fixed']),
		)
		->assertOk()
		->assertJsonPath('data.amount', 760);

	$this->activePrice->refresh();

	expect($this->activePrice->amount)->toBe(760)
		->and($this->activePrice->description)->toBe('Typo fixed')
		->and($this->activePrice->active)->toBeTrue()
		->and($this->oldPrice->refresh()->active)->toBeFalse();
});

test('the active price cannot be switched off', function (): void {
	actingAsAdmin()
		->putJson(
			route('admin.prices.update', $this->activePrice),
			validPriceUpdateParams($this->activePrice, ['active' => false]),
		)
		->assertUnprocessable()
		->assertOnlyJsonValidationErrors(['active' => 'Make another price active instead.']);

	expect($this->activePrice->refresh()->active)->toBeTrue();
});

test('a price cannot be raised over the limit', function (): void {
	actingAsAdmin()
		->putJson(
			route('admin.prices.update', $this->activePrice),
			validPriceUpdateParams($this->activePrice, ['amount' => 100_000_000]),
		)
		->assertUnprocessable()
		->assertOnlyJsonValidationErrors('amount');

	expect($this->activePrice->refresh()->amount)->toBe(750);
});

test('a price made active after the request was validated stays active', function (): void {
	// Loaded while inactive, as the request's price is, then made active by someone else's save.
	$stalePrice = Price::findOrFail($this->oldPrice->id);
	SavePrice::execute($this->oldPrice, validPriceUpdateParams($this->oldPrice, ['active' => true]));

	SavePrice::execute($stalePrice, validPriceUpdateParams($stalePrice, ['amount' => 710]));

	expect($this->oldPrice->refresh()->amount)->toBe(710)
		->and($this->oldPrice->active)->toBeTrue();
});
