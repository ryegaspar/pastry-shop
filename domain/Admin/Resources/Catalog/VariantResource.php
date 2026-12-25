<?php

declare(strict_types=1);

namespace Domain\Admin\Resources\Catalog;

use Domain\Admin\Actions\Catalog\DeleteVariant;
use Domain\Shared\Models\Variant;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Load `activePrice`, and `product` with its `variants_count`, before using it on more than one variant.
 * `prices` is only sent when loaded.
 *
 * @mixin Variant
 */
class VariantResource extends JsonResource
{
	/**
	 * @return array{
	 *     id: int,
	 *     name: string,
	 *     description: string|null,
	 *     is_active: bool,
	 *     active_price: int|null,
	 *     canDelete: bool,
	 *     prices: AnonymousResourceCollection
	 * }
	 */
	public function toArray(Request $request): array
	{
		return [
			'id'           => $this->id,
			'name'         => $this->name,
			'description'  => $this->description,
			'is_active'    => $this->is_active,
			'active_price' => $this->activePrice?->amount,
			'canDelete'    => DeleteVariant::canExecute($this->resource),
			'prices'       => PriceResource::collection($this->whenLoaded('prices')),
		];
	}
}
