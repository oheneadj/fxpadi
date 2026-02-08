<?php

namespace App\Enums;

enum AssetType: string
{
    case CRYPTO = 'crypto';
    case STOCK = 'stock';
    case METAL = 'metal';
}
