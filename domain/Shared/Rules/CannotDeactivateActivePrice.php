<?php

declare(strict_types=1);

namespace Domain\Shared\Rules;

use Closure;
use Domain\Shared\Models\Price;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Refuses to switch a variant's active price off, which would leave it without one. Making another of its
 * prices active switches this one off.
 */
class CannotDeactivateActivePrice implements ValidationRule
{
	public function __construct(private readonly Price $price)
	{
	}

	public function validate(string $attribute, mixed $value, Closure $fail): void
	{
		if ($this->price->active && !$value) {
			$fail('Make another price active instead.');
		}
	}
}
