<?php

namespace App\Livewire\Components;

use App\Models\Asset;
use Livewire\Component;

class AssetSelect extends Component
{
    public $search = '';
    public $selectedAsset = null;
    public $selectedAssetId = null;
    public $results = [];
    public $showDropdown = false;
    public $assetType = \App\Enums\AssetType::CRYPTO; // Default

    public function mount($value = null, $type = 'crypto')
    {
        $this->assetType = \App\Enums\AssetType::from($type);
        $this->selectedAssetId = $value;
        if ($value) {
            $this->selectedAsset = Asset::find($value);
            $this->search = $this->selectedAsset ? $this->selectedAsset->name : '';
        }
    }

    public function updatedAssetType()
    {
        $this->clearSelection();
    }

    public function updatedSearch(\App\Services\PriceServiceInterface $priceService)
    {
        if (strlen($this->search) < 2) {
            $this->results = [];
            $this->showDropdown = false;
            return;
        }

        try {
            // Search local assets first
            $localResults = Asset::where('type', $this->assetType)
                ->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('symbol', 'like', '%' . $this->search . '%');
                })
                ->limit(5)
                ->get()
                ->map(function ($asset) {
                    return [
                        'id' => $asset->id,
                        'name' => $asset->name,
                        'symbol' => $asset->symbol,
                        'logo_url' => $asset->logo_url,
                        'is_local' => true,
                    ];
                })
                ->toArray();

            // Search API with exception handling
            $apiResults = [];
            try {
                $apiResults = $priceService->searchAssets($this->search, $this->assetType);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error("Asset search API error: " . $e->getMessage());
                // Continue with local results only
            }
            
            // Filter out API results already in local
            $localSymbols = array_column($localResults, 'symbol');
            $filteredApiResults = array_filter($apiResults, function ($res) use ($localSymbols) {
                return !in_array($res['symbol'], $localSymbols);
            });

            $this->results = array_merge($localResults, array_map(function ($res) {
                $res['is_local'] = false;
                return $res;
            }, $filteredApiResults));
                
            $this->showDropdown = count($this->results) > 0;
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("Asset search error: " . $e->getMessage());
            $this->results = [];
            $this->showDropdown = false;
        }
    }

    public function selectAsset($resultData)
    {
        if ($resultData['is_local']) {
            $id = $resultData['id'];
            $this->selectedAsset = Asset::find($id);
        } else {
            // Find or Create
            $this->selectedAsset = Asset::firstOrCreate(
                ['symbol' => $resultData['symbol'], 'type' => $this->assetType],
                [
                    'name' => $resultData['name'],
                    'cmc_id' => ($this->assetType === \App\Enums\AssetType::CRYPTO && isset($resultData['cmc_id'])) ? $resultData['cmc_id'] : null,
                    'logo_url' => $resultData['logo_url'],
                ]
            );
            $id = $this->selectedAsset->id;
        }

        $this->selectedAssetId = $id;
        $this->search = $this->selectedAsset->name; 
        $this->showDropdown = false;
        
        $this->dispatch('asset-selected', id: $id); 
    }

    public function clearSelection()
    {
        $this->selectedAssetId = null;
        $this->selectedAsset = null;
        $this->search = '';
        $this->dispatch('asset-selected', id: null);
    }

    public function render()
    {
        return view('livewire.components.asset-select');
    }
}
