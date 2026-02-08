<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Transactions</h1>
            <p class="text-sm text-gray-500">Manage your buy and sell orders</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('export.transactions', ['dateFrom' => $dateFrom, 'dateTo' => $dateTo, 'typeFilter' => $typeFilter, 'assetFilter' => $assetFilter]) }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                <i class="fa-solid fa-download"></i> Export CSV
            </a>
            <button wire:click="create"
                class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-xl text-sm font-medium hover:bg-primary-600 transition-colors">
                <i class="fa-solid fa-plus"></i> Add Transaction
            </button>
        </div>
    </div>

    <!-- Filters -->
    <div
        class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex flex-col md:flex-row gap-4 items-center justify-between">
        <div class="w-full md:w-64 relative">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search asset..."
                class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
        </div>
        <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
            <input wire:model.live="dateFrom" type="date"
                class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-primary/20"
                placeholder="From">
            <input wire:model.live="dateTo" type="date"
                class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-primary/20"
                placeholder="To">

            <select wire:model.live="typeFilter"
                class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-primary/20">
                <option value="">All Types</option>
                <option value="buy">Buy</option>
                <option value="sell">Sell</option>
            </select>
            <select wire:model.live="assetFilter"
                class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-primary/20">
                <option value="">All Assets</option>
                @foreach($assets as $asset)
                    <option value="{{ $asset->id }}">{{ $asset->symbol }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-soft overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr
                        class="bg-gray-50/50 text-xs font-semibold text-gray-500 uppercase tracking-wider border-b border-gray-100">
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Asset</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4 text-right">Qty</th>
                        <th class="px-6 py-4 text-right">Price</th>
                        <th class="px-6 py-4 text-right">Total</th>
                        <th class="px-6 py-4">Location</th>
                        <th class="px-6 py-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($transactions as $transaction)
                        <tr class="hover:bg-gray-50/80 transition-colors group">
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $transaction->transaction_date->format('M d, Y H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $transaction->asset->logo_url }}" alt="{{ $transaction->asset->symbol }}"
                                        class="w-8 h-8 rounded-full bg-gray-50 border border-gray-100"
                                        onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($transaction->asset->symbol) }}&background=random'">
                                    <div>
                                        <div class="font-bold text-gray-900">{{ $transaction->asset->symbol }}</div>
                                        <div class="text-xs text-gray-500">{{ $transaction->asset->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2.5 py-1 rounded-full text-xs font-bold uppercase {{ $transaction->type->value === 'buy' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $transaction->type->value }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right font-mono text-sm border-r border-transparent">
                                {{ number_format($transaction->quantity, 4) }}
                            </td>
                            <td class="px-6 py-4 text-right font-mono text-sm text-gray-500">
                                ${{ number_format($transaction->price_per_unit, 2) }}
                            </td>
                            <td class="px-6 py-4 text-right font-mono text-sm font-bold text-gray-900">
                                ${{ number_format($transaction->total_cost, 2) }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                <div class="flex items-center gap-1.5">
                                    <i class="fa-solid fa-wallet text-gray-300"></i>
                                    {{ $transaction->location->name }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div
                                    class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button wire:click="edit({{ $transaction->id }})"
                                        class="p-2 text-gray-400 hover:text-primary transition-colors" title="Edit">
                                        <i class="fa-solid fa-pencil"></i>
                                    </button>
                                    <button wire:click="confirmDelete({{ $transaction->id }})"
                                        class="p-2 text-gray-400 hover:text-red-500 transition-colors" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                                        <i class="fa-solid fa-receipt text-gray-400 text-xl"></i>
                                    </div>
                                    <p class="font-medium text-gray-900">No transactions found</p>
                                    <p class="text-sm mt-1">Add your first trade to start tracking.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-50">
            {{ $transactions->links() }}
        </div>
    </div>

    <!-- Transaction Modal -->
    @if($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-sm p-4">
            <div
                class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden border border-gray-100 flex flex-col max-h-[90vh]">
                <div class="p-6 border-b border-gray-50 flex items-center justify-between flex-shrink-0">
                    <h3 class="font-bold text-xl text-gray-900">
                        {{ $editingTransactionId ? 'Edit Transaction' : 'Add Transaction' }}
                    </h3>
                    <button wire:click="$set('showModal', false)" class="text-gray-400 hover:text-gray-600">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="px-6 pb-2">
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

                <div class="p-6 overflow-y-auto">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Type and Date -->
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700">Type</label>
                            <select wire:model="type"
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary @error('type') border-red-500 @enderror">
                                @foreach($types as $t)
                                    <option value="{{ $t->value }}">{{ ucfirst($t->value) }}</option>
                                @endforeach
                            </select>
                            @error('type') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700">Date & Time</label>
                            <input wire:model="transaction_date" type="datetime-local"
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary @error('transaction_date') border-red-500 @enderror" />
                            @error('transaction_date') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <!-- Asset and Location -->
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700">Asset</label>
                            <livewire:components.asset-select :value="$asset_id" :type="$assetType"
                                wire:key="asset-select-{{ $assetType }}" />
                            @error('asset_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700">Location</label>
                            <select wire:model="location_id"
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary @error('location_id') border-red-500 @enderror">
                                <option value="">Select Location...</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}">{{ $location->name }}
                                        ({{ ucfirst($location->type->value) }})</option>
                                @endforeach
                            </select>
                            @error('location_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <!-- Quantity and Price -->
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700">Quantity</label>
                            <input wire:model="quantity" type="number" step="0.00000001" placeholder="0.00"
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary @error('quantity') border-red-500 @enderror" />
                            @error('quantity') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700">Price per Unit ($)</label>
                            <input wire:model="price_per_unit" type="number" step="0.00000001" placeholder="0.00"
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary @error('price_per_unit') border-red-500 @enderror" />
                            @error('price_per_unit') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <!-- Fee -->
                        <div class="space-y-1">
                            <label class="block text-sm font-medium text-gray-700">Fee ($)</label>
                            <input wire:model="fee" type="number" step="0.00000001" placeholder="0.00"
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary" />
                        </div>
                    </div>

                    <div class="mt-6 space-y-1">
                        <label class="block text-sm font-medium text-gray-700">Notes</label>
                        <textarea wire:model="notes" rows="3" placeholder="Optional notes about this trade..."
                            class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary"></textarea>
                    </div>
                </div>

                <div class="p-6 bg-gray-50 flex justify-end gap-3 flex-shrink-0 border-t border-gray-100">
                    <button wire:click="$set('showModal', false)"
                        class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">Cancel</button>
                    <button wire:click="save"
                        class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-600 transition-colors">Save
                        Transaction</button>
                </div>
            </div>
        </div>
    @endif

    <!-- Delete Confirmation Modal -->
    @if($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-sm p-4">
            <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden border border-gray-100">
                <div class="p-6 text-center">
                    <div class="w-16 h-16 mx-auto bg-red-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fa-solid fa-trash text-red-500 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-xl text-gray-900 mb-2">Delete Transaction</h3>
                    <p class="text-gray-500">Are you sure you want to delete this transaction? This action cannot be undone.
                    </p>
                </div>
                <div class="p-4 bg-gray-50 flex justify-center gap-3 border-t border-gray-100">
                    <button wire:click="cancelDelete"
                        class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors">
                        Cancel
                    </button>
                    <button wire:click="delete"
                        class="px-4 py-2 bg-red-500 text-white rounded-lg text-sm font-medium hover:bg-red-600 transition-colors">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
