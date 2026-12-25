<?php

declare(strict_types=1);

use Domain\Admin\Actions\Catalog\DeletePrice;
use Domain\Admin\Actions\Catalog\SavePrice;
use Domain\Shared\Exceptions\ActionCannotExecuteException;
use Domain\Shared\Models\Price;
use Domain\Shared\Models\Variant;

use function Pest\Laravel\assertModelExists;
use function Pest\Laravel\assertModelMissing;
use function Pest\Laravel\deleteJson;

beforeEach(function (): void {
	$this->regular = Variant::factory()
		->has(Price::factory()->state(['amount' => 600, 'created_at' => now()->subDays(2)]))
		->has(Price::factory()->state(['amount' => 650, 'created_at' => now()->subDay()]))
		->has(Price::factory()->active()->state(['amount' => 700]))
		->create(['name' => 'Regular']);

	$this->oldestPrice = $this->regular->prices()->where('amount', 600)->sole();
	$this->activePrice = $this->regular->prices()->where('amount', 700)->sole();
});

test('a guest cannot delete a price', function (): void {
	deleteJson(route('admin.prices.destroy', $this->oldestPrice))->assertUnauthorized();

	assertModelExists($this->oldestPrice);
});

test('deleting the active price makes the newest remaining one active', function (): void {
	actingAsAdmin()
		->deleteJson(route('admin.prices.destroy', $this->activePrice))
		->assertNoContent();

	expect($this->regular->prices()->pluck('active', 'amount')->all())->toEqual([600 => false, 650 => true]);
});

test('deleting an inactive price leaves the current one active', function (): void {
	actingAsAdmin()
		->deleteJson(route('admin.prices.destroy', $this->oldestPrice))
		->assertNoContent();

	expect($this->regular->prices()->pluck('active', 'amount')->all())->toEqual([650 => false, 700 => true]);
});

test('a variant\'s only price cannot be deleted', function (): void {
	$price = Variant::factory()->create()->prices()->sole();

	actingAsAdmin()
		->deleteJson(route('admin.prices.destroy', $price))
		->assertConflict()
		->assertJsonPath('message', 'A variant needs at least one price.');

	assertModelExists($price);
});

test('a price made active after it was loaded still hands over when deleted', function (): void {
	// Loaded while inactive, as the request's price is, then made active by someone else's save.
	$stalePrice = Price::findOrFail($this->oldestPrice->id);
	SavePrice::execute($this->oldestPrice, ['amount' => 600, 'active' => true]);

	DeletePrice::execute($stalePrice);

	assertModelMissing($stalePrice);
	expect($this->regular->activePrice()->sole()->amount)->toBe(700);
});

test('a price that became the only one after it was checked is kept', function (): void {
	// Counted while the variant had three prices, then the others are deleted by someone else.
	$stalePrice = Price::with(['variant' => fn($query) => $query->withCount('prices')])
		->findOrFail($this->activePrice->id);
	$this->regular->prices()->whereKeyNot($stalePrice->id)->delete();

	expect(fn() => DeletePrice::execute($stalePrice))->toThrow(ActionCannotExecuteException::class);

	assertModelExists($stalePrice);
});
