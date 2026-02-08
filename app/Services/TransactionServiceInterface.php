<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Support\Collection;

interface TransactionServiceInterface
{
    public function createTransaction(array $data): Transaction;
    public function deleteTransaction(Transaction $transaction): bool;
    public function getTransactionHistory(array $filters = []): Collection;
}
