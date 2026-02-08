<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\Holding;
use App\Models\Transaction;
use App\Enums\TransactionType;
use App\Models\PortfolioSnapshot;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PortfolioCalculator implements PortfolioCalculatorInterface
{
    protected PriceServiceInterface $priceService;

    public function __construct(PriceServiceInterface $priceService)
    {
        $this->priceService = $priceService;
    }

    public function getTotalValue(): float
    {
        return (float) Holding::where('user_id', Auth::id())->sum('current_value');
    }

    public function getTodayChange(): array
    {
        // For real implementation, we would compare current total value with yesterday's snapshot
        $yesterday = PortfolioSnapshot::where('user_id', Auth::id())
            ->whereDate('timestamp', '<', now()->today())
            ->latest('timestamp')
            ->first();

        $current = $this->getTotalValue();
        
        if (!$yesterday || $yesterday->total_value == 0) {
             return [
                'amount' => 0.0,
                'percent' => 0.0,
            ];
        }

        $diff = $current - $yesterday->total_value;
        $percent = ($diff / $yesterday->total_value) * 100;

        return [
            'amount' => $diff,
            'percent' => $percent,
        ];
    }

    public function groupByAssetClass(): Collection
    {
        return Holding::where('user_id', Auth::id())
            ->with('asset')
            ->get()
            ->groupBy(fn($h) => $h->asset->type->value)
            ->map(fn($group) => $group->sum('current_value'));
    }

    public function groupByLocation(): Collection
    {
        return Holding::where('user_id', Auth::id())
            ->with(['location', 'asset'])
            ->get()
            ->groupBy(fn($h) => $h->location->name)
            ->map(fn($group) => $group->sum('current_value'));
    }

    public function updateHoldings(?Transaction $transaction = null): void
    {
        DB::transaction(function () use ($transaction) {
            if ($transaction) {
                $this->updateSingleHolding($transaction->asset_id, $transaction->location_id);
            } else {
                Holding::all()->each(function ($holding) {
                    $this->updateSingleHolding($holding->asset_id, $holding->location_id);
                });
            }
        });
    }

    public function recalculatePortfolioValues(): void
    {
         // 1. Get all unique assets in holdings
         $assetIds = Holding::where('user_id', Auth::id())->pluck('asset_id')->unique();
         $assets = Asset::whereIn('id', $assetIds)->get();
         
         // 2. Fetch fresh prices for all assets (this might still be slow if many assets, but better than per holding)
         // In a real app, you'd batch this or use a price cache that's updated via background job
         $prices = [];
         foreach ($assets as $asset) {
             $prices[$asset->id] = $this->priceService->getCurrentPrice($asset);
         }

         // 3. Update all holdings with new prices
         $holdings = Holding::where('user_id', Auth::id())->get();
         
         foreach ($holdings as $holding) {
             $currentPrice = $prices[$holding->asset_id] ?? $holding->current_price;
             $currentValue = $holding->quantity * $currentPrice;
             $unrealizedPnl = $currentValue - $holding->total_invested;
             
             $holding->update([
                 'current_price' => $currentPrice,
                 'current_value' => $currentValue,
                 'unrealized_pnl' => $unrealizedPnl
             ]);
         }
         
         // 4. Create a snapshot after update
         $totalValue = $holdings->sum('current_value');
         if ($totalValue > 0) {
             PortfolioSnapshot::create([
                 'user_id' => Auth::id(),
                 'total_value' => $totalValue,
                 'timestamp' => now()
             ]);
         }
    }

    protected function updateSingleHolding(int $assetId, int $locationId): void
    {
        $asset = Asset::find($assetId);
        $location = \App\Models\Location::find($locationId); // Needed for user_id
        
        if (!$location) return; // Basic safety

        $transactions = Transaction::where('asset_id', $assetId)
            ->where('location_id', $locationId)
            ->get();

        $quantity = 0;
        $totalInvested = 0;

        foreach ($transactions as $tx) {
            if ($tx->type === TransactionType::BUY) {
                $quantity += (float) $tx->quantity;
                $totalInvested += (float) $tx->total_cost + (float) $tx->fee;
            } else {
                $quantity -= (float) $tx->quantity;
                // For realized P&L tracking, we would need a more complex cost basis logic (FIFO/WAC)
                // Here we'll just subtract from total invested using current avg cost
                $avgCost = $quantity > 0 ? ($totalInvested / ($quantity + (float) $tx->quantity)) : 0;
                $totalInvested -= (float) $tx->quantity * $avgCost;
            }
        }

        $avgCost = $quantity > 0 ? ($totalInvested / $quantity) : 0;
        // Use existing current price if available to avoid external call during transaction update
        // or fetch fresh. Here we fetch fresh to ensure accuracy on transaction.
        $currentPrice = $this->priceService->getCurrentPrice($asset);
        $currentValue = $quantity * ($currentPrice ?? 0);
        $unrealizedPnl = $currentValue - $totalInvested;

        Holding::updateOrCreate(
            ['asset_id' => $assetId, 'location_id' => $locationId],
            [
                'user_id' => $location->user_id, // Ensure user_id is set
                'quantity' => $quantity,
                'avg_cost' => $avgCost,
                'total_invested' => $totalInvested,
                'current_price' => $currentPrice,
                'current_value' => $currentValue,
                'unrealized_pnl' => $unrealizedPnl,
            ]
        );
    }

    public function getTopPerformers(int $limit = 5): Collection
    {
        return Holding::with('asset')
            ->where('user_id', Auth::id())
            ->where('quantity', '>', 0)
            ->orderByDesc('unrealized_pnl') // Optimisation: sort by DB column
            ->take($limit)
            ->get()
            ->map(function ($holding) {
                // Calculate P&L % for display
                $pnl = $holding->unrealized_pnl;
                $totalInvested = $holding->total_invested;
                $pnlPercent = $totalInvested > 0 ? ($pnl / $totalInvested) * 100 : 0;

                $holding->pnl_percent = $pnlPercent;
                $holding->pnl_amount = $pnl;
                
                return $holding;
            });
    }

    public function getPortfolioHistory(int $days = 30): Collection
    {
        return PortfolioSnapshot::where('user_id', Auth::id())
            ->where('timestamp', '>=', now()->subDays($days))
            ->orderBy('timestamp')
            ->get();
    }

    public function getHealthMetrics(): array
    {
        // Optimization: Fetch only needed columns or aggregations if possible
        $holdings = Holding::where('user_id', Auth::id())
            ->where('quantity', '>', 0)
            ->with('asset')
            ->orderByDesc('current_value')
            ->get();
            
        if ($holdings->isEmpty()) {
            return [
                'concentration_top_1' => 0,
                'concentration_top_3' => 0,
                'asset_count' => 0,
                'sector_count' => 0,
                'status' => 'Empty',
            ];
        }

        $totalValue = $holdings->sum('current_value');
        if ($totalValue <= 0) return [];

        $top1 = $holdings->first()->current_value;
        $top3 = $holdings->take(3)->sum('current_value');
        
        $sectors = $holdings->pluck('asset.type')->unique()->count();

        $c1 = ($top1 / $totalValue) * 100;
        $c3 = ($top3 / $totalValue) * 100;

        $status = 'Good';
        if ($c1 > 50 || $c3 > 80) $status = 'High Risk';
        elseif ($c1 > 30 || $c3 > 60) $status = 'Moderate Risk';

        return [
            'concentration_top_1' => round($c1, 2),
            'concentration_top_3' => round($c3, 2),
            'asset_count' => $holdings->count(),
            'sector_count' => $sectors,
            'status' => $status,
        ];
    }
}
