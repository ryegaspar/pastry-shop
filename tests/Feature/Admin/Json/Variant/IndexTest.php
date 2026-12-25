<?php

declare(strict_types=1);

use Domain\Shared\Models\Price;
use Domain\Shared\Models\Product;
use Domain\Shared\Models\Variant;

use function Pest\Laravel\getJson;

/**
 * Skips the "Default" variant the factory would add, so a test lists only the variants it makes.
 */
function productWithoutVariants(): Product
{
	return Product::factory()->withoutAfterCreating()->create();
}

function listedVariant(Product $product, string $name, int $amount): Variant
{
	return Variant::factory()
		->for($product)
		->has(Price::factory()->active()->state(['amount' => $amount]))
		->create(['name' => $name]);
}

test('a guest cannot list a product\'s variants', function (): void {
	getJson(route('admin.products.variants.index', Product::factory()->create()))->assertUnauthorized();
});

test('a product\'s variants are listed cheapest first', function (): void {
	$product = productWithoutVariants();
	listedVariant($product, 'Full sheet', 3300);
	listedVariant($product, 'Regular', 700);
	listedVariant($product, 'Large', 1650);

	actingAsAdmin()
		->getJson(route('admin.products.variants.index', $product))
		->assertOk()
		->assertJsonPath('data.*.name', ['Regular', 'Large', 'Full sheet'])
		->assertJsonPath('data.*.active_price', [700, 1650, 3300]);
});

test('a variant with no active price is listed last', function (): void {
	$product = productWithoutVariants();
	Variant::factory()
		->for($product)
		->has(Price::factory()->state(['amount' => 100]))
		->create(['name' => 'Discontinued']);
	listedVariant($product, 'Regular', 700);

	actingAsAdmin()
		->getJson(route('admin.products.variants.index', $product))
		->assertOk()
		->assertJsonPath('data.*.name', ['Regular', 'Discontinued'])
		->assertJsonPath('data.*.active_price', [700, null]);
});

test('a variant is listed with its price history, newest first', function (): void {
	$product = productWithoutVariants();
	$variant = Variant::factory()
		->for($product)
		->has(Price::factory()->state(['amount' => 600, 'description' => 'Opening price']))
		->create();
	$this->travel(1)->days();
	Price::factory()->for($variant)->active()->create(['amount' => 700]);

	actingAsAdmin()
		->getJson(route('admin.products.variants.index', $product))
		->assertOk()
		->assertJsonPath('data.0.active_price', 700)
		->assertJsonPath('data.0.prices.*.amount', [700, 600])
		->assertJsonPath('data.0.prices.*.active', [true, false])
		->assertJsonPath('data.0.prices.*.description', [null, 'Opening price']);
});

test('prices added in the same second are listed newest first', function (): void {
	$this->freezeSecond();
	$product = productWithoutVariants();
	$variant = listedVariant($product, 'Regular', 700);
	Price::factory()->for($variant)->create(['amount' => 800]);

	actingAsAdmin()
		->getJson(route('admin.products.variants.index', $product))
		->assertOk()
		->assertJsonPath('data.0.prices.*.amount', [800, 700]);
});

test('another product\'s variants are not listed', function (): void {
	$product = productWithoutVariants();
	listedVariant($product, 'Regular', 700);
	listedVariant(productWithoutVariants(), 'Large', 1650);

	actingAsAdmin()
		->getJson(route('admin.products.variants.index', $product))
		->assertOk()
		->assertJsonPath('data.*.name', ['Regular']);
});

test('a variant can be deleted only while its product has another', function (): void {
	$product = productWithoutVariants();
	listedVariant($product, 'Regular', 700);

	actingAsAdmin()
		->getJson(route('admin.products.variants.index', $product))
		->assertOk()
		->assertJsonPath('data.*.canDelete', [false]);

	listedVariant($product, 'Large', 1650);

	actingAsAdmin()
		->getJson(route('admin.products.variants.index', $product))
		->assertOk()
		->assertJsonPath('data.*.canDelete', [true, true]);
});

test('a price can be deleted only while its variant has another', function (): void {
	$product = productWithoutVariants();
	listedVariant($product, 'Regular', 700);
	$large = listedVariant($product, 'Large', 1650);
	Price::factory()->for($large)->create();

	actingAsAdmin()
		->getJson(route('admin.products.variants.index', $product))
		->assertOk()
		->assertJsonPath('data.0.prices.*.canDelete', [false])
		->assertJsonPath('data.1.prices.*.canDelete', [true, true]);
});
