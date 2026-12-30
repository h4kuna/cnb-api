<?php declare(strict_types = 1);

/**
 * Run: php example/index.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\HttpFactory;
use h4kuna\CnbApi\ApiClient;
use h4kuna\CnbApi\Enum\Language;
use h4kuna\CnbApi\Enum\Period;

$cnb = new ApiClient(new Client(['timeout' => 15]), new HttpFactory());

echo 'Exchange rates' . PHP_EOL;
foreach ($cnb->exRates()->daily(new DateTime('2026-12-23'), Language::English) as $rate) {
	echo "$rate->amount $rate->currencyCode = $rate->rate CZK" . PHP_EOL;
}

echo PHP_EOL . 'PRIBOR, 3 months' . PHP_EOL;
foreach ($cnb->pribor()->dailyYearTerm(Period::ThreeMonth, 2026) as $pribor) {
	echo "$pribor->validFor: $pribor->pribor %" . PHP_EOL;
}
