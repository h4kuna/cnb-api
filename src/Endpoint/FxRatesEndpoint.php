<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Endpoint;

use DateTimeInterface;
use h4kuna\CnbApi\Enum\Language;
use h4kuna\CnbApi\Exceptions\ServerResponseException;
use h4kuna\CnbApi\Http\JsonClient;
use h4kuna\CnbApi\Model\Rate;

/**
 * Rates of other currencies, they are published once at the end of a month.
 */
final readonly class FxRatesEndpoint
{

	public function __construct(private JsonClient $client)
	{
	}

	/**
	 * @param ?DateTimeInterface $month null is for the current month
	 * @return list<Rate>
	 *
	 * @throws ServerResponseException
	 */
	public function month(
		?DateTimeInterface $month,
		Language $language,
	): array
	{
		return $this->client->list('fxrates/daily-month', [
			'yearMonth' => $month?->format('Y-m'),
			'lang' => $language->value,
		], 'rates', Rate::fromRow(...));
	}

	/**
	 * @param ?DateTimeInterface $monthFrom null is for the current month
	 * @param ?DateTimeInterface $monthTo null is for the current month
	 * @return list<Rate>
	 *
	 * @throws ServerResponseException
	 */
	public function currencyRange(
		string $currency,
		?DateTimeInterface $monthFrom,
		?DateTimeInterface $monthTo,
		Language $language,
	): array
	{
		return $this->client->list('fxrates/daily-range-currency', [
			'currency' => $currency,
			'yearMonthFrom' => $monthFrom?->format('Y-m'),
			'yearMonthTo' => $monthTo?->format('Y-m'),
			'lang' => $language->value,
		], 'rates', Rate::fromRow(...));
	}

	/**
	 * @param ?int $year null is for the current year
	 * @return list<Rate>
	 *
	 * @throws ServerResponseException
	 */
	public function year(
		?int $year,
		Language $language,
	): array
	{
		return $this->client->list('fxrates/daily-year', [
			'year' => $year,
			'lang' => $language->value,
		], 'rates', Rate::fromRow(...));
	}

}
