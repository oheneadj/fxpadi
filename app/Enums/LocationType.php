<?php

namespace App\Enums;

enum LocationType: string
{
    case WALLET = 'wallet';
    case EXCHANGE = 'exchange';
    case BROKER = 'broker';
}
