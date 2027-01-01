<?php

declare(strict_types=1);

use Database\Factories\ProductFactory;
use Domain\Public\Support\MenuSections;
use Domain\Shared\Actions\AttachImages;
use Domain\Shared\Models\Category;
use Domain\Shared\Models\Price;
use Domain\Shared\Models\Product;
use Domain\Shared\Models\Variant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Creates a Focaccia category with one product per entry, and returns its menu section.
 *
 * @param list<array<string, int>> $flavours Each flavour's variants: name => active price in cents.
 *
 * @return array<string, mixed>
 */
function focacciaSection(array $flavours): array
{
	$category = Category::factory()->create(['name' => 'Focaccia']);

	collect($flavours)->each(fn(array $variants) => collect($variants)
		->reduce(
			fn(ProductFactory $factory, int $amount, string $name): ProductFactory => $factory->has(
				Variant::factory()
					->state(['name' => $name, 'description' => "{$name} at {$amount}"])
					->has(Price::factory()->active()->state(['amount' => $amount])),
			),
			Product::factory()->for($category),
		)
		->create());

	return MenuSections::get()[0];
}

test('Dolci groups its categories and sits where the first of them does', function (): void {
	// Created out of menu order, so the order can only come from the positions.
	collect(['Italian Muffins' => 3, 'Focaccia' => 2, 'Bomboloni' => 1])
		->each(fn(int $position, string $name) => Product::factory()
			->for(Category::factory()->state(['name' => $name, 'position' => $position]))
			->create());

	$sections = MenuSections::get();

	expect(array_column($sections, 'name'))->toBe(['Dolci', 'Focaccia'])
		->and(array_column($sections, 'layout'))->toBe(['dolci', 'sizes'])
		->and(array_column($sections[0]['categories'], 'name'))->toBe(['Bomboloni', 'Italian Muffins']);
});

test('a category the menu does not know gets a list section of its own', function (): void {
	Product::factory()->for(Category::factory()->state(['name' => 'Cakes']))->create();

	$sections = MenuSections::get();

	expect($sections)->toHaveCount(1)
		->and($sections[0])->toMatchArray(['key' => 'cakes', 'name' => 'Cakes', 'layout' => 'list']);
});

test('a renamed category keeps its layout', function (): void {
	$category = Category::factory()->create(['name' => 'Focaccia']);
	Product::factory()->for($category)->create();
	$category->update(['name' => 'Our Focaccia']);

	$sections = MenuSections::get();

	expect($sections)->toHaveCount(1)
		->and($sections[0])->toMatchArray(['name' => 'Our Focaccia', 'layout' => 'sizes']);
});

test('an inactive category and an empty one are hidden', function (): void {
	Product::factory()->for(Category::factory()->state(['is_active' => false]))->create();
	Category::factory()->create();

	expect(MenuSections::get())->toBe([]);
});

test('products that cannot be bought are hidden', function (): void {
	$category = Category::factory()->create();
	Product::factory()->for($category)->create(['name' => 'Sellable']);
	Product::factory()->for($category)->create(['name' => 'Inactive', 'is_active' => false]);
	Product::factory()->for($category)
		->has(Variant::factory()->state(['is_active' => false]))
		->create(['name' => 'Inactive variant']);
	Product::factory()->for($category)
		->has(Variant::factory()->has(Price::factory()))
		->create(['name' => 'Inactive price']);

	expect(MenuSections::get())->toHaveCount(1)
		->and(array_column(MenuSections::get()[0]['categories'][0]['products'], 'name'))->toBe(['Sellable']);
});

