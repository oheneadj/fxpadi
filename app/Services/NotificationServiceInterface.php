<?php

namespace App\Services;

use App\Models\User;
use App\Models\PriceAlert;

interface NotificationServiceInterface
{
    /**
     * Send a price alert notification to the user
     */
    public function sendPriceAlert(User $user, PriceAlert $alert, float $currentPrice): void;

    /**
     * Send a daily/weekly digest to the user
     */
    public function sendPortfolioDigest(User $user, string $frequency): void;

    /**
     * Send a general notification across configured channels
     */
    public function notify(User $user, string $message, array $channels = [], array $data = []): void;
}
