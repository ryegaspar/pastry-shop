<?php

declare(strict_types=1);

namespace Domain\Admin\Resources\Catalog;

use Domain\Shared\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Load `category` and `media` before using it on more than one product.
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
	 *     is_active: bool,
	 *     category: array{id: int, name: string},
	 *     image_url: string|null,
	 *     preview_url: string|null
	 * }
	 */
	public function toArray(Request $request): array
	{
		return [
			'id'          => $this->id,
			'name'        => $this->name,
			'slug'        => $this->slug,
			'description' => $this->description,
			'is_active'   => $this->is_active,
			'category'    => [
				'id'   => $this->category->id,
				'name' => $this->category->name,
			],
			'image_url'   => $this->getFirstMediaUrl('image') ?: null,
			'preview_url' => $this->getFirstMediaUrl('image', 'preview') ?: null,
		];
	}
}
