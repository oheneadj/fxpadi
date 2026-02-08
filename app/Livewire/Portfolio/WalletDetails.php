<?php

namespace App\Livewire\Portfolio;

use App\Models\Location;
use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Auth;

class WalletDetails extends Component
{
    public Location $location;
    public $walletId;

    public function mount(Location $location)
    {
        // Ensure user owns this location
        if ($location->user_id !== Auth::id()) {
            abort(403);
        }
        
        $this->location = $location;
        $this->walletId = $location->id;
    }

    #[Computed]
    public function holdings()
    {
        return $this->location->holdings()
            ->with('asset')
            ->where('quantity', '>', 0)
            ->get()
            ->sortByDesc('current_value');
    }

    #[Computed]
    public function walletStats()
    {
        $totalValue = $this->holdings->sum('current_value');
        $totalInvested = $this->holdings->sum('total_invested');
        $pnl = $totalValue - $totalInvested;
        $pnlPercent = $totalInvested > 0 ? ($pnl / $totalInvested) * 100 : 0;
        
        return [
            'total_value' => $totalValue,
            'total_invested' => $totalInvested,
            'pnl' => $pnl,
            'pnl_percent' => $pnlPercent,
            'asset_count' => $this->holdings->count(),
        ];
    }

    #[Computed]
    public function allocationChart()
    {
        $data = $this->holdings->map(function($holding) {
             return [
                 'label' => $holding->asset->symbol,
                 'value' => $holding->current_value,
                 'color' => $this->getColorForIndex($holding->id) 
             ];
        })->values();

        return [
            'labels' => $data->pluck('label'),
            'datasets' => [[
                'data' => $data->pluck('value'),
                'backgroundColor' => ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899', '#6366F1'],
                'borderWidth' => 0
            ]]
        ];
    }

    protected function getColorForIndex($index)
    {
        $colors = ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899', '#6366F1'];
        return $colors[$index % count($colors)];
    }

    public function render()
    {
        return view('livewire.portfolio.wallet-details')
            ->layout('components.layouts.app');
    }
}
