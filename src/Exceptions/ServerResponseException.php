<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Exceptions;

use Psr\Http\Client\ClientExceptionInterface;
use RuntimeException;
use Throwable;
use function sprintf;

final class ServerResponseException extends RuntimeException implements ClientExceptionInterface
{

	private function __construct(
		string $message,
		int $code,
		?Throwable $previous,
	)
	{
		parent::__construct($message, $code, $previous);
	}

	public static function fromException(Throwable $exception): self
	{
		return new self($exception->getMessage(), (int) $exception->getCode(), $exception);
	}

	public static function forStatusCode(int $statusCode): self
	{
		return new self(sprintf('The service responded with HTTP status %d.', $statusCode), $statusCode, null);
	}

	public static function forServiceError(
		string $error,
		string $description,
		int $statusCode,
	): self
	{
		return new self("$error: $description", $statusCode, null);
	}

	public static function forInvalidValue(string $name): self
	{
		return new self(sprintf('The response contains missing or invalid value "%s".', $name), 0, null);
	}

	public static function forUnexpectedType(string $type): self
	{
		return new self(sprintf('Expected object in response, got %s.', $type), 0, null);
	}

}
