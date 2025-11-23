<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\ApiKey;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ApiKeyManager extends Component
{
    public $keys;
    public $provider = '';
    public $api_key = '';
    public $keyId = null;
    public $showModal = false;

    protected $rules = [
        'provider' => 'required|string|max:255',
        'api_key' => 'required|string',
    ];

    public function mount()
    {
        $this->loadKeys();
    }

    public function loadKeys()
    {
        $this->keys = ApiKey::where('user_id', Auth::id())->get();
    }

    public function openAddModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $key = ApiKey::findOrFail($id);
        $this->keyId = $key->id;
        $this->provider = $key->provider;
        $this->api_key = $key->api_key;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();
        if ($this->keyId) {
            $apiKey = ApiKey::findOrFail($this->keyId);
            $apiKey->update([
                'provider' => $this->provider,
                'api_key' => $this->api_key,
            ]);
        } else {
            ApiKey::create([
                'user_id' => Auth::id(),
                'provider' => $this->provider,
                'api_key' => $this->api_key,
            ]);
        }
        $this->showModal = false;
        $this->resetForm();
        $this->loadKeys();
    }

    public function delete($id)
    {
        $key = ApiKey::findOrFail($id);
        $key->delete();
        $this->loadKeys();
    }

    private function resetForm()
    {
        $this->provider = '';
        $this->api_key = '';
        $this->keyId = null;
    }

    public function render()
    {
        return view('livewire.api-key-manager');
    }
}
