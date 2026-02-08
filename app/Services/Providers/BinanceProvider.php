<?php

namespace App\Services\Providers;

use App\Models\Asset;
use App\Enums\AssetType;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BinanceProvider implements PriceProviderInterface
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('portfolio.api.binance.base_url', 'https://api.binance.com');
    }

    public function getPrice(Asset $asset): ?float
    {
        if ($asset->type !== AssetType::CRYPTO) {
            return null;
        }

        try {
            // Binance usually uses SYMBOL + USDT for prices
            $symbol = strtoupper($asset->symbol) . 'USDT';
            
            $response = Http::get("{$this->baseUrl}/api/v3/ticker/price", [
                'symbol' => $symbol,
            ]);

            if ($response->successful()) {
                return (float) ($response->json()['price'] ?? null);
            }
        } catch (\Exception $e) {
            Log::error("Binance Price Error: " . $e->getMessage());
        }

        return null;
    }

    public function getHistory(Asset $asset, int $days): array
    {
        // Can be implemented using /api/v3/klines
        return [];
    }

    public function search(string $query, AssetType $type): array
    {
        // Binance search is disabled - CMC provides better search with logos
        // The exchangeInfo endpoint is too slow and doesn't provide useful metadata
        return [];
    }

    public function supports(Asset $asset): bool
    {
        return $asset->type === AssetType::CRYPTO;
    }
}
