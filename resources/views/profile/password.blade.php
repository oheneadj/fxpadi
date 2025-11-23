@extends('layouts.app')

@section('title', 'Password')

@section('content')
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Settings Sidebar -->
        @include('partials.settings-sidebar')

        <!-- Main Content -->
        <div class="flex-1">
            <div class="mb-8">
                <h2 class="text-lg font-bold text-gray-900">Password</h2>
                <p class="text-sm text-gray-500">Please enter your current password to change your
                    password.</p>
            </div>

            <form class="space-y-6 bg-white border border-gray-200 rounded-xl p-6" method="POST"
                action="{{ route('profile.password.update') }}">
                @csrf
                @method('PUT')

                @if (session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">
                        {{ session('success') }}
                    </div>
                @endif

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
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Current
                        Password</label>
                    <div class="relative">
                        <input type="password" name="current_password" id="current_password"
                            class="w-full px-3 py-2 pr-10 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                            required>
                        <button type="button" onclick="togglePassword('current_password')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i class="fa-regular fa-eye" id="current_password_icon"></i>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">New Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="new_password"
                            class="w-full px-3 py-2 pr-10 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                            required>
                        <button type="button" onclick="togglePassword('new_password')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i class="fa-regular fa-eye" id="new_password_icon"></i>
                        </button>
                    </div>
                    <p class="text-xs text-gray-500 mt-1.5">Your new password must be more than 8
                        characters.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm New
                        Password</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="confirm_password"
                            class="w-full px-3 py-2 pr-10 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
                            required>
                        <button type="button" onclick="togglePassword('confirm_password')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i class="fa-regular fa-eye" id="confirm_password_icon"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                    <button type="button"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">Cancel</button>
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-primary rounded-lg hover:bg-primary-light shadow-glow transition-all">Update
                        Password</button>
                </div>
            </form>
        </div>
    </div>
@endsection