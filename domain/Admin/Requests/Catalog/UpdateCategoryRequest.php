<?php

declare(strict_types=1);

namespace Domain\Admin\Requests\Catalog;

use Domain\Shared\Models\Category;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
	/**
	 * @return array<string, ValidationRule|array<mixed>|string>
	 */
	public function rules(): array
	{
		/** @var Category $category */
		$category = $this->route('category');

		return [
			'name'        => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category)],
			'description' => ['nullable', 'string', 'max:1000'],
			'position'    => ['sometimes', 'required', 'integer', 'between:1,9999'],
			'is_active'   => ['required', 'boolean'],
		];
	}
}
