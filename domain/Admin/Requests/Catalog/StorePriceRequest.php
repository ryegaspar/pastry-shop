<?php

declare(strict_types=1);

namespace Domain\Admin\Requests\Catalog;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePriceRequest extends FormRequest
{
	/**
	 * @return array<string, ValidationRule|array<mixed>|string>
	 */
	public function rules(): array
	{
		return [
			'amount'      => ['required', 'integer', 'min:1'],
			'description' => ['nullable', 'string', 'max:255'],
			'active'      => ['required', 'boolean'],
		];
	}
}
