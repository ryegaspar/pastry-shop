<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Json\Catalog;

use App\Http\Controllers\Controller;
use Domain\Admin\Actions\Catalog\CreateProduct;
use Domain\Admin\Requests\Catalog\StoreProductRequest;
use Domain\Admin\Resources\Catalog\ProductResource;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
	public function store(StoreProductRequest $request): JsonResponse
	{
		$product = CreateProduct::execute($request->validated());

		return response()->json([
			'message' => 'Product created.',
			'data'    => ProductResource::make($product),
		], 201);
	}
}
