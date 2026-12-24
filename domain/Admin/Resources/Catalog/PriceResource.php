<?php

declare(strict_types=1);

namespace Domain\Admin\Resources\Catalog;

use Domain\Shared\Models\Price;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

/**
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
			'created_at'  => $this->created_at,
		];
	}
}
