<?php

declare(strict_types=1);

namespace Domain\Admin\Queries\Catalog;

use Domain\Shared\Models\Category;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * The Categories page's list: searched by name, sorted by name unless the request asks for
 * `created_at`.
 */
class CategoryIndexQuery extends QueryBuilder
{
	public function __construct()
	{
		parent::__construct(Category::query());

		$this->allowedFilters(
			AllowedFilter::partial('search', 'name'),
		)
			->allowedSorts('name', 'created_at')
			->defaultSort('name');
	}
}
