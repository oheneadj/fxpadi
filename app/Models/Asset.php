<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;
    protected $fillable = [
        'symbol',
        'name',
        'type',
        'network',
        'coingecko_id',
        'cmc_id',
        'contract_address',
        'logo_url',
    ];

    protected $casts = [
        'type' => \App\Enums\AssetType::class,
    ];
}
