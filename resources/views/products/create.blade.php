@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Add New Product</h1>
            <p class="text-sm text-gray-500 mt-1">Create a new product to sell in your store.</p>
        </div>
        <div class="flex gap-3">
            <button onclick="window.history.back()"
                class="px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                Cancel
            </button>
            <button onclick="showToast('Draft saved!')"
                class="px-4 py-2 text-sm font-medium text-primary bg-primary/10 border border-transparent rounded-lg hover:bg-primary/20 transition-colors">
                Save Draft
            </button>
            <button
                onclick="window.location.href='{{ route('products.show', 1) }}'; showToast('Product published successfully!')"
                class="px-4 py-2 text-sm font-medium text-white bg-primary hover:bg-primary-light rounded-lg shadow-glow transition-all">
                Publish Product
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Left Column: Main Info -->
        <div class="lg:col-span-2 space-y-6">

            <!-- General Info -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-4">General Information</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Product
                            Name</label>
                        <input type="text" placeholder="e.g. Nike Air Max 270"
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
                        <div class="border border-gray-200 rounded-xl overflow-hidden bg-gray-50">
                            <div class="flex items-center gap-2 p-2 border-b border-gray-200 bg-gray-100/50">
                                <button class="p-1.5 text-gray-500 hover:bg-gray-200 rounded"><i
                                        class="fa-solid fa-bold"></i></button>
                                <button class="p-1.5 text-gray-500 hover:bg-gray-200 rounded"><i
                                        class="fa-solid fa-italic"></i></button>
                                <button class="p-1.5 text-gray-500 hover:bg-gray-200 rounded"><i
                                        class="fa-solid fa-underline"></i></button>
                                <div class="w-px h-4 bg-gray-300 mx-1"></div>
                                <button class="p-1.5 text-gray-500 hover:bg-gray-200 rounded"><i
                                        class="fa-solid fa-list-ul"></i></button>
                                <button class="p-1.5 text-gray-500 hover:bg-gray-200 rounded"><i
                                        class="fa-solid fa-list-ol"></i></button>
                            </div>
                            <textarea rows="6" placeholder="Product description..."
                                class="w-full px-4 py-3 bg-gray-50 border-none text-sm focus:ring-0 outline-none resize-none"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pricing -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Pricing</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Base Price</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">$</span>
                            <input type="number" placeholder="0.00"
                                class="w-full pl-8 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Discount
                            Price</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">$</span>
                            <input type="number" placeholder="0.00"
                                class="w-full pl-8 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inventory -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Inventory</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">SKU</label>
                        <input type="text" placeholder="e.g. NKE-001"
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Barcode</label>
                        <input type="text" placeholder="ISBN, UPC, etc."
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Quantity</label>
                        <input type="number" placeholder="0"
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column: Organization & Media -->
        <div class="space-y-6">

            <!-- Media -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Product Media</h2>
                <div
                    class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 transition-colors cursor-pointer">
                    <div
                        class="w-12 h-12 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fa-solid fa-cloud-arrow-up text-xl"></i>
                    </div>
                    <p class="text-sm font-medium text-gray-900">Click to upload image</p>
                    <p class="text-xs text-gray-500 mt-1">SVG, PNG, JPG or GIF (max. 800x400px)</p>
                </div>
            </div>

            <!-- Organization -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Organization</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Category</label>
                        <select
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                            <option>Electronics</option>
                            <option>Fashion</option>
                            <option>Home & Garden</option>
                            <option>Sports</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                        <select
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                            <option>Published</option>
                            <option>Draft</option>
                            <option>Scheduled</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Tags</label>
                        <input type="text" placeholder="Add tags..."
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection