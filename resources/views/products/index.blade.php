@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <div class="bg-white rounded-2xl border border-gray-100 shadow-soft overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" placeholder="Search products..."
                    class="pl-10 pr-4 py-2 bg-gray-50 border-none rounded-lg text-sm focus:ring-2 focus:ring-primary/20 w-64 transition-all">
            </div>
            <button onclick="window.location.href='{{ route('products.create') }}'"
                class="px-4 py-2 bg-primary hover:bg-primary-light text-white text-sm font-semibold rounded-lg shadow-glow transition-all transform active:scale-[0.98] flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Add Product
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                    <tr>
                        <th class="px-6 py-4 font-medium">Product Name</th>
                        <th class="px-6 py-4 font-medium">Category</th>
                        <th class="px-6 py-4 font-medium">Price</th>
                        <th class="px-6 py-4 font-medium">Stock</th>
                        <th class="px-6 py-4 font-medium">Status</th>
                        <th class="px-6 py-4 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    <tr class="group hover:bg-gray-50 transition-colors cursor-pointer"
                        onclick="window.location.href='{{ route('products.show', 1) }}'">
                        <td class="px-6 py-4 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400">
                                <i class="fa-solid fa-image"></i>
                            </div>
                            <span class="font-semibold text-gray-900">Apple MacBook Pro 14"</span>
                        </td>
                        <td class="px-6 py-4 text-gray-500">Electronics</td>
                        <td class="px-6 py-4 font-medium text-gray-900">$1,999.00</td>
                        <td class="px-6 py-4 text-gray-500">45</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-green-50 text-green-600 text-xs font-semibold rounded-full">In
                                Stock</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button class="p-2 text-gray-400 hover:text-primary transition-colors"><i
                                    class="fa-solid fa-pen"></i></button>
                            <button class="p-2 text-gray-400 hover:text-red-500 transition-colors"><i
                                    class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr class="group hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400">
                                <i class="fa-solid fa-image"></i>
                            </div>
                            <span class="font-semibold text-gray-900">Nike Air Max 270</span>
                        </td>
                        <td class="px-6 py-4 text-gray-500">Fashion</td>
                        <td class="px-6 py-4 font-medium text-gray-900">$150.00</td>
                        <td class="px-6 py-4 text-gray-500">120</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-green-50 text-green-600 text-xs font-semibold rounded-full">In
                                Stock</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button class="p-2 text-gray-400 hover:text-primary transition-colors"><i
                                    class="fa-solid fa-pen"></i></button>
                            <button class="p-2 text-gray-400 hover:text-red-500 transition-colors"><i
                                    class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                    <tr class="group hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400">
                                <i class="fa-solid fa-image"></i>
                            </div>
                            <span class="font-semibold text-gray-900">Sony WH-1000XM5</span>
                        </td>
                        <td class="px-6 py-4 text-gray-500">Electronics</td>
                        <td class="px-6 py-4 font-medium text-gray-900">$348.00</td>
                        <td class="px-6 py-4 text-gray-500">0</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-red-50 text-red-600 text-xs font-semibold rounded-full">Out
                                of Stock</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button class="p-2 text-gray-400 hover:text-primary transition-colors"><i
                                    class="fa-solid fa-pen"></i></button>
                            <button class="p-2 text-gray-400 hover:text-red-500 transition-colors"><i
                                    class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100 flex items-center justify-between text-sm text-gray-500">
            <span>Showing 1 to 3 of 12 entries</span>
            <div class="flex gap-2">
                <button class="px-3 py-1 border border-gray-200 rounded-lg hover:bg-gray-50 disabled:opacity-50"
                    disabled>Previous</button>
                <button class="px-3 py-1 border border-gray-200 rounded-lg hover:bg-gray-50">Next</button>
            </div>
        </div>
    </div>
@endsection