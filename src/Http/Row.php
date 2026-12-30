<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Http;

use BackedEnum;
use h4kuna\CnbApi\Exceptions\ServerResponseException;
use function get_debug_type;
use function is_array;
use function is_float;
use function is_int;
use function is_string;

/**
 * Typed access to one decoded JSON object.
 */
final readonly class Row
{

	/**
	 * @param array<mixed> $data
	 */
	private function __construct(private array $data)
	{
	}

	/**
	 * @throws ServerResponseException
	 */
	public static function fromMixed(mixed $data): self
	{
		if (is_array($data) === false) {
			throw ServerResponseException::forUnexpectedType(get_debug_type($data));
		}

		return new self($data);
	}

	/**
	 * @throws ServerResponseException
	 */
	public function string(string $name): string
	{
		return $this->nullableString($name) ?? throw ServerResponseException::forInvalidValue($name);
	}

	/**
	 * @throws ServerResponseException
	 */
	public function nullableString(string $name): ?string
	{
		$value = $this->value($name);
		if ($value === null) {
			return null;
		}

		if (is_string($value) === false) {
			throw ServerResponseException::forInvalidValue($name);
		}

		return $value;
	}

	/**
	 * @throws ServerResponseException
	 */
	public function int(string $name): int
	{
		$value = $this->value($name);
		if (is_int($value) === false) {
			throw ServerResponseException::forInvalidValue($name);
		}

		return $value;
	}

	/**
	 * @throws ServerResponseException
	 */
	public function float(string $name): float
	{
		return $this->nullableFloat($name) ?? throw ServerResponseException::forInvalidValue($name);
	}

	/**
	 * @throws ServerResponseException
	 */
	public function nullableFloat(string $name): ?float
	{
		$value = $this->value($name);
		if ($value === null) {
			return null;
		}

		if (is_int($value)) {
			return (float) $value;
		}

		if (is_float($value) === false) {
			throw ServerResponseException::forInvalidValue($name);
		}

		return $value;
	}

	/**
	 * @param class-string<T> $class
	 * @return T
	 *
	 * @template T of BackedEnum
	 *
	 * @throws ServerResponseException
	 */
	public function enum(
		string $name,
		string $class,
	): BackedEnum
	{
		return $class::tryFrom($this->string($name)) ?? throw ServerResponseException::forInvalidValue($name);
	}

	/**
	 * @throws ServerResponseException
	 */
	public function nullableRow(string $name): ?self
	{
		$value = $this->value($name);
		if ($value === null) {
			return null;
		}

		return self::fromMixed($value);
	}

	/**
	 * @return list<self>
	 *
	 * @throws ServerResponseException
	 */
	public function rows(string $name): array
	{
		$value = $this->value($name);
		if (is_array($value) === false) {
			throw ServerResponseException::forInvalidValue($name);
		}

		$rows = [];
		foreach ($value as $row) {
			$rows[] = self::fromMixed($row);
		}

		return $rows;
	}

	private function value(string $name): mixed
	{
		return $this->data[$name] ?? null;
	}

}
