<?php

declare(strict_types=1);

namespace Domain\Admin\Actions\Catalog;

use Domain\Shared\Concerns\Actions;
use Domain\Shared\Exceptions\ActionCannotExecuteException;
use Domain\Shared\Models\Price;
use Illuminate\Support\Facades\DB;

/**
 * Deletes a price, unless it is its variant's only one. Deleting the active price makes the newest remaining
 * one active, so the variant is never left without. Load `variant` with its `prices_count` before checking
 * more than one price; it is counted here when missing.
 */
class DeletePrice extends Actions
{
	public function __construct(private readonly Price $price)
	{
	}

	protected function handle(): ?static
	{
		DB::transaction(function (): void {
			$prices = Price::query()
				->where('variant_id', $this->price->variant_id)
				->latest()
				->latest('id')
				->lockForUpdate()
				->get();
			$remaining = $prices->except([$this->price->id]);

			// Another delete may have left this as the only price before the lock was held.
			if ($remaining->isEmpty()) {
				throw (new ActionCannotExecuteException())->setError('only_price');
			}

			// Read from the locked row, as another save may have switched this price on or off.
			$wasActive = $prices->find($this->price->id)?->active;

			// Deleted before the write below: the database refuses a second active price.
			$this->price->delete();

			if ($wasActive) {
				$remaining->first()->update(['active' => true]);
			}
		});

		return $this;
	}

	protected function rules(): array
	{
		$variant = $this->price->variant;

		return [
			'only_price' => ($variant->prices_count ?? $variant->prices()->count()) <= 1,
		];
	}
}
