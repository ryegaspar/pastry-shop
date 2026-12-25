<?php

declare(strict_types=1);

namespace Domain\Admin\Actions\Catalog;

use Domain\Shared\Models\Price;
use Illuminate\Support\Facades\DB;

/**
 * Creates or updates one of a variant's prices. An active one switches the variant's current price off,
 * which stays as history. The variant's prices are locked throughout, so two saves at once can't both
 * end up active. The active price is never switched off here, as that would leave the variant without one.
 */
class SavePrice
{
	/**
	 * @param Price $price An existing price, or a new one made from its variant.
	 * @param array{amount: int, description?: string|null, active: bool} $data
	 */
	public static function execute(Price $price, array $data): Price
	{
		return DB::transaction(function () use ($price, $data): Price {
			Price::query()->where('variant_id', $price->variant_id)->lockForUpdate()->get();

			// Another save may have switched this price on or off before the lock was held.
			$price->refresh();
			$price->fill([...$data, 'active' => $price->active || $data['active']]);

			if ($price->active) {
				// Off before the write below: the database refuses a second active price.
				Price::query()
					->where('variant_id', $price->variant_id)
					->where('active', true)
					->when($price->exists, fn($query) => $query->whereKeyNot($price->id))
					->update(['active' => false]);
			}

			$price->save();

			return $price;
		});
	}
}
