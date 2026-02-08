<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Transaction History</h1>
            <p class="text-sm text-gray-500 mt-1">Manage your buy and sell records</p>
        </div>
        <button onclick="Livewire.dispatch('openModal', { component: 'transactions.transaction-form' })"
            class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white text-sm font-semibold rounded-xl hover:bg-primary-600 transition-colors">
            <i class="fa-solid fa-plus"></i> Add Transaction
        </button>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-soft flex flex-wrap gap-4 items-center">
        <div class="flex-1 min-w-[200px] relative">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input type="text" wire:model.live="search" placeholder="Search by asset..."
                class="w-full pl-10 pr-4 py-2 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary/20">
        </div>
        <select wire:model.live="type"
            class="px-4 py-2 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-primary/20 min-w-[140px]">
            <option value="">All Types</option>
            <option value="buy">Buy</option>
            <option value="sell">Sell</option>
        </select>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-soft overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-500 text-xs font-bold uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Asset</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4">Location</th>
                        <th class="px-6 py-4 text-right">Quantity</th>
                        <th class="px-6 py-4 text-right">Price</th>
                        <th class="px-6 py-4 text-right">Total</th>
                        <th class="px-6 py-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($transactions as $transaction)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $transaction->transaction_date->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-900">
                                {{ $transaction->asset->symbol }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <span
                                    class="px-2 py-1 {{ $transaction->type->value === 'buy' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' }} text-xs font-semibold rounded-lg">
                                    {{ ucfirst($transaction->type->value) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $transaction->location->name }}
                                <span
                                    class="block text-[10px] uppercase text-gray-400 font-bold">{{ $transaction->location->type->value }}</span>
                            </td>
                            <td class="px-6 py-4 text-right font-medium">{{ number_format($transaction->quantity, 8) }}</td>
                            <td class="px-6 py-4 text-right text-gray-500">
                                ${{ number_format($transaction->price_per_unit, 2) }}</td>
                            <td class="px-6 py-4 text-right font-bold text-gray-900">
                                ${{ number_format($transaction->total_cost, 2) }}</td>
                            <td class="px-6 py-4 text-right">
                                <button class="p-2 text-gray-400 hover:text-red-600 transition-colors">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-400">No transactions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
            <div class="px-6 py-4 border-t border-gray-50">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>