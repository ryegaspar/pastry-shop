<?php

declare(strict_types=1);

namespace Domain\Admin\Resources\Catalog;

use Domain\Admin\Actions\Catalog\DeletePrice;
use Domain\Shared\Models\Price;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

/**
 * Load `variant` with its `prices_count` before using it on more than one price.
 *
 * @mixin Price
 */
class PriceResource extends JsonResource
{
	/**
	 * @return array{
	 *     id: int,
	 *     amount: int,
	 *     description: string|null,
	 *     active: bool,
	 *     canDelete: bool,
	 *     created_at: Carbon
	 * }
	 */
	public function toArray(Request $request): array
	{
		return [
			'id'          => $this->id,
			'amount'      => $this->amount,
			'description' => $this->description,
			'active'      => $this->active,
			'canDelete'   => DeletePrice::canExecute($this->resource),
			'created_at'  => $this->created_at,
		];
	}
}
