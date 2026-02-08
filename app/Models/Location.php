<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'name',
        'type',
        'network',
        'wallet_address',
        'notes',
    ];

    protected $casts = [
        'type' => \App\Enums\LocationType::class,
    ];

    public function holdings()
    {
        return $this->hasMany(Holding::class);
    }
}
