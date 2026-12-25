<?php

declare(strict_types=1);

namespace Domain\Admin\Requests\Catalog;

use Domain\Shared\Models\Variant;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * The variant's own fields only: its prices have their own endpoints.
 */
class UpdateVariantRequest extends FormRequest
{
	/**
	 * @return array<string, ValidationRule|array<mixed>|string>
	 */
	public function rules(): array
	{
		/** @var Variant $variant */
		$variant = $this->route('variant');

		return [
			'name'        => [
				'required',
				'string',
				'max:50',
				Rule::unique('variants', 'name')->where('product_id', $variant->product_id)->ignore($variant),
			],
			'description' => ['nullable', 'string', 'max:1000'],
			'is_active'   => ['required', 'boolean'],
		];
	}
}
