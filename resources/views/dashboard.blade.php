@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <h1 class="text-2xl font-bold text-gray-900">Welcome {{ Auth::user()->name }}</h1>
        <div class="flex items-center gap-2 flex-wrap">

            <!-- Date Picker -->
            <div class="relative">
                <button id="dateBtn" onclick="togglePopup('datePopup')"
                    class="flex items-center gap-2 px-3 py-1.5 bg-white border border-gray-200 rounded-lg text-xs font-medium text-gray-600 hover:bg-gray-50">
                    Oct 18 - Nov 18 <i class="fa-solid fa-chevron-down text-[10px]"></i>
                </button>
                <div id="datePopup"
                    class="hidden absolute right-0 sm:right-0 left-0 sm:left-auto top-full mt-2 w-full sm:w-64 bg-white rounded-xl shadow-lg border border-gray-100 p-4 z-50 popup-content">
                    <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Select Range</p>
                    <div class="space-y-1">
                        <button class="w-full text-left px-2 py-1.5 text-sm text-gray-700 hover:bg-gray-50 rounded-md">Last
                            7 Days</button>
                        <button
                            class="w-full text-left px-2 py-1.5 text-sm text-primary bg-primary/5 rounded-md font-medium">Last
                            30 Days</button>
                        <button class="w-full text-left px-2 py-1.5 text-sm text-gray-700 hover:bg-gray-50 rounded-md">This
                            Month</button>
                        <button class="w-full text-left px-2 py-1.5 text-sm text-gray-700 hover:bg-gray-50 rounded-md">Last
                            Month</button>
                    </div>
                </div>
            </div>

            <!-- Filter -->
            <div class="relative">
                <button id="filterBtn" onclick="togglePopup('filterPopup')"
                    class="flex items-center gap-2 px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50">
                    <i class="fa-solid fa-filter text-gray-400"></i> <span class="hidden sm:inline">Filter</span>
                </button>
                <div id="filterPopup"
                    class="hidden absolute right-0 sm:right-0 left-0 sm:left-auto top-full mt-2 w-full sm:w-56 bg-white rounded-xl shadow-lg border border-gray-100 p-4 z-50 popup-content">
                    <p class="text-xs font-semibold text-gray-500 uppercase mb-3">Filter By</p>
                    <div class="space-y-3">
                        <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                            <input type="checkbox" class="rounded text-primary focus:ring-primary/20 border-gray-300"
                                checked>
                            <span>Sales</span>
                        </label>
                        <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                            <input type="checkbox" class="rounded text-primary focus:ring-primary/20 border-gray-300"
                                checked>
                            <span>Revenue</span>
                        </label>
                        <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                            <input type="checkbox" class="rounded text-primary focus:ring-primary/20 border-gray-300">
                            <span>Traffic</span>
                        </label>
                    </div>
                    <button class="w-full mt-4 py-1.5 bg-primary text-white text-xs font-semibold rounded-lg">Apply
                        Filters</button>
                </div>
            </div>

            <!-- Export -->
            <div class="relative">
                <button id="exportBtn" onclick="togglePopup('exportPopup')"
                    class="flex items-center gap-2 px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50">
                    <i class="fa-solid fa-download text-gray-400"></i> <span class="hidden sm:inline">Export</span>
                </button>
                <div id="exportPopup"
                    class="hidden absolute right-0 sm:right-0 left-0 sm:left-auto top-full mt-2 w-full sm:w-40 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50 popup-content">
                    <button
                        class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                        <i class="fa-regular fa-file-pdf text-red-500"></i> PDF
                    </button>
                    <button
                        class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                        <i class="fa-regular fa-file-excel text-green-500"></i> Excel
                    </button>
                    <button
                        class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2">
                        <i class="fa-solid fa-file-csv text-blue-500"></i> CSV
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Stat Card 1 -->
        <div
            class="bg-white p-6 rounded-2xl border border-gray-100 shadow-soft hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2 text-gray-500 text-sm font-medium">
                    <i class="fa-regular fa-eye"></i> Page Views
                </div>
                <i class="fa-solid fa-ellipsis text-gray-300 cursor-pointer"></i>
            </div>
            <div class="flex items-baseline gap-3">
                <h3 class="text-3xl font-bold text-gray-900">12,450</h3>
                <span
                    class="px-2 py-0.5 bg-green-50 text-green-600 text-xs font-semibold rounded-full flex items-center gap-1">
                    <i class="fa-solid fa-arrow-trend-up"></i> 15.8%
                </span>
            </div>
        </div>

        <!-- Stat Card 2 -->
        <div
            class="bg-white p-6 rounded-2xl border border-gray-100 shadow-soft hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2 text-gray-500 text-sm font-medium">
                    <i class="fa-solid fa-sack-dollar"></i> Total Revenue
                </div>
                <i class="fa-solid fa-ellipsis text-gray-300 cursor-pointer"></i>
            </div>
            <div class="flex items-baseline gap-3">
                <h3 class="text-3xl font-bold text-gray-900">$363.95</h3>
                <span class="px-2 py-0.5 bg-red-50 text-red-600 text-xs font-semibold rounded-full flex items-center gap-1">
                    <i class="fa-solid fa-arrow-trend-down"></i> 34.0%
                </span>
            </div>
        </div>

        <!-- Stat Card 3 -->
        <div
            class="bg-white p-6 rounded-2xl border border-gray-100 shadow-soft hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2 text-gray-500 text-sm font-medium">
                    <i class="fa-solid fa-stopwatch"></i> Bounce Rate
                </div>
                <i class="fa-solid fa-ellipsis text-gray-300 cursor-pointer"></i>
            </div>
            <div class="flex items-baseline gap-3">
                <h3 class="text-3xl font-bold text-gray-900">86.5%</h3>
                <span
                    class="px-2 py-0.5 bg-green-50 text-green-600 text-xs font-semibold rounded-full flex items-center gap-1">
                    <i class="fa-solid fa-arrow-trend-up"></i> 24.2%
                </span>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Sales Overview -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-gray-100 shadow-soft">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Sales Overview</h3>
                    <div class="flex items-center gap-2 mt-1">
                        <h4 class="text-2xl font-bold text-gray-900">$9,257.51</h4>
                        <span class="text-sm text-green-500 font-medium">+ $143.50 increased</span>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button class="p-2 text-gray-400 hover:bg-gray-50 rounded-lg border border-gray-200"><i
                            class="fa-solid fa-filter"></i> Filter</button>
                </div>
            </div>
            <div class="h-64 w-full">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <!-- Total Subscriber -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-soft">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Total Subscriber</h3>
                    <div class="flex items-center gap-2 mt-1">
                        <h4 class="text-2xl font-bold text-gray-900">24,473</h4>
                        <span class="text-sm text-green-500 font-medium">+ 749 increased</span>
                    </div>
                </div>
                <select class="text-xs border-none bg-gray-50 rounded-md px-2 py-1 text-gray-600 focus:ring-0">
                    <option>Weekly</option>
                    <option>Monthly</option>
                </select>
            </div>
            <div class="h-64 w-full">
                <canvas id="subscriberChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Bottom Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Sales Distribution -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-soft">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-900">Sales Distribution</h3>
                <select class="text-xs border-none bg-gray-50 rounded-md px-2 py-1 text-gray-600 focus:ring-0">
                    <option>Monthly</option>
                </select>
            </div>
            <div class="flex justify-between items-center mb-6">
                <div>
                    <p class="text-xs text-gray-400">Website</p>
                    <p class="font-bold text-gray-900">$374.82</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Mobile App</p>
                    <p class="font-bold text-gray-900">$241.60</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400">Other</p>
                    <p class="font-bold text-gray-900">$213.42</p>
                </div>
            </div>
            <div class="h-48 w-full flex justify-center relative">
                <canvas id="distributionChart"></canvas>
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <div class="text-center mt-10">
                        <!-- Center text for doughnut if needed -->
                    </div>
                </div>
            </div>
        </div>

        <!-- List of Integration -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-gray-100 shadow-soft">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-900">List of Integration</h3>
                <a href="#" class="text-sm text-primary font-medium hover:underline">See All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-xs text-gray-400 uppercase border-b border-gray-100">
                            <th class="py-3 pl-2 font-medium">Application</th>
                            <th class="py-3 font-medium">Type</th>
                            <th class="py-3 font-medium">Rate</th>
                            <th class="py-3 pr-2 font-medium text-right">Profit</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        <tr class="group hover:bg-gray-50 transition-colors">
                            <td class="py-4 pl-2 flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                                    <i class="fa-brands fa-stripe-s"></i>
                                </div>
                                <span class="font-semibold text-gray-900">Stripe</span>
                            </td>
                            <td class="py-4 text-gray-500">Finance</td>
                            <td class="py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-24 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-primary rounded-full" style="width: 40%">
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-500">40%</span>
                                </div>
                            </td>
                            <td class="py-4 pr-2 text-right font-semibold text-gray-900">$650.00</td>
                        </tr>
                        <tr class="group hover:bg-gray-50 transition-colors">
                            <td class="py-4 pl-2 flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-600">
                                    <i class="fa-solid fa-bolt"></i>
                                </div>
                                <span class="font-semibold text-gray-900">Zapier</span>
                            </td>
                            <td class="py-4 text-gray-500">CRM</td>
                            <td class="py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-24 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-primary rounded-full" style="width: 80%">
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-500">80%</span>
                                </div>
                            </td>
                            <td class="py-4 pr-2 text-right font-semibold text-gray-900">$720.50</td>
                        </tr>
                        <tr class="group hover:bg-gray-50 transition-colors">
                            <td class="py-4 pl-2 flex items-center gap-3">
                                <div
                                    class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                                    <i class="fa-brands fa-shopify"></i>
                                </div>
                                <span class="font-semibold text-gray-900">Shopify</span>
                            </td>
                            <td class="py-4 text-gray-500">Marketplace</td>
                            <td class="py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-24 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-primary rounded-full" style="width: 20%">
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-500">20%</span>
                                </div>
                            </td>
                            <td class="py-4 pr-2 text-right font-semibold text-gray-900">$432.25</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Sales Overview Chart
            const salesCtx = document.getElementById('salesChart').getContext('2d');
            const salesChart = new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                        label: 'Sales',
                        data: [4200, 5100, 4800, 6200, 5800, 7100, 6800, 7500, 8200, 7800, 8900, 9257],
                        borderColor: '#007BFF',
                        backgroundColor: 'rgba(0, 123, 255, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 0,
                        pointHoverRadius: 6,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1f2937',
                            padding: 12,
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            displayColors: false,
                            callbacks: {
                                label: function (context) {
                                    return '$' + context.parsed.y.toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f3f4f6',
                                drawBorder: false
                            },
                            ticks: {
                                callback: function (value) {
                                    return '$' + (value / 1000) + 'k';
                                },
                                color: '#9ca3af'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#9ca3af'
                            }
                        }
                    }
                }
            });

            // Subscriber Chart
            const subscriberCtx = document.getElementById('subscriberChart').getContext('2d');
            const subscriberChart = new Chart(subscriberCtx, {
                type: 'bar',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: 'Subscribers',
                        data: [3200, 3800, 3500, 4200, 3900, 4500, 4100],
                        backgroundColor: '#007BFF',
                        borderRadius: 6,
                        barThickness: 20
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1f2937',
                            padding: 12,
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            displayColors: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f3f4f6',
                                drawBorder: false
                            },
                            ticks: {
                                callback: function (value) {
                                    return (value / 1000) + 'k';
                                },
                                color: '#9ca3af'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#9ca3af'
                            }
                        }
                    }
                }
            });

            // Distribution Chart (Doughnut)
            const distributionCtx = document.getElementById('distributionChart').getContext('2d');
            const distributionChart = new Chart(distributionCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Website', 'Mobile App', 'Other'],
                    datasets: [{
                        data: [374.82, 241.60, 213.42],
                        backgroundColor: ['#007BFF', '#339CFF', '#E5F1FF'],
                        borderWidth: 0,
                        cutout: '70%'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1f2937',
                            padding: 12,
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            displayColors: true,
                            callbacks: {
                                label: function (context) {
                                    return context.label + ': $' + context.parsed.toFixed(2);
                                }
                            }
                        }
                    }
                }
            });

            // Popup toggle function
            function togglePopup(popupId) {
                const popup = document.getElementById(popupId);
                const allPopups = document.querySelectorAll('.popup-content');

                // Close all other popups
                allPopups.forEach(p => {
                    if (p.id !== popupId) {
                        p.classList.add('hidden');
                    }
                });

                // Toggle current popup
                popup.classList.toggle('hidden');
            }

            // Close popups when clicking outside
            document.addEventListener('click', function (event) {
                const popups = document.querySelectorAll('.popup-content');
                const buttons = document.querySelectorAll('#dateBtn, #filterBtn, #exportBtn');

                let clickedButton = false;
                buttons.forEach(btn => {
                    if (btn.contains(event.target)) {
                        clickedButton = true;
                    }
                });

                if (!clickedButton) {
                    let clickedInside = false;
                    popups.forEach(popup => {
                        if (popup.contains(event.target)) {
                            clickedInside = true;
                        }
                    });

                    if (!clickedInside) {
                        popups.forEach(popup => {
                            popup.classList.add('hidden');
                        });
                    }
                }
            });
        </script>
    @endpush
@endsection