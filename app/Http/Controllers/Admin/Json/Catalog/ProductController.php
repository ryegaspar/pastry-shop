<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Json\Catalog;

use App\Http\Controllers\Controller;
use Domain\Admin\Actions\Catalog\CreateProduct;
use Domain\Admin\Queries\Catalog\ProductIndexQuery;
use Domain\Admin\Requests\Catalog\StoreProductRequest;
use Domain\Admin\Requests\Catalog\UpdateProductRequest;
use Domain\Admin\Resources\Catalog\ProductResource;
use Domain\Shared\Actions\AttachImages;
use Domain\Shared\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
	public function index(ProductIndexQuery $query, Request $request): AnonymousResourceCollection
	{
		return ProductResource::collection($query->paginate($request->clamp('per_page', 1, 500, 50)));
	}

	public function store(StoreProductRequest $request): JsonResponse
	{
		$product = CreateProduct::execute($request->validated());

		return response()->json([
			'message' => 'Product created.',
			'data'    => ProductResource::make($product),
		], 201);
	}

	/**
	 * The image goes last inside the transaction: files can't be rolled back, and if a new one can't be
	 * stored, the other changes aren't saved either.
	 */
	public function update(UpdateProductRequest $request, Product $product): JsonResponse
	{
		DB::transaction(function () use ($request, $product): void {
			$product->update($request->safe()->only(['category_id', 'name', 'description', 'position', 'is_active']));

			if ($request->hasFile('image')) {
				AttachImages::replace($product, $request->file('image'), 'image');
			} elseif ($request->boolean('remove_image')) {
				$product->clearMediaCollection('image');
			}
		});

		return response()->json([
			'message' => 'Product updated.',
			'data'    => ProductResource::make($product->load(['category', 'media', 'variants.activePrice'])),
		]);
	}

	/**
	 * The database cascades to the variants and their prices; medialibrary removes the image and its files.
	 */
	public function destroy(Product $product): Response
	{
		$product->delete();

		return response()->noContent();
	}
}
