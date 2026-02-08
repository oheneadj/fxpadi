<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full font-inter">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">{{ __('Wallets & Locations') }}</h1>
            <p class="mt-2 text-base text-gray-500">
                {{ __('Track your crypto assets across all your storage locations.') }}
            </p>
        </div>
        <button wire:click="create"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-900 text-white rounded-xl text-sm font-semibold hover:bg-gray-800 transition-all shadow-lg shadow-gray-200/50 hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0">
            <i class="fa-solid fa-plus"></i> {{ __('Add Location') }}
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($locations as $location)
            @php
                $walletIcon = match ($location->type->value ?? 'wallet') {
                    'exchange' => 'fa-building-columns',
                    'broker' => 'fa-chart-line',
                    default => 'fa-wallet'
                };
                $gradient = match ($location->type->value ?? 'wallet') {
                    'exchange' => 'from-blue-500 to-indigo-600',
                    'broker' => 'from-emerald-500 to-teal-600',
                    default => 'from-violet-500 to-purple-600'
                };
            @endphp
            <div
                class="bg-white dark:bg-gray-800 p-5 rounded-2xl border border-gray-100 dark:border-gray-700 hover:shadow-lg transition-all group relative">
                <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity flex gap-2">
                    <button wire:click="edit({{ $location->id }})"
                        class="p-1.5 text-gray-400 hover:text-violet-600 hover:bg-violet-50 rounded-lg transition-colors">
                        <i class="fa-solid fa-pen text-xs"></i>
                    </button>
                    <button wire:click="confirmDelete({{ $location->id }})"
                        class="p-1.5 text-gray-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                        <i class="fa-solid fa-trash text-xs"></i>
                    </button>
                </div>

                <a href="{{ route('portfolio.wallets.show', $location->id) }}" class="block">
                    <div class="flex items-start gap-4 mb-4">
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $gradient }} flex items-center justify-center text-white shadow-lg">
                            <i class="fa-solid {{ $walletIcon }} text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white">{{ $location->name }}</h4>
                            <!-- Display network if available, otherwise type -->
                            <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mt-0.5">
                                {{ $location->network ?: ($location->type->value ?? 'Wallet') }}
                            </p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <p class="text-xs text-gray-400 font-medium mb-1">Total Value</p>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">
                            @price($location->calculated_total_value)</h3>
                    </div>
                </a>

                @if(count($location->top_assets) > 0)
                    <div class="pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center gap-2">
                        <div class="flex items-center -space-x-2">
                            @foreach($location->top_assets as $asset)
                                <img src="{{ $asset['logo_url'] }}"
                                    class="w-6 h-6 rounded-full border-2 border-white dark:border-gray-800"
                                    title="{{ $asset['name'] }}"
                                    onerror="this.src='https://ui-avatars.com/api/?name={{ $asset['symbol'] }}&background=random'">
                            @endforeach
                        </div>
                        @if($location->holdings->count() > 5)
                            <span class="text-xs text-gray-400 font-medium">+{{ $location->holdings->count() - 5 }} more</span>
                        @endif
                    </div>
                @else
                    <div class="pt-4 border-t border-gray-100 dark:border-gray-700 flex justify-between items-center">
                        <span class="text-xs text-gray-400 italic">No assets</span>
                        @if($location->wallet_address)
                            <button
                                class="group/btn flex items-center gap-2 text-xs text-gray-400 hover:text-gray-600 transition-colors"
                                onclick="navigator.clipboard.writeText('{{ $location->wallet_address }}'); this.innerHTML = '<i class=\'fa-solid fa-check text-green-500\'></i>'; setTimeout(() => { this.innerHTML = '<i class=\'fa-regular fa-copy\'></i>'; }, 2000)"
                                title="{{ $location->wallet_address }}">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                        @endif
                    </div>
                @endif
            </div>
        @empty
            <div
                class="col-span-full py-16 text-center bg-white rounded-3xl border border-dashed border-gray-200 shadow-sm">
                <div class="w-20 h-20 bg-primary/5 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fa-solid fa-layer-group text-primary text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900">No locations added yet</h3>
                <p class="text-gray-500 mt-2 mb-8 max-w-sm mx-auto">Start tracking your portfolio by adding your first
                    wallet or exchange connection.</p>
                <button wire:click="create"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-white rounded-xl font-medium hover:bg-primary-600 transition-all shadow-lg shadow-primary/20 hover:shadow-xl hover:-translate-y-0.5">
                    <i class="fa-solid fa-plus"></i> {{ __('Add First Location') }}
                </button>
            </div>
        @endforelse
    </div>

    <!-- Location Modal -->
    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/40 backdrop-blur-sm p-4 transition-all"
            x-data x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden ring-1 ring-gray-900/5 transform transition-all"
                @click.outside="$wire.set('showModal', false)">
                <div class="p-6 border-b border-gray-50 flex items-center justify-between bg-gray-50/50">
                    <h3 class="font-bold text-lg text-gray-900">
                        {{ $editingLocationId ? 'Edit Location' : 'Connect New Location' }}
                    </h3>
                    <button wire:click="$set('showModal', false)"
                        class="text-gray-400 hover:text-gray-600 transition-colors w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="p-6 space-y-5">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-gray-700">Location Name</label>
                        <input wire:model="name" type="text" placeholder="e.g. Main Ledger, Binance Account"
                            class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all placeholder:text-gray-400" />
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-gray-700">Type</label>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach($locationTypes as $lt)
                                <label class="cursor-pointer">
                                    <input type="radio" wire:model.live="type" value="{{ $lt->value }}" class="peer sr-only">
                                    <div
                                        class="flex items-center justify-center gap-2 px-4 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 peer-checked:bg-primary/5 peer-checked:border-primary peer-checked:text-primary transition-all hover:bg-gray-50">
                                        @if($lt->value === 'wallet') <i class="fa-solid fa-wallet"></i>
                                        @elseif($lt->value === 'exchange') <i class="fa-solid fa-building-columns"></i>
                                        @else <i class="fa-solid fa-location-dot"></i> @endif
                                        {{ ucfirst($lt->value) }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    @if($type === 'wallet')
                        <div class="p-4 bg-blue-50/50 rounded-xl space-y-4 border border-blue-100 animation-fade-in">
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-blue-800 uppercase tracking-wide">Network</label>
                                <input wire:model="network" type="text" placeholder="e.g. Ethereum, Solana"
                                    class="w-full px-4 py-2 bg-white border border-blue-200/50 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                            </div>

                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-blue-800 uppercase tracking-wide">Wallet
                                    Address</label>
                                <input wire:model="wallet_address" type="text" placeholder="0x..."
                                    class="w-full px-4 py-2 bg-white border border-blue-200/50 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all font-mono" />
                            </div>
                        </div>
                    @endif
                </div>
                <div class="p-6 bg-gray-50 flex justify-end gap-3">
                    <button wire:click="$set('showModal', false)"
                        class="px-5 py-2.5 bg-white border border-gray-200 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-50 hover:border-gray-300 transition-all shadow-sm">Cancel</button>
                    <button wire:click="save"
                        class="px-5 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary-600 transition-all shadow-md shadow-primary/20 hover:shadow-lg hover:-translate-y-0.5">
                        {{ $editingLocationId ? 'Update Location' : 'Save Location' }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Delete Confirmation Modal -->
    @if($confirmingLocationDeletion)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/40 backdrop-blur-sm p-4 transition-all"
            x-data x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div class="bg-white w-full max-w-sm rounded-2xl shadow-2xl overflow-hidden ring-1 ring-gray-900/5 transform transition-all"
                @click.outside="$wire.set('confirmingLocationDeletion', false)">
                <div class="p-6 text-center">
                    <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-triangle-exclamation text-red-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Delete Location?</h3>
                    <p class="text-sm text-gray-500 mb-6">
                        Are you sure you want to delete this location? All associated data will be removed. This action
                        cannot be undone.
                    </p>
                    <div class="flex gap-3 justify-center">
                        <button wire:click="$set('confirmingLocationDeletion', false)"
                            class="px-5 py-2.5 bg-white border border-gray-200 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-50 hover:border-gray-300 transition-all shadow-sm">
                            Cancel
                        </button>
                        <button wire:click="delete"
                            class="px-5 py-2.5 bg-red-600 text-white rounded-xl text-sm font-semibold hover:bg-red-700 transition-all shadow-md shadow-red-600/20 hover:shadow-lg hover:-translate-y-0.5">
                            Delete Location
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</section>