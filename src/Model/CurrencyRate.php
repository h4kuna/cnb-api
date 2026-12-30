<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Model;

use h4kuna\CnbApi\Exceptions\ServerResponseException;
use h4kuna\CnbApi\Http\Row;

final readonly class CurrencyRate
{

	/**
	 * @param string $validFor Y-m-d
	 * @param float $rate CZK for the amount
	 */
	private function __construct(
		public string $validFor,
		public int $amount,
		public string $currencyCode,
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
			$row->int('amount'),
			$row->string('currencyCode'),
			$row->float('rate'),
		);
	}

}
