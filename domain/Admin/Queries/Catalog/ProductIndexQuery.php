<?php

declare(strict_types=1);

namespace Domain\Admin\Queries\Catalog;

use Domain\Shared\Models\Product;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * The Products page's list: searched by name, narrowed by category and availability, sorted by name
 * unless the request asks for `created_at`. Loads everything `ProductResource` reads.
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
			// Sorts dates by id, so items added in the same second still list in the order they were added.
			->allowedSorts('name', AllowedSort::field('created_at', 'id'))
			->defaultSort('name');
	}
}
