<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\NotificationServiceInterface;
use App\Enums\NotificationFrequency;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendPortfolioDigestJob implements ShouldQueue
{
    use Queueable;

    protected string $frequency;

    /**
     * Create a new job instance.
     */
    public function __construct(string $frequency = 'daily')
    {
        $this->frequency = $frequency;
    }

    /**
     * Execute the job.
     */
    public function handle(NotificationServiceInterface $notificationService): void
    {
        $users = User::all(); // In a large app, we would chunk or filter by subscription

        foreach ($users as $user) {
            try {
                $notificationService->sendPortfolioDigest($user, $this->frequency);
            } catch (\Exception $e) {
                Log::error("Failed to send {$this->frequency} digest to user {$user->id}: " . $e->getMessage());
            }
        }
    }
}
