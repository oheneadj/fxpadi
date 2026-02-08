<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioSnapshot extends Model
{
    protected $fillable = [
        'user_id',
        'total_value',
        'total_cost_basis',
        'unrealized_pnl',
        'timestamp',
    ];

    protected $casts = [
        'total_value' => 'decimal:2',
        'total_cost_basis' => 'decimal:2',
        'unrealized_pnl' => 'decimal:2',
        'timestamp' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
