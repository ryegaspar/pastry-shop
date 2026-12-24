<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Json\Catalog;

use App\Http\Controllers\Controller;
use Domain\Admin\Actions\Catalog\CreateProduct;
use Domain\Admin\Queries\Catalog\ProductIndexQuery;
use Domain\Admin\Requests\Catalog\StoreProductRequest;
use Domain\Admin\Resources\Catalog\ProductResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
	public function index(ProductIndexQuery $query, Request $request): AnonymousResourceCollection
	{
		return ProductResource::collection($query->paginate((int)$request->get('per_page', 50)));
	}

	public function store(StoreProductRequest $request): JsonResponse
	{
		$product = CreateProduct::execute($request->validated());

		return response()->json([
			'message' => 'Product created.',
			'data'    => ProductResource::make($product),
		], 201);
	}
}
