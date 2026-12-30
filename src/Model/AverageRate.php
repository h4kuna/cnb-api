<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Model;

use h4kuna\CnbApi\Enum\AveragePeriod;
use h4kuna\CnbApi\Exceptions\ServerResponseException;
use h4kuna\CnbApi\Http\Row;

final readonly class AverageRate
{

	/**
	 * @param float $average CZK for the amount
	 */
	private function __construct(
		public int $year,
		public AveragePeriod $period,
		public int $amount,
		public string $currencyCode,
		public float $average,
	)
	{
	}

	/**
	 * @throws ServerResponseException
	 */
	public static function fromRow(Row $row): self
	{
		return new self(
			$row->int('year'),
			$row->enum('month', AveragePeriod::class),
			$row->int('amount'),
			$row->string('currencyCode'),
			$row->float('average'),
		);
	}

}
