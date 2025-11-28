    @extends('layouts.app')

    @section('title', 'Shop by Brand - Shoesus')

    @section('content')
    <div class="min-h-screen bg-gray-50">
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-black to-gray-900 text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h1 class="text-5xl font-bold mb-6">Shop by Brand</h1>
                    <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                        Discover premium shoe brands and their specialized categories
                    </p>
                </div>
            </div>
        </div>

        <!-- Brands with Categories Grid -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8">
                @foreach($brandsWithCategories as $brand)
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 group border border-gray-100">
                    <!-- Brand Header -->
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center p-2 border border-gray-200">
                                <img src="{{ $brand['logo'] }}" 
                                    alt="{{ $brand['name'] }}" 
                                    class="w-full h-full object-contain rounded-full"
                                    onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjQiIGhlaWdodD0iNjQiIHZpZXdCb3g9IjAgMCA2NCA2NCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjY0IiBoZWlnaHQ9IjY0IiByeD0iMzIiIGZpbGw9IiNGM0Y0RjYiLz4KPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0iIzlDQTBBRiIgd2lkdGg9IjMyIiBoZWlnaHQ9IjMyIj4KPHBhdGggZD0iTTEwIDRINEMzLjQ0c0IDMgNC40NDggMyA1VjE5QzMgMTkuNTUyIDMuNDQ3IDIwIDQgMjBIMjBDMjAuNTUyIDIwIDIxIDE5LjU1MiAyMSAxOVY3QzIxIDYuNDQ4IDIwLjU1MiA2IDIwIDZIMTNWNEgxMFpNOSAyVjRINVYySDlaIiBmaWxsPSIjOUNBMEFGIi8+Cjwvc3ZnPgo8L3N2Zz4K'">
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-gray-900 group-hover:text-gray-700 transition-colors duration-300">{{ $brand['name'] }}</h3>
                                <p class="text-gray-600 text-sm mt-1">{{ $brand['slogan'] }}</p>
                                <div class="flex items-center mt-2">
                                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs font-medium border border-gray-200">
                                        {{ $brand['total_products'] }} Products
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Categories Grid -->
                    <div class="p-6">
                        <h4 class="font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                            Categories
                        </h4>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach($brand['categories'] as $categorySlug => $category)
                            <a href="{{ url('/products?brand=' . $brand['slug'] . '&category=' . $categorySlug) }}" 
                            class="bg-gray-50 rounded-xl p-4 hover:bg-gray-100 transition duration-200 group/category border border-gray-200 hover:border-gray-300 hover:transform hover:scale-105">
                                <div class="text-center">
                                    <h5 class="font-semibold text-gray-900 text-sm mb-1 group-hover/category:text-black">{{ $category['name'] }}</h5>
                                    <p class="text-gray-500 text-xs font-medium">{{ $category['product_count'] }} products</p>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>

                    <!-- View All Button -->
                    <div class="px-6 pb-6">
                        <a href="{{ url('/products?brand=' . $brand['slug']) }}" 
                        class="w-full bg-black text-white py-3 rounded-xl font-semibold hover:bg-gray-800 transition duration-300 flex items-center justify-center group/view-all shadow-md hover:shadow-lg">
                            View All {{ $brand['name'] }} Products
                            <svg class="w-4 h-4 ml-2 group-hover/view-all:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            @if(count($brandsWithCategories) === 0)
            <!-- Empty State -->
            <div class="text-center py-12">
                <div class="max-w-md mx-auto">
                    <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No Brands Available</h3>
                    <p class="text-gray-600 mb-6">We're currently updating our brand collection. Please check back later.</p>
                </div>
            </div>
            @endif

            <!-- Statistics -->
            <div class="mt-16 bg-white rounded-2xl p-8 shadow-lg border border-gray-200">
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-bold text-gray-900">Why Shop With Us?</h2>
                    <p class="text-gray-600 mt-2">Trusted by thousands of shoe enthusiasts worldwide</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
                    <div class="p-4">
                        <div class="text-3xl font-bold text-gray-900 mb-2">{{ count($brandsWithCategories) }}+</div>
                        <div class="text-gray-600 font-medium">Premium Brands</div>
                    </div>
                    <div class="p-4">
                        @php
                            $totalProducts = array_sum(array_column($brandsWithCategories, 'total_products'));
                        @endphp
                        <div class="text-3xl font-bold text-gray-900 mb-2">{{ $totalProducts }}+</div>
                        <div class="text-gray-600 font-medium">Products Available</div>
                    </div>
                    <div class="p-4">
                        <div class="text-3xl font-bold text-gray-900 mb-2">50K+</div>
                        <div class="text-gray-600 font-medium">Happy Customers</div>
                    </div>
                    <div class="p-4">
                        <div class="text-3xl font-bold text-gray-900 mb-2">100%</div>
                        <div class="text-gray-600 font-medium">Authentic Products</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection