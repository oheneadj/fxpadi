<aside
    class="w-64 bg-white border-r border-gray-200 flex-col transition-transform duration-300 fixed md:relative inset-y-0 left-0 z-40 md:translate-x-0 -translate-x-full md:flex"
    id="sidebar">
    <div class="p-6 flex items-center gap-3">
        <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white font-bold text-xl">
            <x-app-logo />
        </div>
        <span class="text-xl font-bold text-gray-900 tracking-tight">{{config('app.name')}}</span>
    </div>

    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
        <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">General</p>

        <a href="{{ route('dashboard') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors group {{ request()->routeIs('dashboard') ? 'bg-primary/10 text-primary' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i
                class="fa-solid fa-home w-5 text-center {{ request()->routeIs('dashboard') ? '' : 'text-gray-400 group-hover:text-primary' }}"></i>
            <span class="font-medium">Dashboard</span>
        </a>
        <a href="{{ route('payment.show') }}"
            class="flex items-center gap-3 px-3 py-2.5 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg transition-colors group">
            <i class="fa-solid fa-wallet w-5 text-center text-gray-400 group-hover:text-primary transition-colors"></i>
            <span class="font-medium">Payment</span>
        </a>
        <a href="#"
            class="flex items-center gap-3 px-3 py-2.5 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg transition-colors group">
            <i class="fa-solid fa-users w-5 text-center text-gray-400 group-hover:text-primary transition-colors"></i>
            <span class="font-medium">Customers</span>
        </a>
        <a href="#"
            class="flex items-center gap-3 px-3 py-2.5 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg transition-colors group">
            <div class="relative">
                <i
                    class="fa-solid fa-message w-5 text-center text-gray-400 group-hover:text-primary transition-colors"></i>
                <span class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full"></span>
            </div>
            <span class="font-medium">Message</span>
        </a>

        <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-6 mb-2">Tools</p>

        <a href="{{ route('products.index') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors group {{ request()->routeIs('products.*') ? 'bg-primary/10 text-primary' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i
                class="fa-solid fa-box w-5 text-center {{ request()->routeIs('products.*') ? '' : 'text-gray-400 group-hover:text-primary' }}"></i>
            <span class="font-medium">Products</span>
        </a>
        <a href="#"
            class="flex items-center gap-3 px-3 py-2.5 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg transition-colors group">
            <i
                class="fa-solid fa-file-invoice w-5 text-center text-gray-400 group-hover:text-primary transition-colors"></i>
            <span class="font-medium">Invoice</span>
        </a>
        <a href="#"
            class="flex items-center gap-3 px-3 py-2.5 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg transition-colors group">
            <i
                class="fa-solid fa-chart-pie w-5 text-center text-gray-400 group-hover:text-primary transition-colors"></i>
            <span class="font-medium">Analytics</span>
        </a>

        <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-6 mb-2">Support</p>

        <a href="{{ route('settings.index') }}"
            class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors group {{ request()->routeIs('settings.*') ? 'bg-primary/10 text-primary' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i
                class="fa-solid fa-gear w-5 text-center {{ request()->routeIs('settings.*') ? '' : 'text-gray-400 group-hover:text-primary' }}"></i>
            <span class="font-medium">Settings</span>
        </a>
        <a href="#"
            class="flex items-center gap-3 px-3 py-2.5 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg transition-colors group">
            <i
                class="fa-solid fa-shield-halved w-5 text-center text-gray-400 group-hover:text-primary transition-colors"></i>
            <span class="font-medium">Security</span>
        </a>
        <a href="#"
            class="flex items-center gap-3 px-3 py-2.5 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg transition-colors group">
            <i
                class="fa-solid fa-circle-question w-5 text-center text-gray-400 group-hover:text-primary transition-colors"></i>
            <span class="font-medium">Help</span>
        </a>
    </nav>

    <div class="p-4 border-t border-gray-200">
        <div class="bg-gray-50 p-3 rounded-xl flex items-center gap-3 cursor-pointer hover:bg-gray-100 transition-colors"
            onclick="window.location.href='{{ route('profile.index') }}'">
            <img src="{{ Auth::user()->avatar ? Storage::url(Auth::user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=random' }}"
                alt="User" class="w-10 h-10 rounded-full">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500 truncate">Business Account</p>
            </div>
            <i class="fa-solid fa-chevron-right text-gray-400 text-xs"></i>
        </div>
    </div>
</aside>