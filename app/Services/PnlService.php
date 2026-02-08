<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\Asset;
use App\Models\Location;
use App\Enums\TransactionType;
use Illuminate\Support\Facades\DB;

class PnlService
{
    /**
     * Calculate Realized P&L for a Sell transaction using FIFO.
     * 
     * @param Transaction $sellTransaction The sell transaction being created
     * @return array ['realized_pnl' => float, 'cost_basis' => float]
     */
    public function calculateRealizedPnl(Transaction $sellTransaction): array
    {
        if ($sellTransaction->type !== TransactionType::SELL) {
            return ['realized_pnl' => 0, 'cost_basis' => 0];
        }

        // Get all prior BUY transactions for this asset & location, ordered by date (FIFO)
        $buys = Transaction::where('asset_id', $sellTransaction->asset_id)
            // .where('location_id', $sellTransaction->location_id) // Depending on if we track cost basis per location or globally. Usually per wallet/location or global. Requirements say "Track historical ownership". Let's assume Global FIFO for now or Per Location? "US-2.2: ...system can track my cost basis..." "US-7.1: ...track assets across multiple platforms". 
            // Tax rules usually imply Global or Per Wallet. Let's stick to Per Location for now as it's simpler to track wallet specific P&L.
            // Actually, for a portfolio tracker, Per Location is safer to avoid confusion if moving funds results in weird P&L. 
            // But if I transfer 1 BTC from Binance to Ledger, and then sell from Ledger, I need the original cost basis. 
            // Transfers are not yet implemented Use-Cases.
            // Let's stick to Location-based FIFO for simplicity.
            ->where('location_id', $sellTransaction->location_id)
            ->where('type', TransactionType::BUY)
            ->where('transaction_date', '<=', $sellTransaction->transaction_date)
            ->orderBy('transaction_date', 'asc')
            ->get();

        $qtyToSell = $sellTransaction->quantity;
        $totalCostBasis = 0;
        
        // We need to track how much of each buy has been "used" by previous sells.
        // This is complex without a separate "lots" table.
        // Simplified approach: 
        // 1. Calculate total buy quantity and total sell quantity prior to this sell.
        // 2. Identify which "buy" tranches are still available.
        
        // Get all previous sells
        $previousSellsQty = Transaction::where('asset_id', $sellTransaction->asset_id)
             ->where('location_id', $sellTransaction->location_id)
             ->where('type', TransactionType::SELL)
             ->where('id', '!=', $sellTransaction->id) // Exclude self if updating
             ->where('transaction_date', '<=', $sellTransaction->transaction_date) // This is tricky with timestamps.
             ->sum('quantity');

        $remainingToSkip = $previousSellsQty;
        
        foreach ($buys as $buy) {
            if ($qtyToSell <= 0) break;

            $buyQty = $buy->quantity;

            // If this buy lot is already fully consumed by previous sells
            if ($remainingToSkip >= $buyQty) {
                $remainingToSkip -= $buyQty;
                continue;
            }

            // Available quantity in this lot
            $availableQty = $buyQty - $remainingToSkip;
            $remainingToSkip = 0; // consumed the skip buffer

            // How much we take from this lot
            $take = min($availableQty, $qtyToSell);
            
            $costPerUnit = $buy->price_per_unit; // Average cost logic could include fees: ($buy->total_cost / $buy->quantity)
            $totalCostBasis += $take * $costPerUnit;
            
            $qtyToSell -= $take;
        }
        
        // If we sold more than we have recorded buys for (e.g. data import error), the cost basis for the remainder is 0.
        
        $sellValue = $sellTransaction->total_cost; // This includes fees? Usually Revenue = Qty * Price. Net Proceeds = Revenue - Fee.
        // Transaction model: total_cost = (qty * price) + fee. For SELL, is total_cost the proceeds?
        // Usually for SELL: Total Received. 
        // Let's assume Transaction Model stores 'total_cost' as "Value of transaction".  
        // For BUY: You pay 1000.  For SELL: You receive 1200.
        // Re-checking Requirements US-2.1: "Can enter quantity, price per unit, and total cost". 
        // Let's calculate Proceeds = (Qty * Price) - Fee. 
        $proceeds = ($sellTransaction->quantity * $sellTransaction->price_per_unit) - $sellTransaction->fee;
        
        $realizedPnl = $proceeds - $totalCostBasis;

        return [
            'realized_pnl' => $realizedPnl,
            'cost_basis' => $totalCostBasis
        ];
    }
}
