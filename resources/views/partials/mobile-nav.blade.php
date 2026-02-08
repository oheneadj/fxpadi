<nav class="md:hidden fixed bottom-0 w-full bg-white border-t border-gray-200 z-50 flex justify-around py-3">
    <a href="{{ route('dashboard') }}"
        class="flex flex-col items-center gap-1 {{ request()->routeIs('dashboard') ? 'text-primary' : 'text-gray-400 hover:text-primary' }}">
        <i class="fa-solid fa-house text-lg"></i>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="{{ route('transactions.index') }}"
        class="flex flex-col items-center gap-1 {{ request()->routeIs('transactions.*') ? 'text-primary' : 'text-gray-400 hover:text-primary' }}">
        <i class="fa-solid fa-list-ul text-lg"></i>
        <span class="text-[10px] font-medium">Transact</span>
    </a>
    <a href="{{ route('products.index') }}"
        class="flex flex-col items-center gap-1 {{ request()->routeIs('products.*') ? 'text-primary' : 'text-gray-400 hover:text-primary' }}">
        <i class="fa-solid fa-box text-lg"></i>
        <span class="text-[10px] font-medium">Products</span>
    </a>
    <a href="{{ route('profile.index') }}"
        class="flex flex-col items-center gap-1 {{ request()->routeIs('profile.*') ? 'text-primary' : 'text-gray-400 hover:text-primary' }}">
        <i class="fa-solid fa-user text-lg"></i>
        <span class="text-[10px] font-medium">Profile</span>
    </a>
    <a href="{{ route('settings.index') }}"
        class="flex flex-col items-center gap-1 {{ request()->routeIs('settings.*') ? 'text-primary' : 'text-gray-400 hover:text-primary' }}">
        <i class="fa-solid fa-gear text-lg"></i>
        <span class="text-[10px] font-medium">Settings</span>
    </a>
</nav>