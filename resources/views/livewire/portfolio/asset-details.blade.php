<div class="space-y-6">
    <!-- Back link -->
    <div class="flex items-center gap-2">
        <a href="{{ route('dashboard') }}"
            class="text-gray-500 hover:text-gray-700 font-medium flex items-center gap-1 text-sm">
            <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <!-- Header -->
    <div
        class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-gray-100 shadow-soft">
        <div class="flex items-center gap-4">
            @if($asset->logo_url)
                <img src="{{ $asset->logo_url }}" alt="{{ $asset->symbol }}" class="w-16 h-16 rounded-2xl"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div
                    class="w-16 h-16 rounded-2xl bg-primary/10 items-center justify-center font-bold text-2xl text-primary hidden">
                    {{ substr($asset->symbol, 0, 1) }}
                </div>
            @else
                <div
                    class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center font-bold text-2xl text-primary">
                    {{ substr($asset->symbol, 0, 1) }}
                </div>
            @endif
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $asset->name }} ({{ $asset->symbol }})</h1>
                <div class="flex items-center gap-2 mt-1">
                    <span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-xs font-semibold rounded-full uppercase">
                        {{ $asset->type->value }}
                    </span>
                </div>
            </div>
        </div>
        <div class="text-right">
            <div class="text-sm text-gray-400 mb-1 font-medium">Current Price</div>
            <h2 class="text-3xl font-bold text-gray-900">${{ number_format($asset->current_price ?? 0, 2) }}</h2>
        </div>
    </div>

    <!-- Stats Grid -->
    @if($holding)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-soft">
                <div class="text-gray-500 text-sm font-medium mb-2">Your Balance</div>
                <div class="text-2xl font-bold text-gray-900">{{ number_format($holding->quantity, 8) }}
                    {{ $asset->symbol }}</div>
                <div class="text-sm text-gray-400 mt-1">${{ number_format($holding->current_value ?? 0, 2) }}</div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-soft">
                <div class="text-gray-500 text-sm font-medium mb-2">Average Cost</div>
                <div class="text-2xl font-bold text-gray-900">${{ number_format($holding->avg_cost ?? 0, 2) }}</div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-soft">
                <div class="text-gray-500 text-sm font-medium mb-2">Total Invested</div>
                <div class="text-2xl font-bold text-gray-900">${{ number_format($holding->total_invested ?? 0, 2) }}</div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-soft">
                <div class="text-gray-500 text-sm font-medium mb-2">Unrealized P/L</div>
                <div
                    class="text-2xl font-bold {{ ($holding->unrealized_pnl ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    {{ ($holding->unrealized_pnl ?? 0) >= 0 ? '+' : '' }}${{ number_format($holding->unrealized_pnl ?? 0, 2) }}
                </div>
            </div>
        </div>
    @else
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-soft text-center text-gray-500">
            <i class="fa-solid fa-wallet text-4xl text-gray-200 mb-2"></i>
            <p>You don't own any {{ $asset->symbol }} yet.</p>
        </div>
    @endif

    <!-- Chart -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-soft">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-900">Price History</h3>
            <select wire:model.live="period"
                class="text-sm border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                <option value="7">7 Days</option>
                <option value="30">30 Days</option>
                <option value="90">90 Days</option>
                <option value="365">1 Year</option>
            </select>
        </div>
        <div class="h-80">
            @if(count($priceHistoryChart['datasets'][0]['data'] ?? []) > 0)
                    <x-chart type="line" :data="$priceHistoryChart" :options="[
                    'responsive' => true,
                    'maintainAspectRatio' => false,
                    'plugins' => ['legend' => ['display' => false]],
                    'scales' => [
                        'y' => ['beginAtZero' => false, 'grid' => ['color' => '#f3f4f6']],
                        'x' => ['grid' => ['display' => false]]
                    ],
                    'elements' => ['line' => ['tension' => 0.4], 'point' => ['radius' => 0]]
                ]" />
            @else
                <div class="h-full flex items-center justify-center text-gray-400">
                    <div class="text-center">
                        <i class="fa-solid fa-chart-line text-4xl text-gray-200 mb-2"></i>
                        <p>No price history available</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Price Alerts -->
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-soft">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Price Alerts</h3>

        <div class="flex flex-col md:flex-row gap-4 mb-6">
            <div class="flex-1 flex gap-2">
                <select wire:model="alert_condition"
                    class="bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary p-2.5">
                    <option value="above">Above</option>
                    <option value="below">Below</option>
                </select>
                <input type="number" step="0.00000001" wire:model="alert_price" placeholder="Target Price ($)"
                    class="bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-lg focus:ring-primary focus:border-primary w-full p-2.5">
            </div>
            <button wire:click="addAlert"
                class="px-4 py-2.5 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary/90 transition-colors flex items-center gap-2">
                <i class="fa-solid fa-bell"></i> Set Alert
            </button>
        </div>

        <div class="space-y-2">
            @forelse($alerts as $alert)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-100">
                    <div class="flex items-center gap-2">
                        <i
                            class="fa-solid {{ $alert->condition === 'above' ? 'fa-arrow-trend-up text-green-500' : 'fa-arrow-trend-down text-red-500' }}"></i>
                        <span class="text-sm font-medium text-gray-700">
                            Alert when price is <span class="font-bold">{{ $alert->condition }}</span>
                            ${{ number_format($alert->target_price, 2) }}
                        </span>
                    </div>
                    <button wire:click="deleteAlert({{ $alert->id }})"
                        class="text-gray-400 hover:text-red-500 transition-colors">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            @empty
                <div class="text-sm text-gray-400 text-center py-2">No active alerts</div>
            @endforelse
        </div>
    </div>

    <!-- Transactions -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-soft overflow-hidden">
        <div class="p-6 border-b border-gray-50">
            <h3 class="text-lg font-bold text-gray-900">Transaction History</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500">
                    <tr>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Type</th>
                        <th class="px-6 py-4">Quantity</th>
                        <th class="px-6 py-4">Price</th>
                        <th class="px-6 py-4">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($transactions as $tx)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">{{ $tx->transaction_date->format('M d, Y') }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-1 rounded-lg text-xs font-bold {{ $tx->type === \App\Enums\TransactionType::BUY ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $tx->type->value }}
                                </span>
                            </td>
                            <td class="px-6 py-4">{{ number_format($tx->quantity, 6) }}</td>
                            <td class="px-6 py-4">${{ number_format($tx->price_per_unit, 2) }}</td>
                            <td class="px-6 py-4 font-medium">${{ number_format($tx->total_cost, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-400">No transactions found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>