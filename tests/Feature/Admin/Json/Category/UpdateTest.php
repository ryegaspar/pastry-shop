<?php

declare(strict_types=1);

use Domain\Shared\Models\Category;
use Domain\Shared\Models\Product;

use function Pest\Laravel\putJson;

test('a guest cannot update a category', function (): void {
	$category = Category::factory()->create(['name' => 'Focaccia']);

	putJson(route('admin.categories.update', $category), [
		'name'      => 'Roman Focaccia',
		'is_active' => true,
	])->assertUnauthorized();

	expect($category->refresh()->name)->toBe('Focaccia');
});

test('an admin renames a category and keeps its slug', function (): void {
	$category = Category::factory()->create(['name' => 'Focaccia', 'is_active' => true]);

	actingAsAdmin()
		->putJson(route('admin.categories.update', $category), [
			'name'        => 'Roman Focaccia',
			'description' => null,
			'is_active'   => false,
		])
		->assertOk()
		->assertJsonPath('data.name', 'Roman Focaccia');

	$category->refresh();

	expect($category->name)->toBe('Roman Focaccia')
		->and($category->is_active)->toBeFalse()
		->and($category->slug)->toBe('focaccia');
});

test('a category can be saved with its own name unchanged', function (): void {
	$category = Category::factory()->create(['name' => 'Focaccia']);

	actingAsAdmin()
		->putJson(route('admin.categories.update', $category), [
			'name'      => 'Focaccia',
			'is_active' => true,
		])
		->assertOk();
});

test('a category cannot take another category\'s name', function (): void {
	Category::factory()->create(['name' => 'Focaccia']);
	$bomboloni = Category::factory()->create(['name' => 'Bomboloni']);

	actingAsAdmin()
		->putJson(route('admin.categories.update', $bomboloni), [
			'name'      => 'Focaccia',
			'is_active' => true,
		])
		->assertUnprocessable()
		->assertJsonValidationErrors('name');

	expect($bomboloni->refresh()->name)->toBe('Bomboloni');
});

test('an updated category still reports its products', function (): void {
	$category = Category::factory()->create(['name' => 'Focaccia']);
	Product::factory()->for($category)->create();

	actingAsAdmin()
		->putJson(route('admin.categories.update', $category), [
			'name'      => 'Roman Focaccia',
			'is_active' => true,
		])
		->assertOk()
		->assertJsonPath('data.products_count', 1)
		->assertJsonPath('data.canDelete', false);
});

test('an admin moves a category to another position', function (): void {
	$category = Category::factory()->create(['name' => 'Focaccia', 'position' => 1]);

	actingAsAdmin()
		->putJson(route('admin.categories.update', $category), [
			'name'      => 'Focaccia',
			'position'  => 4,
			'is_active' => true,
		])
		->assertOk()
		->assertJsonPath('data.position', 4);

	expect($category->refresh()->position)->toBe(4);
});

test('a category position cannot be cleared', function (): void {
	$category = Category::factory()->create(['name' => 'Focaccia', 'position' => 1]);

	actingAsAdmin()
		->putJson(route('admin.categories.update', $category), [
			'name'      => 'Focaccia',
			'position'  => null,
			'is_active' => true,
		])
		->assertUnprocessable()
		->assertJsonValidationErrors('position');

	expect($category->refresh()->position)->toBe(1);
});
