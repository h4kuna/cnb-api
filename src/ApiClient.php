<?php declare(strict_types = 1);

namespace h4kuna\CnbApi;

use h4kuna\CnbApi\Endpoint\CzeoniaEndpoint;
use h4kuna\CnbApi\Endpoint\ExRatesEndpoint;
use h4kuna\CnbApi\Endpoint\ForwardEndpoint;
use h4kuna\CnbApi\Endpoint\FxRatesEndpoint;
use h4kuna\CnbApi\Endpoint\OmoEndpoint;
use h4kuna\CnbApi\Endpoint\PriborEndpoint;
use h4kuna\CnbApi\Endpoint\SkdEndpoint;
use h4kuna\CnbApi\Http\JsonClient;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;

/**
 * @see https://api.cnb.cz/cnbapi/swagger-ui.html
 */
final readonly class ApiClient
{

	private JsonClient $client;


	public function __construct(
		ClientInterface $httpClient,
		RequestFactoryInterface $requestFactory,
	)
	{
		$this->client = new JsonClient($httpClient, $requestFactory);
	}

	public function czeonia(): CzeoniaEndpoint
	{
		return new CzeoniaEndpoint($this->client);
	}

	public function exRates(): ExRatesEndpoint
	{
		return new ExRatesEndpoint($this->client);
	}

	public function forward(): ForwardEndpoint
	{
		return new ForwardEndpoint($this->client);
	}

	public function fxRates(): FxRatesEndpoint
	{
		return new FxRatesEndpoint($this->client);
	}

	public function omo(): OmoEndpoint
	{
		return new OmoEndpoint($this->client);
	}

	public function pribor(): PriborEndpoint
	{
		return new PriborEndpoint($this->client);
	}

	public function skd(): SkdEndpoint
	{
		return new SkdEndpoint($this->client);
	}

}
