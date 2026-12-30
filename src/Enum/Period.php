<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Enum;

enum Period: string
{

	case OneDay = 'ONE_DAY';
	case OneWeek = 'ONE_WEEK';
	case TwoWeeks = 'TWO_WEEKS';
	case OneMonth = 'ONE_MONTH';
	case TwoMonth = 'TWO_MONTH';
	case ThreeMonth = 'THREE_MONTH';
	case SixMonth = 'SIX_MONTH';
	case NineMonth = 'NINE_MONTH';
	case OneYear = 'ONE_YEAR';

}
