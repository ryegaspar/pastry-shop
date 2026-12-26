<?php

declare(strict_types=1);

namespace Domain\Shared\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Fills the model's slug from its name when the row is created, and never again, so a rename keeps
 * the old URL. A taken slug gets `-2`, `-3` and so on, the base trimmed so the result still fits the
 * length limit.
 */
trait HasSlug
{
	public static function bootHasSlug(): void
	{
		static::creating(function (Model $model): void {
			$model->{static::slugTarget()} = $model->generateSlug();
		});
	}

	protected static function slugTarget(): string
	{
		return 'slug';
	}

	protected static function slugSource(): string
	{
		return 'name';
	}

	protected static function slugLength(): int
	{
		return 72;
	}

	protected function generateSlug(): string
	{
		$base = Str::limit(Str::slug((string) $this->{static::slugSource()}), static::slugLength(), '');
		// Uses the model's name, such as "product", when nothing in the name can go in a URL.
		$base = $base !== '' ? $base : Str::kebab(class_basename($this));
		$slug = $base;
		$number = 2;

		while (static::query()->where(static::slugTarget(), $slug)->exists()) {
			$suffix = "-{$number}";
			$slug = rtrim(Str::limit($base, static::slugLength() - strlen($suffix), ''), '-') . $suffix;
			$number++;
		}

		return $slug;
	}
}
