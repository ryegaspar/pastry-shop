<?php

declare(strict_types=1);

use App\Http\Controllers\Public\Web\HomeController;
use App\Http\Controllers\Public\Web\MenuController;
use App\Http\Middleware\PreventSearchIndexing;
use Domain\Shared\Models\Category;
use Domain\Shared\Models\Product;
use Domain\Shared\Models\Variant;
use Illuminate\Support\Facades\Route;

/*
 * The public area. Registered in bootstrap/app.php under `->domain(baseUrl())` and
 * `->name('public.')`, with EnforceCrawlPolicy and PreventSearchIndexing on the whole group.
 *
 * Every page here is unindexed until it opts in: a page meant for search results drops the
 * noindex header with `->withoutMiddleware(PreventSearchIndexing::class)`, as Home and Menu do.
 * Sign-in and the account pages keep it. EnforceCrawlPolicy still blocks everything before launch.
 */

require __DIR__ . '/public_fortify.php';

Route::get('/', HomeController::class)
	->withoutMiddleware(PreventSearchIndexing::class)
	->name('home');

Route::get('menu', MenuController::class)
	->withoutMiddleware(PreventSearchIndexing::class)
	->name('menu');

// PROTOTYPE, delete once a design is picked: Home and Menu designs to compare, switched by `?variant=`.
if (app()->isLocal()) {
	Route::get('/prototype/home', fn() => inertia('Public/Prototype/Home'))->name('prototype.home');

	Route::get('/prototype/menu', fn() => inertia('Public/Prototype/Menu', [
		'categories' => Category::query()
			->where('is_active', true)
			->with(['products' => fn($query) => $query->where('is_active', true)->orderBy('id'), 'products.media', 'products.variants.activePrice'])
			->get()
			->map(fn(Category $category): array => [
				'slug'     => $category->slug,
				'name'     => $category->name,
				'products' => $category->products->map(fn(Product $product): array => [
					'id'          => $product->id,
					'name'        => $product->name,
					'description' => $product->description,
					'image'       => $product->getFirstMediaUrl('image') ?: null,
					'variants'    => $product->variants
						->where('is_active', true)
						->map(fn(Variant $variant): array => [
							'name'        => $variant->name,
							'description' => $variant->description,
							'price'       => $variant->activePrice?->amount,
						])
						->sortBy('price')
						->values(),
				]),
			]),
	]))->name('prototype.menu');
}
