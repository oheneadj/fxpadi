<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holding extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'asset_id',
        'location_id',
        'quantity',
        'avg_cost',
        'total_invested',
        'current_price',
        'current_value',
        'unrealized_pnl',
    ];

    protected $casts = [
        'quantity' => 'decimal:18',
        'avg_cost' => 'decimal:18',
        'total_invested' => 'decimal:18',
        'current_price' => 'decimal:18',
        'current_value' => 'decimal:18',
        'unrealized_pnl' => 'decimal:18',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
