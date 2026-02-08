<div class="space-y-8 lg:px-24">
    <!-- Hero Stats Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Main Balance Card - Dark Gradient with Glow -->
        <div class="lg:col-span-2 relative group">
            <div class="absolute inset-0 bg-gradient-to-r from-violet-600 to-indigo-600 rounded-2xl blur-xl opacity-30 group-hover:opacity-50 transition-opacity"></div>
            <div class="relative bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 p-6 rounded-2xl text-white overflow-hidden border border-gray-700/50">
                <!-- Animated background elements -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-violet-500/10 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-cyan-500/10 rounded-full blur-3xl"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-32 bg-gradient-to-r from-violet-500/5 via-transparent to-cyan-500/5 rotate-12"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-violet-500/25">
                                <i class="fa-solid fa-wallet text-white text-xl"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm font-medium">Total Portfolio Value</p>
                                <p class="text-gray-500 text-xs">All assets combined</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <button wire:click="refreshPrices" 
                                    wire:loading.attr="disabled"
                                    class="group flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/5 hover:border-white/20 transition-all text-xs text-gray-400 hover:text-white cursor-pointer disabled:opacity-50">
                                <i class="fa-solid fa-rotate-right" wire:loading.class="fa-spin" wire:target="refreshPrices"></i>
                                <span wire:loading.remove wire:target="refreshPrices" class="group-hover:underline decoration-white/30 underline-offset-4">Sync Prices</span>
                                <span wire:loading wire:target="refreshPrices">Syncing...</span>
                            </button>
                            <div class="flex items-center gap-2 pl-3 border-l border-white/10">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.5)] animate-pulse"></span>
                                <span class="text-xs text-emerald-400 font-medium tracking-wide">LIVE</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-end justify-between">
                        <div>
                            <h2 class="text-5xl font-bold tracking-tight bg-gradient-to-r from-white via-gray-100 to-gray-300 bg-clip-text text-transparent">
                                @price($totalValue)
                            </h2>
                            @if($todayChange['amount'] !== 0)
                                <div class="flex items-center gap-3 mt-3">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-bold {{ $todayChange['amount'] > 0 ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-rose-500/20 text-rose-400 border border-rose-500/30' }}">
                                        <i class="fa-solid {{ $todayChange['amount'] > 0 ? 'fa-caret-up' : 'fa-caret-down' }}"></i>
                                        {{ number_format(abs($todayChange['percent']), 2) }}%
                                    </span>
                                    <span class="text-gray-500 text-sm">
                                        {{ $todayChange['amount'] > 0 ? '+' : '' }}${{ number_format($todayChange['amount'], 2) }} today
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div class="hidden md:flex items-center gap-1">
                            @foreach($holdings->take(4) as $holding)
                                <img src="{{ $holding->asset->logo_url }}" 
                                     class="w-8 h-8 rounded-full ring-2 ring-gray-800 -ml-2 first:ml-0 hover:scale-110 transition-transform"
                                     title="{{ $holding->asset->name }}"
                                     onerror="this.src='https://ui-avatars.com/api/?name={{ $holding->asset->symbol }}&background=random'">
                            @endforeach
                            @if(count($holdings) > 4)
                                <span class="w-8 h-8 rounded-full bg-gray-700 ring-2 ring-gray-800 -ml-2 flex items-center justify-center text-xs text-gray-400 font-bold">
                                    +{{ count($holdings) - 4 }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats Cards -->
        <div class="relative overflow-hidden bg-white dark:bg-gray-800 p-5 rounded-2xl border border-gray-100 dark:border-gray-700 hover:shadow-xl hover:shadow-emerald-500/10 transition-all duration-300 group">
            <!-- Decorative Background SVG -->
            <div class="absolute -right-6 -bottom-6 opacity-10 group-hover:opacity-20 transition-all duration-500 rotate-12 scale-150">
                @if($topPerformers->isNotEmpty())
                    <img src="{{ $topPerformers->first()->asset->logo_url }}" class="w-32 h-32" alt="Background">
                @else
                    <i class="fa-solid fa-trophy text-8xl text-emerald-500"></i>
                @endif
            </div>
            
            <div class="relative">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-lg shadow-emerald-500/25 group-hover:scale-110 transition-transform duration-300">
                        <i class="fa-solid fa-arrow-trend-up text-white text-xl"></i>
                    </div>
                    @if($topPerformers->isNotEmpty())
                        <div class="flex flex-col items-end">
                            <span class="text-emerald-500 dark:text-emerald-400 text-sm font-bold bg-emerald-50 dark:bg-emerald-500/10 px-2.5 py-1 rounded-lg border border-emerald-100 dark:border-emerald-500/20">
                                +{{ number_format($topPerformers->first()->pnl_percent, 1) }}%
                            </span>
                            <span class="text-[10px] text-gray-400 mt-1 font-medium uppercase tracking-wider">24h Change</span>
                        </div>
                    @else
                        <span class="text-gray-400 text-xs font-bold bg-gray-50 dark:bg-gray-700 px-2.5 py-1 rounded-lg">--</span>
                    @endif
                </div>
                
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Top Performer</p>
                    @if($topPerformers->isNotEmpty())
                        <div class="flex items-center gap-3">
                            <div class="relative">
                                <img src="{{ $topPerformers->first()->asset->logo_url }}" 
                                     class="w-8 h-8 rounded-full ring-2 ring-white dark:ring-gray-800 shadow-sm"
                                     onerror="this.src='https://ui-avatars.com/api/?name={{ $topPerformers->first()->asset->symbol }}'">
                                <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-emerald-500 rounded-full border-2 border-white dark:border-gray-800 flex items-center justify-center">
                                    <i class="fa-solid fa-check text-[8px] text-white"></i>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-gray-900 dark:text-white font-bold text-lg leading-tight">{{ $topPerformers->first()->asset->name }}</h3>
                                <p class="text-gray-400 text-xs font-medium">{{ $topPerformers->first()->asset->symbol }}</p>
                            </div>
                        </div>
                    @else
                        <p class="text-gray-300 dark:text-gray-600 font-bold text-lg italic">No data yet</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Active Assets Card -->
        <div class="relative overflow-hidden bg-white dark:bg-gray-800 p-5 rounded-2xl border border-gray-100 dark:border-gray-700 hover:shadow-xl hover:shadow-violet-500/10 transition-all duration-300 group">
            <!-- Decorative Background SVG -->
            <div class="absolute -right-8 -bottom-8 opacity-5 group-hover:opacity-15 transition-all duration-500 rotate-12 scale-110">
                <svg width="140" height="140" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" fill="#8B5CF6" fill-opacity="0.5"/>
                    <path d="M17 8L12 11L7 8L12 5L17 8Z" fill="#8B5CF6"/>
                    <path d="M17 12L12 15L7 12" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M17 16L12 19L7 16" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            
            <div class="relative">
                <div class="flex items-start justify-between mb-4">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center shadow-lg shadow-violet-500/25 group-hover:scale-110 transition-transform duration-300">
                        <i class="fa-solid fa-layer-group text-white text-xl"></i>
                    </div>
                    <div class="flex flex-col items-end">
                        <span class="text-violet-500 dark:text-violet-400 text-sm font-bold bg-violet-50 dark:bg-violet-500/10 px-2.5 py-1 rounded-lg border border-violet-100 dark:border-violet-500/20">
                            {{ $healthMetrics['sector_count'] ?? 0 }}
                        </span>
                        <span class="text-[10px] text-gray-400 mt-1 font-medium uppercase tracking-wider">Sectors</span>
                    </div>
                </div>
                
                <div>
                    <p class="text-gray-500 dark:text-gray-400 text-xs font-bold uppercase tracking-wider mb-1">Active Assets</p>
                    <div class="flex items-baseline gap-2">
                        <h3 class="text-gray-900 dark:text-white font-bold text-5xl">{{ count($holdings) }}</h3>
                        <span class="text-sm text-gray-400 font-medium">holdings</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Performance Chart -->
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-bold text-gray-900 dark:text-white text-lg">Portfolio Performance</h3>
                    <p class="text-sm text-gray-500">Track your portfolio growth over time</p>
                </div>
                <div class="flex items-center gap-2 bg-gray-50 dark:bg-gray-700 p-1 rounded-xl">
                    @foreach(['7' => '7D', '30' => '1M', '90' => '3M', '365' => '1Y'] as $days => $label)
                        <button wire:click="updateTimeframe('{{ $days }}')" 
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg {{ $timeframe == $days ? 'bg-white dark:bg-gray-600 text-gray-900 dark:text-white shadow-sm' : 'text-gray-500 hover:text-gray-900 dark:hover:text-white' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="h-80 w-full relative" wire:ignore>
                <div id="portfolioPerformanceChart" class="w-full h-full"></div>
            </div>
        </div>

        <!-- Allocation Donut -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700">
            <h3 class="font-bold text-gray-900 dark:text-white text-lg mb-2">Asset Allocation</h3>
            <p class="text-sm text-gray-500 mb-4">Distribution by asset type</p>
            <div class="h-52 relative flex justify-center items-center">
                @if(count($assetAllocationChart['labels'] ?? []) > 0)
                    <x-chart type="doughnut" :data="$assetAllocationChart" :options="[
                        'cutout' => '70%',
                        'plugins' => ['legend' => ['display' => false]]
                    ]" />
                    <div class="absolute inset-0 flex items-center justify-center flex-col">
                        <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ count($holdings) }}</span>
                        <span class="text-xs text-gray-500">Assets</span>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center text-gray-400 text-sm">
                        <i class="fa-solid fa-chart-pie text-4xl mb-2 text-gray-200"></i>
                        <p>No allocation data</p>
                    </div>
                @endif
            </div>
            <!-- Legend -->
            <div class="flex flex-wrap justify-center gap-3 mt-4">
                @if(isset($assetAllocationChart['labels']) && isset($assetAllocationChart['datasets'][0]['backgroundColor']))
                    @foreach($assetAllocationChart['labels'] as $index => $label)
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full" style="background: {{ $assetAllocationChart['datasets'][0]['backgroundColor'][$index] ?? '#6366f1' }}"></span>
                            <span class="text-xs text-gray-600">{{ $label }}</span>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <!-- Holdings Table -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-gray-900 dark:text-white text-lg">Your Holdings</h3>
                <p class="text-sm text-gray-500">Real-time portfolio breakdown</p>
            </div>
            <a href="{{ route('transactions.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-violet-600 to-indigo-600 text-white rounded-xl text-sm font-semibold hover:shadow-lg hover:shadow-violet-500/25 transition-all group">
                <i class="fa-solid fa-plus"></i>
                Add Trade
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-xs text-gray-500 uppercase tracking-wider bg-gray-50/50 dark:bg-gray-900/50">
                        <th class="px-6 py-4 text-left font-semibold">Asset</th>
                        <th class="px-6 py-4 text-right font-semibold">Price</th>
                        <th class="px-6 py-4 text-right font-semibold">Holdings</th>
                        <th class="px-6 py-4 text-right font-semibold">Value</th>
                        <th class="px-6 py-4 text-right font-semibold">P&L</th>
                        <th class="px-6 py-4 text-center font-semibold"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-700">
                    @forelse($holdings as $holding)
                        <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-700/50 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="relative">
                                        <img src="{{ $holding->asset->logo_url }}" alt="{{ $holding->asset->symbol }}"
                                             class="w-11 h-11 rounded-full bg-gray-100 p-0.5 ring-2 ring-gray-50 group-hover:ring-violet-100 transition-all"
                                             onerror="this.src='https://ui-avatars.com/api/?name={{ $holding->asset->symbol }}&background=random'">
                                    </div>
                                    <div>
                                        <a href="{{ route('portfolio.assets.show', $holding->asset->id) }}"
                                           class="font-bold text-gray-900 dark:text-white hover:text-violet-600 transition-colors">
                                            {{ $holding->asset->name }}
                                        </a>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="text-xs font-bold text-gray-400">{{ $holding->asset->symbol }}</span>
                                            @if($holding->asset->type->value === 'crypto')
                                                <span class="text-[10px] px-1.5 py-0.5 bg-violet-50 text-violet-600 rounded font-semibold uppercase">Crypto</span>
                                            @elseif($holding->asset->type->value === 'stock')
                                                <span class="text-[10px] px-1.5 py-0.5 bg-blue-50 text-blue-600 rounded font-semibold uppercase">Stock</span>
                                            @else
                                                <span class="text-[10px] px-1.5 py-0.5 bg-amber-50 text-amber-600 rounded font-semibold uppercase">Metal</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="text-sm font-semibold text-gray-900 dark:text-white">@price($holding->current_price)</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <p class="text-sm font-bold text-gray-900 dark:text-white">{{ number_format($holding->quantity, 4) }}</p>
                                <div class="flex items-center justify-end gap-1 mt-0.5">
                                    <i class="fa-solid fa-wallet text-[10px] text-gray-400"></i>
                                    <span class="text-xs text-gray-400">{{ $holding->location->name ?? 'Unknown' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span class="text-sm font-bold text-gray-900 dark:text-white">${{ number_format($holding->current_value, 2) }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex flex-col items-end">
                                    <span class="text-sm font-bold {{ $holding->unrealized_pnl >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                        {{ $holding->unrealized_pnl >= 0 ? '+' : '' }}${{ number_format(abs($holding->unrealized_pnl), 2) }}
                                    </span>
                                    <span class="text-xs {{ $holding->pnl_percent >= 0 ? 'text-emerald-500' : 'text-rose-500' }}">
                                        {{ $holding->pnl_percent >= 0 ? '+' : '' }}{{ number_format($holding->pnl_percent ?? 0, 2) }}%
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('portfolio.assets.show', $holding->asset->id) }}" 
                                   class="inline-flex items-center justify-center w-9 h-9 rounded-xl text-gray-400 hover:text-violet-600 hover:bg-violet-50 transition-all">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 bg-gradient-to-br from-violet-100 to-indigo-100 rounded-2xl flex items-center justify-center mb-4">
                                        <i class="fa-solid fa-coins text-violet-400 text-3xl"></i>
                                    </div>
                                    <p class="text-gray-900 font-bold text-lg">No assets yet</p>
                                    <p class="text-gray-500 text-sm mt-1 max-w-xs">Start building your portfolio by adding your first transaction</p>
                                    <a href="{{ route('transactions.index') }}"
                                       class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-violet-600 to-indigo-600 text-white rounded-xl text-sm font-semibold hover:shadow-lg hover:shadow-violet-500/25 transition-all">
                                        <i class="fa-solid fa-plus"></i>
                                        Add Transaction
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Wallets Grid -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-900 dark:text-white text-lg">Your Wallets</h3>
                <p class="text-sm text-gray-500">Manage your connected wallets and exchanges</p>
            </div>
            <!-- Optional: Add Wallet Button could go here -->
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($wallets as $wallet)
                @php
                    $walletIcon = match($wallet->type->value ?? 'wallet') {
                        'exchange' => 'fa-building-columns',
                        'broker' => 'fa-chart-line',
                        default => 'fa-wallet'
                    };
                    $gradient = match($wallet->type->value ?? 'wallet') {
                        'exchange' => 'from-blue-500 to-indigo-600',
                        'broker' => 'from-emerald-500 to-teal-600',
                        default => 'from-violet-500 to-purple-600'
                    };
                @endphp
                <div class="bg-white dark:bg-gray-800 p-5 rounded-2xl border border-gray-100 dark:border-gray-700 hover:shadow-lg transition-all group relative">
                    <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity flex gap-2">
                        <button wire:click="editLocation({{ $wallet->id }})" class="p-1.5 text-gray-400 hover:text-violet-600 hover:bg-violet-50 rounded-lg transition-colors">
                            <i class="fa-solid fa-pen text-xs"></i>
                        </button>
                        <button wire:click="confirmDeleteLocation({{ $wallet->id }})" class="p-1.5 text-gray-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                            <i class="fa-solid fa-trash text-xs"></i>
                        </button>
                    </div>

                    <a href="{{ route('portfolio.wallets.show', $wallet->id) }}" class="block">
                        <div class="flex items-start gap-4 mb-4">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $gradient }} flex items-center justify-center text-white shadow-lg">
                                <i class="fa-solid {{ $walletIcon }} text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 dark:text-white group-hover:text-violet-600 transition-colors">{{ $wallet->name }}</h4>
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mt-0.5">{{ $wallet->type->value ?? 'Wallet' }}</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <p class="text-xs text-gray-400 font-medium mb-1">Total Value</p>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white">@price($wallet->calculated_total_value)</h3>
                        </div>
                    </a>

                    @if(count($wallet->top_assets) > 0)
                        <div class="pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center gap-2">
                            <div class="flex items-center -space-x-2">
                                @foreach($wallet->top_assets as $asset)
                                    <img src="{{ $asset['logo_url'] }}" 
                                         class="w-6 h-6 rounded-full border-2 border-white dark:border-gray-800"
                                         title="{{ $asset['name'] }}"
                                         onerror="this.src='https://ui-avatars.com/api/?name={{ $asset['symbol'] }}&background=random'">
                                @endforeach
                            </div>
                            @if($wallet->holdings->count() > 5)
                                <span class="text-xs text-gray-400 font-medium">+{{ $wallet->holdings->count() - 5 }} more</span>
                            @endif
                        </div>
                    @else
                         <div class="pt-4 border-t border-gray-100 dark:border-gray-700">
                            <span class="text-xs text-gray-400 italic">No assets</span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- Edit Wallet Modal -->
    <x-modal name="edit-wallet-modal" :show="$showEditModal" focusable>
        <div class="p-6 bg-white dark:bg-gray-800">
            <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                Edit Wallet
            </h2>
            
            <div class="space-y-4">
                <div>
                    <label for="editingName" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
                    <input type="text" wire:model="editingName" id="editingName" 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-violet-500 focus:ring-violet-500 sm:text-sm dark:bg-gray-900 dark:border-gray-700 dark:text-white">
                    @error('editingName') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="editingType" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Type</label>
                    <select wire:model="editingType" id="editingType"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-violet-500 focus:ring-violet-500 sm:text-sm dark:bg-gray-900 dark:border-gray-700 dark:text-white">
                        <option value="wallet">Wallet</option>
                        <option value="exchange">Exchange</option>
                        <option value="broker">Broker</option>
                    </select>
                     @error('editingType') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button wire:click="cancelEdit" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
                    Cancel
                </button>
                <button wire:click="updateLocation" class="px-4 py-2 text-sm font-medium text-white bg-violet-600 rounded-lg hover:bg-violet-700">
                    Save Changes
                </button>
            </div>
        </div>
    </x-modal>

    <!-- Delete Confirmation Modal -->
    <x-modal name="delete-wallet-modal" :show="$showDeleteModal" focusable>
        <div class="p-6 bg-white dark:bg-gray-800">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-2">
                Delete Wallet?
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">
                Are you sure you want to delete this wallet? <strong class="text-rose-500">All associated holdings and history for this wallet will be permanently deleted.</strong> This action cannot be undone.
            </p>

            <div class="flex justify-end gap-3">
                <button wire:click="cancelEdit" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
                    Cancel
                </button>
                <button wire:click="deleteLocation" class="px-4 py-2 text-sm font-medium text-white bg-rose-600 rounded-lg hover:bg-rose-700">
                    Delete Wallet
                </button>
            </div>
        </div>
    </x-modal>

    @push('scripts')
    <script>
        let portfolioChart;

        document.addEventListener('livewire:initialized', () => {
            initPortfolioChart(@json($historyChart));

            Livewire.on('updateChart', (data) => {
                if (portfolioChart) {
                    portfolioChart.series[0].setData(data[0]);
                }
            });
        });

        function initPortfolioChart(data) {
            // Highcharts global options for dark/light mode compatibility could go here
            
            portfolioChart = Highcharts.chart('portfolioPerformanceChart', {
                chart: {
                    type: 'area',
                    backgroundColor: 'transparent',
                    fontFamily: 'Inter, sans-serif',
                    height: 320,
                    marginLeft: 0,
                    marginRight: 0
                },
                title: { text: null },
                credits: { enabled: false },
                xAxis: {
                    type: 'datetime',
                    lineColor: 'transparent',
                    tickColor: 'transparent',
                    labels: {
                        style: { color: '#9CA3AF' }
                    },
                    gridLineWidth: 0
                },
                yAxis: {
                    title: { text: null },
                    gridLineColor: '#F3F4F6', // dark: #374151 handled via CSS if needed or JS check
                    gridLineDashStyle: 'LongDash',
                    labels: {
                        enabled: false
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(255, 255, 255, 0.95)',
                    borderWidth: 0,
                    borderRadius: 12,
                    shadow: {
                        opacity: 0.1
                    },
                    useHTML: true,
                    headerFormat: '<span style="font-size: 10px; color: #6B7280; font-family: Inter, sans-serif;">{point.key}</span><br/>',
                    pointFormatter: function() {
                        return `<div style="display: flex; align-items: center; gap: 8px; margin-top: 4px; font-family: Inter, sans-serif;">
                            <span style="width: 8px; height: 8px; border-radius: 50%; background-color: ${this.color}"></span>
                            <span style="font-weight: 600; font-size: 14px; color: #111827">$${this.y.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>
                        </div>`;
                    },
                    padding: 12,
                    followPointer: true,
                    hideDelay: 0
                },
                plotOptions: {
                    area: {
                        fillColor: {
                            linearGradient: { x1: 0, y1: 0, x2: 0, y2: 1 },
                            stops: [
                                [0, 'rgba(16, 185, 129, 0.2)'], // Emerald top
                                [1, 'rgba(16, 185, 129, 0.0)']  // Transparent bottom
                            ]
                        },
                        marker: { 
                            radius: 0, 
                            states: { 
                                hover: { 
                                    radius: 6, 
                                    lineWidth: 0,
                                    fillColor: '#10B981',
                                    halo: {
                                        size: 12,
                                        opacity: 0.25,
                                        attributes: {
                                            fill: '#10B981'
                                        }
                                    }
                                } 
                            } 
                        },
                        lineWidth: 3,
                        states: { hover: { lineWidth: 3 } },
                        threshold: null,
                        lineColor: '#10B981'
                    }
                },
                series: [{
                    name: 'Portfolio Value',
                    data: data,
                    showInLegend: false,
                    animation: {
                        duration: 1000
                    }
                }]
            });
        }
    </script>
    @endpush
</div>