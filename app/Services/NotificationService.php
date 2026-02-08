<?php

namespace App\Services;

use App\Models\User;
use App\Models\PriceAlert;
use App\Models\NotificationSetting;
use App\Enums\NotificationChannel;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NotificationService implements NotificationServiceInterface
{
    public function __construct(
        protected MarketDataService $marketDataService,
        protected PortfolioCalculatorInterface $portfolioCalculator // Use Interface!
    ) {}

    /**
     * Send a price alert notification to the user
     */
    public function sendPriceAlert(User $user, PriceAlert $alert, float $currentPrice): void
    {
        $message = sprintf(
            "Price Alert: %s has reached %s %.2f. Current price: %.2f.",
            $alert->asset->symbol,
            $alert->condition,
            $alert->threshold,
            $currentPrice
        );

        $this->notify($user, $message, [], [
            'type' => 'price_alert',
            'asset' => $alert->asset->symbol,
            'price' => $currentPrice
        ]);
    }

    /**
     * Send a daily/weekly digest to the user
     */
    public function sendPortfolioDigest(User $user, string $frequency): void
    {
        // Gather Data
        $globalMarket = $this->marketDataService->getGlobalMarketData();
        $marketOverview = $this->marketDataService->getMarketOverview();
        
        // Note: PortfolioCalculator currently calculates ALL holdings. 
        // Assuming single-user or that we will refine calculator later.
        $totalValue = $this->portfolioCalculator->getTotalValue();
        $topPerformers = $this->portfolioCalculator->getTopPerformers(3); // Top 3

        $portfolioStats = [
            'total_value' => $totalValue,
            'frequency' => $frequency
        ];

        $marketData = [
            'global' => $globalMarket,
            'overview' => $marketOverview
        ];

        // Create Notification
        $notification = new \App\Notifications\DailyDigest($portfolioStats, $marketData, $topPerformers->toArray());
        
        // Send via User's notification system (Laravel's native)
        $user->notify($notification);

        // Also log for audit
        $message = "Sent {$frequency} digest to {$user->email}. Value: \${$totalValue}";
        Log::info($message);
    }

    /**
     * Send a general notification across configured channels
     */
    public function notify(User $user, string $message, array $channels = [], array $data = []): void
    {
        $settings = NotificationSetting::where('user_id', $user->id)
            ->where('enabled', true)
            ->get();

        if ($settings->isEmpty() && empty($channels)) {
            // Default to email if no settings found and no manual channels provided
            $channels = [NotificationChannel::EMAIL];
        } else if (empty($channels)) {
            $channels = $settings->pluck('channel')->toArray();
        }

        foreach ($channels as $channel) {
            $channelValue = ($channel instanceof NotificationChannel) ? $channel->value : $channel;
            
            try {
                switch ($channelValue) {
                    case NotificationChannel::EMAIL->value:
                        $this->sendEmail($user, $message);
                        break;
                    case NotificationChannel::TELEGRAM->value:
                        $this->sendTelegram($user, $message);
                        break;
                    case NotificationChannel::SMS->value:
                        $this->sendSms($user, $message);
                        break;
                }
            } catch (\Exception $e) {
                Log::error("Failed to send notification via {$channelValue}: " . $e->getMessage());
            }
        }
    }

    protected function sendEmail(User $user, string $message): void
    {
        // For now, just logging. In a real app, use a Mailable.
        Log::info("Sending Email to {$user->email}: {$message}");
        // Mail::to($user->email)->send(new \App\Mail\GenericNotification($message));
    }

    protected function sendTelegram(User $user, string $message): void
    {
        // Placeholder for Telegram integration
        Log::info("Sending Telegram to user {$user->id}: {$message}");
    }

    protected function sendSms(User $user, string $message): void
    {
        // Placeholder for SMS integration (Twilio)
        Log::info("Sending SMS to user {$user->id}: {$message}");
    }
}
