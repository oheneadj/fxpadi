@extends('layouts.app')

@section('title', 'Integrations')

@section('content')
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Settings Sidebar -->
        @include('partials.settings-sidebar')

        <!-- Main Content -->
        <div class="flex-1">
            <div class="mb-8">
                <h2 class="text-lg font-bold text-gray-900">Integrations</h2>
                <p class="text-sm text-gray-500">Connect with third-party applications.</p>
            </div>

            <div class="space-y-4">
                <div class="bg-white border border-gray-200 rounded-xl p-6 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center text-white text-xl">
                            <i class="fa-brands fa-google"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">Google Drive</h3>
                            <p class="text-xs text-gray-500">Sync your files automatically.</p>
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer" checked>
                        <div
                            class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                        </div>
                    </label>
                </div>

                <div class="bg-white border border-gray-200 rounded-xl p-6 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-black rounded-lg flex items-center justify-center text-white text-xl">
                            <i class="fa-brands fa-github"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">GitHub</h3>
                            <p class="text-xs text-gray-500">Link your repositories.</p>
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer">
                        <div
                            class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                        </div>
                    </label>
                </div>
            </div>
            <div class="mt-8">
                @livewire('api-key-manager')
            </div>


        </div>
    </div>
@endsection