test('a product lists its active variants from cheapest to dearest', function (): void {
	$product = Product::factory()
		->has(Variant::factory()
			->state(['name' => 'Large', 'description' => 'Serves 8–12'])
			->has(Price::factory()->active()->state(['amount' => 1650])))
		->has(Variant::factory()
			->state(['name' => 'Regular'])
			->has(Price::factory()->active()->state(['amount' => 700])))
		->has(Variant::factory()
			->state(['name' => 'Trial', 'is_active' => false])
			->has(Price::factory()->active()->state(['amount' => 100])))
		->create();

	expect(MenuSections::get()[0]['categories'][0]['products'][0])
		->id->toBe($product->id)
		->variants->toBe([
			['name' => 'Regular', 'description' => null, 'price' => 700],
			['name' => 'Large', 'description' => 'Serves 8–12', 'price' => 1650],
		]);
});

test('products are listed by position', function (): void {
	$category = Category::factory()->create();
	Product::factory()->for($category)->create(['name' => 'Second', 'position' => 2]);
	Product::factory()->for($category)->create(['name' => 'First', 'position' => 1]);

	expect(array_column(MenuSections::get()[0]['categories'][0]['products'], 'name'))->toBe(['First', 'Second']);
});

test('a short name drops the category name from the end', function (string $category, string $name, string $shortName): void {
	Product::factory()
		->for(Category::factory()->state(['name' => $category]))
		->create(['name' => $name]);

	expect(MenuSections::get()[0]['categories'][0]['products'][0])
		->name->toBe($name)
		->short_name->toBe($shortName);
})->with([
	'the category name'     => ['Focaccia', 'Margherita Focaccia', 'Margherita'],
	'its singular'          => ['Italian Muffins', 'Nutella Italian Muffin', 'Nutella'],
	'not at the end'        => ['Focaccia', 'Focaccia alla Barese', 'Focaccia alla Barese'],
	'nothing would be left' => ['Focaccia', 'Focaccia', 'Focaccia'],
]);

test('a large photo is sent in a smaller size', function (): void {
	Storage::fake('public');
	$image = AttachImages::replace(
		Product::factory()->create(),
		UploadedFile::fake()->image('margherita.jpg', 2000, 1000),
		'image',
	);

	expect(MenuSections::get()[0]['categories'][0]['products'][0]['image_url'])->toBe($image->getUrl('menu'))
		->and(array_slice(getimagesize($image->getPath('menu')), 0, 2))->toBe([1600, 800]);
});

test('a photo stored without its menu size is sent as the original', function (): void {
	Storage::fake('public');
	$image = AttachImages::replace(
		Product::factory()->create(),
		UploadedFile::fake()->image('margherita.jpg'),
		'image',
	);
	$image->update(['generated_conversions' => ['preview' => true]]);

	expect(MenuSections::get()[0]['categories'][0]['products'][0]['image_url'])->toBe($image->getUrl());
});

test('a size shows the price most flavours have, cheapest size first', function (): void {
	$section = focacciaSection([
		['Large' => 1650, 'Regular' => 800],
		['Large' => 1650, 'Regular' => 700],
		['Large' => 1650, 'Regular' => 700],
	]);

	expect($section['sizes'])->toBe([
		['name' => 'Regular', 'description' => 'Regular at 700', 'price' => 700],
		['name' => 'Large', 'description' => 'Large at 1650', 'price' => 1650],
	]);
});

test('a size with tied prices shows the lowest', function (): void {
	$section = focacciaSection([['Regular' => 800], ['Regular' => 700]]);

	expect(array_column($section['sizes'], 'price', 'name'))->toBe(['Regular' => 700]);
});

test('a variant fewer than half the flavours have is not a size', function (): void {
	$section = focacciaSection([
		['Regular' => 700, 'Box of 6' => 3900],
		['Regular' => 700],
		['Regular' => 700],
	]);

	expect(array_column($section['sizes'], 'name'))->toBe(['Regular'])
		->and(array_column($section['categories'][0]['products'][0]['variants'], 'name'))->toBe(['Regular', 'Box of 6']);
});

test('"Default" is never a size', function (): void {
	expect(focacciaSection([['Default' => 900]])['sizes'])->toBe([]);
});
