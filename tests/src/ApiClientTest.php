<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Tests;

use Closure;
use DateTimeImmutable;
use Exception;
use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Response;
use h4kuna\CnbApi\ApiClient;
use h4kuna\CnbApi\Enum\AveragePeriod;
use h4kuna\CnbApi\Enum\CurrencyPair;
use h4kuna\CnbApi\Enum\Language;
use h4kuna\CnbApi\Enum\Maturity;
use h4kuna\CnbApi\Enum\Period;
use h4kuna\CnbApi\Exceptions\ServerResponseException;
use h4kuna\CnbApi\Model\CzeoniaRate;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use StrictPhp\HttpClients\Clients\Mock\MockClient;
use function get_object_vars;

final class ApiClientTest extends TestCase
{

	private const Rate = '{"rates":[{"validFor":"2026-12-23","order":246,"country":"Japonsko","currency":"jen","amount":100,"currencyCode":"JPY","rate":14.5}]}';

	private const CurrencyRate = '{"rates":[{"currencyCode":"EUR","amount":1,"validFor":"2026-11-02","rate":24.350}]}';

	private const Average = '{"averages":[{"month":"JAN_TO_MAR","average":24.328,"year":2026,"currencyCode":"EUR","amount":1}]}';

	private const Pribor = '{"pribs":[{"validFor":"2026-12-18","period":"TWO_WEEKS","pribid":null,"pribor":4}]}';

	private const Omo = '{"operations":[{"operationType":"Repo","liquidityImpact":"Stažení","tradeDate":"2026-12-28","settlementDate":"2026-12-29","maturityDate":"2027-01-11","marginalRateInPercent":null,"totalBidVolumeInCZKbln":2.867,"totalNumberOfBids":4,"minimumBidRateInPercent":3.01,"averageBidRateInPercent":3.02,"maximumBidRateInPercent":3.03,"totalAllotedVolumeInCZKbln":2.5,"totalNumberOfAllotedBids":3,"minimumAllotedRateInPercent":3.04,"averageAllotedRateInPercent":3.05,"maximumAllotedRateInPercent":3.06,"allotmentPercentage":100.00}]}';

	private const Forward = '{"forwardPoints":[{"validFor":"2026-12-29","ccyPair":"USD_TO_CZK","maturity":"SIX_MONTH","forwardPoints":-88.40}]}';

