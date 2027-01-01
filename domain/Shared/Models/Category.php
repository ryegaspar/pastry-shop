<?php

declare(strict_types=1);

namespace Domain\Shared\Models;

use Database\Factories\CategoryFactory;
use Domain\Shared\Traits\HasPosition;
use Domain\Shared\Traits\HasSlug;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A flat, one-level grouping of products in the catalog (Focaccia, Bomboloni, ...).
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property int $position its place on the menu, lowest first
 * @property bool $is_active
 * @property-read int|null $products_count set by `withCount('products')` or `loadCount('products')`
 */
#[UseFactory(CategoryFactory::class)]
class Category extends Model
{
	/** @use HasFactory<CategoryFactory> */
	use HasFactory;
	use HasPosition;
	use HasSlug;

	/**
	 * @var list<string>
	 */
	protected $fillable = [
		'name',
		'description',
		'position',
		'is_active',
	];

	/**
	 * @return array<string, string>
	 */
	protected function casts(): array
	{
		return [
			'position'  => 'integer',
			'is_active' => 'boolean',
		];
	}

	/**
	 * @return HasMany<Product, $this>
	 */
	public function products(): HasMany
	{
		return $this->hasMany(Product::class);
	}
}
