<?php

declare(strict_types=1);

namespace Domain\Admin\Actions\Catalog;

use Domain\Shared\Concerns\Actions;
use Domain\Shared\Exceptions\ActionCannotExecuteException;
use Domain\Shared\Models\Variant;
use Illuminate\Support\Facades\DB;

/**
 * Deletes a variant with its price history, unless it is its product's only one. Load `product` with its
 * `variants_count` before checking more than one variant; it is counted here when missing.
 */
class DeleteVariant extends Actions
{
	public function __construct(private readonly Variant $variant)
	{
	}

	protected function handle(): ?static
	{
		DB::transaction(function (): void {
			$variants = Variant::query()
				->where('product_id', $this->variant->product_id)
				->lockForUpdate()
				->get();

			// Another delete may have left this as the only variant before the lock was held.
			if ($variants->except([$this->variant->id])->isEmpty()) {
				throw (new ActionCannotExecuteException())->setError('last_variant');
			}

			$this->variant->delete();
		});

		return $this;
	}

	protected function rules(): array
	{
		$product = $this->variant->product;

		return [
			'last_variant' => ($product->variants_count ?? $product->variants()->count()) <= 1,
		];
	}
}
