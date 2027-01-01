<?php

declare(strict_types=1);

namespace Domain\Admin\Resources\Catalog;

use Domain\Admin\Actions\Catalog\DeleteCategory;
use Domain\Shared\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Load the `products` count before using it.
 *
 * @mixin Category
 */
class CategoryResource extends JsonResource
{
	/**
	 * @return array{
	 *     id: int,
	 *     name: string,
	 *     slug: string,
	 *     description: string|null,
	 *     position: int,
	 *     is_active: bool,
	 *     products_count: int,
	 *     canDelete: bool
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
			'products_count' => $this->products_count,
			'canDelete'      => DeleteCategory::canExecute($this->resource),
		];
	}
}
