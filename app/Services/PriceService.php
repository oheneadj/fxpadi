<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\PriceSnapshot;
use App\Services\Providers\PriceProviderInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class PriceService implements PriceServiceInterface
{
    protected array $providers = [];

    public function __construct(array $providers = [])
    {
        $this->providers = $providers;
    }

    public function getCurrentPrice(Asset $asset): ?float
    {
        $cacheKey = "price_{$asset->symbol}_{$asset->network}";
        $ttl = config("portfolio.price_cache_ttl.{$asset->type->value}", 300);

        return Cache::remember($cacheKey, $ttl, function () use ($asset) {
            foreach ($this->providers as $provider) {
                if ($provider->supports($asset)) {
                    $price = $provider->getPrice($asset);
                    if ($price) {
                        return (float) $price;
                    }
                }
            }
            return null;
        });
    }

    public function getPriceHistory(Asset $asset, int $days = 7): Collection
    {
        return PriceSnapshot::where('asset_id', $asset->id)
            ->where('timestamp', '>=', now()->subDays($days))
            ->orderBy('timestamp', 'asc')
            ->get();
    }

    public function fetchAllCurrentPrices(): void
    {
        Asset::all()->each(function ($asset) {
            $price = $this->getCurrentPrice($asset);
            if ($price) {
                PriceSnapshot::create([
                    'asset_id' => $asset->id,
                    'price' => $price,
                    'timestamp' => now(),
                    'source' => 'scheduled_task',
                ]);
            }
        });
    }

    public function searchAssets(string $query, \App\Enums\AssetType $type): array
    {
        $results = [];
        foreach ($this->providers as $provider) {
            // We need a dummy asset of the correct type to check if provider supports it
            // or we just let providers decide in search()
            $results = array_merge($results, $provider->search($query, $type));
        }

        // De-duplicate if multiple providers return same symbol
        $unique = [];
        foreach ($results as $item) {
            $key = "{$item['symbol']}_{$item['type']->value}";
            if (!isset($unique[$key])) {
                $unique[$key] = $item;
            }
        }

        return array_values($unique);
    }
}
