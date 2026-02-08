<?php

namespace App\Enums;

enum NotificationFrequency: string
{
    case REALTIME = 'realtime';
    case DAILY = 'daily';
    case WEEKLY = 'weekly';
}
