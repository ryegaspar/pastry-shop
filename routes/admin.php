<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\Json\Catalog\CategoryController as CategoryJsonController;
use App\Http\Controllers\Admin\Json\Catalog\PriceController as PriceJsonController;
use App\Http\Controllers\Admin\Json\Catalog\ProductController as ProductJsonController;
use App\Http\Controllers\Admin\Json\Catalog\VariantController as VariantJsonController;
use App\Http\Controllers\Admin\Json\Options\CategoryController as CategoryOptionController;
use App\Http\Controllers\Admin\Web\Catalog\CategoryController;
use App\Http\Controllers\Admin\Web\Catalog\ProductController;
use App\Http\Controllers\Admin\Web\DashboardController;
use Illuminate\Support\Facades\Route;

/*
 * The admin area. Registered in bootstrap/app.php under `->domain(adminUrl())` and
 * `->name('admin.')`, with PreventSearchIndexing on the whole group, so nothing here writes the
 * host, the `admin.` prefix or the noindex header itself.
 *
 * Group by controller kind as the area grows: `Web/` controllers render Inertia pages, `Json/`
 * controllers answer XHR from those pages.
 */

require __DIR__ . '/admin_fortify.php';

Route::middleware('auth:admin')->group(function (): void {
	Route::get('/', DashboardController::class)->name('dashboard');

	Route::get('categories', CategoryController::class)->name('categories');
	Route::get('categories/list', [CategoryJsonController::class, 'index'])->name('categories.index');
	Route::apiResource('categories', CategoryJsonController::class)->only(['store', 'update', 'destroy']);

	Route::get('products', [ProductController::class, 'index'])->name('products');
	Route::get('products/list', [ProductJsonController::class, 'index'])->name('products.index');
	Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');
	Route::apiResource('products', ProductJsonController::class)->only(['store', 'update', 'destroy']);

	Route::apiResource('products.variants', VariantJsonController::class)->shallow()->except('show');
	Route::apiResource('variants.prices', PriceJsonController::class)->shallow()->only(['store', 'update', 'destroy']);

	Route::get('options/categories', CategoryOptionController::class)->name('options.categories');
});
