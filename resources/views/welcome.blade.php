@extends('layouts.guest')

@section('title', 'Welcome')

@section('content')
    <div class="min-h-screen bg-white font-sans text-gray-900 selection:bg-blue-100 selection:text-blue-900">
        <!-- Navbar -->
        <nav class="fixed w-full z-50 bg-white/80 backdrop-blur-md border-b border-gray-100 transition-all duration-300"
            x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center gap-2">
                        <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center text-white">
                            <i class="fa-solid fa-pen-nib text-sm"></i>
                        </div>
                        <span class="font-bold text-xl tracking-tight">FXPadi</span>
                    </div>

                    <!-- Desktop Menu -->
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="#" class="text-sm font-medium text-gray-600 hover:text-primary transition-colors">Home</a>
                        <a href="#features"
                            class="text-sm font-medium text-gray-600 hover:text-primary transition-colors">Features</a>
                        <a href="#pricing"
                            class="text-sm font-medium text-gray-600 hover:text-primary transition-colors">Pricing</a>
                        <a href="#about"
                            class="text-sm font-medium text-gray-600 hover:text-primary transition-colors">About</a>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="hidden md:flex items-center gap-4">
                        @auth
                            <a href="{{ route('dashboard') }}"
                                class="text-sm font-medium text-gray-900 hover:text-primary">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-900 hover:text-primary">Log
                                in</a>
                            <a href="{{ route('register') }}"
                                class="px-5 py-2.5 bg-primary text-white text-sm font-medium rounded-full hover:bg-primary-light transition-all shadow-lg shadow-blue-200 hover:shadow-blue-300 hover:-translate-y-0.5">
                                Start Journaling Free
                            </a>
                        @endauth
                    </div>

                    <!-- Mobile menu button -->
                    <div class="md:hidden flex items-center">
                        <button type="button" class="text-gray-500 hover:text-gray-900 focus:outline-none">
                            <i class="fa-solid fa-bars text-xl"></i>
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- 1. HERO SECTION -->
        <section class="pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
                <!-- Background Blobs -->
                <div
                    class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full max-w-4xl -z-10 opacity-30 pointer-events-none">
                    <div
                        class="absolute top-20 left-10 w-72 h-72 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl animate-blob">
                    </div>
                    <div
                        class="absolute top-20 right-10 w-72 h-72 bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000">
                    </div>
                    <div
                        class="absolute -bottom-8 left-20 w-72 h-72 bg-teal-200 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-4000">
                    </div>
                </div>

                <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold tracking-tight text-gray-900 mb-6 leading-tight"
                    data-aos="fade-up">
                    Your Trading Friend. <br class="hidden md:block" />
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary">Your Trading
                        Edge.</span>
                </h1>
                <p class="mt-4 max-w-2xl mx-auto text-xl text-gray-500 mb-10" data-aos="fade-up" data-aos-delay="100">
                    Meet <strong>FXPadi</strong>, the forex journaling app that helps you trade smarter, stay consistent,
                    and grow faster—with the simplicity of a writing pad and the support of a trusted friend.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <a href="{{ route('register') }}"
                        class="px-8 py-4 bg-primary text-white text-base font-medium rounded-full hover:bg-primary-light transition-all shadow-xl hover:shadow-2xl hover:-translate-y-1 flex items-center justify-center gap-2">
                        Start Journaling Free <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="#features"
                        class="px-8 py-4 bg-white text-gray-700 border border-gray-200 text-base font-medium rounded-full hover:bg-gray-50 transition-all flex items-center justify-center">
                        Explore Features
                    </a>
                </div>
                <p class="text-sm text-gray-400 mb-16" data-aos="fade-in" data-aos-delay="300">No credit card required.</p>

                <!-- Dashboard Mockup -->
                <div class="relative max-w-5xl mx-auto mt-12" data-aos="fade-up" data-aos-delay="400">
                    <div
                        class="bg-gray-900 rounded-3xl p-2 shadow-2xl border border-gray-800 transform rotate-x-12 perspective-1000 hover:rotate-x-0 transition-transform duration-700 ease-out">
                        <div class="bg-gray-100 rounded-2xl overflow-hidden aspect-[16/10] relative group">
                            <!-- Sidebar -->
                            <div
                                class="absolute left-0 top-0 bottom-0 w-16 bg-white border-r border-gray-200 flex flex-col items-center py-6 gap-6 z-20">
                                <div
                                    class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center text-white mb-4 shadow-lg shadow-primary/30">
                                    <i class="fa-solid fa-pen-nib text-xs"></i>
                                </div>
                                <div class="p-2 rounded-lg bg-gray-100 text-gray-900"><i class="fa-solid fa-house"></i>
                                </div>
                                <div
                                    class="p-2 rounded-lg text-gray-400 hover:text-gray-900 transition-colors cursor-pointer">
                                    <i class="fa-solid fa-chart-pie"></i></div>
                                <div
                                    class="p-2 rounded-lg text-gray-400 hover:text-gray-900 transition-colors cursor-pointer">
                                    <i class="fa-solid fa-book"></i></div>
                                <div
                                    class="p-2 rounded-lg text-gray-400 hover:text-gray-900 transition-colors cursor-pointer">
                                    <i class="fa-solid fa-gear"></i></div>
                            </div>

                            <!-- Main Content -->
                            <div class="absolute left-16 top-0 right-0 bottom-0 bg-gray-50 p-6 overflow-hidden">
                                <!-- Top Bar -->
                                <div class="flex justify-between items-center mb-8">
                                    <h3 class="text-xl font-bold text-gray-900">Dashboard</h3>
                                    <div class="flex items-center gap-4">
                                        <div class="w-8 h-8 rounded-full bg-gray-200 animate-pulse"></div>
                                        <div
                                            class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-xs font-bold shadow-md">
                                            JD</div>
                                    </div>
                                </div>

                                <!-- Cards Grid -->
                                <div class="grid grid-cols-3 gap-6 mb-8">
                                    <div
                                        class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                                        <div class="text-gray-500 text-xs mb-1 font-medium uppercase tracking-wider">Win
                                            Rate</div>
                                        <div class="text-2xl font-bold text-gray-900">68%</div>
                                        <div class="text-xs text-green-500 mt-1"><i class="fa-solid fa-arrow-up"></i> 2.4%
                                        </div>
                                    </div>
                                    <div
                                        class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                                        <div class="text-gray-500 text-xs mb-1 font-medium uppercase tracking-wider">Profit
                                            Factor</div>
                                        <div class="text-2xl font-bold text-green-500">2.4</div>
                                        <div class="text-xs text-green-500 mt-1"><i class="fa-solid fa-arrow-up"></i> 0.1
                                        </div>
                                    </div>
                                    <div
                                        class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                                        <div class="text-gray-500 text-xs mb-1 font-medium uppercase tracking-wider">Trades
                                        </div>
                                        <div class="text-2xl font-bold text-gray-900">142</div>
                                        <div class="text-xs text-gray-400 mt-1">Total</div>
                                    </div>
                                </div>

                                <!-- Chart Area -->
                                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 h-64 flex flex-col">
                                    <div class="flex justify-between items-center mb-4">
                                        <h4 class="font-bold text-gray-700 text-sm">Equity Curve</h4>
                                        <div class="flex gap-2">
                                            <div class="w-2 h-2 rounded-full bg-primary"></div>
                                            <div class="w-2 h-2 rounded-full bg-gray-200"></div>
                                        </div>
                                    </div>
                                    <div class="flex-1 flex items-end justify-between gap-2">
                                        @foreach([40, 55, 45, 60, 55, 70, 65, 80, 75, 85, 90, 95] as $height)
                                            <div class="w-full bg-blue-50 rounded-t-sm hover:bg-primary transition-all duration-300 relative group/bar"
                                                style="height: {{ $height }}%">
                                                <div
                                                    class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] py-1 px-2 rounded opacity-0 group-hover/bar:opacity-100 transition-opacity whitespace-nowrap z-10">
                                                    ${{ $height * 100 }}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. PROBLEM SECTION -->
        <section class="py-20 bg-gray-50">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
                <span class="text-primary font-semibold tracking-wide uppercase text-sm">The Challenge</span>
                <h2 class="mt-2 text-3xl md:text-4xl font-bold text-gray-900 mb-6">Trading Is Hard. Tracking Trades
                    Shouldn’t Be.</h2>
                <p class="text-xl text-gray-500 leading-relaxed">
                    Most traders lose clarity in the chaos—scattered screenshots, forgotten setups, inconsistent notes, and
                    no real way to measure progress. <strong class="text-gray-900">FXPadi</strong> gives you a structured,
                    friendly workspace that brings order to your trading habits.
                </p>
            </div>
        </section>

        <!-- 3. VALUE PROPOSITION -->
        <section class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Why Traders Choose FXPadi</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <!-- 1 -->
                    <div class="text-center" data-aos="fade-up" data-aos-delay="0">
                        <div
                            class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-primary text-2xl mb-6 mx-auto transform transition-transform hover:scale-110 duration-300">
                            <i class="fa-solid fa-book-open"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">A Pad Designed for Traders</h3>
                        <p class="text-gray-500 mb-2">Log entries, exits, screenshots, and notes in seconds.</p>
                        <p class="text-sm font-medium text-primary">Benefit: Less admin, more clarity.</p>
                    </div>
                    <!-- 2 -->
                    <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                        <div
                            class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-primary text-2xl mb-6 mx-auto transform transition-transform hover:scale-110 duration-300">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Insights That Actually Help</h3>
                        <p class="text-gray-500 mb-2">Powerful analytics reveal what’s working—and what’s not.</p>
                        <p class="text-sm font-medium text-primary">Benefit: Improve your strategy with data.</p>
                    </div>
                    <!-- 3 -->
                    <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                        <div
                            class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-primary text-2xl mb-6 mx-auto transform transition-transform hover:scale-110 duration-300">
                            <i class="fa-solid fa-user-group"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Trade With a Friend</h3>
                        <p class="text-gray-500 mb-2">“Padi” means friend. FXPadi supports your growth with reminders.</p>
                        <p class="text-sm font-medium text-primary">Benefit: Stay consistent and disciplined.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. FEATURE SECTION – DETAILED -->
        <section id="features" class="py-24 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Feature Card 1 -->
                    <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1"
                        data-aos="fade-up" data-aos-delay="0">
                        <div
                            class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center text-gray-900 text-xl mb-6">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Smart Trade Logging</h3>
                        <p class="text-gray-500">Clean, intuitive input fields that make journaling part of your
                            workflow—not a chore.</p>
                    </div>
                    <!-- Feature Card 2 -->
                    <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1"
                        data-aos="fade-up" data-aos-delay="100">
                        <div
                            class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center text-gray-900 text-xl mb-6">
                            <i class="fa-solid fa-chart-pie"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Performance Analytics</h3>
                        <p class="text-gray-500">Charts, summaries, and metrics that help you identify trends, strengths,
                            and blind spots.</p>
                    </div>
                    <!-- Feature Card 3 -->
                    <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1"
                        data-aos="fade-up" data-aos-delay="200">
                        <div
                            class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center text-gray-900 text-xl mb-6">
                            <i class="fa-solid fa-tags"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Strategy Tagging</h3>
                        <p class="text-gray-500">Track your best setups effortlessly and refine what doesn’t work.</p>
                    </div>
                    <!-- Feature Card 4 -->
                    <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1"
                        data-aos="fade-up" data-aos-delay="300">
                        <div
                            class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center text-gray-900 text-xl mb-6">
                            <i class="fa-solid fa-brain"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Emotion Tracking</h3>
                        <p class="text-gray-500">Monitor the psychological side of trading—the part most traders ignore.</p>
                    </div>
                    <!-- Feature Card 5 -->
                    <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1"
                        data-aos="fade-up" data-aos-delay="400">
                        <div
                            class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center text-gray-900 text-xl mb-6">
                            <i class="fa-solid fa-cloud"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Cloud Sync & Backup</h3>
                        <p class="text-gray-500">Your data stays yours and stays safe—across all devices.</p>
                    </div>
                    <!-- Feature Card 6 (Promo) -->
                    <div class="bg-primary p-8 rounded-3xl shadow-sm text-white flex flex-col justify-center items-center text-center hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1"
                        data-aos="fade-up" data-aos-delay="500">
                        <h3 class="text-xl font-bold mb-3">Ready to start?</h3>
                        <p class="mb-6 opacity-90">Join thousands of traders improving every day.</p>
                        <a href="{{ route('register') }}"
                            class="px-6 py-2 bg-white text-primary font-bold rounded-full hover:bg-gray-100 transition-colors shadow-md">Get
                            Started</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. VISUAL INSIGHTS (Modified App Section) -->
        <section class="py-24 bg-white overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row items-center gap-16">
                    <!-- Phone Mockup -->
                    <div class="lg:w-1/2 relative" data-aos="fade-right">
                        <div
                            class="relative mx-auto border-gray-900 bg-gray-900 border-[14px] rounded-[2.5rem] h-[600px] w-[300px] shadow-2xl">
                            <div
                                class="w-[148px] h-[18px] bg-gray-900 top-0 rounded-b-[1rem] left-1/2 -translate-x-1/2 absolute">
                            </div>
                            <div class="h-[32px] w-[3px] bg-gray-900 absolute -left-[17px] top-[72px] rounded-l-lg"></div>
                            <div class="h-[46px] w-[3px] bg-gray-900 absolute -left-[17px] top-[124px] rounded-l-lg"></div>
                            <div class="h-[46px] w-[3px] bg-gray-900 absolute -left-[17px] top-[178px] rounded-l-lg"></div>
                            <div class="h-[64px] w-[3px] bg-gray-900 absolute -right-[17px] top-[142px] rounded-r-lg"></div>
                            <div class="rounded-[2rem] overflow-hidden w-full h-full bg-white relative">
                                <!-- App Screen Content -->
                                <div class="p-6 h-full flex flex-col bg-gray-50">
                                    <div class="flex justify-between items-center mb-6 mt-2">
                                        <i class="fa-solid fa-chevron-left"></i>
                                        <span class="font-bold">Trade Journal</span>
                                        <i class="fa-solid fa-filter"></i>
                                    </div>

                                    <!-- Stats Card -->
                                    <div
                                        class="bg-gradient-to-br from-primary to-secondary text-white p-6 rounded-2xl mb-6 shadow-lg shadow-blue-200/50">
                                        <div class="text-sm opacity-80 mb-1">Net Profit (This Month)</div>
                                        <div class="text-3xl font-bold mb-4">+$2,450.00</div>
                                        <div class="flex gap-4 text-sm">
                                            <div class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-lg">Win: 68%</div>
                                            <div class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-lg">PF: 2.4</div>
                                        </div>
                                    </div>

                                    <!-- Recent Trades -->
                                    <h4 class="font-bold mb-4 text-gray-900">Recent Trades</h4>
                                    <div class="space-y-3 flex-1 overflow-hidden">
                                        <div
                                            class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center hover:bg-gray-50 transition-colors cursor-pointer">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-bold text-xs">
                                                    EUR</div>
                                                <div>
                                                    <div class="font-bold text-sm">EURUSD Long</div>
                                                    <div class="text-xs text-gray-500">Strategy A</div>
                                                </div>
                                            </div>
                                            <div class="font-bold text-sm text-green-500">+$450</div>
                                        </div>
                                        <div
                                            class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center hover:bg-gray-50 transition-colors cursor-pointer">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center font-bold text-xs">
                                                    GBP</div>
                                                <div>
                                                    <div class="font-bold text-sm">GBPJPY Short</div>
                                                    <div class="text-xs text-gray-500">Breakout</div>
                                                </div>
                                            </div>
                                            <div class="font-bold text-sm text-red-500">-$120</div>
                                        </div>
                                        <div
                                            class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center hover:bg-gray-50 transition-colors cursor-pointer">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-10 h-10 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center font-bold text-xs">
                                                    XAU</div>
                                                <div>
                                                    <div class="font-bold text-sm">Gold Long</div>
                                                    <div class="text-xs text-gray-500">Pullback</div>
                                                </div>
                                            </div>
                                            <div class="font-bold text-sm text-green-500">+$890</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="lg:w-1/2" data-aos="fade-left">
                        <h2 class="text-4xl font-bold text-gray-900 mb-6">Your Trades, Transformed <br /> Into Clarity</h2>
                        <p class="text-gray-500 text-lg mb-8">
                            FXPadi turns your trading history into a clear visual story. See your win rate, daily
                            performance, setup effectiveness, risk habits, and emotional trends—all at a glance.
                        </p>
                        <p class="text-sm text-primary font-medium mb-8">Designed in calming blues for focus and flow.</p>

                        <div class="grid grid-cols-2 gap-6">
                            <div class="border-l-4 border-primary pl-4">
                                <div class="text-2xl font-bold text-gray-900 mb-1">Data-Driven</div>
                                <p class="text-sm text-gray-500">Decisions based on facts, not feelings.</p>
                            </div>
                            <div class="border-l-4 border-secondary pl-4">
                                <div class="text-2xl font-bold text-gray-900 mb-1">Visual</div>
                                <p class="text-sm text-gray-500">See your progress instantly.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. TESTIMONIALS -->
        <section class="py-24 bg-gray-900 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-3xl md:text-4xl font-bold">Trusted by Traders Worldwide</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- 1 -->
                    <div class="bg-gray-800 p-8 rounded-3xl border border-gray-700 hover:border-gray-600 transition-colors"
                        data-aos="fade-up" data-aos-delay="0">
                        <div class="flex text-yellow-400 mb-4 text-sm">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i>
                        </div>
                        <p class="text-lg mb-6 italic text-gray-300">“FXPadi made me consistent for the first time ever.”
                        </p>
                        <div class="flex items-center gap-4">
                            <img src="https://i.pravatar.cc/150?u=sarah" alt="Sarah T."
                                class="w-12 h-12 rounded-full border-2 border-gray-700">
                            <div class="font-bold text-white">Sarah T.</div>
                        </div>
                    </div>
                    <!-- 2 -->
                    <div class="bg-gray-800 p-8 rounded-3xl border border-gray-700 hover:border-gray-600 transition-colors"
                        data-aos="fade-up" data-aos-delay="100">
                        <div class="flex text-yellow-400 mb-4 text-sm">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i>
                        </div>
                        <p class="text-lg mb-6 italic text-gray-300">“The analytics are unreal. My setups finally make
                            sense.”</p>
                        <div class="flex items-center gap-4">
                            <img src="https://i.pravatar.cc/150?u=david" alt="David K."
                                class="w-12 h-12 rounded-full border-2 border-gray-700">
                            <div class="font-bold text-white">David K.</div>
                        </div>
                    </div>
                    <!-- 3 -->
                    <div class="bg-gray-800 p-8 rounded-3xl border border-gray-700 hover:border-gray-600 transition-colors"
                        data-aos="fade-up" data-aos-delay="200">
                        <div class="flex text-yellow-400 mb-4 text-sm">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                class="fa-solid fa-star"></i>
                        </div>
                        <p class="text-lg mb-6 italic text-gray-300">“It feels like a trading mentor built into an app.”</p>
                        <div class="flex items-center gap-4">
                            <img src="https://i.pravatar.cc/150?u=musa" alt="Musa A."
                                class="w-12 h-12 rounded-full border-2 border-gray-700">
                            <div class="font-bold text-white">Musa A.</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. PRICING -->
        <section id="pricing" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" data-aos="fade-up">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Simple, Transparent Pricing</h2>
                </div>
                <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Free -->
                    <div class="bg-gray-50 p-10 rounded-3xl border border-gray-100 relative overflow-hidden hover:shadow-xl transition-shadow duration-300"
                        data-aos="fade-up" data-aos-delay="0">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Free Tier</h3>
                        <div class="text-4xl font-bold text-gray-900 mb-6">$0 <span
                                class="text-lg text-gray-500 font-normal">/ forever</span></div>
                        <ul class="space-y-4 mb-8 text-gray-600">
                            <li class="flex items-center gap-3"><i class="fa-solid fa-check text-green-500"></i> Unlimited
                                trade journaling</li>
                            <li class="flex items-center gap-3"><i class="fa-solid fa-check text-green-500"></i> Full
                                analytics</li>
                            <li class="flex items-center gap-3"><i class="fa-solid fa-check text-green-500"></i> Strategy
                                tagging</li>
                            <li class="flex items-center gap-3"><i class="fa-solid fa-check text-green-500"></i> Cloud sync
                            </li>
                        </ul>
                        <a href="{{ route('register') }}"
                            class="block w-full py-3 bg-white border border-gray-300 text-gray-900 font-bold rounded-xl text-center hover:bg-gray-50 transition-colors">Start
                            Free</a>
                    </div>
                    <!-- Pro -->
                    <div class="bg-gray-900 p-10 rounded-3xl text-white relative overflow-hidden hover:shadow-xl transition-shadow duration-300"
                        data-aos="fade-up" data-aos-delay="100">
                        <div class="absolute top-0 right-0 bg-primary text-white text-xs font-bold px-3 py-1 rounded-bl-xl">
                            COMING SOON</div>
                        <h3 class="text-2xl font-bold mb-2">Pro</h3>
                        <div class="text-4xl font-bold mb-6">TBD</div>
                        <p class="text-gray-400 mb-8">Advanced insights, custom dashboards, export tools, and priority
                            support.</p>
                        <button disabled
                            class="block w-full py-3 bg-gray-800 text-gray-400 font-bold rounded-xl text-center cursor-not-allowed">Upgrade
                            Anytime</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- 8. FINAL CTA -->
        <section class="py-24 bg-primary relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-full opacity-10">
                <div
                    class="absolute top-10 left-10 w-64 h-64 bg-white rounded-full mix-blend-overlay filter blur-3xl animate-blob">
                </div>
                <div
                    class="absolute bottom-10 right-10 w-64 h-64 bg-white rounded-full mix-blend-overlay filter blur-3xl animate-blob animation-delay-2000">
                </div>
            </div>
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10" data-aos="zoom-in">
                <h2 class="text-3xl md:text-5xl font-bold text-white mb-6">Ready to Trade With Clarity?</h2>
                <p class="text-xl text-blue-100 mb-10">Join thousands of traders building discipline, confidence, and
                    consistency with FXPadi.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('register') }}"
                        class="px-8 py-4 bg-white text-primary text-base font-bold rounded-full hover:bg-gray-100 transition-all shadow-xl hover:shadow-2xl hover:-translate-y-1">
                        Create Your Free Account
                    </a>
                    <a href="#"
                        class="px-8 py-4 bg-transparent border border-white text-white text-base font-bold rounded-full hover:bg-white/10 transition-all">
                        Watch Demo
                    </a>
                </div>
            </div>
        </section>

        <!-- 9. FOOTER -->
        <footer class="bg-white border-t border-gray-100 pt-16 pb-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                    <div class="col-span-1 md:col-span-1">
                        <div class="flex items-center gap-2 mb-6">
                            <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center text-white">
                                <i class="fa-solid fa-pen-nib text-sm"></i>
                            </div>
                            <span class="font-bold text-xl tracking-tight text-gray-900">FXPadi</span>
                        </div>
                        <p class="text-gray-500 text-sm mb-6">
                            FXPadi — Your Trading Friend.
                        </p>
                        <div class="flex gap-4">
                            <a href="#"
                                class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-primary hover:text-white transition-all"><i
                                    class="fa-brands fa-twitter"></i></a>
                            <a href="#"
                                class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-primary hover:text-white transition-all"><i
                                    class="fa-brands fa-facebook-f"></i></a>
                            <a href="#"
                                class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-primary hover:text-white transition-all"><i
                                    class="fa-brands fa-instagram"></i></a>
                        </div>
                    </div>

                    <div>
                        <h4 class="font-bold text-gray-900 mb-6">Product</h4>
                        <ul class="space-y-4 text-sm text-gray-500">
                            <li><a href="#" class="hover:text-primary transition-colors">Features</a></li>
                            <li><a href="#" class="hover:text-primary transition-colors">Pricing</a></li>
                            <li><a href="#" class="hover:text-primary transition-colors">Updates</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-bold text-gray-900 mb-6">Resources</h4>
                        <ul class="space-y-4 text-sm text-gray-500">
                            <li><a href="#" class="hover:text-primary transition-colors">Blog</a></li>
                            <li><a href="#" class="hover:text-primary transition-colors">Guides</a></li>
                            <li><a href="#" class="hover:text-primary transition-colors">Help Center</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-bold text-gray-900 mb-6">Company</h4>
                        <ul class="space-y-4 text-sm text-gray-500">
                            <li><a href="#" class="hover:text-primary transition-colors">About</a></li>
                            <li><a href="#" class="hover:text-primary transition-colors">Contact</a></li>
                            <li><a href="#" class="hover:text-primary transition-colors">Privacy</a></li>
                            <li><a href="#" class="hover:text-primary transition-colors">Terms</a></li>
                        </ul>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-gray-400 text-sm">&copy; {{ date('Y') }} FXPadi. All rights reserved.</p>
                    <div class="flex gap-6 text-sm text-gray-400">
                        <a href="#" class="hover:text-primary">Privacy Policy</a>
                        <a href="#" class="hover:text-primary">Terms of Service</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
@endsection