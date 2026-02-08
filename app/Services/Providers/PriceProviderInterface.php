<?php

namespace App\Services\Providers;

use App\Models\Asset;

interface PriceProviderInterface
{
    public function getPrice(Asset $asset): ?float;
    public function getHistory(Asset $asset, int $days): array;
    public function search(string $query, \App\Enums\AssetType $type): array;
    public function supports(Asset $asset): bool;
}
