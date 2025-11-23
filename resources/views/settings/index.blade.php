@extends('layouts.app')

@section('title', 'Settings')

@section('content')
    <!-- General Settings -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-soft p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">General Settings</h2>
        <div class="space-y-4">
            <div class="flex items-center justify-between py-3 border-b border-gray-50">
                <div>
                    <p class="font-medium text-gray-900">Dark Mode</p>
                    <p class="text-xs text-gray-500">Switch between light and dark themes</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer">
                    <div
                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                    </div>
                </label>
            </div>
            <div class="flex items-center justify-between py-3 border-b border-gray-50">
                <div>
                    <p class="font-medium text-gray-900">Email Notifications</p>
                    <p class="text-xs text-gray-500">Receive daily summaries</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer" checked>
                    <div
                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                    </div>
                </label>
            </div>
            <div class="flex items-center justify-between py-3 border-b border-gray-50">
                <div>
                    <p class="font-medium text-gray-900">Language</p>
                    <p class="text-xs text-gray-500">Select your preferred language</p>
                </div>
                <select
                    class="text-sm border-gray-200 rounded-lg focus:ring-primary/20 focus:border-primary bg-gray-50 py-1.5 px-3">
                    <option>English (US)</option>
                    <option>Spanish</option>
                    <option>French</option>
                    <option>German</option>
                </select>
            </div>
        </div>
    </div>
@endsection