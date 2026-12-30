<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Tests\E2E;

use Closure;
use DateTimeImmutable;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\HttpFactory;
use h4kuna\CnbApi\ApiClient;
use h4kuna\CnbApi\Enum\CurrencyPair;
use h4kuna\CnbApi\Enum\Language;
use h4kuna\CnbApi\Enum\Maturity;
use h4kuna\CnbApi\Enum\Period;
use h4kuna\CnbApi\Exceptions\ServerResponseException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ApiClientTest extends TestCase
{

	/**
	 * @return array<string, array{Closure(ApiClient): list<object>, int}>
	 */
	public static function provideHistory(): array
	{
		$date = new DateTimeImmutable('2022-12-21');
		$month = new DateTimeImmutable('2022-11-30');

		return [
			'skd daily without isin' => [static fn (ApiClient $api): array => $api->skd()->daily(new DateTimeImmutable('2004-06-15')), 4],
			'exRates daily' => [static fn (ApiClient $api): array => $api->exRates()->daily($date, Language::Czech), 32],
			'exRates dailyCurrencyMonth' => [static fn (ApiClient $api): array => $api->exRates()->dailyCurrencyMonth('EUR', $month), 21],
			'exRates monthlyAveragesCurrency' => [static fn (ApiClient $api): array => $api->exRates()->monthlyAveragesCurrency('DEM'), 132],
			'exRates monthlyCumulativeAveragesCurrency' => [static fn (ApiClient $api): array => $api->exRates()->monthlyCumulativeAveragesCurrency('DEM'), 132],
			'exRates quarterlyAveragesCurrency' => [static fn (ApiClient $api): array => $api->exRates()->quarterlyAveragesCurrency('DEM'), 44],
			'fxRates currencyRange' => [static fn (ApiClient $api): array => $api->fxRates()->currencyRange('AFN', new DateTimeImmutable('2022-09-01'), $month, Language::English), 3],
			'pribor daily' => [static fn (ApiClient $api): array => $api->pribor()->daily($date), 9],
			'forward dailyRange' => [static fn (ApiClient $api): array => $api->forward()->dailyRange(CurrencyPair::EurToCzk, Maturity::SixMonth, $date, $date), 1],
		];
	}

	/**
	 * @param Closure(ApiClient): list<object> $call
	 */
	#[DataProvider('provideHistory')]
	public function testHistory(
		Closure $call,
		int $count,
	): void
	{
		self::assertCount($count, $call(self::createApi()));
	}

	/**
	 * @return array<string, array{Closure(ApiClient): list<object>}>
	 */
	public static function provideNotEmpty(): array
	{
		return [
			'exRates dailyYear' => [static fn (ApiClient $api): array => $api->exRates()->dailyYear(2022)],
			'exRates monthlyAveragesYear' => [static fn (ApiClient $api): array => $api->exRates()->monthlyAveragesYear(2022)],
			'exRates monthlyCumulativeAveragesYear' => [static fn (ApiClient $api): array => $api->exRates()->monthlyCumulativeAveragesYear(2022)],
			'exRates quarterlyAveragesYear' => [static fn (ApiClient $api): array => $api->exRates()->quarterlyAveragesYear(2022)],
			'fxRates month' => [static fn (ApiClient $api): array => $api->fxRates()->month(new DateTimeImmutable('2022-11-30'), Language::Czech)],
			'fxRates year' => [static fn (ApiClient $api): array => $api->fxRates()->year(2022, Language::Czech)],
			'pribor dailyYear' => [static fn (ApiClient $api): array => $api->pribor()->dailyYear(2022)],
			'pribor dailyYearTerm' => [static fn (ApiClient $api): array => $api->pribor()->dailyYearTerm(Period::ThreeMonth, 2022)],
			'czeonia dailyYear' => [static fn (ApiClient $api): array => $api->czeonia()->dailyYear(2022)],
			'omo daily' => [static fn (ApiClient $api): array => $api->omo()->daily(null)],
			'omo dailyYear' => [static fn (ApiClient $api): array => $api->omo()->dailyYear(2022)],
			'forward daily' => [static fn (ApiClient $api): array => $api->forward()->daily(null)],
			'skd daily' => [static fn (ApiClient $api): array => $api->skd()->daily(null)],
		];
	}

	/**
	 * @param Closure(ApiClient): list<object> $call
	 */
	#[DataProvider('provideNotEmpty')]
	public function testNotEmpty(Closure $call): void
	{
		self::assertNotSame([], $call(self::createApi()));
	}

	public function testCzeonia(): void
	{
		self::assertSame('2022-12-21', self::createApi()->czeonia()->daily(new DateTimeImmutable('2022-12-21'))?->validFor);
		self::assertNull(self::createApi()->czeonia()->daily(new DateTimeImmutable('1980-01-01')));
	}

	public function testValidationError(): void
	{
		$exRates = self::createApi()->exRates();

		$this->expectException(ServerResponseException::class);
		$this->expectExceptionMessage('VALIDATION_ERROR: ');
		$this->expectExceptionCode(400);

		$exRates->dailyYear(-1);
	}

	private static function createApi(): ApiClient
	{
		return new ApiClient(new Client(['timeout' => 30]), new HttpFactory());
	}

}
