<?php

declare(strict_types=1);

namespace Domain\Public\Support;

use Domain\Public\Resources\MenuProductResource;
use Domain\Shared\Models\Category;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Turns the catalog into the menu's sections, in menu order, with only what a customer can buy.
 *
 * Sections are matched by category slug, which never changes, so renaming a category keeps its layout.
 */
class MenuSections
{
	/** Categories that share the "Dolci" heading. */
	private const array DOLCI_SLUGS = ['bomboloni', 'italian-muffins', 'croissants', 'dolci'];

	/** Section key => its layout. Any other section is a plain `list`. */
	private const array LAYOUTS = [
		'focaccia'  => 'sizes',
		'antipasto' => 'feature',
		'dolci'     => 'dolci',
	];

	/**
	 * @return list<array{
	 *     key: string,
	 *     name: string,
	 *     layout: string,
	 *     categories: list<array{id: int, name: string, description: string|null, products: list<array<string, mixed>>}>,
	 *     sizes?: list<array{name: string, description: string|null, price: int}>
	 * }>
	 */
	public static function get(): array
	{
		// Grouping keeps the order, so a section sits where its first category does.
		return self::sellableCategories()
			->groupBy(fn(Category $category): string => self::sectionKey($category))
			->map(fn(Collection $categories): array => self::section($categories))
			->values()
			->all();
	}

	/**
	 * @return Collection<int, Category>
	 */
	private static function sellableCategories(): Collection
	{
		$sellableVariants = fn(Builder $query): Builder => $query
			->where('is_active', true)
			->has('activePrice');

		return Category::query()
			->where('is_active', true)
			->with([
				'products' => fn(Builder $query): Builder => $query
					->where('is_active', true)
					->whereHas('variants', $sellableVariants)
					->orderBy('position')
					->orderBy('id'),
				'products.category',
				'products.media',
				'products.variants' => fn(Builder $query): Builder => $sellableVariants($query)->orderBy('id'),
				'products.variants.activePrice',
			])
			->orderBy('position')
			->orderBy('id')
			->get()
			->filter(fn(Category $category): bool => $category->products->isNotEmpty());
	}

	private static function sectionKey(Category $category): string
	{
		return in_array($category->slug, self::DOLCI_SLUGS, true) ? 'dolci' : $category->slug;
	}

	/**
	 * @param Collection<int, Category> $categories
	 *
	 * @return array{
	 *     key: string,
	 *     name: string,
	 *     layout: string,
	 *     categories: list<array<string, mixed>>,
	 *     sizes?: list<array{name: string, description: string|null, price: int}>
	 * }
	 */
	private static function section(Collection $categories): array
	{
		$key = self::sectionKey($categories->first());

		$section = [
			'key'        => $key,
			'name'       => $key === 'dolci' ? 'Dolci' : $categories->first()->name,
			'layout'     => self::LAYOUTS[$key] ?? 'list',
			'categories' => $categories
				->map(fn(Category $category): array => [
					'id'          => $category->id,
					'name'        => $category->name,
					'description' => $category->description,
					'products'    => MenuProductResource::collection($category->products)->resolve(),
				])
				->values()
				->all(),
		];

		if ($section['layout'] === 'sizes') {
			$section['sizes'] = self::sizes(collect($section['categories'])->flatMap->products);
		}

		return $section;
	}

	/**
	 * The variant names at least half the products have, each at its usual price: the one most products
	 * charge, or the lowest when tied. Cheapest first.
	 *
	 * @param Collection<int, array<string, mixed>> $products as `MenuProductResource` sends them
	 *
	 * @return list<array{name: string, description: string|null, price: int}>
	 */
	private static function sizes(Collection $products): array
	{
		return $products
			// Counts a name once per product, even if the product has two variants called that.
			->flatMap(fn(array $product): Collection => collect($product['variants'])->unique('name'))
			->reject(fn(array $variant): bool => $variant['name'] === 'Default')
			->groupBy('name')
			->filter(fn(Collection $variants): bool => $variants->count() * 2 >= $products->count())
			->map(fn(Collection $variants): array => $variants
				->groupBy('price')
				->sortKeys()
				->sortByDesc(fn(Collection $samePrice): int => $samePrice->count())
				->first()
				->first())
			->sortBy('price')
			->values()
			->all();
	}
}
