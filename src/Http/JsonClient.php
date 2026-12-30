<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Http;

use h4kuna\CnbApi\Exceptions\ServerResponseException;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use function array_map;
use function http_build_query;
use function json_decode;
use const JSON_THROW_ON_ERROR;

final readonly class JsonClient
{

	private const Url = 'https://api.cnb.cz/cnbapi/';

	public function __construct(
		private ClientInterface $httpClient,
		private RequestFactoryInterface $requestFactory,
	)
	{
	}

	/**
	 * @param array<string, int|string|null> $query null is not sent
	 * @param callable(Row): T $factory
	 * @return list<T>
	 *
	 * @template T of object
	 *
	 * @throws ServerResponseException
	 */
	public function list(
		string $path,
		array $query,
		string $key,
		callable $factory,
	): array
	{
		return array_map($factory, $this->get($path, $query)->rows($key));
	}

	/**
	 * @param array<string, int|string|null> $query null is not sent
	 * @param callable(Row): T $factory
	 * @return ?T
	 *
	 * @template T of object
	 *
	 * @throws ServerResponseException
	 */
	public function item(
		string $path,
		array $query,
		string $key,
		callable $factory,
	): ?object
	{
		$row = $this->get($path, $query)->nullableRow($key);
		if ($row === null) {
			return null;
		}

		return $factory($row);
	}

	/**
	 * @param array<string, int|string|null> $query
	 *
	 * @throws ServerResponseException
	 */
	private function get(
		string $path,
		array $query,
	): Row
	{
		$url = self::Url . $path;
		$queryString = http_build_query($query);
		if ($queryString !== '') {
			$url .= "?$queryString";
		}

		$request = $this->requestFactory->createRequest('GET', $url)
			->withHeader('Accept', 'application/json')
			->withHeader('X-Powered-By', 'h4kuna/cnb-api');

		try {
			$response = $this->httpClient->sendRequest($request);
		} catch (ClientExceptionInterface $e) {
			throw ServerResponseException::fromException($e);
		}

		if ($response->getStatusCode() !== 200) {
			throw self::createError($response);
		}

		return self::decode($response);
	}

	/**
	 * @throws ServerResponseException
	 */
	private static function decode(ResponseInterface $response): Row
	{
		try {
			$data = json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);
		} catch (JsonException $e) {
			throw ServerResponseException::fromException($e);
		}

		return Row::fromMixed($data);
	}

	private static function createError(ResponseInterface $response): ServerResponseException
	{
		$statusCode = $response->getStatusCode();
		try {
			$error = self::decode($response);

			return ServerResponseException::forServiceError($error->string('errorCode'), $error->string('description'), $statusCode);
		} catch (ServerResponseException $e) { // e.g. HTML page of a proxy
			return ServerResponseException::forStatusCode($statusCode);
		}
	}

}
