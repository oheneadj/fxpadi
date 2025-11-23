@extends('layouts.auth')

@section('title', 'Verify OTP')

@section('auth-content')
    <div class="bg-white w-full max-w-md rounded-2xl shadow-soft p-8">
        <div class="text-center mb-8">
            <div
                class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center text-primary font-bold text-2xl mx-auto mb-4">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Check your email</h1>
            <p class="text-gray-500 text-sm mt-2">We sent a 4-digit code to your email.</p>
        </div>

        <form class="space-y-8"
            onsubmit="event.preventDefault(); window.location.href='{{ route('password.reset', ['token' => 'dummy']) }}';">
            <div class="flex justify-center gap-3">
                <input type="text" maxlength="1"
                    class="w-14 h-14 text-center text-2xl font-bold bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                    required>
                <input type="text" maxlength="1"
                    class="w-14 h-14 text-center text-2xl font-bold bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                    required>
                <input type="text" maxlength="1"
                    class="w-14 h-14 text-center text-2xl font-bold bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                    required>
                <input type="text" maxlength="1"
                    class="w-14 h-14 text-center text-2xl font-bold bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                    required>
            </div>

            <button type="submit"
                class="w-full py-3 bg-primary hover:bg-primary-light text-white font-semibold rounded-xl shadow-glow transition-all transform active:scale-[0.98]">
                Verify Code
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-8">
            Didn't receive the email? <a href="#" class="text-primary font-medium hover:underline">Click to resend</a>
        </p>
    </div>
@endsection