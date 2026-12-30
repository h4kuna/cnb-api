<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Enum;

/**
 * A month, a cumulative period since January or a quarter. JanToMar is also the first quarter.
 */
enum AveragePeriod: string
{

	case Jan = 'JAN';
	case Feb = 'FEB';
	case Mar = 'MAR';
	case Apr = 'APR';
	case May = 'MAY';
	case Jun = 'JUN';
	case Jul = 'JUL';
	case Aug = 'AUG';
	case Sep = 'SEP';
	case Oct = 'OCT';
	case Nov = 'NOV';
	case Dec = 'DEC';
	case JanToFeb = 'JAN_TO_FEB';
	case JanToMar = 'JAN_TO_MAR';
	case JanToApr = 'JAN_TO_APR';
	case JanToMay = 'JAN_TO_MAY';
	case JanToJun = 'JAN_TO_JUN';
	case JanToJul = 'JAN_TO_JUL';
	case JanToAug = 'JAN_TO_AUG';
	case JanToSep = 'JAN_TO_SEP';
	case JanToOct = 'JAN_TO_OCT';
	case JanToNov = 'JAN_TO_NOV';
	case JanToDec = 'JAN_TO_DEC';
	case AprToJun = 'APR_TO_JUN';
	case JulToSep = 'JUL_TO_SEP';
	case OctToDec = 'OCT_TO_DEC';

}
