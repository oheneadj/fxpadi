<?php

namespace App\Enums;

enum PriceAlertCondition: string
{
    case ABOVE = 'above';
    case BELOW = 'below';
    case PERCENT_CHANGE = 'percent_change';
}
