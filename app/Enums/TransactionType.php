<?php

namespace App\Enums;

enum TransactionType: string
{
    case BUY = 'buy';
    case SELL = 'sell';
}
