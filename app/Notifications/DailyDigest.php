<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\SlackMessage;

class DailyDigest extends Notification implements ShouldQueue
{
    use Queueable;

    protected array $portfolioStats;
    protected array $marketData;
    protected array $topMovers;

    /**
     * Create a new notification instance.
     */
    public function __construct(array $portfolioStats, array $marketData, array $topMovers)
    {
        $this->portfolioStats = $portfolioStats;
        $this->marketData = $marketData;
        $this->topMovers = $topMovers;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail']; // Can add 'slack', 'telegram' later
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $totalValue = number_format($this->portfolioStats['total_value'], 2);
        
        $msg = (new MailMessage)
                    ->subject('Daily Portfolio Digest - ' . now()->format('M d, Y'))
                    ->greeting("Hello {$notifiable->name}!")
                    ->line("Your portfolio value is currently **\${$totalValue}**.");

        // Market Overview
        $msg->line('## Market Overview');
        if (!empty($this->marketData['global'])) {
            $btcDom = number_format($this->marketData['global']['btc_dominance'], 1);
            $msg->line("- BTC Dominance: {$btcDom}%");
        }
        
        if (!empty($this->marketData['overview']['bitcoin'])) {
            $btcPrice = number_format($this->marketData['overview']['bitcoin']['usd']);
            $btcChange = number_format($this->marketData['overview']['bitcoin']['usd_24h_change'], 2);
            $msg->line("- Bitcoin: \${$btcPrice} ({$btcChange}%)");
        }

        // Top Movers
        $msg->line('## Your Top Movers');
        foreach ($this->topMovers as $mover) {
             $change = number_format($mover->pnl_percent, 2);
             $direction = $mover->pnl_percent >= 0 ? '+' : '';
             $msg->line("- **{$mover->asset->symbol}**: {$direction}{$change}%");
        }

        $msg->action('View Full Portfolio', url('/dashboard'));

        return $msg;
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'daily_digest',
            'data' => $this->portfolioStats
        ];
    }
}
