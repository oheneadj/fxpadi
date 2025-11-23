@extends('layouts.app')

@section('title', 'Payment Details')

@section('content')
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <h1 class="text-2xl font-bold text-gray-900">Payment Details</h1>
                    <span class="px-2.5 py-0.5 bg-green-50 text-green-600 text-xs font-bold rounded-full">Completed</span>
                </div>
                <p class="text-gray-500 text-sm">Transaction ID: <span class="font-mono text-gray-700">#TRX-89234982</span>
                </p>
            </div>
            <div class="flex gap-3">
                <button
                    class="px-4 py-2 bg-white border border-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-all">
                    <i class="fa-solid fa-download mr-2"></i> Receipt
                </button>
                <button
                    class="px-4 py-2 bg-white border border-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-all">
                    <i class="fa-solid fa-share mr-2"></i> Share
                </button>
            </div>
        </div>

        <!-- Main Card -->
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden mb-6">
            <!-- Amount Section -->
            <div class="p-8 text-center border-b border-gray-100 bg-gray-50/50">
                <p class="text-sm text-gray-500 font-medium mb-2">Total Amount</p>
                <h2 class="text-4xl font-bold text-gray-900 mb-2">$1,250.00</h2>
                <p class="text-sm text-gray-400">Paid on Apr 14, 2024 at 10:30 AM</p>
            </div>

            <!-- Details Grid -->
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Sender/Receiver -->
                <div class="space-y-6">
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">From</p>
                        <div class="flex items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name=Alex+Morgan&background=random"
                                class="w-10 h-10 rounded-full">
                            <div>
                                <p class="font-bold text-gray-900">Alex Morgan</p>
                                <p class="text-sm text-gray-500">alex@nexus.io</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">To</p>
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold">
                                DS</div>
                            <div>
                                <p class="font-bold text-gray-900">Design Studio Inc.</p>
                                <p class="text-sm text-gray-500">billing@designstudio.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Info -->
                <div class="space-y-4">
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Payment Method</p>
                        <div class="flex items-center gap-2">
                            <div
                                class="w-8 h-5 bg-blue-900 rounded flex items-center justify-center text-white text-[10px] font-bold italic">
                                VISA</div>
                            <span class="text-sm font-medium text-gray-900">•••• 4242</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Category</p>
                        <span
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-gray-100 text-gray-700 text-xs font-medium">
                            <i class="fa-solid fa-briefcase text-[10px]"></i> Services
                        </span>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Note</p>
                        <p class="text-sm text-gray-600 italic">"Q2 Web Design Project - 50% Deposit"</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timeline/Status -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h3 class="font-bold text-gray-900 mb-4">Timeline</h3>
            <div
                class="space-y-6 relative before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-gray-100">
                <div class="relative pl-8">
                    <div class="absolute left-0 top-1 w-4 h-4 bg-green-500 rounded-full border-4 border-white shadow-sm">
                    </div>
                    <p class="text-sm font-bold text-gray-900">Payment Completed</p>
                    <p class="text-xs text-gray-500">Apr 14, 2024 - 10:30 AM</p>
                </div>
                <div class="relative pl-8">
                    <div class="absolute left-0 top-1 w-4 h-4 bg-gray-200 rounded-full border-4 border-white"></div>
                    <p class="text-sm font-medium text-gray-600">Payment Processed</p>
                    <p class="text-xs text-gray-500">Apr 14, 2024 - 10:29 AM</p>
                </div>
                <div class="relative pl-8">
                    <div class="absolute left-0 top-1 w-4 h-4 bg-gray-200 rounded-full border-4 border-white"></div>
                    <p class="text-sm font-medium text-gray-600">Payment Initiated</p>
                    <p class="text-xs text-gray-500">Apr 14, 2024 - 10:28 AM</p>
                </div>
            </div>
        </div>
    </div>
@endsection