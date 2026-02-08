<?php

namespace App\Livewire\Settings;

use App\Models\PriceAlert;
use App\Models\Asset;
use App\Enums\PriceAlertCondition;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Alerts extends Component
{
    public $alerts;
    public $asset_id;
    public $condition = 'above';
    public $threshold;
    public $enabled = true;
    
    public $editingAlertId = null;
    public $showModal = false;

    protected $rules = [
        'asset_id' => 'required|exists:assets,id',
        'condition' => 'required|string',
        'threshold' => 'required|numeric|min:0',
        'enabled' => 'boolean',
    ];

    public function mount()
    {
        $this->loadAlerts();
    }

    public function loadAlerts()
    {
        $this->alerts = PriceAlert::where('user_id', Auth::id())->with('asset')->get();
    }

    public function resetFields()
    {
        $this->asset_id = null;
        $this->condition = 'above';
        $this->threshold = null;
        $this->enabled = true;
        $this->editingAlertId = null;
    }

    public function create()
    {
        $this->resetFields();
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'user_id' => Auth::id(),
            'asset_id' => $this->asset_id,
            'condition' => $this->condition,
            'threshold' => $this->threshold,
            'enabled' => $this->enabled,
        ];

        if ($this->editingAlertId) {
            PriceAlert::find($this->editingAlertId)->update($data);
        } else {
            PriceAlert::create($data);
        }

        $this->showModal = false;
        $this->loadAlerts();
        $this->dispatch('notify', 'Price alert saved successfully.');
    }

    public function delete(PriceAlert $alert)
    {
        $alert->delete();
        $this->loadAlerts();
        $this->dispatch('notify', 'Price alert deleted successfully.');
    }

    public function toggle(PriceAlert $alert)
    {
        $alert->update(['enabled' => !$alert->enabled]);
        $this->loadAlerts();
    }

    public function render()
    {
        return view('livewire.settings.alerts', [
            'assets' => Asset::orderBy('symbol')->get(),
            'conditions' => PriceAlertCondition::cases(),
        ])->extends('layouts.app')->section('content');
    }
}
