<?php

declare(strict_types=1);

use Database\Seeders\CatalogSeeder;
use Domain\Shared\Models\Category;
use Domain\Shared\Models\Price;
use Domain\Shared\Models\Product;
use Domain\Shared\Models\Variant;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\seed;

beforeEach(function (): void {
	Storage::fake('public');
	seed(CatalogSeeder::class);
});

/**
 * @return array<string, int|null>
 */
function seededPrices(string $product): array
{
	return Product::query()->where('name', $product)->sole()
		->variants()->with('activePrice')->orderBy('id')->get()
		->mapWithKeys(fn(Variant $variant): array => [$variant->name => $variant->activePrice?->amount])
		->all();
}

test('every category is seeded with its products, in menu order', function (): void {
	expect(Category::query()->withCount('products')->orderBy('position')->pluck('products_count', 'name')->all())->toBe([
		'Focaccia'        => 29,
		'Antipasto'       => 1,
		'Bomboloni'       => 5,
		'Italian Muffins' => 7,
		'Croissants'      => 0,
	]);
});

test('a product sold in several sizes gets a price for each', function (): void {
	expect(seededPrices('Margherita Focaccia'))->toBe(['Regular' => 700, 'Large' => 1650, 'Full sheet' => 3300])
		->and(seededPrices('Antipasto Board'))->toBe(['Small' => 3995, 'Large' => 7995]);
});

test('a product sold in one form gets a single Default variant', function (): void {
	expect(seededPrices('Nutella Bomboloni'))->toBe(['Default' => 375]);
});

test('every variant has exactly one price, and it is active', function (): void {
	expect(Variant::query()->has('activePrice')->count())->toBe(Variant::query()->count())
		->and(Price::query()->count())->toBe(Variant::query()->count());
});

test('every photo in the images folder is stored on its own product', function (): void {
	$photos = collect(glob(database_path('seeders/demo/images/*.jpg')))
		->map(fn(string $path): string => basename($path, '.jpg'));

	$products = Product::query()->has('media')->get();

	expect($products->pluck('slug')->sort()->values()->all())->toBe($photos->sort()->values()->all());

	$products->each(function (Product $product): void {
		$image = $product->getFirstMedia('image');

		expect($image->file_name)->toBe("{$product->slug}.webp");
		Storage::disk('public')->assertExists([
			$image->getPathRelativeToRoot(),
			$image->getPathRelativeToRoot('preview'),
		]);
	});
});
