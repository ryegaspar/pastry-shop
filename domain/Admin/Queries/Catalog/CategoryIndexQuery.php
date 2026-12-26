<?php

declare(strict_types=1);

namespace Domain\Admin\Queries\Catalog;

use Domain\Shared\Models\Category;
use Spatie\QueryBuilder\AllowedFilter;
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
			->allowedSorts('name', 'created_at')
			->defaultSort('name');
	}
}
