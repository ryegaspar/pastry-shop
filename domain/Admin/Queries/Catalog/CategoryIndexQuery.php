<?php

declare(strict_types=1);

namespace Domain\Admin\Queries\Catalog;

use Domain\Shared\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * The Categories page's list: searched by name, sorted by name unless the request asks for
 * `created_at` or `position`. Counts the products `CategoryResource` reads.
 */
class CategoryIndexQuery extends QueryBuilder
{
	public function __construct()
	{
		parent::__construct(Category::query()->withCount('products'));

		$this->allowedFilters(
			// Searches for the text as typed, commas included.
			AllowedFilter::partial('search', 'name')->delimiter(''),
		)
			->allowedSorts(
				'name',
				// Sorts dates by id, so items added in the same second still list in the order they were added.
				AllowedSort::field('created_at', 'id'),
				// Lists the older category first when two share a position.
				AllowedSort::callback('position', function (Builder $query, bool $descending): void {
					$direction = $descending ? 'desc' : 'asc';

					$query->orderBy('position', $direction)->orderBy('id', $direction);
				}),
			)
			->defaultSort('name');
	}
}
