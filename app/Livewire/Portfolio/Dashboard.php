<?php

namespace App\Livewire\Portfolio;

use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;

class Dashboard extends Component
{
    public float $totalValue = 0;
    public array $todayChange = ['amount' => 0, 'percent' => 0];
    public $assetClassBreakdown;
    public $locationBreakdown;
    public $holdings;
    
    // removed public $wallets;
    public $editingLocationId;
    public $editingName;
    public $editingType;
    public $showEditModal = false;
    public $showDeleteModal = false;
    public $deletingLocationId;

    public $colors = ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6'];
    
    public array $assetAllocationChart = [];
    public array $locationChart = [];
    public array $historyChart = [];
    public $topPerformers;
    public array $healthMetrics = [];
    public $timeframe = '30'; // Default 30 days
    public $lastUpdated;

    #[On('refreshDashboard')]
    public function mount(\App\Services\PortfolioCalculatorInterface $calculator)
    {
        $this->loadPortfolioData($calculator);
        
        // Initial History Load
        $this->updateTimeframe($this->timeframe);
        
        $this->prepareChartData();
    }

    public function loadPortfolioData(\App\Services\PortfolioCalculatorInterface $calculator)
    {
        $this->totalValue = $calculator->getTotalValue();
        $this->todayChange = $calculator->getTodayChange();
        $this->assetClassBreakdown = $calculator->groupByAssetClass();
        $this->locationBreakdown = $calculator->groupByLocation();
        
        $this->holdings = \App\Models\Holding::with(['asset', 'location'])
            ->where('user_id', \Illuminate\Support\Facades\Auth::id()) // Ensure user scope
            ->where('quantity', '>', 0)
            ->get();
            
        $this->topPerformers = $calculator->getTopPerformers();
        $this->healthMetrics = $calculator->getHealthMetrics();
        
        $latestSnapshot = \App\Models\PriceSnapshot::latest('timestamp')->first();
        $this->lastUpdated = $latestSnapshot ? $latestSnapshot->timestamp : now();
    }

    #[Computed]
    public function wallets()
    {
        return \App\Models\Location::where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->with(['holdings.asset'])
            ->get()
            ->map(function ($location) {
                $totalValue = $location->holdings->sum('current_value');
                $assets = $location->holdings->where('quantity', '>', 0)
                    ->sortByDesc('current_value')
                    ->take(5)
                    ->map(fn($h) => [
                        'symbol' => $h->asset->symbol,
                        'logo_url' => $h->asset->logo_url,
                        'name' => $h->asset->name
                    ]);
                
                $location->calculated_total_value = $totalValue;
                $location->top_assets = $assets;
                return $location;
            })
            ->sortByDesc('calculated_total_value');
    }

    public function editLocation($id)
    {
        $location = \App\Models\Location::where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->findOrFail($id);
            
        $this->editingLocationId = $location->id;
        $this->editingName = $location->name;
        $this->editingType = $location->type->value;
        $this->showEditModal = true;
    }

    public function updateLocation()
    {
        $this->validate([
            'editingName' => 'required|string|max:255',
            'editingType' => 'required|in:wallet,exchange,broker',
        ]);

        $location = \App\Models\Location::where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->findOrFail($this->editingLocationId);

        $location->update([
            'name' => $this->editingName,
            'type' => $this->editingType,
        ]);

        $this->showEditModal = false;
        unset($this->wallets); // invalidate cache
        $this->dispatch('notify', 'Wallet updated successfully');
    }

    public function confirmDeleteLocation($id)
    {
        $this->deletingLocationId = $id;
        $this->showDeleteModal = true;
    }

    public function deleteLocation()
    {
        $location = \App\Models\Location::where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->findOrFail($this->deletingLocationId);
            
        $location->delete();
        
        $this->showDeleteModal = false;
        $this->deletingLocationId = null;
        
        // Refresh everything since holdings are gone
        return redirect()->route('dashboard');
    }

    public function cancelEdit()
    {
        $this->showEditModal = false;
        $this->showDeleteModal = false;
        $this->reset(['editingLocationId', 'editingName', 'editingType', 'deletingLocationId']);
    }

    public function updateTimeframe($days)
    {
        $this->timeframe = $days;
        
        // Calculate cutoff date
        $cutoff = now()->subDays((int)$days);
        
        // Fetch snapshot history
        // Note: For real apps, you might aggregate data for longer periods (e.g. weekly for 1Y)
        $history = \App\Models\PortfolioSnapshot::where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->where('created_at', '>=', $cutoff)
            ->orderBy('created_at', 'asc')
            ->get();
            
        // Fallback if no snapshots (use current state as single point)
        if ($history->isEmpty()) {
             $data = [[now()->timestamp * 1000, $this->totalValue]];
        } else {
            $data = $history->map(fn($item) => [
                $item->created_at->timestamp * 1000, // Unix timestamp in ms
                (float) $item->total_value
            ])->values()->toArray();
        }

        $this->historyChart = $data;
        
        // Dispatch event for frontend update
        $this->dispatch('updateChart', $data);
    }

    protected function prepareChartData()
    {
        // Asset Allocation
        $labels = $this->assetClassBreakdown->keys()->map(fn($k) => ucfirst($k))->toArray();
        $data = $this->assetClassBreakdown->values()->toArray();
        $colors = ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6']; 
        
        $this->assetAllocationChart = [
            'labels' => $labels,
            'datasets' => [[
                'data' => $data,
                'backgroundColor' => array_slice($colors, 0, count($data)),
                'borderWidth' => 0
            ]]
        ];

        // Location Distribution
        $locLabels = $this->locationBreakdown->keys()->toArray();
        $locData = $this->locationBreakdown->values()->toArray();
        
        $this->locationChart = [
            'labels' => $locLabels,
            'datasets' => [[
                'data' => $locData,
                'backgroundColor' => array_slice($colors, 0, count($locData)),
                'borderWidth' => 0
            ]]
        ];
    }

    public function refreshPrices(\App\Services\PortfolioCalculatorInterface $calculator)
    {
        $calculator->recalculatePortfolioValues();
        
        // Refresh all data
        $this->loadPortfolioData($calculator);
        $this->prepareChartData(); // Re-prepare charts with new data
        
        // Invalidate computed property
        unset($this->wallets);

        $this->dispatch('notify', 'Prices updated and portfolio recalculated.');
        $this->dispatch('refreshDashboard'); // Optional: trigger any JS listeners
    }

    public function render()
    {
        return view('livewire.portfolio.dashboard', [
            'wallets' => $this->wallets,
        ])->layout('components.layouts.app');
    }
}
