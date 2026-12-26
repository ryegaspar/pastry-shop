<?php

declare(strict_types=1);

namespace Domain\Admin\Requests\Catalog;

use Domain\Shared\Models\Price;
use Domain\Shared\Rules\CannotDeactivateActivePrice;
use Domain\Shared\Rules\MaxPriceAmount;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePriceRequest extends FormRequest
{
	/**
	 * @return array<string, ValidationRule|array<mixed>|string>
	 */
	public function rules(): array
	{
		/** @var Price $price */
		$price = $this->route('price');

		return [
			'amount'      => ['required', 'integer', 'min:1', new MaxPriceAmount()],
			'description' => ['nullable', 'string', 'max:255'],
			'active'      => ['required', 'boolean', new CannotDeactivateActivePrice($price)],
		];
	}
}
