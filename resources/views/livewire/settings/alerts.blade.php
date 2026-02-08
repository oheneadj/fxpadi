<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('Price Alerts')" :subheading="__('Get notified when assets reach your target prices')">
        <div class="mt-6">
            <div class="flex justify-end mb-4">
                <button wire:click="create"
                    class="inline-flex items-center gap-2 px-3 py-1.5 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-600 transition-colors">
                    <i class="fa-solid fa-plus"></i> {{ __('Add Alert') }}
                </button>
            </div>

            <div class="space-y-4">
                @forelse($alerts as $alert)
                    <div
                        class="bg-white p-4 rounded-xl border border-gray-100 flex items-center justify-between shadow-sm {{ !$alert->enabled ? 'opacity-50' : '' }}">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center text-primary font-bold">
                                {{ substr($alert->asset->symbol, 0, 1) }}
                            </div>
                            <div>
                                <div class="font-bold text-gray-900">{{ $alert->asset->symbol }}
                                    {{ ucfirst($alert->condition->value) }} ${{ number_format($alert->threshold, 2) }}
                                </div>
                                <div class="text-xs text-gray-400">
                                    Last triggered:
                                    {{ $alert->last_triggered_at ? $alert->last_triggered_at->diffForHumans() : 'Never' }}
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" wire:click="toggle({{ $alert->id }})" class="sr-only peer" {{ $alert->enabled ? 'checked' : '' }}>
                                <div
                                    class="w-9 h-5 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-primary/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary">
                                </div>
                            </label>
                            <button wire:click="delete({{ $alert->id }})"
                                class="p-1.5 text-red-500 hover:text-red-600 transition-colors">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center bg-gray-50 rounded-2xl border-2 border-dashed border-gray-100">
                        <i class="fa-solid fa-bell-slash w-12 h-12 text-gray-300 mx-auto mb-4 text-3xl"></i>
                        <h3 class="font-bold text-gray-900">No alerts set</h3>
                        <p class="text-gray-500 text-sm mt-1">Create alerts to monitor market movements automatically.</p>
                        <button wire:click="create"
                            class="mt-6 inline-flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-600 transition-colors">
                            Create First Alert
                        </button>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Alert Modal -->
        @if($showModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-sm p-4">
                <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden border border-gray-100">
                    <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                        <h3 class="font-bold text-xl text-gray-900">Create Price Alert</h3>
                        <button wire:click="$set('showModal', false)" class="text-gray-400 hover:text-gray-600">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700">Asset</label>
                            <select wire:model="asset_id"
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                                <option value="">Select Asset...</option>
                                @foreach($assets as $asset)
                                    <option value="{{ $asset->id }}">{{ $asset->symbol }} - {{ $asset->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700">Condition</label>
                            <select wire:model="condition"
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary">
                                @foreach($conditions as $c)
                                    <option value="{{ $c->value }}">{{ ucfirst($c->value) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700">Price Threshold ($)</label>
                            <input wire:model="threshold" type="number" step="0.00000001" placeholder="0.00"
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary" />
                        </div>

                        <div class="flex items-center gap-2">
                            <input wire:model="enabled" type="checkbox" id="enabled"
                                class="w-4 h-4 text-primary bg-gray-100 border-gray-300 rounded focus:ring-primary focus:ring-2">
                            <label for="enabled" class="block text-sm font-medium text-gray-700">Enabled</label>
                        </div>
                    </div>
                    <div class="p-6 bg-gray-50 flex justify-end gap-3">
                        <button wire:click="$set('showModal', false)"
                            class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">Cancel</button>
                        <button wire:click="save"
                            class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-600 transition-colors">Save
                            Alert</button>
                    </div>
                </div>
            </div>
        @endif
    </x-settings.layout>
</section>