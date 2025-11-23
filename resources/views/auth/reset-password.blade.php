@extends('layouts.auth')

@section('title', 'Reset Password')

@section('auth-content')
    <div class="bg-white w-full max-w-md rounded-2xl shadow-soft p-8">
        <div class="text-center mb-8">
            <div
                class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-green-600 font-bold text-2xl mx-auto mb-4">
                <i class="fa-solid fa-check"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Set New Password</h1>
            <p class="text-gray-500 text-sm mt-2">Must be at least 8 characters.</p>
        </div>

        <form class="space-y-5" onsubmit="event.preventDefault(); window.location.href='{{ route('login') }}';">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">New Password</label>
                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="password" placeholder="Enter new password"
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                        required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm Password</label>
                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="password" placeholder="Confirm new password"
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                        required>
                </div>
            </div>

            <button type="submit"
                class="w-full py-3 bg-primary hover:bg-primary-light text-white font-semibold rounded-xl shadow-glow transition-all transform active:scale-[0.98]">
                Reset Password
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-8">
            <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 flex items-center justify-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Back to log in
            </a>
        </p>
    </div>
@endsection