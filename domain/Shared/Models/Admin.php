<?php

declare(strict_types=1);

namespace Domain\Shared\Models;

use Database\Factories\AdminFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Someone who signs in to the admin area, on the `admin` guard. Created with `admin:create`; there
 * is no admin registration.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 */
#[UseFactory(AdminFactory::class)]
class Admin extends Authenticatable
{
	/** @use HasFactory<AdminFactory> */
	use HasFactory;
	use Notifiable;

	/**
	 * @var list<string>
	 */
	protected $fillable = [
		'name',
		'email',
		'password',
	];

	/**
	 * @var list<string>
	 */
	protected $hidden = [
		'password',
		'remember_token',
	];

	/**
	 * @return array<string, string>
	 */
	protected function casts(): array
	{
		return [
			'password' => 'hashed',
		];
	}
}
