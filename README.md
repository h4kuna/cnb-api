# CNB API

[![Downloads this Month](https://img.shields.io/packagist/dm/h4kuna/cnb-api.svg)](https://packagist.org/packages/h4kuna/cnb-api)
[![Latest Stable Version](https://poser.pugx.org/h4kuna/cnb-api/v/stable?format=flat)](https://packagist.org/packages/h4kuna/cnb-api)

PHP client for the [JSON API](https://api.cnb.cz/cnbapi/swagger-ui.html) of the Czech National Bank (ČNB). It covers all endpoints and returns typed objects.

Do you want to convert currencies? Use [h4kuna/exchange](https://github.com/h4kuna/exchange), it is built on this library and has a cache.

## Installation

Any PSR-18 client and PSR-17 factory can be used, e.g. Guzzle.

```bash
composer require h4kuna/cnb-api guzzlehttp/guzzle
```

## Usage

```php
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\HttpFactory;
use h4kuna\CnbApi\ApiClient;
use h4kuna\CnbApi\Enum\Language;
use h4kuna\CnbApi\Enum\Period;

$cnb = new ApiClient(new Client(['timeout' => 15]), new HttpFactory());

foreach ($cnb->exRates()->daily(new DateTime('2026-12-23'), Language::English) as $rate) {
	echo "$rate->amount $rate->currencyCode = $rate->rate CZK" . PHP_EOL;
}

foreach ($cnb->pribor()->dailyYearTerm(Period::ThreeMonth, 2026) as $pribor) {
	echo "$pribor->validFor: $pribor->pribor %" . PHP_EOL;
}
```

`null` instead of a date, month or year means the current one.

| Method | Data | Endpoints |
|---|---|---|
| [exRates()](src/Endpoint/ExRatesEndpoint.php) | daily exchange rates, their monthly, cumulative and quarterly averages | `daily`, `dailyCurrencyMonth`, `dailyYear`, `monthlyAveragesCurrency`, `monthlyAveragesYear`, `monthlyCumulativeAveragesCurrency`, `monthlyCumulativeAveragesYear`, `quarterlyAveragesCurrency`, `quarterlyAveragesYear` |
| [fxRates()](src/Endpoint/FxRatesEndpoint.php) | rates of other currencies, published once a month | `month`, `currencyRange`, `year` |
| [pribor()](src/Endpoint/PriborEndpoint.php) | PRIBOR | `daily`, `dailyYear`, `dailyYearTerm` |
| [czeonia()](src/Endpoint/CzeoniaEndpoint.php) | CZEONIA | `daily`, `dailyYear` |
| [omo()](src/Endpoint/OmoEndpoint.php) | open market operations | `daily`, `dailyYear` |
| [forward()](src/Endpoint/ForwardEndpoint.php) | forward points | `daily`, `dailyRange` |
| [skd()](src/Endpoint/SkdEndpoint.php) | trades with short-term bonds | `daily` |

## Good to know

- `daily()` returns the last data known on the requested day, check `validFor`. On a weekend it is a day before.
- If there is no data, the list is empty and `czeonia()->daily()` returns `null`.
- Dates are strings in the format `Y-m-d`. The date in a request is sent as it is, without conversion of the time zone.
- CZK is not in the rates.
- The responses are not cached and the timeout is up to your HTTP client.

## Errors

Every failure throws [ServerResponseException](src/Exceptions/ServerResponseException.php), which implements `Psr\Http\Client\ClientExceptionInterface`: the connection failed, the API refused the request or the response is broken. The code is the HTTP status, if there is one.

## Development

```bash
composer install
composer qa
```

Tests in `tests/src/E2E` call the real API.
