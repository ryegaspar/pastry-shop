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
			'is_active'    => ['required', 'boolean'],
			'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
			'remove_image' => ['sometimes', 'boolean'],
		];
	}
}
