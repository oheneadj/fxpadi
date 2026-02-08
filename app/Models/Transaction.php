<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'asset_id',
        'location_id',
        'type',
        'quantity',
        'price_per_unit',
        'total_cost',
        'fee',
        'transaction_date',
        'notes',
        'cost_basis',
        'realized_pnl',
    ];

    protected $casts = [
        'type' => \App\Enums\TransactionType::class,
        'transaction_date' => 'datetime',
        'quantity' => 'decimal:18',
        'price_per_unit' => 'decimal:18',
        'total_cost' => 'decimal:18',
        'fee' => 'decimal:18',
        'cost_basis' => 'decimal:18',
        'realized_pnl' => 'decimal:18',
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
