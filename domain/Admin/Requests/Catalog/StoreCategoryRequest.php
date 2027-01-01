<?php

declare(strict_types=1);

namespace Domain\Admin\Requests\Catalog;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
{
	/**
	 * @return array<string, ValidationRule|array<mixed>|string>
	 */
	public function rules(): array
	{
		return [
			'name'        => ['required', 'string', 'max:100', Rule::unique('categories', 'name')],
			'description' => ['nullable', 'string', 'max:1000'],
			'position'    => ['nullable', 'integer', 'between:1,9999'],
			'is_active'   => ['required', 'boolean'],
		];
	}
}
