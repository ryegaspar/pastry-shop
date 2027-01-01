<?php

declare(strict_types=1);

namespace Domain\Public\Resources;

use Domain\Shared\Models\Product;
use Domain\Shared\Models\Variant;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

/**
 * Load `category`, `media` and `variants.activePrice` before using it. The variants must be only the
 * ones on sale, each with an active price.
 *
 * @mixin Product
 */
class MenuProductResource extends JsonResource
{
	/**
	 * @return array{
	 *     id: int,
	 *     name: string,
	 *     short_name: string,
	 *     description: string|null,
	 *     image_url: string|null,
	 *     variants: list<array{name: string, description: string|null, price: int}>
	 * }
	 */
	public function toArray(Request $request): array
	{
		return [
			'id'          => $this->id,
			'name'        => $this->name,
			'short_name'  => $this->shortName(),
			'description' => $this->description,
			'image_url'   => $this->getFirstMedia('image')?->getAvailableUrl(['menu']),
			'variants'    => $this->variants
				->map(fn(Variant $variant): array => [
					'name'        => $variant->name,
					'description' => $variant->description,
					'price'       => $variant->activePrice->amount,
				])
				->sortBy('price')
				->values()
				->all(),
		];
	}

	/**
	 * The name as it reads under its category's heading: "Margherita Focaccia" becomes "Margherita".
	 */
	private function shortName(): string
	{
		$category = $this->category->name;

		return Str::chopEnd($this->name, [" {$category}", ' ' . Str::singular($category)]);
	}
}
