<?php

declare(strict_types=1);

namespace Domain\Admin\Requests\Catalog;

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
			'is_active'   => ['required', 'boolean'],
			'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
			'serves'      => ['nullable', 'string', 'max:50'],
			'amount'      => ['required', 'integer', 'min:1'],
		];
	}
}
