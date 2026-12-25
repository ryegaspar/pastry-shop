<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Json\Catalog;

use App\Http\Controllers\Controller;
use Domain\Admin\Actions\Catalog\DeletePrice;
use Domain\Admin\Actions\Catalog\SavePrice;
use Domain\Admin\Requests\Catalog\StorePriceRequest;
use Domain\Admin\Requests\Catalog\UpdatePriceRequest;
use Domain\Admin\Resources\Catalog\PriceResource;
use Domain\Shared\Exceptions\ActionCannotExecuteException;
use Domain\Shared\Models\Price;
use Domain\Shared\Models\Variant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class PriceController extends Controller
{
	public function store(StorePriceRequest $request, Variant $variant): JsonResponse
	{
		/** @var Price $price */
		$price = $variant->prices()->make();

		return response()->json([
			'message' => 'Price added.',
			'data'    => PriceResource::make(SavePrice::execute($price, $request->validated())),
		], 201);
	}

	public function update(UpdatePriceRequest $request, Price $price): JsonResponse
	{
		return response()->json([
			'message' => 'Price updated.',
			'data'    => PriceResource::make(SavePrice::execute($price, $request->validated())),
		]);
	}

	public function destroy(Price $price): Response
	{
		try {
			DeletePrice::execute($price);
		} catch (ActionCannotExecuteException) {
			abort(409, 'A variant needs at least one price.');
		}

		return response()->noContent();
	}
}
