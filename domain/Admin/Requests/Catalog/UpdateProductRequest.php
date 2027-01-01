<?php

declare(strict_types=1);

namespace Domain\Admin\Requests\Catalog;

use Domain\Shared\Models\Product;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * The product's own fields only: its variants and prices have their own endpoints.
 */
class UpdateProductRequest extends FormRequest
{
	/**
	 * @return array<string, ValidationRule|array<mixed>|string>
	 */
	public function rules(): array
	{
		/** @var Product $product */
		$product = $this->route('product');

		return [
			'category_id'  => ['required', 'integer', Rule::exists('categories', 'id')],
			'name'         => ['required', 'string', 'max:150', Rule::unique('products', 'name')->ignore($product)],
			'description'  => ['nullable', 'string', 'max:2000'],
			'position'     => ['sometimes', 'required', 'integer', 'between:1,9999'],
			'is_active'    => ['required', 'boolean'],
			'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'],
			'remove_image' => ['sometimes', 'boolean'],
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
