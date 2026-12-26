<?php

declare(strict_types=1);

namespace Domain\Shared\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Caps a price sent in cents, and names the limit in dollars, as the forms ask for it.
 */
class MaxPriceAmount implements ValidationRule
{
	private const int MAX_CENTS = 99_999_999;

	public function validate(string $attribute, mixed $value, Closure $fail): void
	{
		if (is_numeric($value) && $value > self::MAX_CENTS) {
			$fail('The price can be at most $999,999.99.');
		}
	}
}
