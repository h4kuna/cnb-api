<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Model;

use h4kuna\CnbApi\Exceptions\ServerResponseException;
use h4kuna\CnbApi\Http\Row;

final readonly class CzeoniaRate
{

	/**
	 * @param string $validFor Y-m-d, may be older than the requested date
	 * @param float $rate percent
	 */
	private function __construct(
		public string $validFor,
		public int $volumeInCZKmio,
		public float $rate,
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
			$row->int('volumeInCZKmio'),
			$row->float('rate'),
		);
	}

}
