@extends('layouts.app')

@section('title', 'Create Payment')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">New Payment</h1>
            <p class="text-gray-500">Send money to anyone, anywhere.</p>
        </div>

        <form class="space-y-6" onsubmit="event.preventDefault(); showToast('Payment processed successfully!');">
            <!-- Amount -->
            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Amount</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-semibold">$</span>
                    <input type="number" placeholder="0.00"
                        class="w-full pl-8 pr-4 py-3 text-2xl font-bold text-gray-900 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                </div>
            </div>

            <!-- Recipient -->
            <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
                <h3 class="font-bold text-gray-900">Recipient Details</h3>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email or Username</label>
                    <div class="relative">
                        <i class="fa-regular fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" placeholder="@username or email"
                            class="w-full pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                    </div>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
                <h3 class="font-bold text-gray-900">Payment Method</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label
                        class="cursor-pointer border border-primary bg-primary/5 rounded-lg p-4 flex items-center gap-3 transition-all">
                        <input type="radio" name="payment_method" checked class="text-primary focus:ring-primary">
                        <div
                            class="w-10 h-6 bg-blue-900 rounded flex items-center justify-center text-white text-xs font-bold italic">
                            VISA</div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Visa ending in 4242</p>
                            <p class="text-xs text-gray-500">Expires 12/24</p>
                        </div>
                    </label>
                    <label
                        class="cursor-pointer border border-gray-200 hover:border-gray-300 rounded-lg p-4 flex items-center gap-3 transition-all">
                        <input type="radio" name="payment_method" class="text-primary focus:ring-primary">
                        <div
                            class="w-10 h-6 bg-gray-800 rounded flex items-center justify-center text-white text-xs font-bold">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Nexus Balance</p>
                            <p class="text-xs text-gray-500">$12,450.00 available</p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Category & Note -->
            <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
                <h3 class="font-bold text-gray-900">Additional Info</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Category</label>
                        <select
                            class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                            <option>General</option>
                            <option>Services</option>
                            <option>Shopping</option>
                            <option>Transfer</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Reference (Optional)</label>
                        <input type="text" placeholder="#INV-001"
                            class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Note</label>
                    <textarea rows="3" placeholder="What is this payment for?"
                        class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all resize-none"></textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 pt-4">
                <a href="{{ route('dashboard') }}"
                    class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-all">Cancel</a>
                <button type="submit"
                    class="px-6 py-2.5 text-sm font-medium text-white bg-primary rounded-lg hover:bg-primary-light shadow-glow transition-all">
                    Send Payment <i class="fa-solid fa-arrow-right ml-2"></i>
                </button>
            </div>
        </form>
    </div>
@endsection