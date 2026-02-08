<?php

namespace App\Services;

use App\Models\Asset;
use Illuminate\Support\Collection;

interface PriceServiceInterface
{
    public function getCurrentPrice(Asset $asset): ?float;
    public function getPriceHistory(Asset $asset, int $days = 7): Collection;
    public function fetchAllCurrentPrices(): void;
    public function searchAssets(string $query, \App\Enums\AssetType $type): array;
}
