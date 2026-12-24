<?php

declare(strict_types=1);

namespace Domain\Shared\Models;

use Database\Factories\PriceFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * One entry in a variant's price history. At most one per variant is active, which the database enforces.
 *
 * @property int $id
 * @property int $variant_id
 * @property int $amount In cents.
 * @property string|null $description
 * @property bool $active
 * @property Carbon $created_at
 */
#[UseFactory(PriceFactory::class)]
class Price extends Model
{
	/** @use HasFactory<PriceFactory> */
	use HasFactory;

	/**
	 * @var list<string>
	 */
	protected $fillable = [
		'amount',
		'description',
		'active',
	];

	/**
	 * @return array<string, string>
	 */
	protected function casts(): array
	{
		return [
			'amount' => 'integer',
			'active' => 'boolean',
		];
	}

	/**
	 * @return BelongsTo<Variant, $this>
	 */
	public function variant(): BelongsTo
	{
		return $this->belongsTo(Variant::class);
	}
}
