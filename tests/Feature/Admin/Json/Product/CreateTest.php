<?php

declare(strict_types=1);

use Domain\Shared\Models\Category;
use Domain\Shared\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\postJson;

/**
 * @param array<string, mixed> $overrides
 *
 * @return array<string, mixed>
 */
function validProductParams(array $overrides = []): array
{
	return [
		'category_id' => $overrides['category_id'] ?? Category::factory()->create()->id,
		'name'        => 'Margherita Focaccia',
		'description' => null,
		'is_active'   => true,
		'amount'      => 700,
		...$overrides,
	];
}

/**
 * A webp that shows the same picture in two frames.
 */
function animatedWebp(): UploadedFile
{
	$chunk = fn(string $name, string $data): string => $name . pack('V', strlen($data)) . $data;
	$uint24 = fn(int $number): string => substr(pack('V', $number), 0, 3);

	$picture = substr(UploadedFile::fake()->image('frame.webp', 10, 10)->getContent(), 12);
	$size = $uint24(9) . $uint24(9);
	$frame = $chunk('ANMF', $uint24(0) . $uint24(0) . $size . $uint24(100) . "\0" . $picture);

	return UploadedFile::fake()->createWithContent('margherita.webp', $chunk('RIFF', 'WEBP'
		. $chunk('VP8X', "\x02\0\0\0" . $size)
		. $chunk('ANIM', "\0\0\0\0\0\0")
		. $frame
		. $frame));
}

test('a guest cannot create a product', function (): void {
	postJson(route('admin.products.store'), validProductParams())->assertUnauthorized();

	assertDatabaseCount('products', 0);
});

test('an admin creates a product with its default variant, price and image', function (): void {
	Storage::fake('public');
	$category = Category::factory()->create(['name' => 'Focaccia']);

	$response = actingAsAdmin()
		->postJson(route('admin.products.store'), validProductParams([
			'category_id' => $category->id,
			'image'       => UploadedFile::fake()->image('margherita.jpg', 600, 600),
		]))
		->assertCreated()
		->assertJsonPath('message', 'Product created.')
		->assertJsonPath('data.name', 'Margherita Focaccia')
		->assertJsonPath('data.category', ['id' => $category->id, 'name' => 'Focaccia']);

	$product = Product::sole();
	$variant = $product->variants()->sole();
	$price = $variant->prices()->sole();
	$image = $product->getMedia('image')->sole();

	expect($product->slug)->toBe('margherita-focaccia')
		->and($product->is_active)->toBeTrue()
		->and($variant->name)->toBe('Default')
		->and($price->amount)->toBe(700)
		->and($price->active)->toBeTrue()
		->and($response->json('data.image_url'))->toBe($image->getUrl())
		->and($response->json('data.preview_url'))->toBe($image->getUrl('preview'));

	Storage::disk('public')->assertExists([
		$image->getPathRelativeToRoot(),
		$image->getPathRelativeToRoot('preview'),
	]);
});

test('a product image with a very long filename is stored with its preview', function (): void {
	Storage::fake('public');

	actingAsAdmin()
		->postJson(route('admin.products.store'), validProductParams([
			'image' => UploadedFile::fake()->image(str_repeat('a', 250) . '.jpg'),
		]))
		->assertCreated();

	$image = Product::sole()->getMedia('image')->sole();

	Storage::disk('public')->assertExists([
		$image->getPathRelativeToRoot(),
		$image->getPathRelativeToRoot('preview'),
	]);
});

test('a product can be created without an image', function (): void {
	actingAsAdmin()
		->postJson(route('admin.products.store'), validProductParams())
		->assertCreated()
		->assertJsonPath('data.image_url', null)
		->assertJsonPath('data.preview_url', null);
});

test('a product name must be unique', function (): void {
	$product = Product::factory()->create(['name' => 'Margherita Focaccia']);

	actingAsAdmin()
		->postJson(route('admin.products.store'), validProductParams(['category_id' => $product->category_id]))
		->assertUnprocessable()
		->assertJsonValidationErrors('name');

	assertDatabaseCount('products', 1);
	assertDatabaseCount('variants', 1);
	assertDatabaseCount('prices', 1);
});

test('a product needs a valid category and price', function (string $field, mixed $value): void {
	actingAsAdmin()
		->postJson(route('admin.products.store'), [...validProductParams(), $field => $value])
		->assertUnprocessable()
		->assertOnlyJsonValidationErrors($field);

	assertDatabaseCount('products', 0);
})->with([
	'no category'             => ['category_id', null],
	'a category that is gone' => ['category_id', 999999],
	'a price of zero'         => ['amount', 0],
	'a price over the limit'  => ['amount', 100_000_000],
]);

test('a product image must be a jpg, png or webp of at most 5 MB', function (UploadedFile $file): void {
	actingAsAdmin()
		->postJson(route('admin.products.store'), validProductParams(['image' => $file]))
		->assertUnprocessable()
		->assertOnlyJsonValidationErrors('image');

	assertDatabaseCount('products', 0);
})->with([
	'a 6 MB jpg' => fn() => UploadedFile::fake()->image('margherita.jpg')->size(6 * 1024),
	'a pdf'      => fn() => UploadedFile::fake()->create('menu.pdf', 100, 'application/pdf'),
]);

test('a product image can be at most 6000 pixels on each side', function (int $width, int $height): void {
	actingAsAdmin()
		->postJson(route('admin.products.store'), validProductParams([
			'image' => UploadedFile::fake()->image('margherita.jpg', $width, $height),
		]))
		->assertUnprocessable()
		->assertOnlyJsonValidationErrors([
			'image' => 'The image can be at most 6000 pixels wide and 6000 pixels tall.',
		]);

	assertDatabaseCount('products', 0);
})->with([
	'too wide' => [6001, 10],
	'too tall' => [10, 6001],
]);

test('a product image that cannot be opened is refused', function (UploadedFile $file): void {
	Storage::fake('public');

	actingAsAdmin()
		->postJson(route('admin.products.store'), validProductParams(['image' => $file]))
		->assertUnprocessable()
		->assertOnlyJsonValidationErrors([
			'image' => "This image can't be read. It may be damaged or animated. Try another one.",
		]);

	assertDatabaseCount('products', 0);
})->with([
	'a png cut off halfway' => fn() => truncatedPng(),
	'an animated webp'      => fn() => animatedWebp(),
]);

test('a product created without a position goes last in its own category', function (): void {
	$focaccia = Category::factory()->create(['name' => 'Focaccia']);
	$antipasto = Category::factory()->create(['name' => 'Antipasto']);
	Product::factory()->for($focaccia)->create(['position' => 4]);

	actingAsAdmin()
		->postJson(route('admin.products.store'), validProductParams(['category_id' => $focaccia->id]))
		->assertCreated()
		->assertJsonPath('data.position', 5);

	actingAsAdmin()
		->postJson(route('admin.products.store'), validProductParams([
			'category_id' => $antipasto->id,
			'name'        => 'Antipasto Board',
		]))
		->assertCreated()
		->assertJsonPath('data.position', 1);
});

test('a product keeps the position it is created with', function (): void {
	actingAsAdmin()
		->postJson(route('admin.products.store'), validProductParams(['position' => 3]))
		->assertCreated()
		->assertJsonPath('data.position', 3);
});
