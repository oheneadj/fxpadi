<?php

namespace App\Livewire\Portfolio;

use App\Models\Asset;
use App\Models\Holding;
use App\Models\PriceSnapshot;
use App\Services\PriceServiceInterface;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AssetDetails extends Component
{
    public $asset;
    public $holding;
    public $transactions;
    public array $priceHistoryChart = [];
    public $period = 30; 
    
    // Alerts
    public $alerts;
    public $alert_price;
    public $alert_condition = 'above'; // above, below

    public function mount($asset)
    {
        $this->asset = \App\Models\Asset::findOrFail($asset);
        // Assuming single user or Auth::id() context needed for holdings
        $this->holding = \App\Models\Holding::where('asset_id', $asset)
             ->where('user_id', \Illuminate\Support\Facades\Auth::id()) 
             ->first();
        
        $this->transactions = \App\Models\Transaction::where('asset_id', $asset)
            ->where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->orderBy('transaction_date', 'desc')
            ->get();
            
        $this->loadAlerts();
        $this->prepareChartData();
    }
    
    public function loadAlerts()
    {
        $this->alerts = \App\Models\PriceAlert::where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->where('asset_id', $this->asset->id)
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    public function addAlert()
    {
        $this->validate([
            'alert_price' => 'required|numeric|min:0',
            'alert_condition' => 'required|in:above,below',
        ]);
        
        \App\Models\PriceAlert::create([
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'asset_id' => $this->asset->id,
            'target_price' => $this->alert_price,
            'condition' => $this->alert_condition,
            'is_active' => true,
        ]);
        
        $this->alert_price = '';
        $this->loadAlerts();
        $this->dispatch('notify', 'Price alert set successfully.');
    }
    
    public function deleteAlert($alertId)
    {
        $alert = \App\Models\PriceAlert::where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->where('id', $alertId)
            ->first();
            
        if ($alert) {
            $alert->delete();
            $this->loadAlerts();
            $this->dispatch('notify', 'Price alert removed.');
        }
    }

    public function updatedPeriod()
    {
        $this->prepareChartData();
    }

    protected function prepareChartData()
    {
        $snapshots = \App\Models\PriceSnapshot::where('asset_id', $this->asset->id)
            ->where('timestamp', '>=', now()->subDays($this->period))
            ->orderBy('timestamp', 'asc')
            ->get();
            
        $labels = $snapshots->pluck('timestamp')->map(fn($d) => $d->format('M d'))->toArray();
        $data = $snapshots->pluck('price')->toArray();
        
        if (empty($data)) {
            $labels = [now()->format('M d')];
            $data = [$this->asset->current_price ?? 0];
        }

        $this->priceHistoryChart = [
            'labels' => $labels,
            'datasets' => [[
                'label' => 'Price (USD)',
                'data' => $data,
                'borderColor' => '#10B981',
                'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                'fill' => true,
                'tension' => 0.4,
                 'pointRadius' => 0,
                 'pointHoverRadius' => 4
            ]]
        ];
    }

    public function render()
    {
        return view('livewire.portfolio.asset-details')
            ->layout('components.layouts.app');
    }
}
