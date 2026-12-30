<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Model;

use h4kuna\CnbApi\Exceptions\ServerResponseException;
use h4kuna\CnbApi\Http\Row;

final readonly class Rate
{

	/**
	 * @param string $validFor Y-m-d, may be older than the requested date
	 * @param int $order serial number of the rate list in the year
	 * @param string $currency name of the currency
	 * @param float $rate CZK for the amount
	 */
	private function __construct(
		public string $validFor,
		public int $order,
		public string $country,
		public string $currency,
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
			$row->int('order'),
			$row->string('country'),
			$row->string('currency'),
			$row->int('amount'),
			$row->string('currencyCode'),
			$row->float('rate'),
		);
	}

}
