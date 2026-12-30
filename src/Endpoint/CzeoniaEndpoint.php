<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Endpoint;

use DateTimeInterface;
use h4kuna\CnbApi\Exceptions\ServerResponseException;
use h4kuna\CnbApi\Http\JsonClient;
use h4kuna\CnbApi\Model\CzeoniaRate;

final readonly class CzeoniaEndpoint
{

	public function __construct(private JsonClient $client)
	{
	}

	/**
	 * @param ?DateTimeInterface $date null is for the last known day
	 * @return ?CzeoniaRate null if there is no data for the day
	 *
	 * @throws ServerResponseException
	 */
	public function daily(?DateTimeInterface $date): ?CzeoniaRate
	{
		return $this->client->item('czeonia/daily', [
			'date' => $date?->format('Y-m-d'),
		], 'czeoniaDaily', CzeoniaRate::fromRow(...));
	}

	/**
	 * @param ?int $year null is for the current year
	 * @return list<CzeoniaRate>
	 *
	 * @throws ServerResponseException
	 */
	public function dailyYear(?int $year): array
	{
		return $this->client->list('czeonia/daily-year', [
			'year' => $year,
		], 'rates', CzeoniaRate::fromRow(...));
	}

}
