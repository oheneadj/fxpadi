<div class="space-y-8">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard') }}"
                class="p-2 rounded-xl bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 text-gray-400 hover:text-violet-600 transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $location->name }}</h1>
                    <span
                        class="px-2.5 py-0.5 rounded-lg text-xs font-bold uppercase tracking-wider bg-violet-50 text-violet-600 dark:bg-violet-500/10 dark:text-violet-400 border border-violet-100 dark:border-violet-500/20">
                        {{ $location->type->value }}
                    </span>
                </div>
                <p class="text-sm text-gray-500 mt-1">Wallet Details & Holdings</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="text-right">
                <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Total Value</p>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                    @price($this->walletStats['total_value'])</h2>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Stats Cards -->
        <div class="space-y-6">
            <!-- P&L Card -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-100 dark:border-gray-700">
                <p class="text-xs text-gray-400 font-medium uppercase tracking-wider mb-2">Total Profit / Loss</p>
                <div class="flex items-baseline gap-2">
                    <span
                        class="text-3xl font-bold {{ $this->walletStats['pnl'] >= 0 ? 'text-emerald-500' : 'text-rose-500' }}">
                        {{ $this->walletStats['pnl'] >= 0 ? '+' : '' }}${{ number_format($this->walletStats['pnl'], 2) }}
                    </span>
                </div>
                <div
                    class="mt-2 text-sm {{ $this->walletStats['pnl_percent'] >= 0 ? 'text-emerald-600' : 'text-rose-600' }} font-bold">
                    {{ $this->walletStats['pnl_percent'] >= 0 ? '+' : '' }}{{ number_format($this->walletStats['pnl_percent'], 2) }}%
                    <span class="text-gray-400 font-normal">all time</span>
                </div>
            </div>

            <!-- Asset Count Card -->
            <div
                class="bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-100 dark:border-gray-700 flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-400 font-medium uppercase tracking-wider mb-1">Total Assets</p>
                    <span
                        class="text-3xl font-bold text-gray-900 dark:text-white">{{ $this->walletStats['asset_count'] }}</span>
                </div>
                <div
                    class="w-12 h-12 rounded-xl bg-violet-50 dark:bg-violet-500/10 flex items-center justify-center text-violet-600 dark:text-violet-400">
                    <i class="fa-solid fa-layer-group text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Chart -->
        <div
            class="lg:col-span-2 bg-white dark:bg-gray-800 p-6 rounded-2xl border border-gray-100 dark:border-gray-700">
            <h3 class="font-bold text-gray-900 dark:text-white text-lg mb-4">Asset Allocation</h3>
            <div class="h-64 relative flex justify-center items-center">
                @if(count($this->allocationChart['labels'] ?? []) > 0)
                            <x-chart type="doughnut" :data="$this->allocationChart" :options="[
                        'cutout' => '70%',
                        'plugins' => ['legend' => ['position' => 'right']]
                    ]" />
                @else
                    <div class="text-gray-400 text-sm">No assets found</div>
                @endif
            </div>
        </div>
    </div>

    <!-- Holdings Table -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <h3 class="font-bold text-gray-900 dark:text-white text-lg">Assets in {{ $location->name }}</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-xs text-gray-500 uppercase tracking-wider bg-gray-50/50 dark:bg-gray-900/50">
                        <th class="px-6 py-4 text-left font-semibold">Asset</th>
                        <th class="px-6 py-4 text-right font-semibold">Price</th>
                        <th class="px-6 py-4 text-right font-semibold">Quantity</th>
                        <th class="px-6 py-4 text-right font-semibold">Value</th>
                        <th class="px-6 py-4 text-right font-semibold">P&L</th>
                        <th class="px-6 py-4 text-center font-semibold"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                    @forelse($this->holdings as $holding)
                        <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-700/50 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <img src="{{ $holding->asset->logo_url }}" class="w-10 h-10 rounded-full"
                                        onerror="this.src='https://ui-avatars.com/api/?name={{ $holding->asset->symbol }}'">
                                    <div>
                                        <div class="font-bold text-gray-900 dark:text-white">{{ $holding->asset->name }}
                                        </div>
                                        <div class="text-xs text-gray-400">{{ $holding->asset->symbol }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900 dark:text-white">
                                @price($holding->current_price)
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900 dark:text-white">
                                {{ number_format($holding->quantity, 4) }}
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-bold text-gray-900 dark:text-white">
                                @price($holding->current_value)
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex flex-col items-end">
                                    <span
                                        class="text-sm font-bold {{ $holding->unrealized_pnl >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $holding->unrealized_pnl >= 0 ? '+' : '' }}${{ number_format(abs($holding->unrealized_pnl), 2) }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('portfolio.assets.show', $holding->asset->id) }}"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 hover:text-violet-600 hover:bg-violet-50 transition-all">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                No assets in this wallet yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>