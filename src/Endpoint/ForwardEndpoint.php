<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Endpoint;

use DateTimeInterface;
use h4kuna\CnbApi\Enum\CurrencyPair;
use h4kuna\CnbApi\Enum\Maturity;
use h4kuna\CnbApi\Exceptions\ServerResponseException;
use h4kuna\CnbApi\Http\JsonClient;
use h4kuna\CnbApi\Model\ForwardPoint;

final readonly class ForwardEndpoint
{

	public function __construct(private JsonClient $client)
	{
	}

	/**
	 * @param ?DateTimeInterface $date null is for the last known day
	 * @return list<ForwardPoint>
	 *
	 * @throws ServerResponseException
	 */
	public function daily(?DateTimeInterface $date): array
	{
		return $this->client->list('forward/daily', [
			'date' => $date?->format('Y-m-d'),
		], 'forwardPoints', ForwardPoint::fromRow(...));
	}

	/**
	 * @param ?DateTimeInterface $dateTo null is for today
	 * @return list<ForwardPoint>
	 *
	 * @throws ServerResponseException
	 */
	public function dailyRange(
		CurrencyPair $currencyPair,
		Maturity $maturity,
		DateTimeInterface $dateFrom,
		?DateTimeInterface $dateTo,
	): array
	{
		return $this->client->list('forward/daily-range-currency-pair-maturity', [
			'currencyPair' => $currencyPair->value,
			'maturity' => $maturity->value,
			'dateFrom' => $dateFrom->format('Y-m-d'),
			'dateTo' => $dateTo?->format('Y-m-d'),
		], 'forwardPoints', ForwardPoint::fromRow(...));
	}

}
