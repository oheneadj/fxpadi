<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceAlert extends Model
{
    protected $fillable = [
        'user_id',
        'asset_id',
        'condition',
        'threshold',
        'enabled',
        'last_triggered_at',
    ];

    protected $casts = [
        'condition' => \App\Enums\PriceAlertCondition::class,
        'threshold' => 'decimal:8',
        'enabled' => 'boolean',
        'last_triggered_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
