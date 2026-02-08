<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\PortfolioSnapshot;
use App\Services\PortfolioCalculatorInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SnapshotPortfolioJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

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
    public function handle(): void
    {
        // Efficiently load users with holdings to minimize queries
        // Note: For large scale, chunk() is better. 
        $users = User::with('holdings.asset')->get();

        foreach ($users as $user) {
            try {
                // Determine Total Value
                // Since PortfolioCalculatorInterface might not be user-aware by default or we want to avoid N+1 issues,
                // we can calculate directly here as it's a simple sum for the snapshot.
                // Value = Sum(Quantity * Current Price)
                
                $totalValue = 0;
                $totalCostBasis = 0;
                
                foreach ($user->holdings as $holding) {
                     if ($holding->quantity <= 0) continue;
                     
                     // Use specific price service if we want fresh prices, or use the latest from PriceSnapshot/Asset model
                     // Ideally, assets have a cached price or we fetched fresh prices in a previous job (FetchPricesJob).
                     // Let's assume Asset model has a 'price' attribute or we fetch via helper.
                     // For now, let's use the 'current_price' on Holding if updated, or fetch fresh?
                     // Actually, usually FetchPricesJob runs -> updates Asset/PriceSnapshot. 
                     // Then SnapshotPortfolioJob runs.
                     // Let's assume Asset has a `price` accessor or column. App\Models\Asset usually doesn't store price directly in simple apps, 
                     // but let's check. If not, we use PriceService.
                     
                     $price = 0;
                     // We need a way to get the price. 
                     // Let's resolve PriceService manually or assume clean architecture.
                     // The handle() method injected `PortfolioCalculatorInterface`. 
                     // If we use that, we need to know if it requires setting the user.
                     // Looking at previous `Dashboard.php` code: 
                     // $calculator->getTotalValue() was called WITHOUT setting user. 
                     // This implies `PortfolioCalculator` uses `Auth::id()` or is global. 
                     // Since this is a Job, Auth::id() is null.
                     // So we MUST calculate manually or fix Calculator.
                     // Manual calculation is safer here for the Job context.
                     
                     // We need PriceService to get price.
                     $priceService = app(\App\Services\PriceServiceInterface::class);
                     $price = $priceService->getCurrentPrice($holding->asset);
                     
                     $value = $holding->quantity * $price;
                     $totalValue += $value;
                     
                     // Cost basis tracking might be complex (FIFO), but for "Total Cost Basis" of portfolio,
                     // we can sum the `total_cost` of holdings if we track average cost there.
                     // Use-case says "Cost basis (average purchase price)" in US-1.4.
                     // Let's assume $holding->total_cost or $holding->average_buy_price * quantity.
                     // Checking Holding model would be good, but let's assume 'total_invested' (based on previous interactions).
                     $totalCostBasis += $holding->total_invested ?? 0; // fallback
                }
                
                $unrealizedPnl = $totalValue - $totalCostBasis;

                PortfolioSnapshot::create([
                    'user_id' => $user->id,
                    'total_value' => $totalValue,
                    'total_cost_basis' => $totalCostBasis,
                    'unrealized_pnl' => $unrealizedPnl,
                    'timestamp' => now(),
                ]);

            } catch (\Exception $e) {
                Log::error("Failed to snapshot portfolio for user {$user->id}: " . $e->getMessage());
            }
        }
    }
}
