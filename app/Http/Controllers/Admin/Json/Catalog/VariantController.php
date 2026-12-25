<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Json\Catalog;

use App\Http\Controllers\Controller;
use Domain\Admin\Requests\Catalog\StoreVariantRequest;
use Domain\Admin\Resources\Catalog\VariantResource;
use Domain\Shared\Models\Product;
use Domain\Shared\Models\Variant;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class VariantController extends Controller
{
	/**
	 * Every variant with its price history, newest price first. Cheapest variant first, one without an
	 * active price last, and those at the same price by name.
	 */
	public function index(Product $product): AnonymousResourceCollection
	{
		$variants = $product->variants()
			->with([
				'activePrice',
				'prices' => fn(HasMany $query): HasMany => $query->latest()->latest('id'),
			])
			->orderBy('name')
			->get()
			->sortBy(fn(Variant $variant): int => $variant->activePrice->amount ?? PHP_INT_MAX)
			->values();

		return VariantResource::collection($variants);
	}

	/**
	 * A variant is created with its first price, already active, so none is ever without one.
	 */
	public function store(StoreVariantRequest $request, Product $product): JsonResponse
	{
		$variant = DB::transaction(function () use ($request, $product): Variant {
			$variant = $product->variants()->create($request->safe()->only(['name', 'description', 'is_active']));

			$variant->prices()->create([
				'amount'      => $request->validated('amount'),
				'description' => $request->validated('price_description'),
				'active'      => true,
			]);

			return $variant;
		});

		return response()->json([
			'message' => 'Variant added.',
			'data'    => VariantResource::make($variant),
		], 201);
	}
}