	/**
	 * @return array<string, array{Closure(ApiClient): list<object>, string, string, array<string, mixed>}>
	 */
	public static function provideList(): array
	{
		$date = new DateTimeImmutable('2026-12-23 23:30:00');
		$month = new DateTimeImmutable('2026-11-30');

		$rate = ['validFor' => '2026-12-23', 'order' => 246, 'country' => 'Japonsko', 'currency' => 'jen', 'amount' => 100, 'currencyCode' => 'JPY', 'rate' => 14.5];
		$currencyRate = ['validFor' => '2026-11-02', 'amount' => 1, 'currencyCode' => 'EUR', 'rate' => 24.35];
		$average = ['year' => 2026, 'period' => AveragePeriod::JanToMar, 'amount' => 1, 'currencyCode' => 'EUR', 'average' => 24.328];
		$pribor = ['validFor' => '2026-12-18', 'period' => Period::TwoWeeks, 'pribid' => null, 'pribor' => 4.0];
		$forward = ['validFor' => '2026-12-29', 'ccyPair' => CurrencyPair::UsdToCzk, 'maturity' => Maturity::SixMonth, 'forwardPoints' => -88.4];
		$operation = [
			'operationType' => 'Repo',
			'liquidityImpact' => 'Stažení',
			'tradeDate' => '2026-12-28',
			'settlementDate' => '2026-12-29',
			'maturityDate' => '2027-01-11',
			'marginalRateInPercent' => null,
			'totalBidVolumeInCZKbln' => 2.867,
			'totalNumberOfBids' => 4,
			'minimumBidRateInPercent' => 3.01,
			'averageBidRateInPercent' => 3.02,
			'maximumBidRateInPercent' => 3.03,
			'totalAllotedVolumeInCZKbln' => 2.5,
			'totalNumberOfAllotedBids' => 3,
			'minimumAllotedRateInPercent' => 3.04,
			'averageAllotedRateInPercent' => 3.05,
			'maximumAllotedRateInPercent' => 3.06,
			'allotmentPercentage' => 100.0,
		];

		return [
			'exRates daily' => [static fn (ApiClient $api): array => $api->exRates()->daily($date, Language::English), 'exrates/daily?date=2026-12-23&lang=EN', self::Rate, $rate],
			'exRates daily without date' => [static fn (ApiClient $api): array => $api->exRates()->daily(null, Language::Czech), 'exrates/daily?lang=CZ', self::Rate, $rate],
			'exRates dailyCurrencyMonth' => [static fn (ApiClient $api): array => $api->exRates()->dailyCurrencyMonth('EUR', $month), 'exrates/daily-currency-month?currency=EUR&yearMonth=2026-11', self::CurrencyRate, $currencyRate],
			'exRates dailyYear' => [static fn (ApiClient $api): array => $api->exRates()->dailyYear(2026), 'exrates/daily-year?year=2026', self::CurrencyRate, $currencyRate],
			'exRates dailyYear without year' => [static fn (ApiClient $api): array => $api->exRates()->dailyYear(null), 'exrates/daily-year', self::CurrencyRate, $currencyRate],
			'exRates monthlyAveragesCurrency' => [static fn (ApiClient $api): array => $api->exRates()->monthlyAveragesCurrency('EUR'), 'exrates/monthly-averages-currency?currency=EUR', self::Average, $average],
			'exRates monthlyAveragesYear' => [static fn (ApiClient $api): array => $api->exRates()->monthlyAveragesYear(2026), 'exrates/monthly-averages-year?year=2026', self::Average, $average],
			'exRates monthlyCumulativeAveragesCurrency' => [static fn (ApiClient $api): array => $api->exRates()->monthlyCumulativeAveragesCurrency('EUR'), 'exrates/monthly-cumulative-averages-currency?currency=EUR', self::Average, $average],
			'exRates monthlyCumulativeAveragesYear' => [static fn (ApiClient $api): array => $api->exRates()->monthlyCumulativeAveragesYear(2026), 'exrates/monthly-cumulative-averages-year?year=2026', self::Average, $average],
			'exRates quarterlyAveragesCurrency' => [static fn (ApiClient $api): array => $api->exRates()->quarterlyAveragesCurrency('EUR'), 'exrates/quarterly-averages-currency?currency=EUR', self::Average, $average],
			'exRates quarterlyAveragesYear' => [static fn (ApiClient $api): array => $api->exRates()->quarterlyAveragesYear(2026), 'exrates/quarterly-averages-year?year=2026', self::Average, $average],
			'fxRates month' => [static fn (ApiClient $api): array => $api->fxRates()->month($month, Language::Czech), 'fxrates/daily-month?yearMonth=2026-11&lang=CZ', self::Rate, $rate],
			'fxRates currencyRange' => [static fn (ApiClient $api): array => $api->fxRates()->currencyRange('AFN', $month, $date, Language::Czech), 'fxrates/daily-range-currency?currency=AFN&yearMonthFrom=2026-11&yearMonthTo=2026-12&lang=CZ', self::Rate, $rate],
			'fxRates year' => [static fn (ApiClient $api): array => $api->fxRates()->year(2026, Language::Czech), 'fxrates/daily-year?year=2026&lang=CZ', self::Rate, $rate],
			'pribor daily' => [static fn (ApiClient $api): array => $api->pribor()->daily($date), 'pribor/daily?date=2026-12-23', self::Pribor, $pribor],
			'pribor dailyYear' => [static fn (ApiClient $api): array => $api->pribor()->dailyYear(2026), 'pribor/daily-year?year=2026', self::Pribor, $pribor],
			'pribor dailyYearTerm' => [static fn (ApiClient $api): array => $api->pribor()->dailyYearTerm(Period::TwoWeeks, 2026), 'pribor/daily-year-term?period=TWO_WEEKS&year=2026', self::Pribor, $pribor],
			'czeonia dailyYear' => [static fn (ApiClient $api): array => $api->czeonia()->dailyYear(2026), 'czeonia/daily-year?year=2026', '{"rates":[{"validFor":"2026-01-02","volumeInCZKmio":11671,"rate":3.07}]}', ['validFor' => '2026-01-02', 'volumeInCZKmio' => 11_671, 'rate' => 3.07]],
			'omo daily' => [static fn (ApiClient $api): array => $api->omo()->daily($date), 'omo/daily?date=2026-12-23', self::Omo, $operation],
			'omo dailyYear' => [static fn (ApiClient $api): array => $api->omo()->dailyYear(2026), 'omo/daily-year?year=2026', self::Omo, $operation],
			'forward daily' => [static fn (ApiClient $api): array => $api->forward()->daily($date), 'forward/daily?date=2026-12-23', self::Forward, $forward],
			'forward dailyRange' => [static fn (ApiClient $api): array => $api->forward()->dailyRange(CurrencyPair::All, Maturity::SixMonth, $month, $date), 'forward/daily-range-currency-pair-maturity?currencyPair=ALL&maturity=SIX_MONTH&dateFrom=2026-11-30&dateTo=2026-12-23', self::Forward, $forward],
			'skd daily' => [
				static fn (ApiClient $api): array => $api->skd()->daily($date),
				'skd/daily?date=2026-12-23',
				'{"skds":[{"settlementDate":"2026-12-29","isin":"CZ0001007678","issueCode":"20904938","issueName":"SPP 52T 10/04","nominalValueCZK":"1000000","averagePriceToValue":99.33379,"nominalValueOfSettlementCZK":null}]}',
				['settlementDate' => '2026-12-29', 'isin' => 'CZ0001007678', 'issueCode' => '20904938', 'issueName' => 'SPP 52T 10/04', 'nominalValueCZK' => '1000000', 'averagePriceToValue' => 99.33379, 'nominalValueOfSettlementCZK' => null],
			],
		];
	}

