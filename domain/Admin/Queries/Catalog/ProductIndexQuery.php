<?php

declare(strict_types=1);

namespace Domain\Admin\Queries\Catalog;

use Domain\Shared\Models\Category;
use Domain\Shared\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * The Products page's list: searched by name, narrowed by category and availability, sorted by name
 * unless the request asks for `created_at` or `position`. Loads everything `ProductResource` reads.
 */
class ProductIndexQuery extends QueryBuilder
{
	public function __construct()
	{
		parent::__construct(Product::query()->with(['category', 'media', 'variants.activePrice']));

		$this->allowedFilters(
			// Searches for the text as typed, commas included.
			AllowedFilter::partial('search', 'name')->delimiter(''),
			AllowedFilter::exact('category', 'category_id'),
			AllowedFilter::exact('is_active'),
		)
			->allowedSorts(
				'name',
				// Sorts dates by id, so items added in the same second still list in the order they were added.
				AllowedSort::field('created_at', 'id'),
				// Menu order: category by category, and the older one first when two share a position.
				AllowedSort::callback('position', function (Builder $query, bool $descending): void {
					$direction = $descending ? 'desc' : 'asc';
					$categoryPosition = Category::query()
						->select('position')
						->whereColumn('categories.id', 'products.category_id');

					$query->orderBy($categoryPosition, $direction)
						->orderBy('category_id', $direction)
						->orderBy('position', $direction)
						->orderBy('id', $direction);
				}),
			)
			->defaultSort('name');
	}
}
