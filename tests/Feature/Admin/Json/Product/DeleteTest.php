<?php

declare(strict_types=1);

use Domain\Shared\Actions\AttachImages;
use Domain\Shared\Models\Price;
use Domain\Shared\Models\Product;
use Domain\Shared\Models\Variant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertModelExists;
use function Pest\Laravel\assertModelMissing;
use function Pest\Laravel\deleteJson;

test('a guest cannot delete a product', function (): void {
	$product = Product::factory()->create();

	deleteJson(route('admin.products.destroy', $product))->assertUnauthorized();

	assertModelExists($product);
});

test('deleting a product deletes its variants, their prices and its image', function (): void {
	Storage::fake('public');
	$product = Product::factory()
		->has(Variant::factory()->count(2)->has(Price::factory()->count(2)))
		->create();
	$image = AttachImages::replace($product, UploadedFile::fake()->image('margherita.jpg'), 'image');
	$files = [$image->getPathRelativeToRoot(), $image->getPathRelativeToRoot('preview')];
	assertDatabaseCount('variants', 2);
	assertDatabaseCount('prices', 4);
	Storage::disk('public')->assertExists($files);

	actingAsAdmin()
		->deleteJson(route('admin.products.destroy', $product))
		->assertNoContent();

	assertModelMissing($product);
	assertDatabaseCount('variants', 0);
	assertDatabaseCount('prices', 0);
	assertDatabaseCount('media', 0);
	Storage::disk('public')->assertMissing($files);
});

test('deleting a product leaves other products alone', function (): void {
	$product = Product::factory()->create();
	$other = Product::factory()->for($product->category)->create();
	$otherVariant = $other->variants()->sole();
	$otherPrice = $otherVariant->prices()->sole();

	actingAsAdmin()
		->deleteJson(route('admin.products.destroy', $product))
		->assertNoContent();

	assertModelExists($other);
	assertModelExists($otherVariant);
	assertModelExists($otherPrice);
});
