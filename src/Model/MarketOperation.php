<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Model;

use h4kuna\CnbApi\Exceptions\ServerResponseException;
use h4kuna\CnbApi\Http\Row;

final readonly class MarketOperation
{

	/**
	 * @param string $operationType in Czech, e.g. Repo
	 * @param string $liquidityImpact in Czech, e.g. Stažení
	 * @param string $tradeDate Y-m-d
	 * @param string $settlementDate Y-m-d
	 * @param string $maturityDate Y-m-d
	 */
	private function __construct(
		public string $operationType,
		public string $liquidityImpact,
		public string $tradeDate,
		public string $settlementDate,
		public string $maturityDate,
		public ?float $marginalRateInPercent,
		public float $totalBidVolumeInCZKbln,
		public int $totalNumberOfBids,
		public float $minimumBidRateInPercent,
		public float $averageBidRateInPercent,
		public float $maximumBidRateInPercent,
		public float $totalAllotedVolumeInCZKbln,
		public int $totalNumberOfAllotedBids,
		public float $minimumAllotedRateInPercent,
		public float $averageAllotedRateInPercent,
		public float $maximumAllotedRateInPercent,
		public ?float $allotmentPercentage,
	)
	{
	}

	/**
	 * @throws ServerResponseException
	 */
	public static function fromRow(Row $row): self
	{
		return new self(
			$row->string('operationType'),
			$row->string('liquidityImpact'),
			$row->string('tradeDate'),
			$row->string('settlementDate'),
			$row->string('maturityDate'),
			$row->nullableFloat('marginalRateInPercent'),
			$row->float('totalBidVolumeInCZKbln'),
			$row->int('totalNumberOfBids'),
			$row->float('minimumBidRateInPercent'),
			$row->float('averageBidRateInPercent'),
			$row->float('maximumBidRateInPercent'),
			$row->float('totalAllotedVolumeInCZKbln'),
			$row->int('totalNumberOfAllotedBids'),
			$row->float('minimumAllotedRateInPercent'),
			$row->float('averageAllotedRateInPercent'),
			$row->float('maximumAllotedRateInPercent'),
			$row->nullableFloat('allotmentPercentage'),
		);
	}

}
