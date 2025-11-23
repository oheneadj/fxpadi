@extends('layouts.app')

@section('title', 'Design System')

@section('content')
    <div class="max-w-5xl mx-auto space-y-12">

        <!-- Header -->
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Design System</h1>
            <p class="text-gray-500 mt-2">A collection of reusable UI components and styles.</p>
        </div>

        <!-- Typography -->
        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-6 pb-2 border-b border-gray-200">Typography</h2>
            <div class="space-y-6">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900">Heading 1</h1>
                    <div class="bg-gray-900 text-gray-200 p-4 rounded-lg font-mono text-sm mt-2 overflow-x-auto">
                        &lt;h1 class="text-4xl font-bold text-gray-900"&gt;Heading 1&lt;/h1&gt;
                    </div>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">Heading 2</h2>
                    <div class="bg-gray-900 text-gray-200 p-4 rounded-lg font-mono text-sm mt-2 overflow-x-auto">
                        &lt;h2 class="text-3xl font-bold text-gray-900"&gt;Heading 2&lt;/h2&gt;
                    </div>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Heading 3</h3>
                    <div class="bg-gray-900 text-gray-200 p-4 rounded-lg font-mono text-sm mt-2 overflow-x-auto">
                        &lt;h3 class="text-2xl font-bold text-gray-900"&gt;Heading 3&lt;/h3&gt;
                    </div>
                </div>
                <div>
                    <p class="text-base text-gray-600">Body text. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                    <div class="bg-gray-900 text-gray-200 p-4 rounded-lg font-mono text-sm mt-2 overflow-x-auto">
                        &lt;p class="text-base text-gray-600"&gt;Body text...&lt;/p&gt;
                    </div>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Small text / Caption</p>
                    <div class="bg-gray-900 text-gray-200 p-4 rounded-lg font-mono text-sm mt-2 overflow-x-auto">
                        &lt;p class="text-sm text-gray-500"&gt;Small text&lt;/p&gt;
                    </div>
                </div>
            </div>
        </section>

        <!-- Colors -->
        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-6 pb-2 border-b border-gray-200">Colors</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="space-y-2">
                    <div class="h-20 rounded-lg bg-primary shadow-sm"></div>
                    <p class="font-medium text-gray-900">Primary</p>
                    <p class="text-xs text-gray-500">bg-primary</p>
                </div>
                <div class="space-y-2">
                    <div class="h-20 rounded-lg bg-primary-light shadow-sm"></div>
                    <p class="font-medium text-gray-900">Primary Light</p>
                    <p class="text-xs text-gray-500">bg-primary-light</p>
                </div>
                <div class="space-y-2">
                    <div class="h-20 rounded-lg bg-gray-900 shadow-sm"></div>
                    <p class="font-medium text-gray-900">Gray 900</p>
                    <p class="text-xs text-gray-500">text-gray-900</p>
                </div>
                <div class="space-y-2">
                    <div class="h-20 rounded-lg bg-gray-50 border border-gray-200 shadow-sm"></div>
                    <p class="font-medium text-gray-900">Background</p>
                    <p class="text-xs text-gray-500">bg-gray-50</p>
                </div>
            </div>
        </section>

        <!-- Buttons -->
        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-6 pb-2 border-b border-gray-200">Buttons</h2>
            <div class="flex flex-wrap gap-4 items-center mb-4">
                <button
                    class="px-4 py-2 bg-primary hover:bg-primary-light text-white text-sm font-medium rounded-lg shadow-glow transition-all">Primary
                    Button</button>
                <button
                    class="px-4 py-2 bg-white border border-gray-200 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-all">Secondary
                    Button</button>
                <button class="px-4 py-2 text-primary hover:bg-primary/5 text-sm font-medium rounded-lg transition-all">Text
                    Button</button>
                <button class="p-2 text-gray-400 hover:text-primary hover:bg-primary/5 rounded-lg transition-colors"><i
                        class="fa-solid fa-bell"></i></button>
            </div>
            <div class="bg-gray-900 text-gray-200 p-4 rounded-lg font-mono text-sm mt-2 overflow-x-auto">
                &lt;!-- Primary --&gt;
                &lt;button class="px-4 py-2 bg-primary hover:bg-primary-light text-white text-sm font-medium rounded-lg
                shadow-glow transition-all"&gt;Primary&lt;/button&gt;

                &lt;!-- Secondary --&gt;
                &lt;button class="px-4 py-2 bg-white border border-gray-200 text-gray-700 text-sm font-medium rounded-lg
                hover:bg-gray-50 transition-all"&gt;Secondary&lt;/button&gt;
            </div>
        </section>

        <!-- Inputs -->
        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-6 pb-2 border-b border-gray-200">Inputs</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Text Input</label>
                    <input type="text" placeholder="Enter text..."
                        class="w-full px-4 py-2 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Select Input</label>
                    <select
                        class="w-full px-4 py-2 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                        <option>Option 1</option>
                        <option>Option 2</option>
                    </select>
                </div>
            </div>
            <div class="bg-gray-900 text-gray-200 p-4 rounded-lg font-mono text-sm mt-2 overflow-x-auto">
                &lt;!-- Input --&gt;
                &lt;input type="text" class="w-full px-4 py-2 bg-white border border-gray-200 rounded-lg focus:ring-2
                focus:ring-primary/20 focus:border-primary outline-none transition-all"&gt;
            </div>
        </section>

        <!-- Cards -->
        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-6 pb-2 border-b border-gray-200">Cards</h2>
            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm mb-4">
                <h3 class="font-bold text-gray-900 mb-2">Card Title</h3>
                <p class="text-sm text-gray-500">This is a standard card component used throughout the application.</p>
            </div>
            <div class="bg-gray-900 text-gray-200 p-4 rounded-lg font-mono text-sm mt-2 overflow-x-auto">
                &lt;div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm"&gt;
                &lt;h3 class="font-bold text-gray-900 mb-2"&gt;Card Title&lt;/h3&gt;
                &lt;p class="text-sm text-gray-500"&gt;Content...&lt;/p&gt;
                &lt;/div&gt;
            </div>
        </section>

    </div>
@endsection