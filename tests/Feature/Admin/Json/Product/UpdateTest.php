<?php

declare(strict_types=1);

use Domain\Shared\Actions\AttachImages;
use Domain\Shared\Models\Category;
use Domain\Shared\Models\Price;
use Domain\Shared\Models\Product;
use Domain\Shared\Models\Variant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\putJson;

/**
 * The product's current details, as the edit form sends them when nothing was changed.
 *
 * @param array<string, mixed> $overrides
 *
 * @return array<string, mixed>
 */
function validProductUpdateParams(Product $product, array $overrides = []): array
{
	return [
		'category_id' => $product->category_id,
		'name'        => $product->name,
		'description' => $product->description,
		'position'    => $product->position,
		'is_active'   => $product->is_active,
		...$overrides,
	];
}

test('a guest cannot update a product', function (): void {
	$product = Product::factory()->create(['name' => 'Margherita']);

	putJson(
		route('admin.products.update', $product),
		validProductUpdateParams($product, ['name' => 'Margherita Classic']),
	)->assertUnauthorized();

	expect($product->refresh()->name)->toBe('Margherita');
});

test('an admin updates a product and keeps its slug, variants and prices', function (): void {
	$product = Product::factory()
		->for(Category::factory()->create(['name' => 'Focaccia']))
		->has(Variant::factory()->state(['name' => 'Regular'])->has(Price::factory()->active()->state(['amount' => 700])))
		->create(['name' => 'Margherita']);
	$antipasto = Category::factory()->create(['name' => 'Antipasto']);

	actingAsAdmin()
		->putJson(route('admin.products.update', $product), validProductUpdateParams($product, [
			'category_id' => $antipasto->id,
			'name'        => 'Margherita Classic',
			'is_active'   => false,
		]))
		->assertOk()
		->assertJsonPath('message', 'Product updated.')
		->assertJsonPath('data.name', 'Margherita Classic')
		->assertJsonPath('data.category', ['id' => $antipasto->id, 'name' => 'Antipasto'])
		->assertJsonPath('data.price', [700, 700]);

	$product->refresh();
	$variant = $product->variants()->sole();
	$price = $variant->prices()->sole();

	expect($product->name)->toBe('Margherita Classic')
		->and($product->slug)->toBe('margherita')
		->and($product->category_id)->toBe($antipasto->id)
		->and($product->is_active)->toBeFalse()
		->and($variant->name)->toBe('Regular')
		->and($price->amount)->toBe(700)
		->and($price->active)->toBeTrue();
});

test('a new image replaces the old one', function (array $overrides): void {
	Storage::fake('public');
	$product = Product::factory()->create();
	$oldImage = AttachImages::replace($product, UploadedFile::fake()->image('old.jpg'), 'image');

	$response = actingAsAdmin()
		->putJson(route('admin.products.update', $product), validProductUpdateParams($product, [
			'image' => UploadedFile::fake()->image('new.jpg'),
			...$overrides,
		]))
		->assertOk();

	$image = $product->refresh()->getMedia('image')->sole();

	expect($image->file_name)->toBe('new.webp')
		->and($response->json('data.image_url'))->toBe($image->getUrl())
		->and($response->json('data.preview_url'))->toBe($image->getUrl('preview'));

	Storage::disk('public')->assertExists($image->getPathRelativeToRoot());
	Storage::disk('public')->assertMissing($oldImage->getPathRelativeToRoot());
})->with([
	'a new image alone'                 => [[]],
	'a new image and a removal at once' => [['remove_image' => true]],
]);

test('a new image that is too large in pixels is refused and the old one stays', function (): void {
	Storage::fake('public');
	$product = Product::factory()->create();
	$image = AttachImages::replace($product, UploadedFile::fake()->image('old.jpg'), 'image');

	actingAsAdmin()
		->putJson(route('admin.products.update', $product), validProductUpdateParams($product, [
			'image' => UploadedFile::fake()->image('new.jpg', 6001, 10),
		]))
		->assertUnprocessable()
		->assertOnlyJsonValidationErrors([
			'image' => 'The image can be at most 6000 pixels wide and 6000 pixels tall.',
		]);

	expect($product->refresh()->getMedia('image')->sole()->is($image))->toBeTrue();
	Storage::disk('public')->assertExists($image->getPathRelativeToRoot());
});

