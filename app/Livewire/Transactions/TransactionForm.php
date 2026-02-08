<?php

namespace App\Livewire\Transactions;

use Livewire\Component;

class TransactionForm extends Component
{
    public $asset_id;
    public $location_id;
    public $type = 'buy';
    public $assetType = 'crypto';
    public $quantity;
    public $price_per_unit;
    public $fee = 0;
    public $transaction_date;

    protected $listeners = ['asset-selected' => 'onAssetSelected'];

    public function mount()
    {
        $this->transaction_date = now()->format('Y-m-d\TH:i');
    }

    public function onAssetSelected($id)
    {
        $this->asset_id = $id;
    }

    public function save(\App\Services\TransactionServiceInterface $service)
    {
        $this->validate([
            'asset_id' => 'required|exists:assets,id',
            'location_id' => 'required|exists:locations,id',
            'type' => 'required|in:buy,sell',
            'quantity' => 'required|numeric|gt:0',
            'price_per_unit' => 'required|numeric|gt:0',
            'transaction_date' => 'required|date',
        ]);

        $service->createTransaction([
            'asset_id' => $this->asset_id,
            'location_id' => $this->location_id,
            'type' => $this->type,
            'quantity' => $this->quantity,
            'price_per_unit' => $this->price_per_unit,
            'total_cost' => $this->quantity * $this->price_per_unit,
            'fee' => $this->fee,
            'transaction_date' => $this->transaction_date,
        ]);

        $this->dispatch('closeModal');
        $this->dispatch('refreshDashboard');
        $this->dispatch('refreshTransactionList');
    }

    public function render()
    {
        return view('livewire.transactions.transaction-form', [
            'assets' => \App\Models\Asset::orderBy('symbol')->get(),
            'locations' => \App\Models\Location::orderBy('name')->get(),
        ]);
    }
}
