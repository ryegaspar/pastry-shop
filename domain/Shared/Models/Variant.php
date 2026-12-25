<?php

declare(strict_types=1);

namespace Domain\Shared\Models;

use Database\Factories\VariantFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * One version of a product that is sold (Regular, Large, ...), with its own price history.
 *
 * @property int $id
 * @property int $product_id
 * @property string $name
 * @property string|null $description
 * @property bool $is_active
 */
#[UseFactory(VariantFactory::class)]
class Variant extends Model
{
	/** @use HasFactory<VariantFactory> */
	use HasFactory;

	/**
	 * @var list<string>
	 */
	protected $fillable = [
		'name',
		'description',
		'is_active',
	];

	/**
	 * @return array<string, string>
	 */
	protected function casts(): array
	{
		return [
			'is_active' => 'boolean',
		];
	}

	/**
	 * @return BelongsTo<Product, $this>
	 */
	public function product(): BelongsTo
	{
		return $this->belongsTo(Product::class);
	}

	/**
	 * @return HasMany<Price, $this>
	 */
	public function prices(): HasMany
	{
		return $this->hasMany(Price::class);
	}

	/**
	 * @return HasOne<Price, $this>
	 */
	public function activePrice(): HasOne
	{
		return $this->hasOne(Price::class)->where('active', true);
	}
}
