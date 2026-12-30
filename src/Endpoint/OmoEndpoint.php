<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Endpoint;

use DateTimeInterface;
use h4kuna\CnbApi\Exceptions\ServerResponseException;
use h4kuna\CnbApi\Http\JsonClient;
use h4kuna\CnbApi\Model\MarketOperation;

/**
 * Open market operations.
 */
final readonly class OmoEndpoint
{

	public function __construct(private JsonClient $client)
	{
	}

	/**
	 * @param ?DateTimeInterface $date null is for the last known day
	 * @return list<MarketOperation>
	 *
	 * @throws ServerResponseException
	 */
	public function daily(?DateTimeInterface $date): array
	{
		return $this->client->list('omo/daily', [
			'date' => $date?->format('Y-m-d'),
		], 'operations', MarketOperation::fromRow(...));
	}

	/**
	 * @param ?int $year null is for the current year
	 * @return list<MarketOperation>
	 *
	 * @throws ServerResponseException
	 */
	public function dailyYear(?int $year): array
	{
		return $this->client->list('omo/daily-year', [
			'year' => $year,
		], 'operations', MarketOperation::fromRow(...));
	}

}
