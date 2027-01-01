<?php

declare(strict_types=1);

use Database\Factories\ProductFactory;
use Domain\Shared\Models\Category;
use Domain\Shared\Models\Price;
use Domain\Shared\Models\Product;
use Domain\Shared\Models\Variant;

use function Pest\Laravel\getJson;

/**
 * @param array<string, int> $variants Variant name => active price in cents.
 */
function listedProduct(string $name, array $variants): Product
{
	return collect($variants)
		->reduce(
			fn(ProductFactory $factory, int $amount, string $variantName): ProductFactory => $factory->has(
				Variant::factory()
					->state(['name' => $variantName])
					->has(Price::factory()->active()->state(['amount' => $amount])),
			),
			Product::factory(),
		)
		->create(['name' => $name]);
}

test('a guest cannot list products', function (): void {
	getJson(route('admin.products.index'))->assertUnauthorized();
});

test('products are listed by name with their category, variant count and price range', function (): void {
	$margherita = listedProduct('Margherita', ['Regular' => 700, 'Large' => 1650]);
	listedProduct('Bomboloni Plain', ['Default' => 300]);

	actingAsAdmin()
		->getJson(route('admin.products.index'))
		->assertOk()
		->assertJsonPath('data.*.name', ['Bomboloni Plain', 'Margherita'])
		->assertJsonPath('data.*.price', [[300, 300], [700, 1650]])
		->assertJsonPath('data.*.variants_count', [1, 2])
		->assertJsonPath('data.1.category.name', $margherita->category->name)
		->assertJsonPath('meta.total', 2);
});

test('an inactive variant is counted but left out of the price range', function (): void {
	$product = listedProduct('Margherita', ['Regular' => 700, 'Large' => 1650]);
	$product->variants()->where('name', 'Large')->update(['is_active' => false]);

	actingAsAdmin()
		->getJson(route('admin.products.index'))
		->assertOk()
		->assertJsonPath('data.0.price', [700, 700])
		->assertJsonPath('data.0.variants_count', 2);
});

test('a product with no active variant has no price', function (): void {
	$product = listedProduct('Margherita', ['Regular' => 700]);
	$product->variants()->update(['is_active' => false]);

	actingAsAdmin()
		->getJson(route('admin.products.index'))
		->assertOk()
		->assertJsonPath('data.0.price', null)
		->assertJsonPath('data.0.variants_count', 1);
});

test('the price range uses the active price, not the newest one', function (): void {
	$product = listedProduct('Margherita', ['Regular' => 700]);
	Price::factory()->for($product->variants()->sole())->create(['amount' => 900]);

	actingAsAdmin()
		->getJson(route('admin.products.index'))
		->assertOk()
		->assertJsonPath('data.0.price', [700, 700]);
});

test('products created in the same second are listed newest first', function (): void {
	$this->freezeSecond();
	Product::factory()->create(['name' => 'Nutella']);
	Product::factory()->create(['name' => 'Margherita']);
	Product::factory()->create(['name' => 'Rosemary']);

	actingAsAdmin()
		->getJson(route('admin.products.index', ['sort' => '-created_at']))
		->assertOk()
		->assertJsonPath('data.*.name', ['Rosemary', 'Margherita', 'Nutella']);
});

test('products can be listed in menu order, category by category', function (): void {
	$antipasto = Category::factory()->create(['name' => 'Antipasto', 'position' => 2]);
	$focaccia = Category::factory()->create(['name' => 'Focaccia', 'position' => 1]);
	Product::factory()->for($antipasto)->create(['name' => 'Board', 'position' => 1]);
	Product::factory()->for($focaccia)->create(['name' => 'Sage', 'position' => 2]);
	Product::factory()->for($focaccia)->create(['name' => 'Romana', 'position' => 1]);

	actingAsAdmin()
		->getJson(route('admin.products.index', ['sort' => 'position']))
		->assertOk()
		->assertJsonPath('data.*.name', ['Romana', 'Sage', 'Board']);
});

test('products can be filtered by category', function (): void {
	$focaccia = Category::factory()->create(['name' => 'Focaccia']);
	Product::factory()->for($focaccia)->create(['name' => 'Margherita']);
	Product::factory()->for($focaccia)->create(['name' => 'Rosemary']);
	Product::factory()->create(['name' => 'Nutella']);

	actingAsAdmin()
		->getJson(route('admin.products.index', ['filter' => ['category' => $focaccia->id]]))
		->assertOk()
		->assertJsonPath('data.*.name', ['Margherita', 'Rosemary']);
});

test('products can be filtered to the unavailable ones', function (): void {
	Product::factory()->create(['name' => 'Margherita']);
	Product::factory()->create(['name' => 'Rosemary', 'is_active' => false]);

	actingAsAdmin()
		->getJson(route('admin.products.index', ['filter' => ['is_active' => 0]]))
		->assertOk()
		->assertJsonPath('data.*.name', ['Rosemary']);
});

test('products can be searched by name', function (): void {
	Product::factory()->create(['name' => 'Margherita']);
	Product::factory()->create(['name' => 'Rosemary']);

	actingAsAdmin()
		->getJson(route('admin.products.index', ['filter' => ['search' => 'marg']]))
		->assertOk()
		->assertJsonPath('data.*.name', ['Margherita']);
});

test('a product search with a comma matches the whole text', function (): void {
	Product::factory()->create(['name' => 'Sausage, Red Pepper Focaccia']);
	Product::factory()->create(['name' => 'Artichoke & Red Pepper Focaccia']);

	actingAsAdmin()
		->getJson(route('admin.products.index', ['filter' => ['search' => 'Sausage, Red Pepper']]))
		->assertOk()
		->assertJsonPath('data.*.name', ['Sausage, Red Pepper Focaccia']);
});

test('the number of products per page stays between 1 and 500', function (string $requested, int $used): void {
	Product::factory()->create();

	actingAsAdmin()
		->getJson(route('admin.products.index', ['per_page' => $requested]))
		->assertOk()
		->assertJsonPath('meta.per_page', $used);
})->with([
	'below the minimum' => ['-1', 1],
	'above the maximum' => ['9999', 500],
	'not a number'      => ['abc', 50],
]);
