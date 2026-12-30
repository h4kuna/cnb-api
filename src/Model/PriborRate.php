<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Model;

use h4kuna\CnbApi\Enum\Period;
use h4kuna\CnbApi\Exceptions\ServerResponseException;
use h4kuna\CnbApi\Http\Row;

final readonly class PriborRate
{

	/**
	 * @param string $validFor Y-m-d, may be older than the requested date
	 * @param ?float $pribid percent, CNB sends null for the recent years
	 * @param float $pribor percent
	 */
	private function __construct(
		public string $validFor,
		public Period $period,
		public ?float $pribid,
		public float $pribor,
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
			$row->enum('period', Period::class),
			$row->nullableFloat('pribid'),
			$row->float('pribor'),
		);
	}

}
