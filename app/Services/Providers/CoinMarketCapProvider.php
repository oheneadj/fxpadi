<?php

namespace App\Services\Providers;

use App\Models\Asset;
use App\Enums\AssetType;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CoinMarketCapProvider implements PriceProviderInterface
{
    protected string $baseUrl;
    protected ?string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('portfolio.api.coinmarketcap.base_url');
        $this->apiKey = config('portfolio.api.coinmarketcap.key');
    }

    public function getPrice(Asset $asset): ?float
    {
        if ($asset->type !== AssetType::CRYPTO || (!$asset->cmc_id && !$asset->symbol)) {
            return null;
        }

        try {
            $params = ['convert' => 'USD'];

            if ($asset->cmc_id) {
                $params['id'] = $asset->cmc_id;
            } else {
                $params['symbol'] = $asset->symbol;
            }

            $response = Http::withHeaders([
                'X-CMC_PRO_API_KEY' => $this->apiKey,
            ])->get("{$this->baseUrl}/cryptocurrency/quotes/latest", $params);

            if ($response->successful()) {
                $data = $response->json()['data'];
                if ($asset->cmc_id) {
                    return (float) ($data[$asset->cmc_id]['quote']['USD']['price'] ?? null);
                } else {
                    return (float) ($data[$asset->symbol][0]['quote']['USD']['price'] ?? null);
                }
            }
        } catch (\Exception $e) {
            Log::error("CMC Price Error: " . $e->getMessage());
        }

        return null;
    }

    public function getHistory(Asset $asset, int $days): array
    {
        return [];
    }

    public function search(string $query, AssetType $type): array
    {
        if ($type !== AssetType::CRYPTO) {
            return [];
        }

        try {
            $query = trim($query);
            $coins = [];
            
            // Check if query looks like a contract address
            $isContractAddress = preg_match('/^0x[a-fA-F0-9]{40}$/', $query) || 
                                 preg_match('/^[a-zA-Z0-9]{32,64}$/', $query);
            
            if ($isContractAddress) {
                $response = Http::withHeaders([
                    'X-CMC_PRO_API_KEY' => $this->apiKey,
                ])->get("{$this->baseUrl}/cryptocurrency/info", [
                    'address' => $query,
                ]);
                
                if ($response->successful()) {
                    $data = $response->json()['data'] ?? [];
                    foreach ($data as $coin) {
                        $coins[] = [
                            'id' => $coin['id'],
                            'name' => $coin['name'],
                            'symbol' => $coin['symbol'],
                            'logo' => $coin['logo'] ?? null,
                        ];
                    }
                }
            } else {
                $queryUpper = strtoupper($query);
                
                $response = Http::withHeaders([
                    'X-CMC_PRO_API_KEY' => $this->apiKey,
                ])->get("{$this->baseUrl}/cryptocurrency/map", [
                    'symbol' => $queryUpper,
                    'limit' => 10,
                ]);

                if ($response->successful()) {
                    $coins = $response->json()['data'] ?? [];
                    
                    if (empty($coins)) {
                        $response = Http::withHeaders([
                            'X-CMC_PRO_API_KEY' => $this->apiKey,
                        ])->get("{$this->baseUrl}/cryptocurrency/listings/latest", [
                            'limit' => 100,
                            'convert' => 'USD',
                        ]);
                        
                        if ($response->successful()) {
                            $allCoins = $response->json()['data'] ?? [];
                            $coins = array_filter($allCoins, function ($coin) use ($query) {
                                return stripos($coin['name'], $query) !== false || 
                                       stripos($coin['symbol'], $query) !== false;
                            });
                            $coins = array_slice($coins, 0, 10);
                        }
                    }
                }
            }
            
            if (empty($coins)) {
                return [];
            }
            
            $ids = array_column($coins, 'id');
            $hasLogos = isset($coins[0]['logo']);
            $logos = $hasLogos ? [] : $this->getLogos($ids);

            return array_map(function ($coin) use ($logos, $hasLogos) {
                return [
                    'name' => $coin['name'],
                    'symbol' => strtoupper($coin['symbol']),
                    'external_id' => $coin['id'],
                    'logo_url' => $hasLogos ? ($coin['logo'] ?? null) : ($logos[$coin['id']] ?? null),
                    'type' => AssetType::CRYPTO,
                    'cmc_id' => $coin['id'],
                ];
            }, $coins);
        } catch (\Exception $e) {
            Log::error("CMC Search Error: " . $e->getMessage());
        }

        return [];
    }

    protected function getLogos(array $ids): array
    {
        if (empty($ids)) return [];

        try {
            $response = Http::withHeaders([
                'X-CMC_PRO_API_KEY' => $this->apiKey,
            ])->get("{$this->baseUrl}/cryptocurrency/info", [
                'id' => implode(',', $ids),
                'aux' => 'logo',
            ]);

            if ($response->successful()) {
                $data = $response->json()['data'] ?? [];
                $logos = [];
                foreach ($data as $id => $info) {
                    $logos[$id] = $info['logo'] ?? null;
                }
                return $logos;
            }
        } catch (\Exception $e) {
            Log::error("CMC Info Error: " . $e->getMessage());
        }

        return [];
    }

    public function supports(Asset $asset): bool
    {
        return $asset->type === AssetType::CRYPTO;
    }
}
