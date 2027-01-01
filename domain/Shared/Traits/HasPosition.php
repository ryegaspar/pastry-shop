<?php

declare(strict_types=1);

namespace Domain\Shared\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Puts a new row last when it is created without a position: one after the highest position among its
 * siblings, or 1 when it is the first.
 */
trait HasPosition
{
	public static function bootHasPosition(): void
	{
		static::creating(function (Model $model): void {
			// Stops at 9999, the highest position the admin forms accept.
			$model->position ??= min((int) $model->positionSiblings()->max('position') + 1, 9999);
		});
	}

	/**
	 * The rows this one is ordered among. Override it to narrow them, such as to one category.
	 *
	 * @return Builder<static>
	 */
	protected function positionSiblings(): Builder
	{
		return static::query();
	}
}
