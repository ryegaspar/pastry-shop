<?php

declare(strict_types=1);

use Domain\Shared\Models\Category;
use Domain\Shared\Models\Product;

use function Pest\Laravel\getJson;

beforeEach(function (): void {
	Category::factory()->create(['name' => 'Muffins']);
	Category::factory()->create(['name' => 'Antipasto']);
	Category::factory()->create(['name' => 'Focaccia']);
});

test('a guest cannot list categories', function (): void {
	getJson(route('admin.categories.index'))->assertUnauthorized();
});

test('categories are listed by name', function (): void {
	actingAsAdmin()
		->getJson(route('admin.categories.index'))
		->assertOk()
		->assertJsonPath('data.*.name', ['Antipasto', 'Focaccia', 'Muffins'])
		->assertJsonPath('meta.total', 3);
});

test('categories can be listed by name descending', function (): void {
	actingAsAdmin()
		->getJson(route('admin.categories.index', ['sort' => '-name']))
		->assertOk()
		->assertJsonPath('data.*.name', ['Muffins', 'Focaccia', 'Antipasto']);
});

test('categories can be searched by name', function (): void {
	actingAsAdmin()
		->getJson(route('admin.categories.index', ['filter' => ['search' => 'foc']]))
		->assertOk()
		->assertJsonPath('data.*.name', ['Focaccia']);
});

test('a category search with a comma matches the whole text', function (): void {
	Category::factory()->create(['name' => 'Muffins, Scones']);

	actingAsAdmin()
		->getJson(route('admin.categories.index', ['filter' => ['search' => 'Muffins, Scones']]))
		->assertOk()
		->assertJsonPath('data.*.name', ['Muffins, Scones']);
});

test('each category counts its products and can be deleted only without any', function (): void {
	Product::factory()->count(2)->for(Category::firstWhere('name', 'Focaccia'))->create();

	actingAsAdmin()
		->getJson(route('admin.categories.index'))
		->assertOk()
		->assertJsonPath('data.*.name', ['Antipasto', 'Focaccia', 'Muffins'])
		->assertJsonPath('data.*.products_count', [0, 2, 0])
		->assertJsonPath('data.*.canDelete', [true, false, true]);
});
