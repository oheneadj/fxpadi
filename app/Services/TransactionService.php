<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TransactionService implements TransactionServiceInterface
{
    protected PortfolioCalculatorInterface $calculator;

    public function __construct(PortfolioCalculatorInterface $calculator)
    {
        $this->calculator = $calculator;
    }

    public function createTransaction(array $data): Transaction
    {
        return DB::transaction(function () use ($data) {
            if (!isset($data['user_id'])) {
                $data['user_id'] = \Illuminate\Support\Facades\Auth::id();
            }
            $transaction = Transaction::create($data);
            
            // Trigger holding update
            $this->calculator->updateHoldings($transaction);
            
            return $transaction;
        });
    }

    public function deleteTransaction(Transaction $transaction): bool
    {
        return DB::transaction(function () use ($transaction) {
            $assetId = $transaction->asset_id;
            $locationId = $transaction->location_id;
            
            $deleted = $transaction->delete();
            
            if ($deleted) {
                // Trigger full update for this asset/location pair to ensure consistency
                $this->calculator->updateHoldings(); 
            }
            
            return $deleted;
        });
    }

    public function getTransactionHistory(array $filters = []): Collection
    {
        $query = Transaction::with(['asset', 'location'])->orderBy('transaction_date', 'desc');

        if (isset($filters['asset_id'])) {
            $query->where('asset_id', $filters['asset_id']);
        }

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        return $query->get();
    }
}
