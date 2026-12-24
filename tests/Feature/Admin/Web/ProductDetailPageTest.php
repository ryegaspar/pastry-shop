<?php

declare(strict_types=1);

use Domain\Shared\Models\Category;
use Domain\Shared\Models\Product;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;

test('a guest is sent to the admin sign-in page', function (): void {
	get(route('admin.products.show', Product::factory()->create()))
		->assertRedirect(route('admin.login'));
});

test('a signed-in admin opens a product\'s detail page', function (): void {
	$product = Product::factory()
		->for(Category::factory()->create(['name' => 'Focaccia']))
		->create(['name' => 'Margherita']);

	actingAsAdmin()
		->get(route('admin.products.show', $product))
		->assertOk()
		->assertInertia(fn(AssertableInertia $page) => $page
			->component('Admin/Catalog/ProductDetail')
			->where('product.id', $product->id)
			->where('product.name', 'Margherita')
			->where('product.category.name', 'Focaccia'));
});

test('a product that does not exist answers 404', function (): void {
	actingAsAdmin()
		->get(route('admin.products.show', 999))
		->assertNotFound();
});
