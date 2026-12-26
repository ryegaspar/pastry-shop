<?php

declare(strict_types=1);

namespace Domain\Admin\Actions\Catalog;

use Domain\Shared\Concerns\Actions;
use Domain\Shared\Exceptions\ActionCannotExecuteException;
use Domain\Shared\Models\Category;
use Illuminate\Support\Facades\DB;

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
		DB::transaction(function (): void {
			// Makes new products wait until the delete is done.
			Category::query()->whereKey($this->category->id)->lockForUpdate()->first();

			// A product may have been added before the lock was held.
			if ($this->category->products()->exists()) {
				throw (new ActionCannotExecuteException())->setError('category_has_products');
			}

			$this->category->delete();
		});

		return $this;
	}

	protected function rules(): array
	{
		return [
			'category_has_products' => ($this->category->products_count ?? $this->category->products()->count()) > 0,
		];
	}
}
