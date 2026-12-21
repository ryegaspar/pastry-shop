<?php

declare(strict_types=1);

namespace Domain\Shared\Models;

use Database\Factories\CustomerFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Someone with an account on the public area, on the `web` guard. Registers themselves and
 * verifies their email. Rename it when the project has a better word (Client, Member, …): the
 * class, the `customers` table, provider and password broker, and the `customer` shared prop.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 */
#[UseFactory(CustomerFactory::class)]
class Customer extends Authenticatable implements MustVerifyEmail
{
	/** @use HasFactory<CustomerFactory> */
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
			'email_verified_at' => 'datetime',
			'password'          => 'hashed',
		];
	}
}
