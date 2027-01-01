<?php

declare(strict_types=1);

namespace Domain\Shared\Models;

use Database\Factories\ProductFactory;
use Domain\Shared\Traits\HasPosition;
use Domain\Shared\Traits\HasSlug;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * One flavour in the catalog (Margherita Focaccia, ...). What a customer pays for is one of its variants.
 *
 * @property int $id
 * @property int $category_id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property int $position its place within its category, lowest first
 * @property bool $is_active
 */
#[UseFactory(ProductFactory::class)]
class Product extends Model implements HasMedia
{
	/** @use HasFactory<ProductFactory> */
	use HasFactory;
	use HasPosition;
	use HasSlug;
	use InteractsWithMedia;

	/**
	 * @var list<string>
	 */
	protected $fillable = [
		'category_id',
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
	 * A product carries one image: `singleFile()` makes a new upload replace the old one.
	 */
	public function registerMediaCollections(): void
	{
		$this->addMediaCollection('image')->singleFile();
	}

	/**
	 * webp, because the default jpg has no alpha channel and would fill a transparent image in.
	 */
	public function registerMediaConversions(?Media $media = null): void
	{
		$this->addMediaConversion('preview')
			->fit(Fit::Crop, 300, 300)
			->format('webp');

		// Keeps the public menu's photos small enough to load quickly.
		$this->addMediaConversion('menu')
			->fit(Fit::Max, 1600, 1600)
			->format('webp');
	}

	/**
	 * @return BelongsTo<Category, $this>
	 */
	public function category(): BelongsTo
	{
		return $this->belongsTo(Category::class);
	}

	/**
	 * @return HasMany<Variant, $this>
	 */
	public function variants(): HasMany
	{
		return $this->hasMany(Variant::class);
	}

	/**
	 * A product is ordered among the products of its own category.
	 *
	 * @return Builder<static>
	 */
	protected function positionSiblings(): Builder
	{
		return static::query()->where('category_id', $this->category_id);
	}
}
