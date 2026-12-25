<?php

declare(strict_types=1);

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
