<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Json\Catalog;

use App\Http\Controllers\Controller;
use Domain\Admin\Requests\Catalog\StoreVariantRequest;
use Domain\Admin\Resources\Catalog\VariantResource;
use Domain\Shared\Models\Product;
use Domain\Shared\Models\Variant;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class VariantController extends Controller
{
	/**
	 * A variant is created with its first price, already active, so none is ever without one.
	 */
	public function store(StoreVariantRequest $request, Product $product): JsonResponse
	{
		$variant = DB::transaction(function () use ($request, $product): Variant {
			$variant = $product->variants()->create($request->safe()->only(['name', 'serves', 'is_active']));

			$variant->prices()->create([
				...$request->safe()->only(['amount', 'description']),
				'active' => true,
			]);

			return $variant;
		});

		return response()->json([
			'message' => 'Variant added.',
			'data'    => VariantResource::make($variant),
		], 201);
	}
}
