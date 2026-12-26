<?php

declare(strict_types=1);

namespace Domain\Admin\Queries\Catalog;

use Domain\Shared\Models\Category;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * The Categories page's list: searched by name, sorted by name unless the request asks for
 * `created_at`. Counts the products `CategoryResource` reads.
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
			// Sorts dates by id, so items added in the same second still list in the order they were added.
			->allowedSorts('name', AllowedSort::field('created_at', 'id'))
			->defaultSort('name');
	}
}
