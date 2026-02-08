<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class MarketDataService
{
    protected string $baseUrl = 'https://api.coingecko.com/api/v3';

    /**
     * Get global market data (BTC dominance, etc.)
     */
    public function getGlobalMarketData(): array
    {
        return Cache::remember('market_global', 3600, function () {
            try {
                // Using Coingecko Public API (Rate limited, but okay for daily digest)
                $response = Http::get("{$this->baseUrl}/global");
                
                if ($response->successful()) {
                    $data = $response->json('data');
                    return [
                        'btc_dominance' => $data['market_cap_percentage']['btc'] ?? 0,
                        'eth_dominance' => $data['market_cap_percentage']['eth'] ?? 0,
                        'market_cap_change_24h' => $data['market_cap_change_percentage_24h_usd'] ?? 0,
                    ];
                }
            } catch (\Exception $e) {
                Log::error('Failed to fetch global market data: ' . $e->getMessage());
            }

            return [
                'btc_dominance' => 0,
                'eth_dominance' => 0,
                'market_cap_change_24h' => 0,
            ];
        });
    }

    /**
     * Get trending assets
     */
    public function getTrendingAssets(): array
    {
        return Cache::remember('market_trending', 3600, function () {
            try {
                $response = Http::get("{$this->baseUrl}/search/trending");
                
                if ($response->successful()) {
                    $data = $response->json('coins');
                    // Transform to simple array
                    return array_map(function ($item) {
                        return [
                            'name' => $item['item']['name'],
                            'symbol' => $item['item']['symbol'],
                            'thumb' => $item['item']['thumb'],
                            'rank' => $item['item']['market_cap_rank'],
                        ];
                    }, array_slice($data, 0, 5));
                }
            } catch (\Exception $e) {
                Log::error('Failed to fetch trending assets: ' . $e->getMessage());
            }

            return [];
        });
    }

    /**
     * Get market overview (Key indices/assets)
     */
    public function getMarketOverview(): array
    {
        return Cache::remember('market_overview', 600, function () {
            // Fetch BTC, ETH prices
            try {
                $response = Http::get("{$this->baseUrl}/simple/price", [
                    'ids' => 'bitcoin,ethereum',
                    'vs_currencies' => 'usd',
                    'include_24hr_change' => 'true'
                ]);

                if ($response->successful()) {
                    return $response->json();
                }
            } catch (\Exception $e) {
                Log::error('Failed to fetch market overview: ' . $e->getMessage());
            }
            
            return [];
        });
    }
}
