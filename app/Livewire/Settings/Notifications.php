<?php

namespace App\Livewire\Settings;

use App\Models\NotificationSetting;
use App\Enums\NotificationChannel;
use App\Enums\NotificationFrequency;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Notifications extends Component
{
    public $emailEnabled = true;
    public $telegramEnabled = false;
    public $smsEnabled = false;
    public $frequency = 'daily';
    
    public $telegramHandle;
    public $phoneNumber;

    public function mount()
    {
        $settings = NotificationSetting::where('user_id', Auth::id())->get();
        
        foreach ($settings as $setting) {
            if ($setting->channel === NotificationChannel::EMAIL) {
                $this->emailEnabled = $setting->enabled;
            }
            if ($setting->channel === NotificationChannel::TELEGRAM) {
                $this->telegramEnabled = $setting->enabled;
                $this->telegramHandle = $setting->config['handle'] ?? '';
            }
            if ($setting->channel === NotificationChannel::SMS) {
                $this->smsEnabled = $setting->enabled;
                $this->phoneNumber = $setting->config['phone'] ?? '';
            }
            $this->frequency = $setting->frequency->value;
        }
    }

    public function save()
    {
        $channels = [
            NotificationChannel::EMAIL->value => ['enabled' => $this->emailEnabled, 'config' => []],
            NotificationChannel::TELEGRAM->value => ['enabled' => $this->telegramEnabled, 'config' => ['handle' => $this->telegramHandle]],
            NotificationChannel::SMS->value => ['enabled' => $this->smsEnabled, 'config' => ['phone' => $this->phoneNumber]],
        ];

        foreach ($channels as $channel => $data) {
            NotificationSetting::updateOrCreate(
                ['user_id' => Auth::id(), 'channel' => $channel],
                [
                    'enabled' => $data['enabled'],
                    'config' => $data['config'],
                    'frequency' => $this->frequency,
                ]
            );
        }

        $this->dispatch('notify', 'Notification preferences saved.');
    }

    public function render()
    {
        return view('livewire.settings.notifications', [
            'frequencies' => NotificationFrequency::cases(),
        ])->extends('layouts.app')->section('content');
    }
}
