<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Endpoint;

use DateTimeInterface;
use h4kuna\CnbApi\Enum\Language;
use h4kuna\CnbApi\Exceptions\ServerResponseException;
use h4kuna\CnbApi\Http\JsonClient;
use h4kuna\CnbApi\Model\AverageRate;
use h4kuna\CnbApi\Model\CurrencyRate;
use h4kuna\CnbApi\Model\Rate;

/**
 * Daily exchange rates and their averages, CZK is not included.
 */
final readonly class ExRatesEndpoint
{

	public function __construct(private JsonClient $client)
	{
	}

	/**
	 * @param ?DateTimeInterface $date null is for the last known day
	 * @return list<Rate>
	 *
	 * @throws ServerResponseException
	 */
	public function daily(
		?DateTimeInterface $date,
		Language $language,
	): array
	{
		return $this->client->list('exrates/daily', [
			'date' => $date?->format('Y-m-d'),
			'lang' => $language->value,
		], 'rates', Rate::fromRow(...));
	}

	/**
	 * @param ?DateTimeInterface $month null is for the current month
	 * @return list<CurrencyRate>
	 *
	 * @throws ServerResponseException
	 */
	public function dailyCurrencyMonth(
		string $currency,
		?DateTimeInterface $month,
	): array
	{
		return $this->client->list('exrates/daily-currency-month', [
			'currency' => $currency,
			'yearMonth' => $month?->format('Y-m'),
		], 'rates', CurrencyRate::fromRow(...));
	}

	/**
	 * @param ?int $year null is for the current year
	 * @return list<CurrencyRate>
	 *
	 * @throws ServerResponseException
	 */
	public function dailyYear(?int $year): array
	{
		return $this->client->list('exrates/daily-year', [
			'year' => $year,
		], 'rates', CurrencyRate::fromRow(...));
	}

	/**
	 * @return list<AverageRate>
	 *
	 * @throws ServerResponseException
	 */
	public function monthlyAveragesCurrency(string $currency): array
	{
		return $this->client->list('exrates/monthly-averages-currency', [
			'currency' => $currency,
		], 'averages', AverageRate::fromRow(...));
	}

	/**
	 * @param ?int $year null is for the current year
	 * @return list<AverageRate>
	 *
	 * @throws ServerResponseException
	 */
	public function monthlyAveragesYear(?int $year): array
	{
		return $this->client->list('exrates/monthly-averages-year', [
			'year' => $year,
		], 'averages', AverageRate::fromRow(...));
	}

	/**
	 * @return list<AverageRate>
	 *
	 * @throws ServerResponseException
	 */
	public function monthlyCumulativeAveragesCurrency(string $currency): array
	{
		return $this->client->list('exrates/monthly-cumulative-averages-currency', [
			'currency' => $currency,
		], 'averages', AverageRate::fromRow(...));
	}

	/**
	 * @param ?int $year null is for the current year
	 * @return list<AverageRate>
	 *
	 * @throws ServerResponseException
	 */
	public function monthlyCumulativeAveragesYear(?int $year): array
	{
		return $this->client->list('exrates/monthly-cumulative-averages-year', [
			'year' => $year,
		], 'averages', AverageRate::fromRow(...));
	}

	/**
	 * @return list<AverageRate>
	 *
	 * @throws ServerResponseException
	 */
	public function quarterlyAveragesCurrency(string $currency): array
	{
		return $this->client->list('exrates/quarterly-averages-currency', [
			'currency' => $currency,
		], 'averages', AverageRate::fromRow(...));
	}

	/**
	 * @param ?int $year null is for the current year
	 * @return list<AverageRate>
	 *
	 * @throws ServerResponseException
	 */
	public function quarterlyAveragesYear(?int $year): array
	{
		return $this->client->list('exrates/quarterly-averages-year', [
			'year' => $year,
		], 'averages', AverageRate::fromRow(...));
	}

}
