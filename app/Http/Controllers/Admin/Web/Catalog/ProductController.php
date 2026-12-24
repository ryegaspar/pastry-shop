<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Web\Catalog;

use App\Http\Controllers\Controller;
use Domain\Admin\Resources\Catalog\ProductResource;
use Domain\Shared\Models\Product;
use Inertia\Response;

class ProductController extends Controller
{
	public function index(): Response
	{
		return inertia('Admin/Catalog/Products');
	}

	/**
	 * Resolved to a plain array: handed over as a resource, Inertia would wrap it in a `data` key.
	 */
	public function show(Product $product): Response
	{
		return inertia('Admin/Catalog/ProductDetail', [
			'product' => ProductResource::make($product->load(['category', 'media', 'variants.activePrice']))->resolve(),
		]);
	}
}
