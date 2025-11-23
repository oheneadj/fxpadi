<div class="w-full lg:w-64 flex-shrink-0">
    <nav class="space-y-1">
        <a href="{{ route('profile.index') }}"
            class="flex items-center gap-3 px-3 py-2 text-sm font-medium {{ request()->routeIs('profile.index') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} rounded-lg">
            <i class="fa-regular fa-user w-5 text-center"></i> Profile
        </a>
        <a href="{{ route('profile.password') }}"
            class="flex items-center gap-3 px-3 py-2 text-sm font-medium {{ request()->routeIs('profile.password') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} rounded-lg">
            <i class="fa-solid fa-lock w-5 text-center"></i> Password
        </a>
        <a href="{{ route('profile.team') }}"
            class="flex items-center gap-3 px-3 py-2 text-sm font-medium {{ request()->routeIs('profile.team') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} rounded-lg">
            <i class="fa-solid fa-users w-5 text-center"></i> Team
        </a>
        <a href="{{ route('profile.billing') }}"
            class="flex items-center gap-3 px-3 py-2 text-sm font-medium {{ request()->routeIs('profile.billing') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} rounded-lg">
            <i class="fa-solid fa-credit-card w-5 text-center"></i> Billing
        </a>
        <a href="{{ route('profile.security') }}"
            class="flex items-center gap-3 px-3 py-2 text-sm font-medium {{ request()->routeIs('profile.security') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} rounded-lg">
            <i class="fa-solid fa-shield-halved w-5 text-center"></i> Security
        </a>
        <a href="{{ route('profile.integrations') }}"
            class="flex items-center gap-3 px-3 py-2 text-sm font-medium {{ request()->routeIs('profile.integrations') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }} rounded-lg">
            <i class="fa-solid fa-plug w-5 text-center"></i> Integrations
        </a>
    </nav>
</div>