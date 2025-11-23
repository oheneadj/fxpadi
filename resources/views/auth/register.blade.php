@extends('layouts.auth')

@section('title', 'Register')

@section('auth-content')
    <div class="bg-white w-full max-w-md rounded-2xl shadow-soft p-8">
        <div class="text-center mb-8">
            <div class="w-16 h-16 rounded-xl flex items-center justify-center text-white font-bold text-2xl mx-auto mb-4">
                <x-app-logo />
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Create Account</h1>
            <p class="text-gray-500 text-sm mt-2">Join Nexus today and start managing your business.</p>
        </div>

        <form class="space-y-5" method="POST" action="{{ route('register') }}">
            @csrf

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
                <div class="relative">
                    <i class="fa-regular fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="John Doe"
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                        required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                <div class="relative">
                    <i class="fa-regular fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="john@example.com"
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                        required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="password" name="password" placeholder="Create a password"
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                        required>
                </div>
            </div>

            <div class="flex items-start gap-2 text-sm">
                <input type="checkbox" class="mt-1 w-4 h-4 rounded text-primary focus:ring-primary/20 border-gray-300"
                    required>
                <span class="text-gray-600">I agree to the <a href="#"
                        class="text-primary font-medium hover:underline">Terms of Service</a> and <a href="#"
                        class="text-primary font-medium hover:underline">Privacy Policy</a>.</span>
            </div>

            <button type="submit"
                class="w-full py-3 bg-primary hover:bg-primary-light text-white font-semibold rounded-xl shadow-glow transition-all transform active:scale-[0.98]">
                Create Account
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-8">
            Already have an account? <a href="{{ route('login') }}" class="text-primary font-medium hover:underline">Sign
                in</a>
        </p>
    </div>
@endsection