<?php

namespace App\Services;

use App\Models\Transaction;
use Illuminate\Support\Collection;

interface PortfolioCalculatorInterface
{
    public function getTotalValue(): float;
    public function getTodayChange(): array;
    public function groupByAssetClass(): Collection;
    public function groupByLocation(): Collection;
    public function getTopPerformers(int $limit = 5): Collection;
    public function getHealthMetrics(): array;
    public function getPortfolioHistory(int $days = 30): Collection;
    public function updateHoldings(?Transaction $transaction = null): void;
    public function recalculatePortfolioValues(): void;
}
