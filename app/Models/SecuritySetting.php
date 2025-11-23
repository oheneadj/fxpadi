<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecuritySetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'login_alerts',
        'suspicious_activity_alerts',
        'password_change_confirmation',
    ];

    protected $casts = [
        'login_alerts' => 'boolean',
        'suspicious_activity_alerts' => 'boolean',
        'password_change_confirmation' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
