<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Model;

use h4kuna\CnbApi\Exceptions\ServerResponseException;
use h4kuna\CnbApi\Http\Row;

final readonly class ShortTermBond
{

	/**
	 * @param string $settlementDate Y-m-d
	 * @param ?string $isin null for old bonds
	 * @param ?float $averagePriceToValue percent of the nominal value, old bonds have the price in CZK
	 */
	private function __construct(
		public string $settlementDate,
		public ?string $isin,
		public string $issueCode,
		public string $issueName,
		public string $nominalValueCZK,
		public ?float $averagePriceToValue,
		public ?float $nominalValueOfSettlementCZK,
	)
	{
	}

	/**
	 * @throws ServerResponseException
	 */
	public static function fromRow(Row $row): self
	{
		return new self(
			$row->string('settlementDate'),
			$row->nullableString('isin'),
			$row->string('issueCode'),
			$row->string('issueName'),
			$row->string('nominalValueCZK'),
			$row->nullableFloat('averagePriceToValue'),
			$row->nullableFloat('nominalValueOfSettlementCZK'),
		);
	}

}
