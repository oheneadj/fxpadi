<?php

namespace App\Livewire\Portfolio;

use Livewire\Component;
use App\Services\CorrelationService;
use App\Models\Asset;
use Illuminate\Support\Facades\Auth;

class Correlations extends Component
{
    public $matrix = [];
    public $assets = [];

    public function render(CorrelationService $service)
    {
        // Get assets user holds
        $userAssetIds = \App\Models\Holding::where('user_id', Auth::id())
            ->where('quantity', '>', 0)
            ->pluck('asset_id')
            ->toArray();
            
        // If user has few assets, maybe add some top market cap assets for comparison? 
        // For now, let's strictly stick to user's portfolio as per "diversify MY portfolio"
        
        if (!empty($userAssetIds)) {
            $this->assets = Asset::whereIn('id', $userAssetIds)->get()->keyBy('id');
            $this->matrix = $service->getCorrelationMatrix($userAssetIds, 30);
        }

        return view('livewire.portfolio.correlations')
            ->layout('components.layouts.app');
    }
}
