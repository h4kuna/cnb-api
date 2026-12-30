<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Model;

use h4kuna\CnbApi\Enum\CurrencyPair;
use h4kuna\CnbApi\Enum\Maturity;
use h4kuna\CnbApi\Exceptions\ServerResponseException;
use h4kuna\CnbApi\Http\Row;

final readonly class ForwardPoint
{

	/**
	 * @param string $validFor Y-m-d, may be older than the requested date
	 */
	private function __construct(
		public string $validFor,
		public CurrencyPair $ccyPair,
		public Maturity $maturity,
		public float $forwardPoints,
	)
	{
	}

	/**
	 * @throws ServerResponseException
	 */
	public static function fromRow(Row $row): self
	{
		return new self(
			$row->string('validFor'),
			$row->enum('ccyPair', CurrencyPair::class),
			$row->enum('maturity', Maturity::class),
			$row->float('forwardPoints'),
		);
	}

}
