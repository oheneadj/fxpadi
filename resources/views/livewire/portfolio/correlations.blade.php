<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Asset Correlations</h1>
            <p class="text-sm text-gray-500">Analyze how your assets move in relation to each other (30 Days)</p>
        </div>
        <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700">
            <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    @if(empty($matrix))
        <div class="bg-white p-12 rounded-2xl border border-gray-100 shadow-soft text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-chart-network text-gray-400 text-2xl"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Not Enough Data</h3>
            <p class="text-gray-500 mt-2">We need more price history or holdings to calculate correlations.</p>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-gray-100 shadow-soft overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-center">
                    <thead>
                        <tr>
                            <th class="p-4 bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase">Asset</th>
                            @foreach($assets as $asset)
                                <th class="p-4 bg-gray-50 text-xs font-semibold text-gray-500 uppercase">{{ $asset->symbol }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($assets as $rowAsset)
                            <tr class="hover:bg-gray-50/50">
                                <td class="p-4 text-left font-bold text-gray-900 bg-gray-50/30">{{ $rowAsset->symbol }}</td>
                                @foreach($assets as $colAsset)
                                    @php
                                        $val = $matrix[$rowAsset->id][$colAsset->id] ?? 0;
                                        $bg = 'bg-gray-50';
                                        $text = 'text-gray-400';

                                        if ($rowAsset->id === $colAsset->id) {
                                            $bg = 'bg-gray-100';
                                            $text = 'text-gray-400';
                                        } else {
                                            if ($val > 0.7) {
                                                $bg = 'bg-red-100';
                                                $text = 'text-red-700';
                                            } elseif ($val > 0.3) {
                                                $bg = 'bg-orange-50';
                                                $text = 'text-orange-600';
                                            } elseif ($val > -0.3) {
                                                $bg = 'bg-gray-50';
                                                $text = 'text-gray-500';
                                            } // Neutral
                                            else {
                                                $bg = 'bg-green-100';
                                                $text = 'text-green-700';
                                            } // Inverse correlation (Good for hedging)
                                        }
                                    @endphp
                                    <td class="p-4 {{ $bg }}">
                                        <span
                                            class="text-sm font-medium {{ $text }}">{{ $rowAsset->id === $colAsset->id ? '1.0' : number_format($val, 2) }}</span>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
                <h4 class="font-bold text-gray-900 mb-2">How to read this?</h4>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-red-500"></span> <strong>High
                            Correlation (> 0.7):</strong> Assets move together. Less diversification.</li>
                    <li class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-green-500"></span>
                        <strong>Negative Correlation (< -0.3):</strong> Assets move oppositely. Good for hedging.</li>
                    <li class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-gray-400"></span> <strong>Low
                            Correlation (-0.3 to 0.3):</strong> Assets move independently.</li>
                </ul>
            </div>
        </div>
    @endif
</div>