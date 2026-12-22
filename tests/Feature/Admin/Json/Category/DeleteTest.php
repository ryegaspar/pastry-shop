<?php

declare(strict_types=1);

use Domain\Shared\Models\Category;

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
