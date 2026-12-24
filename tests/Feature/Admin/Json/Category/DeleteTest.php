<?php

declare(strict_types=1);

use Domain\Shared\Models\Category;
use Domain\Shared\Models\Product;

use function Pest\Laravel\assertModelExists;
use function Pest\Laravel\assertModelMissing;
use function Pest\Laravel\deleteJson;

test('a guest cannot delete a category', function (): void {
	$category = Category::factory()->create();

	deleteJson(route('admin.categories.destroy', $category))->assertUnauthorized();

	assertModelExists($category);
});

test('an admin deletes a category with no products', function (): void {
	$category = Category::factory()->create();

	actingAsAdmin()
		->deleteJson(route('admin.categories.destroy', $category))
		->assertNoContent();

	assertModelMissing($category);
});

test('a category with products cannot be deleted', function (): void {
	$category = Category::factory()->create();
	$product = Product::factory()->for($category)->create();

	actingAsAdmin()
		->deleteJson(route('admin.categories.destroy', $category))
		->assertConflict()
		->assertJsonPath('message', 'This category has products. Move or delete them first.');

	assertModelExists($category);
	assertModelExists($product);
});
