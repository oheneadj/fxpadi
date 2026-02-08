<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-900">New Transaction</h2>
        <button wire:click="$dispatch('closeModal')" class="text-gray-400 hover:text-gray-600"><i
                class="fa-solid fa-xmark"></i></button>
    </div>

    <form wire:submit.prevent="save" class="space-y-4">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Asset Type</label>
                <div class="grid grid-cols-3 gap-2">
                    @foreach(['crypto' => 'Crypto', 'stock' => 'Stocks', 'metal' => 'Metals'] as $key => $label)
                        <button type="button" wire:click="$set('assetType', '{{ $key }}')"
                            class="py-2.5 rounded-xl text-sm font-bold border-2 transition-all {{ $assetType === $key ? 'bg-indigo-50 border-indigo-600 text-indigo-700' : 'bg-white border-gray-100 text-gray-400 hover:border-gray-200' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2 sm:col-span-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Asset</label>
                    <livewire:components.asset-select :value="$asset_id" :type="$assetType"
                        wire:key="asset-select-{{ $assetType }}" />
                    @error('asset_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="col-span-2 sm:col-span-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Location</label>
                    <select wire:model="location_id"
                        class="w-full px-4 py-2 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary/20">
                        <option value="">Select Location</option>
                        @foreach($locations as $location)
                            <option value="{{ $location->id }}">{{ $location->name }}</option>
                        @endforeach
                    </select>
                    @error('location_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2 sm:col-span-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Type</label>
                    <select wire:model="type"
                        class="w-full px-4 py-2 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary/20">
                        <option value="buy">Buy</option>
                        <option value="sell">Sell</option>
                    </select>
                </div>

                <div class="col-span-2 sm:col-span-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Quantity</label>
                    <input type="number" step="0.00000001" wire:model="quantity"
                        class="w-full px-4 py-2 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary/20">
                    @error('quantity') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2 sm:col-span-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Price per Unit (USD)</label>
                    <input type="number" step="0.00000001" wire:model="price_per_unit"
                        class="w-full px-4 py-2 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary/20">
                    @error('price_per_unit') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="col-span-2 sm:col-span-1">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Fee (USD)</label>
                    <input type="number" step="0.00000001" wire:model="fee"
                        class="w-full px-4 py-2 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary/20">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Transaction Date</label>
                <input type="datetime-local" wire:model="transaction_date"
                    class="w-full px-4 py-2 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary/20">
                @error('transaction_date') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <button type="submit"
                class="w-full py-3 bg-primary text-white font-bold rounded-xl hover:bg-primary-600 transition-all shadow-lg hover:shadow-primary/20">
                Save Transaction
            </button>
        </div>
    </form>
</div>