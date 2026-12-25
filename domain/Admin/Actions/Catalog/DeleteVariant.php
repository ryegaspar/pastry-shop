<?php

declare(strict_types=1);

namespace Domain\Admin\Actions\Catalog;

use Domain\Shared\Concerns\Actions;
use Domain\Shared\Models\Variant;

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
		$this->variant->delete();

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
