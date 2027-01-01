<?php

declare(strict_types=1);

namespace Domain\Admin\Requests\Catalog;

use Domain\Shared\Rules\MaxPriceAmount;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
	/**
	 * @return array<string, ValidationRule|array<mixed>|string>
	 */
	public function rules(): array
	{
		return [
			'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
			'name'        => ['required', 'string', 'max:150', Rule::unique('products', 'name')],
			'description' => ['nullable', 'string', 'max:2000'],
			'position'    => ['nullable', 'integer', 'between:1,9999'],
			'is_active'   => ['required', 'boolean'],
			'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'],
			'amount'      => ['required', 'integer', 'min:1', new MaxPriceAmount()],
		];
	}

	/**
	 * @return array<string, string>
	 */
	public function messages(): array
	{
		return [
			'image.dimensions' => 'The image can be at most 6000 pixels wide and 6000 pixels tall.',
		];
	}
}
