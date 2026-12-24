<?php

declare(strict_types=1);

namespace Domain\Shared\Concerns;

use Closure;
use Domain\Shared\Exceptions\ActionCannotExecuteException;
use RuntimeException;

/**
 * An action that may be blocked. The same rules decide whether it runs (`execute`) and whether the
 * page offers it (`canExecute`). Both take the subclass constructor's arguments.
 */
abstract class Actions
{
	protected static Actions $instance;

	protected ?string $exception = null;
	protected bool $canExecute = false;

	/**
	 * @throws RuntimeException the first blocking rule's own exception, or `ActionCannotExecuteException`
	 */
	public static function execute(): ?static
	{
		if (!static::canExecute(...func_get_args())) {
			$exception = static::$instance->exception;

			if (class_exists($exception) && is_subclass_of($exception, RuntimeException::class)) {
				throw new $exception;
			}

			throw (new ActionCannotExecuteException())->setError($exception);
		}

		return static::$instance->handle();
	}

	public static function canExecute(): bool
	{
		static::$instance = (new static(...func_get_args()))->setException();

		return static::$instance->canExecute;
	}

	protected function setException(): static
	{
		$this->exception = collect($this->rules())
			->filter(fn(bool|Closure $blocked): bool => $blocked instanceof Closure ? $blocked() : $blocked)
			->keys()
			->first();

		$this->canExecute = $this->exception === null;

		return $this;
	}

	abstract protected function handle(): ?static;

	/**
	 * What blocks the action: each value is true when its rule blocks. A key is a name for the rule, or
	 * the class of a `RuntimeException` to throw instead of `ActionCannotExecuteException`.
	 *
	 * @return array<string, bool|Closure(): bool>
	 */
	abstract protected function rules(): array;
}
