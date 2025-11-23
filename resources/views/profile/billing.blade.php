@extends('layouts.app')

@section('title', 'Billing')

@section('content')
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Settings Sidebar -->
        @include('partials.settings-sidebar')

        <!-- Main Content -->
        <div class="flex-1 space-y-6">
            <div class="mb-8">
                <h2 class="text-lg font-bold text-gray-900">Billing & Plans</h2>
                <p class="text-sm text-gray-500">Manage your plan and payment methods.</p>
            </div>

            <!-- Current Plan -->
            <div class="bg-white border border-gray-200 rounded-xl p-6 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-gray-900">Pro Plan</h3>
                    <p class="text-sm text-gray-500">$29/month, billed annually</p>
                </div>
                <button
                    class="px-4 py-2 bg-white border border-gray-200 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50">Change
                    Plan</button>
            </div>

            <!-- Payment Method -->
            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <h3 class="font-bold text-gray-900 mb-4">Payment Method</h3>
                <div class="flex items-center gap-4 p-4 border border-gray-200 rounded-lg mb-4">
                    <div
                        class="w-10 h-6 bg-blue-900 rounded flex items-center justify-center text-white text-xs font-bold italic">
                        VISA</div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Visa ending in 4242</p>
                        <p class="text-xs text-gray-500">Expiry 12/2024</p>
                    </div>
                    <button class="text-sm text-primary font-medium hover:underline">Edit</button>
                </div>
                <button class="text-sm text-gray-600 font-medium hover:text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Add Payment Method
                </button>
            </div>
        </div>
    </div>

    <!-- Billing History -->
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden mt-8">
        <div class="p-6 border-b border-gray-100">
            <h3 class="font-bold text-gray-900">Billing History</h3>
            <p class="text-sm text-gray-500">See the transaction you made</p>
        </div>
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                <tr>
                    <th class="px-6 py-4 font-medium">Invoice</th>
                    <th class="px-6 py-4 font-medium">Date</th>
                    <th class="px-6 py-4 font-medium">Amount</th>
                    <th class="px-6 py-4 font-medium">Status</th>
                    <th class="px-6 py-4 font-medium text-right">Tracking & Address</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-100">
                <tr class="group hover:bg-gray-50">
                    <td class="px-6 py-4 flex items-center gap-3">
                        <input type="checkbox" class="rounded text-primary focus:ring-primary/20 border-gray-300">
                        <span class="font-medium text-gray-900">Account Sale</span>
                    </td>
                    <td class="px-6 py-4 text-gray-500">Apr 14, 2024</td>
                    <td class="px-6 py-4 font-medium text-gray-900">$3,050</td>
                    <td class="px-6 py-4"><span
                            class="px-2 py-1 bg-green-50 text-green-600 text-xs font-semibold rounded-full">Pending</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex flex-col items-end">
                            <span class="text-primary font-medium text-xs">LM580405575CN</span>
                            <span class="text-xs text-gray-400">313 Main Road, Sunderland</span>
                        </div>
                    </td>
                </tr>
                <tr class="group hover:bg-gray-50">
                    <td class="px-6 py-4 flex items-center gap-3">
                        <input type="checkbox" class="rounded text-primary focus:ring-primary/20 border-gray-300">
                        <span class="font-medium text-gray-900">Account Sale</span>
                    </td>
                    <td class="px-6 py-4 text-gray-500">Jun 24, 2008</td>
                    <td class="px-6 py-4 font-medium text-gray-900">$1,050</td>
                    <td class="px-6 py-4"><span
                            class="px-2 py-1 bg-red-50 text-red-600 text-xs font-semibold rounded-full">Cancelled</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex flex-col items-end">
                            <span class="text-primary font-medium text-xs">AZ938540353US</span>
                            <span class="text-xs text-gray-400">96 Grange Road, Peterborough</span>
                        </div>
                    </td>
                </tr>
                <tr class="group hover:bg-gray-50">
                    <td class="px-6 py-4 flex items-center gap-3">
                        <input type="checkbox" class="rounded text-primary focus:ring-primary/20 border-gray-300" checked>
                        <span class="font-medium text-gray-900">Netflix Subscription</span>
                    </td>
                    <td class="px-6 py-4 text-gray-500">Feb 28, 2004</td>
                    <td class="px-6 py-4 font-medium text-gray-900">$800</td>
                    <td class="px-6 py-4"><span
                            class="px-2 py-1 bg-green-50 text-green-600 text-xs font-semibold rounded-full">Refund</span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex flex-col items-end">
                            <span class="text-primary font-medium text-xs">3S331605504US</span>
                            <span class="text-xs text-gray-400">2 New Street, Harrogate</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection