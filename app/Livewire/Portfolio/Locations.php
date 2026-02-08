<?php

namespace App\Livewire\Portfolio;

use App\Models\Location;
use App\Enums\LocationType;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

use Livewire\Attributes\Computed;
use Livewire\Attributes\On;

class Locations extends Component
{
    // removed public $locations;
    public $name;
    public $type = 'wallet';
    public $network;
    public $wallet_address;
    
    public $editingLocationId = null;
    public $showModal = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'type' => 'required|string',
        'network' => 'nullable|string|max:255',
        'wallet_address' => 'nullable|string|max:255',
    ];

    // Removed mount()

    #[Computed]
    #[On('location-updated')]
    public function locations()
    {
        return Location::where('user_id', Auth::id())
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

    public function resetFields()
    {
        $this->name = '';
        $this->type = 'wallet';
        $this->network = '';
        $this->wallet_address = '';
        $this->editingLocationId = null;
    }

    public function create()
    {
        $this->resetFields();
        $this->showModal = true;
    }

    public $confirmingLocationDeletion = false;
    public $locationIdToDelete = null;

    public function edit($id)
    {
        $this->editingLocationId = $id;
        $location = Location::where('user_id', Auth::id())->findOrFail($id);
        
        $this->name = $location->name;
        $this->type = $location->type->value;
        $this->network = $location->network;
        $this->wallet_address = $location->wallet_address;
        
        $this->showModal = true;
    }

    public function confirmDelete($id)
    {
        $this->locationIdToDelete = $id;
        $this->confirmingLocationDeletion = true;
    }

    public function delete()
    {
        $location = Location::where('user_id', Auth::id())->find($this->locationIdToDelete);

        if ($location) {
            $location->delete();
            $this->dispatch('notify', 'Location deleted successfully.');
        }

        $this->confirmingLocationDeletion = false;
        $this->locationIdToDelete = null;
        unset($this->locations); // specific to clearing computed cache in some versions, but mostly auto
        // $this->dispatch('location-updated'); // trigger re-fetch
    }

    public function save()
    {
        $this->validate();

        $data = [
            'user_id' => Auth::id(),
            'name' => $this->name,
            'type' => $this->type,
            'network' => $this->network,
            'wallet_address' => $this->wallet_address,
        ];

        if ($this->editingLocationId) {
            Location::find($this->editingLocationId)->update($data);
        } else {
            Location::create($data);
        }

        $this->showModal = false;
        $this->dispatch('notify', 'Location saved successfully.');
        // $this->dispatch('location-updated'); // auto-trigger due to #[On] behavior? No, need to dispatch manually or rely on render
        // Actually best way in Livewire 3 computed is just to do nothing, next render picks it up?
        // But invalidation is key.
        unset($this->locations);
    }


    public function render()
    {
        return view('livewire.portfolio.locations', [
            'locations' => $this->locations,
            'locationTypes' => LocationType::cases(),
        ])->extends('layouts.app')->section('content');
    }
}
