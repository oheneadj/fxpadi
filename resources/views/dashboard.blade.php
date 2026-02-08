@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Portfolio Overview</h1>
        <div class="flex items-center gap-2">
            <button onclick="Livewire.dispatch('openModal', { component: 'transactions.transaction-form' })"
                class="px-4 py-2 bg-primary text-white text-sm font-semibold rounded-xl hover:bg-primary-600 transition-colors">
                <i class="fa-solid fa-plus"></i> New Transaction
            </button>
        </div>
    </div>

    <livewire:portfolio.dashboard />

@endsection

@push('scripts')
    <script>
        // Modal toggle logic (if not using a package)
        window.addEventListener('openModal', event => {
            // Basic implementation for demonstration
            console.log('Open modal:', event.detail.component);
        });
    </script>
@endpush