	/**
	 * @param Closure(ApiClient): list<object> $call
	 * @param array<string, mixed> $expected
	 */
	#[DataProvider('provideList')]
	public function testList(
		Closure $call,
		string $url,
		string $body,
		array $expected,
	): void
	{
		$items = $call(self::createApi(new MockClient(static function (RequestInterface $request) use ($url, $body): Response {
			self::assertSame('GET', $request->getMethod());
			self::assertSame("https://api.cnb.cz/cnbapi/$url", (string) $request->getUri());
			self::assertSame('h4kuna/cnb-api', $request->getHeaderLine('X-Powered-By'));

			return new Response(200, [], $body);
		})));

		self::assertCount(1, $items);
		self::assertSame($expected, get_object_vars($items[0]));
	}

	public function testCzeoniaDaily(): void
	{
		$rate = self::createApi(new MockClient(static function (RequestInterface $request): Response {
			self::assertSame('https://api.cnb.cz/cnbapi/czeonia/daily', (string) $request->getUri());

			return new Response(200, [], '{"czeoniaDaily":{"validFor":"2026-12-28","volumeInCZKmio":14279,"rate":3.63}}');
		}))->czeonia()->daily(null);

		self::assertInstanceOf(CzeoniaRate::class, $rate);
		self::assertSame(['validFor' => '2026-12-28', 'volumeInCZKmio' => 14_279, 'rate' => 3.63], (array) $rate);
	}

	public function testDayWithoutData(): void
	{
		$date = new DateTimeImmutable('1980-01-01');

		self::assertNull(self::createApi(new MockClient(new Response(200, [], '{"czeoniaDaily":null}')))->czeonia()->daily($date));
		self::assertSame([], self::createApi(new MockClient(new Response(200, [], '{"rates":[]}')))->exRates()->daily($date, Language::Czech));
	}

	/**
	 * @return list<array{int, string, string, int}>
	 */
	public static function provideError(): array
	{
		return [
			[400, '{"description":"Field: date","errorCode":"VALIDATION_ERROR"}', 'VALIDATION_ERROR: Field: date', 400],
			[503, '<html>', 'The service responded with HTTP status 503.', 503],
			[500, '{}', 'The service responded with HTTP status 500.', 500],
			[200, '<html>', 'Syntax error', 4],
			[200, '"foo"', 'Expected object in response, got string.', 0],
			[200, '{}', 'The response contains missing or invalid value "pribs".', 0],
			[200, '{"pribs":["foo"]}', 'Expected object in response, got string.', 0],
			[200, '{"pribs":[{"period":"ONE_DAY","pribid":null,"pribor":4.0}]}', 'The response contains missing or invalid value "validFor".', 0],
			[200, '{"pribs":[{"validFor":20261218,"period":"ONE_DAY","pribid":null,"pribor":4.0}]}', 'The response contains missing or invalid value "validFor".', 0],
			[200, '{"pribs":[{"validFor":"2026-12-18","period":"FOO","pribid":null,"pribor":4.0}]}', 'The response contains missing or invalid value "period".', 0],
			[200, '{"pribs":[{"validFor":"2026-12-18","period":"ONE_DAY","pribid":null,"pribor":"4"}]}', 'The response contains missing or invalid value "pribor".', 0],
			[200, '{"pribs":[{"validFor":"2026-12-18","period":"ONE_DAY","pribid":null,"pribor":null}]}', 'The response contains missing or invalid value "pribor".', 0],
		];
	}

	#[DataProvider('provideError')]
	public function testError(
		int $statusCode,
		string $body,
		string $message,
		int $code,
	): void
	{
		$pribor = self::createApi(new MockClient(new Response($statusCode, [], $body)))->pribor();

		$this->expectException(ServerResponseException::class);
		$this->expectExceptionMessage($message);
		$this->expectExceptionCode($code);

		$pribor->daily(null);
	}

	public function testInvalidInteger(): void
	{
		$czeonia = self::createApi(new MockClient(new Response(200, [], '{"czeoniaDaily":{"validFor":"2026-12-28","volumeInCZKmio":1.5,"rate":3.63}}')))->czeonia();

		$this->expectException(ServerResponseException::class);
		$this->expectExceptionMessage('The response contains missing or invalid value "volumeInCZKmio".');

		$czeonia->daily(null);
	}

	public function testConnectionError(): void
	{
		$pribor = self::createApi(new MockClient(static function (): never {
			throw new class ('Timeout') extends Exception implements ClientExceptionInterface {

			};
		}))->pribor();

		$this->expectException(ServerResponseException::class);
		$this->expectExceptionMessage('Timeout');

		$pribor->daily(null);
	}

	private static function createApi(ClientInterface $client): ApiClient
	{
		return new ApiClient($client, new HttpFactory());
	}

}
