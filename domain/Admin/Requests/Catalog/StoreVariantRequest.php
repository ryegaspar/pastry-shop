<?php

declare(strict_types=1);

namespace Domain\Admin\Requests\Catalog;

use Domain\Shared\Models\Product;
use Domain\Shared\Rules\MaxPriceAmount;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * A variant and its first price: `amount` and `price_description` belong to the price.
 */
class StoreVariantRequest extends FormRequest
{
	/**
	 * @return array<string, ValidationRule|array<mixed>|string>
	 */
	public function rules(): array
	{
		/** @var Product $product */
		$product = $this->route('product');

		return [
			'name'              => ['required', 'string', 'max:50', Rule::unique('variants', 'name')->where('product_id', $product->id)],
			'description'       => ['nullable', 'string', 'max:1000'],
			'is_active'         => ['required', 'boolean'],
			'amount'            => ['required', 'integer', 'min:1', new MaxPriceAmount()],
			'price_description' => ['nullable', 'string', 'max:255'],
		];
	}
}