test('a new image that cannot be opened is refused and nothing changes', function (): void {
	Storage::fake('public');
	$product = Product::factory()->create(['name' => 'Margherita']);
	$image = AttachImages::replace($product, UploadedFile::fake()->image('old.jpg'), 'image');

	actingAsAdmin()
		->putJson(route('admin.products.update', $product), validProductUpdateParams($product, [
			'name'  => 'Marinara',
			'image' => truncatedPng(),
		]))
		->assertUnprocessable()
		->assertOnlyJsonValidationErrors([
			'image' => "This image can't be read. It may be damaged or animated. Try another one.",
		]);

	expect($product->refresh()->name)->toBe('Margherita')
		->and($product->getMedia('image')->sole()->is($image))->toBeTrue();
	Storage::disk('public')->assertExists($image->getPathRelativeToRoot());
});

test('an admin removes a product\'s image', function (): void {
	Storage::fake('public');
	$product = Product::factory()->create();
	$image = AttachImages::replace($product, UploadedFile::fake()->image('old.jpg'), 'image');

	actingAsAdmin()
		->putJson(
			route('admin.products.update', $product),
			validProductUpdateParams($product, ['remove_image' => true]),
		)
		->assertOk()
		->assertJsonPath('data.image_url', null)
		->assertJsonPath('data.preview_url', null);

	expect($product->refresh()->getMedia('image'))->toBeEmpty();
	Storage::disk('public')->assertMissing($image->getPathRelativeToRoot());
});

test('a product keeps its image when the update does not mention it', function (): void {
	Storage::fake('public');
	$product = Product::factory()->create();
	$image = AttachImages::replace($product, UploadedFile::fake()->image('old.jpg'), 'image');

	actingAsAdmin()
		->putJson(route('admin.products.update', $product), validProductUpdateParams($product))
		->assertOk()
		->assertJsonPath('data.image_url', $image->getUrl());

	expect($product->refresh()->getMedia('image')->sole()->is($image))->toBeTrue();
	Storage::disk('public')->assertExists($image->getPathRelativeToRoot());
});

test('a product cannot take another product\'s name', function (): void {
	Product::factory()->create(['name' => 'Margherita']);
	$romana = Product::factory()->create(['name' => 'Romana']);

	actingAsAdmin()
		->putJson(
			route('admin.products.update', $romana),
			validProductUpdateParams($romana, ['name' => 'Margherita']),
		)
		->assertUnprocessable()
		->assertOnlyJsonValidationErrors('name');

	expect($romana->refresh()->name)->toBe('Romana');
});

test('an admin moves a product to another position', function (): void {
	$product = Product::factory()->create(['position' => 1]);

	actingAsAdmin()
		->putJson(route('admin.products.update', $product), validProductUpdateParams($product, ['position' => 7]))
		->assertOk()
		->assertJsonPath('data.position', 7);

	expect($product->refresh()->position)->toBe(7);
});

test('a product keeps its position when it moves to another category', function (): void {
	$product = Product::factory()->create(['position' => 3]);
	$antipasto = Category::factory()->create(['name' => 'Antipasto']);

	actingAsAdmin()
		->putJson(route('admin.products.update', $product), validProductUpdateParams($product, [
			'category_id' => $antipasto->id,
			'position'    => 3,
		]))
		->assertOk()
		->assertJsonPath('data.category.id', $antipasto->id)
		->assertJsonPath('data.position', 3);

	expect($product->refresh()->position)->toBe(3);
});

test('a product position cannot be cleared', function (): void {
	$product = Product::factory()->create(['position' => 1]);

	actingAsAdmin()
		->putJson(route('admin.products.update', $product), validProductUpdateParams($product, ['position' => null]))
		->assertUnprocessable()
		->assertOnlyJsonValidationErrors('position');

	expect($product->refresh()->position)->toBe(1);
});
