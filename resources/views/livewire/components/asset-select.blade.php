<div class="relative" x-data="{ open: @entangle('showDropdown') }">
    <div class="relative">
        @if($selectedAsset)
            <div class="flex items-center gap-3 w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl">
                <img src="{{ $selectedAsset->logo_url }}" class="w-8 h-8 rounded-full border border-gray-100"
                    onerror="this.src='https://ui-avatars.com/api/?name={{ $selectedAsset->symbol }}&background=random'">
                <div class="flex-1">
                    <span class="font-bold text-gray-900">{{ $selectedAsset->symbol }}</span>
                    <span class="text-sm text-gray-500 ml-1">{{ $selectedAsset->name }}</span>
                </div>
                <button type="button" wire:click="clearSelection" class="text-gray-400 hover:text-red-500 p-1">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @else
            <input type="text" wire:model.live.debounce.300ms="search"
                class="w-full rounded-xl border-gray-200 bg-gray-50 focus:border-indigo-500 focus:ring focus:ring-indigo-200/50 transition-all pl-10 pr-4 py-2.5"
                placeholder="Search assets (e.g. Bitcoin, AAPL)..." @focus="open = true" @click.away="open = false">
            <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
        @endif
    </div>

    @if($showDropdown && count($results) > 0)
        <div
            class="absolute z-50 w-full mt-1 bg-white border border-gray-100 rounded-2xl shadow-xl max-h-72 overflow-y-auto overflow-x-hidden p-2 space-y-1">
            <div class="px-2 py-1 text-[10px] uppercase tracking-wider font-bold text-gray-400">Search Results</div>
            @foreach($results as $asset)
                <button type="button" wire:click="selectAsset({{ json_encode($asset) }})"
                    class="w-full px-3 py-2 text-left hover:bg-indigo-50 rounded-xl flex items-center justify-between transition-all group">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center font-bold text-xs text-gray-400 border border-gray-100 overflow-hidden shadow-sm">
                            @if($asset['logo_url'])
                                <img src="{{ $asset['logo_url'] }}" class="w-full h-full object-cover">
                            @else
                                {{ substr($asset['symbol'], 0, 1) }}
                            @endif
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-gray-900">{{ $asset['symbol'] }}</span>
                                @if($asset['is_local'])
                                    <span
                                        class="text-[8px] bg-green-100 text-green-600 px-1 rounded font-bold uppercase">Saved</span>
                                @else
                                    <span class="text-[8px] bg-blue-100 text-blue-600 px-1 rounded font-bold uppercase">New</span>
                                @endif
                            </div>
                            <div class="text-xs text-gray-500 truncate max-w-[150px]">{{ $asset['name'] }}</div>
                        </div>
                    </div>
                    <i class="fa-solid fa-plus text-gray-300 group-hover:text-indigo-500 transition-colors"></i>
                </button>
            @endforeach
        </div>
    @elseif($showDropdown && strlen($search) >= 2)
        <div
            class="absolute z-50 w-full mt-1 bg-white border border-gray-100 rounded-xl shadow-lg p-4 text-center text-gray-500 text-sm">
            No assets found.
        </div>
    @endif
</div>