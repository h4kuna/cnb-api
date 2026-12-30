<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Endpoint;

use DateTimeInterface;
use h4kuna\CnbApi\Enum\Period;
use h4kuna\CnbApi\Exceptions\ServerResponseException;
use h4kuna\CnbApi\Http\JsonClient;
use h4kuna\CnbApi\Model\PriborRate;

final readonly class PriborEndpoint
{

	public function __construct(private JsonClient $client)
	{
	}

	/**
	 * @param ?DateTimeInterface $date null is for the last known day
	 * @return list<PriborRate>
	 *
	 * @throws ServerResponseException
	 */
	public function daily(?DateTimeInterface $date): array
	{
		return $this->client->list('pribor/daily', [
			'date' => $date?->format('Y-m-d'),
		], 'pribs', PriborRate::fromRow(...));
	}

	/**
	 * @param ?int $year null is for the current year
	 * @return list<PriborRate>
	 *
	 * @throws ServerResponseException
	 */
	public function dailyYear(?int $year): array
	{
		return $this->client->list('pribor/daily-year', [
			'year' => $year,
		], 'pribs', PriborRate::fromRow(...));
	}

	/**
	 * @param ?int $year null is for the current year
	 * @return list<PriborRate>
	 *
	 * @throws ServerResponseException
	 */
	public function dailyYearTerm(
		Period $period,
		?int $year,
	): array
	{
		return $this->client->list('pribor/daily-year-term', [
			'period' => $period->value,
			'year' => $year,
		], 'pribs', PriborRate::fromRow(...));
	}

}
