<div class="flex items-start max-md:flex-col gap-6">
    <div class="w-full md:w-64 flex-shrink-0">
        <nav class="space-y-1">
            <a href="{{ route('profile.edit') }}" wire:navigate
                class="block px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('profile.edit') ? 'bg-primary/10 text-primary' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                {{ __('Profile') }}
            </a>
            <a href="{{ route('profile.edit') }}" wire:navigate
                class="block px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('profile.edit') ? 'bg-primary/10 text-primary' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                {{ __('Profile') }}
            </a>
            <a href="{{ route('settings.alerts') }}" wire:navigate <a href="{{ route('settings.alerts') }}"
                wire:navigate
                class="block px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('settings.alerts') ? 'bg-primary/10 text-primary' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                {{ __('Price Alerts') }}
            </a>
            <a href="{{ route('settings.notifications') }}" wire:navigate
                class="block px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('settings.notifications') ? 'bg-primary/10 text-primary' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                {{ __('Notifications') }}
            </a>
            <a href="{{ route('user-password.edit') }}" wire:navigate
                class="block px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('user-password.edit') ? 'bg-primary/10 text-primary' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                {{ __('Password') }}
            </a>
            @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                <a href="{{ route('two-factor.show') }}" wire:navigate
                    class="block px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('two-factor.show') ? 'bg-primary/10 text-primary' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    {{ __('Two-Factor Auth') }}
                </a>
            @endif
            <a href="{{ route('appearance.edit') }}" wire:navigate
                class="block px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('appearance.edit') ? 'bg-primary/10 text-primary' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                {{ __('Appearance') }}
            </a>
        </nav>
    </div>

    <div class="w-full h-px bg-gray-200 md:hidden"></div>

    <div class="flex-1 min-w-0">
        <h2 class="text-lg font-bold text-gray-900">{{ $heading ?? '' }}</h2>
        <p class="text-sm text-gray-500 mb-6">{{ $subheading ?? '' }}</p>

        <div class="max-w-2xl">
            {{ $slot }}
        </div>
    </div>
</div>