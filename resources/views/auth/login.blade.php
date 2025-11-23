@extends('layouts.auth')

@section('title', 'Login')

@section('auth-content')
    <div class="bg-white w-full max-w-md rounded-2xl shadow-soft p-8">
        <div class="text-center mb-8">
            <div class="w-16 h-16 rounded-xl flex items-center justify-center text-white font-bold text-2xl mx-auto mb-4">
                <x-app-logo />
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Welcome Back</h1>
            <p class="text-gray-500 text-sm mt-2">Please enter your details to sign in.</p>
        </div>

        <form class="space-y-5" method="POST" action="{{ route('login') }}">
            @csrf

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                <div class="relative">
                    <i class="fa-regular fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email"
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                        required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="password" name="password" placeholder="Enter your password"
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                        required>
                    <i
                        class="fa-regular fa-eye absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 cursor-pointer hover:text-gray-600"></i>
                </div>
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember"
                        class="w-4 h-4 rounded text-primary focus:ring-primary/20 border-gray-300">
                    <span class="text-gray-600">Remember me</span>
                </label>
                <a href="{{ route('password.request') }}" class="text-primary font-medium hover:underline">Forgot
                    Password?</a>
            </div>

            <button type="submit"
                class="w-full py-3 bg-primary hover:bg-primary-light text-white font-semibold rounded-xl shadow-glow transition-all transform active:scale-[0.98]">
                Sign In
            </button>
        </form>

        <div class="relative my-8">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-200"></div>
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="px-2 bg-white text-gray-500">Or continue with</span>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <button
                class="flex items-center justify-center gap-2 py-2.5 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                <i class="fa-brands fa-google text-red-500"></i>
                <span class="text-sm font-medium text-gray-700">Google</span>
            </button>
            <button
                class="flex items-center justify-center gap-2 py-2.5 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                <i class="fa-brands fa-apple text-black"></i>
                <span class="text-sm font-medium text-gray-700">Apple</span>
            </button>
        </div>

        <p class="text-center text-sm text-gray-500 mt-8">
            Don't have an account? <a href="{{ route('register') }}" class="text-primary font-medium hover:underline">Sign
                up</a>
        </p>
    </div>
@endsection