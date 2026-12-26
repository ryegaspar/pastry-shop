<?php

declare(strict_types=1);

use Domain\Admin\Actions\Catalog\DeleteVariant;
use Domain\Shared\Exceptions\ActionCannotExecuteException;
use Domain\Shared\Models\Price;
use Domain\Shared\Models\Product;
use Domain\Shared\Models\Variant;

use function Pest\Laravel\assertModelExists;
use function Pest\Laravel\assertModelMissing;
use function Pest\Laravel\deleteJson;

test('a guest cannot delete a variant', function (): void {
	$product = Product::factory()->has(Variant::factory()->count(2))->create();
	$variant = $product->variants()->first();

	deleteJson(route('admin.variants.destroy', $variant))->assertUnauthorized();

	assertModelExists($variant);
});

test('an admin deletes a variant with its price history', function (): void {
	$product = Product::factory()->has(Variant::factory()->state(['name' => 'Regular']))->create();
	$regular = $product->variants()->sole();
	$large = Variant::factory()
		->for($product)
		->has(Price::factory()->active())
		->has(Price::factory())
		->create(['name' => 'Large']);
	$largePrices = $large->prices()->get();

	actingAsAdmin()
		->deleteJson(route('admin.variants.destroy', $large))
		->assertNoContent();

	assertModelMissing($large);
	expect($largePrices)->toHaveCount(2);
	$largePrices->each(fn(Price $price) => assertModelMissing($price));
	assertModelExists($regular);
	assertModelExists($regular->prices()->sole());
});

test('a product\'s only variant cannot be deleted', function (): void {
	$product = Product::factory()->has(Variant::factory()->state(['name' => 'Regular']))->create();
	$regular = $product->variants()->sole();

	actingAsAdmin()
		->deleteJson(route('admin.variants.destroy', $regular))
		->assertConflict()
		->assertJsonPath('message', 'A product needs at least one variant.');

	assertModelExists($regular);
});

test('a variant that became the only one after it was checked is kept', function (): void {
	// Counted while the product had two variants, then the other is deleted by someone else.
	$product = Product::factory()->has(Variant::factory()->count(2))->create();
	$staleVariant = Variant::with(['product' => fn($query) => $query->withCount('variants')])
		->findOrFail($product->variants()->first()->id);
	$product->variants()->whereKeyNot($staleVariant->id)->delete();

	expect(fn() => DeleteVariant::execute($staleVariant))->toThrow(ActionCannotExecuteException::class);

	assertModelExists($staleVariant);
});
