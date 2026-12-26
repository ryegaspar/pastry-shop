<?php

declare(strict_types=1);

use Domain\Shared\Models\Product;
use Domain\Shared\Models\Variant;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\postJson;

/**
 * @param array<string, mixed> $overrides
 *
 * @return array<string, mixed>
 */
function validVariantParams(array $overrides = []): array
{
	return [
		'name'              => 'Large',
		'description'       => 'Serves 8–12',
		'is_active'         => true,
		'amount'            => 1650,
		'price_description' => null,
		...$overrides,
	];
}

test('a guest cannot add a variant', function (): void {
	$product = Product::factory()->create();

	postJson(route('admin.products.variants.store', $product), validVariantParams())->assertUnauthorized();

	assertDatabaseCount('variants', 1);
});

test('an admin adds a variant with its first price', function (): void {
	$product = Product::factory()
		->has(Variant::factory()->state(['name' => 'Regular']))
		->create(['name' => 'Margherita']);

	actingAsAdmin()
		->postJson(
			route('admin.products.variants.store', $product),
			validVariantParams(['price_description' => 'Opening price']),
		)
		->assertCreated()
		->assertJsonPath('message', 'Variant added.')
		->assertJsonPath('data.name', 'Large')
		->assertJsonPath('data.active_price', 1650);

	$variant = $product->variants()->where('name', 'Large')->sole();
	$price = $variant->prices()->sole();

	expect($product->variants()->count())->toBe(2)
		->and($variant->description)->toBe('Serves 8–12')
		->and($variant->is_active)->toBeTrue()
		->and($price->amount)->toBe(1650)
		->and($price->description)->toBe('Opening price')
		->and($price->active)->toBeTrue();
});

test('a variant name must be unique within its product', function (): void {
	$product = Product::factory()->has(Variant::factory()->state(['name' => 'Regular']))->create();

	actingAsAdmin()
		->postJson(route('admin.products.variants.store', $product), validVariantParams(['name' => 'Regular']))
		->assertUnprocessable()
		->assertOnlyJsonValidationErrors('name');

	assertDatabaseCount('variants', 1);
	assertDatabaseCount('prices', 1);
});

test('two products can have a variant of the same name', function (): void {
	Product::factory()->has(Variant::factory()->state(['name' => 'Regular']))->create();
	$otherProduct = Product::factory()->create();

	actingAsAdmin()
		->postJson(route('admin.products.variants.store', $otherProduct), validVariantParams(['name' => 'Regular']))
		->assertCreated();

	expect($otherProduct->variants()->where('name', 'Regular')->exists())->toBeTrue();
});

test('a variant needs a price', function (): void {
	$product = Product::factory()->create();

	actingAsAdmin()
		->postJson(route('admin.products.variants.store', $product), validVariantParams(['amount' => null]))
		->assertUnprocessable()
		->assertOnlyJsonValidationErrors('amount');

	assertDatabaseCount('variants', 1);
});

test('a variant\'s price cannot be over the limit', function (): void {
	$product = Product::factory()->create();

	actingAsAdmin()
		->postJson(route('admin.products.variants.store', $product), validVariantParams(['amount' => 100_000_000]))
		->assertUnprocessable()
		->assertOnlyJsonValidationErrors('amount');

	assertDatabaseCount('variants', 1);
});
