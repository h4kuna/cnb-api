<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Endpoint;

use DateTimeInterface;
use h4kuna\CnbApi\Exceptions\ServerResponseException;
use h4kuna\CnbApi\Http\JsonClient;
use h4kuna\CnbApi\Model\ShortTermBond;

/**
 * Trades with short-term bonds (SKD).
 */
final readonly class SkdEndpoint
{

	public function __construct(private JsonClient $client)
	{
	}

	/**
	 * @param ?DateTimeInterface $date null is for the last known day
	 * @return list<ShortTermBond>
	 *
	 * @throws ServerResponseException
	 */
	public function daily(?DateTimeInterface $date): array
	{
		return $this->client->list('skd/daily', [
			'date' => $date?->format('Y-m-d'),
		], 'skds', ShortTermBond::fromRow(...));
	}

}
