<?php

namespace App\Services\Providers;

use App\Models\Asset;
use App\Enums\AssetType;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AlphaVantageProvider implements PriceProviderInterface
{
    protected string $baseUrl;
    protected ?string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('portfolio.api.alphavantage.base_url');
        $this->apiKey = config('portfolio.api.alphavantage.key');
    }

    public function getPrice(Asset $asset): ?float
    {
        if ($asset->type !== AssetType::STOCK) {
            return null;
        }

        try {
            $response = Http::get("{$this->baseUrl}/query", [
                'function' => 'GLOBAL_QUOTE',
                'symbol' => $asset->symbol,
                'apikey' => $this->apiKey,
            ]);

            if ($response->successful()) {
                $data = $response->json()['Global Quote'] ?? [];
                return (float) ($data['05. price'] ?? null);
            }
        } catch (\Exception $e) {
            Log::error("AlphaVantage Error: " . $e->getMessage());
        }

        return null;
    }

    public function getHistory(Asset $asset, int $days): array
    {
        // Simple implementation for daily history
        try {
            $response = Http::get("{$this->baseUrl}/query", [
                'function' => 'TIME_SERIES_DAILY',
                'symbol' => $asset->symbol,
                'apikey' => $this->apiKey,
            ]);

            if ($response->successful()) {
                $data = $response->json()['Time Series (Daily)'] ?? [];
                // AlphaVantage returns a lot of data, we just need the last N days
                return array_slice($data, 0, $days, true);
            }
        } catch (\Exception $e) {
            Log::error("AlphaVantage History Error: " . $e->getMessage());
        }

        return [];
    }

    public function search(string $query, AssetType $type): array
    {
        if ($type === AssetType::CRYPTO) {
            return [];
        }

        try {
            $response = Http::get("{$this->baseUrl}/query", [
                'function' => 'SYMBOL_SEARCH',
                'keywords' => $query,
                'apikey' => $this->apiKey,
            ]);

            if ($response->successful()) {
                $matches = $response->json()['bestMatches'] ?? [];
                return array_map(function ($match) use ($type) {
                    return [
                        'name' => $match['2. name'],
                        'symbol' => $match['1. symbol'],
                        'external_id' => $match['1. symbol'],
                        'logo_url' => null, // AlphaVantage free tier doesn't provide logos easily
                        'type' => $type,
                    ];
                }, array_slice($matches, 0, 10));
            }
        } catch (\Exception $e) {
            Log::error("AlphaVantage Search Error: " . $e->getMessage());
        }

        return [];
    }

    public function supports(Asset $asset): bool
    {
        return $asset->type === AssetType::STOCK;
    }
}
