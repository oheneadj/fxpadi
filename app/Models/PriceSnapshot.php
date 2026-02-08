<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceSnapshot extends Model
{
    protected $fillable = [
        'asset_id',
        'price',
        'timestamp',
        'source',
    ];

    protected $casts = [
        'price' => 'decimal:8',
        'timestamp' => 'datetime',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }
}
