<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Enum;

/**
 * All is only for a request.
 */
enum Maturity: string
{

	case All = 'ALL';
	case ThreeMonth = 'THREE_MONTH';
	case SixMonth = 'SIX_MONTH';

}
