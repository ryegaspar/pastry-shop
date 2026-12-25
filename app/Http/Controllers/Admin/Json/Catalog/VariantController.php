<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Json\Catalog;

use App\Http\Controllers\Controller;
use Domain\Admin\Actions\Catalog\DeleteVariant;
use Domain\Admin\Requests\Catalog\StoreVariantRequest;
use Domain\Admin\Requests\Catalog\UpdateVariantRequest;
use Domain\Admin\Resources\Catalog\VariantResource;
use Domain\Shared\Exceptions\ActionCannotExecuteException;
use Domain\Shared\Models\Product;
use Domain\Shared\Models\Variant;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class VariantController extends Controller
{
	/**
	 * Every variant with its price history, newest price first. Cheapest variant first, one without an
	 * active price last, and those at the same price by name. `chaperone` gives each variant this same
	 * product, and each price its same variant, so both are counted here rather than once per row.
	 */
	public function index(Product $product): AnonymousResourceCollection
	{
		$variants = $product->loadCount('variants')
			->variants()
			->chaperone()
			->withCount('prices')
			->with([
				'activePrice',
				'prices' => fn(HasMany $query): HasMany => $query->chaperone()->latest()->latest('id'),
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

	public function update(UpdateVariantRequest $request, Variant $variant): JsonResponse
	{
		$variant->update($request->validated());

		return response()->json([
			'message' => 'Variant updated.',
			'data'    => VariantResource::make($variant),
		]);
	}

	public function destroy(Variant $variant): Response
	{
		try {
			DeleteVariant::execute($variant);
		} catch (ActionCannotExecuteException) {
			abort(409, 'A product needs at least one variant.');
		}

		return response()->noContent();
	}
}
