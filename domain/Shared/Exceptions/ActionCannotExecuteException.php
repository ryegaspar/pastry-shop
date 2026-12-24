<?php

declare(strict_types=1);

namespace Domain\Shared\Exceptions;

use RuntimeException;

/**
 * Thrown by an `Actions` class when one of its rules blocks it. `getError()` is that rule's key.
 */
class ActionCannotExecuteException extends RuntimeException
{
	protected string $error = '';

	public function __construct()
	{
		parent::__construct('Action cannot be executed');
	}

	public function getError(): string
	{
		return $this->error;
	}

	public function setError(string $error): static
	{
		$this->error = $error;

		return $this;
	}
}
