<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('Notifications')" :subheading="__('Configure how and when you want to be notified')">
        <form wire:submit="save" class="mt-6 space-y-8">
            <!-- Delivery Channels -->
            <div class="space-y-4">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Delivery Channels</h3>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm space-y-6">
                    <div class="flex items-start justify-between">
                        <div class="space-y-1">
                            <h4 class="font-bold text-gray-900">Email Notifications</h4>
                            <p class="text-sm text-gray-500">Receive price alerts and digests via email.</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="emailEnabled" class="sr-only peer">
                            <div
                                class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                            </div>
                        </label>
                    </div>

                    <div class="border-t border-gray-100 my-4"></div>

                    <div class="space-y-4">
                        <div class="flex items-start justify-between">
                            <div class="space-y-1">
                                <h4 class="font-bold text-gray-900">Telegram Integration</h4>
                                <p class="text-sm text-gray-500">Get instant alerts via our Telegram bot.</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" wire:model="telegramEnabled" class="sr-only peer">
                                <div
                                    class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                                </div>
                            </label>
                        </div>
                        @if($telegramEnabled)
                            <div class="space-y-1">
                                <label class="block text-sm font-medium text-gray-700">Telegram Handle</label>
                                <input wire:model="telegramHandle" type="text" placeholder="@username"
                                    class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary" />
                            </div>
                        @endif
                    </div>

                    <div class="border-t border-gray-100 my-4"></div>

                    <div class="space-y-4">
                        <div class="flex items-start justify-between">
                            <div class="space-y-1">
                                <h4 class="font-bold text-gray-900">SMS Notifications</h4>
                                <p class="text-sm text-gray-500">Receive critical alerts via SMS (charges may apply).
                                </p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" wire:model="smsEnabled" class="sr-only peer">
                                <div
                                    class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                                </div>
                            </label>
                        </div>
                        @if($smsEnabled)
                            <div class="space-y-1">
                                <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                                <input wire:model="phoneNumber" type="text" placeholder="+1234567890"
                                    class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary" />
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Frequency -->
            <div class="space-y-4">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Digest Frequency</h3>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach($frequencies as $f)
                            <label
                                class="relative flex cursor-pointer rounded-lg border bg-white p-4 shadow-sm focus:outline-none {{ $frequency == $f->value ? 'border-primary ring-2 ring-primary' : 'border-gray-300' }}">
                                <input type="radio" wire:model="frequency" value="{{ $f->value }}" class="sr-only">
                                <span class="flex flex-1">
                                    <span class="flex flex-col">
                                        <span
                                            class="block text-sm font-medium text-gray-900">{{ ucfirst($f->value) }}</span>
                                        <span class="mt-1 flex items-center text-sm text-gray-500">Receive a summary of your
                                            portfolio {{ $f->value }}.</span>
                                    </span>
                                </span>
                                <i
                                    class="fa-solid fa-check-circle text-primary {{ $frequency == $f->value ? 'opacity-100' : 'opacity-0' }} ml-3 h-5 w-5"></i>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-600 transition-colors">Save
                    Preferences</button>
            </div>
        </form>
    </x-settings.layout>
</section>