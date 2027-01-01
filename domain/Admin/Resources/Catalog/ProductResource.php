<?php

declare(strict_types=1);

namespace Domain\Admin\Resources\Catalog;

use Domain\Shared\Models\Product;
use Domain\Shared\Models\Variant;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Load `category`, `media` and `variants.activePrice` before using it on more than one product.
 *
 * @mixin Product
 */
class ProductResource extends JsonResource
{
	/**
	 * @return array{
	 *     id: int,
	 *     name: string,
	 *     slug: string,
	 *     description: string|null,
	 *     position: int,
	 *     is_active: bool,
	 *     category: array{id: int, name: string},
	 *     image_url: string|null,
	 *     preview_url: string|null,
	 *     variants_count: int,
	 *     price: array{int, int}|null
	 * }
	 */
	public function toArray(Request $request): array
	{
		return [
			'id'             => $this->id,
			'name'           => $this->name,
			'slug'           => $this->slug,
			'description'    => $this->description,
			'position'       => $this->position,
			'is_active'      => $this->is_active,
			'category'       => [
				'id'   => $this->category->id,
				'name' => $this->category->name,
			],
			'image_url'      => $this->getFirstMediaUrl('image') ?: null,
			'preview_url'    => $this->getFirstMediaUrl('image', 'preview') ?: null,
			'variants_count' => $this->variants->count(),
			'price'          => $this->priceRange(),
		];
	}

	/**
	 * The lowest and highest current price, in cents, across the variants on sale. Null when none is.
	 *
	 * @return array{int, int}|null
	 */
	private function priceRange(): ?array
	{
		$amounts = $this->variants
			->where('is_active', true)
			->map(fn(Variant $variant): ?int => $variant->activePrice?->amount)
			->whereNotNull();

		return $amounts->isEmpty() ? null : [$amounts->min(), $amounts->max()];
	}
}
