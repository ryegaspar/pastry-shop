<?php

declare(strict_types=1);

namespace Domain\Admin\Resources\Catalog;

use Domain\Shared\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Category
 */
class CategoryResource extends JsonResource
{
	/**
	 * @return array{id: int, name: string, slug: string, description: string|null, is_active: bool}
	 */
	public function toArray(Request $request): array
	{
		return [
			'id'          => $this->id,
			'name'        => $this->name,
			'slug'        => $this->slug,
			'description' => $this->description,
			'is_active'   => $this->is_active,
		];
	}
}
