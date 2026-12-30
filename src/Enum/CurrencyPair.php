<?php declare(strict_types = 1);

namespace h4kuna\CnbApi\Enum;

/**
 * All is only for a request.
 */
enum CurrencyPair: string
{

	case All = 'ALL';
	case EurToCzk = 'EUR_TO_CZK';
	case UsdToCzk = 'USD_TO_CZK';

}
