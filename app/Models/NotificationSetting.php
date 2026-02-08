<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationSetting extends Model
{
    protected $fillable = [
        'user_id',
        'channel',
        'frequency',
        'enabled',
        'config',
        'email_notifications',
        'push_notifications',
    ];

    protected $casts = [
        'channel' => \App\Enums\NotificationChannel::class,
        'frequency' => \App\Enums\NotificationFrequency::class,
        'enabled' => 'boolean',
        'config' => 'array',
        'email_notifications' => 'boolean',
        'push_notifications' => 'boolean',
    ];

    /**
     * Get the user that owns the notification settings
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
