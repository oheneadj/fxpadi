@extends('layouts.app')

@section('title', 'Product Details')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('products.index') }}"
            class="text-gray-500 hover:text-gray-900 flex items-center gap-2 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Back to Products
        </a>
        <div class="flex gap-3">
            <button
                class="px-4 py-2 text-sm font-medium text-red-600 bg-red-50 border border-transparent rounded-lg hover:bg-red-100 transition-colors">
                <i class="fa-solid fa-trash mr-2"></i> Delete
            </button>
            <button onclick="window.location.href='{{ route('products.create') }}'"
                class="px-4 py-2 text-sm font-medium text-white bg-primary hover:bg-primary-light rounded-lg shadow-glow transition-all">
                <i class="fa-solid fa-pen mr-2"></i> Edit Product
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Left Column: Gallery -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <div class="aspect-video bg-gray-100 rounded-xl mb-4 flex items-center justify-center overflow-hidden">
                    <i class="fa-solid fa-image text-6xl text-gray-300"></i>
                    <!-- Placeholder for real image: <img src="..." class="w-full h-full object-cover"> -->
                </div>
                <div class="grid grid-cols-4 gap-4">
                    <div class="aspect-square bg-gray-100 rounded-lg cursor-pointer border-2 border-primary">
                    </div>
                    <div
                        class="aspect-square bg-gray-100 rounded-lg cursor-pointer border border-transparent hover:border-gray-300">
                    </div>
                    <div
                        class="aspect-square bg-gray-100 rounded-lg cursor-pointer border border-transparent hover:border-gray-300">
                    </div>
                    <div
                        class="aspect-square bg-gray-100 rounded-lg cursor-pointer border border-transparent hover:border-gray-300 flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-plus"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Description</h3>
                <div class="prose prose-sm max-w-none text-gray-600">
                    <p>The Nike Air Max 270 delivers visible air with every step. Updated for modern
                        comfort, it nods to the original 1991 Air Max 180 with its exaggerated tongue
                        top and heritage tongue logo.</p>
                    <ul class="list-disc pl-5 mt-4 space-y-1">
                        <li>Large Volume Air unit offers responsive cushioning.</li>
                        <li>Neoprene stretch bootie construction delivers a snug fit.</li>
                        <li>3-piece midsole offers durability and a smooth transition.</li>
                        <li>Mono-mesh window in the quarter and engineered mesh in the forefoot offer
                            breathability.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Right Column: Details -->
        <div class="space-y-6">

            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <span
                            class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold uppercase tracking-wide">Published</span>
                        <h1 class="text-2xl font-bold text-gray-900 mt-2">Nike Air Max 270</h1>
                        <p class="text-sm text-gray-500">SKU: NKE-001</p>
                    </div>
                </div>

                <div class="flex items-baseline gap-2 mb-6">
                    <span class="text-3xl font-bold text-gray-900">$150.00</span>
                    <span class="text-sm text-gray-400 line-through">$180.00</span>
                </div>

                <div class="space-y-4 border-t border-gray-100 pt-4">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">Category</span>
                        <span class="text-sm font-medium text-gray-900">Fashion</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">Stock</span>
                        <span class="text-sm font-medium text-gray-900">120 units</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-500">Brand</span>
                        <span class="text-sm font-medium text-gray-900">Nike</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <h3 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider">Performance
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-3 bg-gray-50 rounded-xl">
                        <p class="text-xs text-gray-500 mb-1">Total Sales</p>
                        <p class="text-lg font-bold text-gray-900">1,204</p>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-xl">
                        <p class="text-xs text-gray-500 mb-1">Revenue</p>
                        <p class="text-lg font-bold text-gray-900">$180.6k</p>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-xl">
                        <p class="text-xs text-gray-500 mb-1">Views</p>
                        <p class="text-lg font-bold text-gray-900">45.2k</p>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-xl">
                        <p class="text-xs text-gray-500 mb-1">Conversion</p>
                        <p class="text-lg font-bold text-gray-900">2.6%</p>
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection