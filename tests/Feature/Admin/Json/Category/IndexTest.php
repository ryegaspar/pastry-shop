<?php

declare(strict_types=1);

use Domain\Shared\Models\Category;

use function Pest\Laravel\getJson;

beforeEach(function (): void {
	Category::factory()->create(['name' => 'Muffins']);
	Category::factory()->create(['name' => 'Antipasto']);
	Category::factory()->create(['name' => 'Focaccia']);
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

test('a guest cannot list categories', function (): void {
	getJson(route('admin.categories.index'))->assertUnauthorized();
});
