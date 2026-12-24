<?php

declare(strict_types=1);

namespace Domain\Admin\Actions\Catalog;

use Domain\Shared\Concerns\Actions;
use Domain\Shared\Models\Category;

/**
 * Deletes a category, unless it still has products. Load `products_count` before checking more than one
 * category; it is counted here when missing.
 */
class DeleteCategory extends Actions
{
	public function __construct(private readonly Category $category)
	{
	}

	protected function handle(): ?static
	{
		$this->category->delete();

		return $this;
	}

	protected function rules(): array
	{
		return [
			'category_has_products' => ($this->category->products_count ?? $this->category->products()->count()) > 0,
		];
	}
}
