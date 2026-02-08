<?php

namespace App\Jobs;

use App\Models\PriceAlert;
use App\Services\PriceServiceInterface;
use App\Services\NotificationServiceInterface;
use App\Enums\PriceAlertCondition;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class CheckPriceAlertsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(PriceServiceInterface $priceService, NotificationServiceInterface $notificationService): void
    {
        /** @var \App\Models\PriceAlert[] $alerts */
        $alerts = PriceAlert::with(['asset', 'user'])
            ->where('enabled', true)
            ->get();

        foreach ($alerts as $alert) {
            try {
                $currentPrice = $priceService->getCurrentPrice($alert->asset);
                $shouldTrigger = false;

                switch ($alert->condition) {
                    case PriceAlertCondition::ABOVE->value:
                    case PriceAlertCondition::ABOVE:
                        if ($currentPrice >= $alert->threshold) {
                            $shouldTrigger = true;
                        }
                        break;
                    case PriceAlertCondition::BELOW->value:
                    case PriceAlertCondition::BELOW:
                        if ($currentPrice <= $alert->threshold) {
                            $shouldTrigger = true;
                        }
                        break;
                }

                if ($shouldTrigger) {
                    // Check if we should throttle (e.g. once every hour)
                    if (!$alert->last_triggered_at || $alert->last_triggered_at->diffInHours(now()) >= 1) {
                        $notificationService->sendPriceAlert($alert->user, $alert, $currentPrice);
                        
                        $alert->update([
                            'last_triggered_at' => now()
                        ]);
                    }
                }
            } catch (\Exception $e) {
                Log::error("Error checking price alert for {$alert->asset->symbol}: " . $e->getMessage());
            }
        }
    }
}
