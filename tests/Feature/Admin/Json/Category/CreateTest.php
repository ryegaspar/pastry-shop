<?php

declare(strict_types=1);

use Domain\Shared\Models\Category;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\postJson;

test('a guest cannot create a category', function (): void {
	postJson(route('admin.categories.store'), [
		'name'      => 'Focaccia',
		'is_active' => true,
	])->assertUnauthorized();

	assertDatabaseCount('categories', 0);
});

test('an admin creates a category', function (): void {
	actingAsAdmin()
		->postJson(route('admin.categories.store'), [
			'name'        => 'Italian Muffins',
			'description' => null,
			'is_active'   => true,
		])
		->assertCreated()
		->assertJsonPath('data.name', 'Italian Muffins');

	$category = Category::sole();

	expect($category->slug)->toBe('italian-muffins')
		->and($category->is_active)->toBeTrue();
});

test('categories named only with symbols get numbered fallback slugs', function (): void {
	collect(['!!!', '???'])->each(
		fn(string $name) => actingAsAdmin()
			->postJson(route('admin.categories.store'), ['name' => $name, 'is_active' => true])
			->assertCreated(),
	);

	expect(Category::query()->orderBy('id')->pluck('slug')->all())->toBe(['category', 'category-2']);
});

test('a category name must be unique', function (): void {
	Category::factory()->create(['name' => 'Focaccia']);

	actingAsAdmin()
		->postJson(route('admin.categories.store'), [
			'name'      => 'Focaccia',
			'is_active' => true,
		])
		->assertUnprocessable()
		->assertJsonValidationErrors('name');
});

test('a category needs a name', function (): void {
	actingAsAdmin()
		->postJson(route('admin.categories.store'), ['is_active' => true])
		->assertUnprocessable()
		->assertJsonValidationErrors('name');
});

test('a category description is at most 1000 characters', function (): void {
	actingAsAdmin()
		->postJson(route('admin.categories.store'), [
			'name'        => 'Focaccia',
			'description' => str_repeat('a', 1001),
			'is_active'   => true,
		])
		->assertUnprocessable()
		->assertJsonValidationErrors('description');
});

test('a category created without a position goes last', function (): void {
	Category::factory()->create(['position' => 1]);
	Category::factory()->create(['position' => 5]);

	actingAsAdmin()
		->postJson(route('admin.categories.store'), ['name' => 'Focaccia', 'is_active' => true])
		->assertCreated()
		->assertJsonPath('data.position', 6);

	expect(Category::firstWhere('name', 'Focaccia')->position)->toBe(6);
});

test('the first category created without a position gets position 1', function (): void {
	actingAsAdmin()
		->postJson(route('admin.categories.store'), ['name' => 'Focaccia', 'is_active' => true])
		->assertCreated()
		->assertJsonPath('data.position', 1);
});

test('a category created without a position stays within the highest position the forms accept', function (): void {
	Category::factory()->create(['position' => 9999]);

	actingAsAdmin()
		->postJson(route('admin.categories.store'), ['name' => 'Focaccia', 'is_active' => true])
		->assertCreated()
		->assertJsonPath('data.position', 9999);
});

test('a category keeps the position it is created with', function (): void {
	actingAsAdmin()
		->postJson(route('admin.categories.store'), ['name' => 'Focaccia', 'position' => 3, 'is_active' => true])
		->assertCreated()
		->assertJsonPath('data.position', 3);
});

test('a category position starts at 1', function (): void {
	actingAsAdmin()
		->postJson(route('admin.categories.store'), ['name' => 'Focaccia', 'position' => 0, 'is_active' => true])
		->assertUnprocessable()
		->assertJsonValidationErrors('position');

	assertDatabaseCount('categories', 0);
});
