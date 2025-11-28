@extends('layouts.app')

@section('title', 'All Products - Shoesus')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">All Products</h1>
            <p class="text-gray-600">Discover our complete collection of premium shoes</p>
            
            <!-- Search Form -->
            <form action="{{ url('/products') }}" method="GET" class="mt-4" id="search-form">
                <div class="relative max-w-md">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        placeholder="Search for products..." 
                        class="w-full pl-4 pr-10 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent"
                    >
                    <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
        <div class="flex items-center space-x-4 mt-4 lg:mt-0">
            <!-- View Toggle -->
            <div class="flex border border-gray-300 rounded-lg overflow-hidden">
                <button id="grid-view" class="p-2 bg-black text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                </button>
                <button id="list-view" class="p-2 bg-white text-gray-600 hover:bg-gray-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Sort Dropdown -->
            <div class="relative">
                <select id="sort-select" class="appearance-none bg-white border border-gray-300 rounded-lg px-4 py-2 pr-8 focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent">
                    <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Sort by: Featured</option>
                    <option value="price_low_high" {{ request('sort') == 'price_low_high' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high_low" {{ request('sort') == 'price_high_low' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                    <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Highest Rated</option>
                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name A-Z</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Filters Header -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">
                        @if($currentBrand && $currentCategory)
                            {{ ucfirst($currentBrand) }} {{ ucfirst($currentCategory) }} Shoes
                        @elseif($currentBrand)
                            All {{ ucfirst($currentBrand) }} Products
                        @elseif($currentCategory)
                            All {{ ucfirst($currentCategory) }} Shoes
                        @else
                            All Products
                        @endif
                    </h1>
                    <p class="text-gray-600 mt-1">
                        Showing {{ $products->count() }} of {{ $totalProducts }} products
                        @if($currentBrand)
                            from {{ ucfirst($currentBrand) }}
                        @endif
                        @if($currentCategory)
                            in {{ ucfirst($currentCategory) }} category
                        @endif
                    </p>
                </div>
                <div class="flex items-center space-x-2">
                    @if($currentBrand || $currentCategory || request()->anyFilled(['search', 'price', 'brands', 'colorways', 'status']))
                    <a href="{{ url('/products') }}" 
                       class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition duration-200">
                        Clear All Filters
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Filters Sidebar -->
        <div class="lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 sticky top-32">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Filters</h3>
                
                <!-- Price Filter -->
                <div class="mb-6">
                    <h4 class="font-medium text-gray-900 mb-3">Price Range</h4>
                    <div class="space-y-2">
                        <div class="flex items-center">
                            <input type="radio" id="price-all" name="price" value="all" class="text-black focus:ring-black" {{ !request('price') || request('price') == 'all' ? 'checked' : '' }}>
                            <label for="price-all" class="ml-2 text-sm text-gray-700">All Prices</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" id="price-50" name="price" value="0-50" class="text-black focus:ring-black" {{ request('price') == '0-50' ? 'checked' : '' }}>
                            <label for="price-50" class="ml-2 text-sm text-gray-700">Under $50</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" id="price-100" name="price" value="50-100" class="text-black focus:ring-black" {{ request('price') == '50-100' ? 'checked' : '' }}>
                            <label for="price-100" class="ml-2 text-sm text-gray-700">$50 - $100</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" id="price-200" name="price" value="100-200" class="text-black focus:ring-black" {{ request('price') == '100-200' ? 'checked' : '' }}>
                            <label for="price-200" class="ml-2 text-sm text-gray-700">$100 - $200</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" id="price-200plus" name="price" value="200+" class="text-black focus:ring-black" {{ request('price') == '200+' ? 'checked' : '' }}>
                            <label for="price-200plus" class="ml-2 text-sm text-gray-700">Over $200</label>
                        </div>
                    </div>
                </div>

                <!-- Brand Filter -->
                <div class="mb-6">
                    <h4 class="font-medium text-gray-900 mb-3">Brands</h4>
                    <div class="space-y-2" id="brand-filters">
                        @php
                            $brands = ['Nike', 'Adidas', 'Jordan', 'Puma', 'New Balance', 'Converse', 'Vans'];
                            $selectedBrands = request('brands') ? explode(',', request('brands')) : [];
                        @endphp
                        @foreach($brands as $brand)
                        <div class="flex items-center">
                            <input type="checkbox" id="brand-{{ strtolower($brand) }}" value="{{ strtolower($brand) }}" 
                                   class="rounded text-black focus:ring-black brand-filter"
                                   {{ in_array(strtolower($brand), $selectedBrands) ? 'checked' : '' }}>
                            <label for="brand-{{ strtolower($brand) }}" class="ml-2 text-sm text-gray-700">{{ $brand }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Colorway Filter -->
                <div class="mb-6">
                    <h4 class="font-medium text-gray-900 mb-3">Colorways</h4>
                    <div class="space-y-2" id="colorway-filters">
                        @php
                            $colorways = ['Black', 'White', 'Red', 'Blue', 'Green', 'Gray', 'Multi-color'];
                            $selectedColorways = request('colorways') ? explode(',', request('colorways')) : [];
                        @endphp
                        @foreach($colorways as $colorway)
                        <div class="flex items-center">
                            <input type="checkbox" id="colorway-{{ strtolower(str_replace(' ', '-', $colorway)) }}" 
                                   value="{{ strtolower($colorway) }}" 
                                   class="rounded text-black focus:ring-black colorway-filter"
                                   {{ in_array(strtolower($colorway), $selectedColorways) ? 'checked' : '' }}>
                            <label for="colorway-{{ strtolower(str_replace(' ', '-', $colorway)) }}" class="ml-2 text-sm text-gray-700">{{ $colorway }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Status Filter -->
                <div class="mb-6">
                    <h4 class="font-medium text-gray-900 mb-3">Status</h4>
                    <div class="space-y-2">
                        @php
                            $selectedStatus = request('status') ? explode(',', request('status')) : [];
                        @endphp
                        <div class="flex items-center">
                            <input type="checkbox" id="status-sale" value="sale" 
                                   class="rounded text-black focus:ring-black status-filter"
                                   {{ in_array('sale', $selectedStatus) ? 'checked' : '' }}>
                            <label for="status-sale" class="ml-2 text-sm text-gray-700">On Sale</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="status-new" value="new" 
                                   class="rounded text-black focus:ring-black status-filter"
                                   {{ in_array('new', $selectedStatus) ? 'checked' : '' }}>
                            <label for="status-new" class="ml-2 text-sm text-gray-700">New Arrivals</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="status-popular" value="popular" 
                                   class="rounded text-black focus:ring-black status-filter"
                                   {{ in_array('popular', $selectedStatus) ? 'checked' : '' }}>
                            <label for="status-popular" class="ml-2 text-sm text-gray-700">Popular</label>
                        </div>
                    </div>
                </div>

                <button id="apply-filters" class="w-full bg-black text-white py-2 rounded-lg font-semibold hover:bg-gray-800 transition duration-150">
                    Apply Filters
                </button>
                <button id="clear-filters" class="w-full mt-2 bg-gray-200 text-gray-800 py-2 rounded-lg font-semibold hover:bg-gray-300 transition duration-150">
                    Clear All
                </button>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="flex-1">
            <!-- Search Results Info -->
            @if(request('search'))
            <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                <p class="text-blue-800">
                    Search results for: "<strong>{{ request('search') }}</strong>"
                    <a href="{{ url('/products') }}" class="ml-2 text-blue-600 hover:text-blue-800">Clear search</a>
                </p>
            </div>
            @endif

            <!-- Products Count and Active Filters -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
                <p class="text-gray-600 mb-4 sm:mb-0">
                    Showing <strong>{{ $products->count() }}</strong> products
                    @if(request('search'))
                    for "{{ request('search') }}"
                    @endif
                </p>
                
                <!-- Active Filters -->
                <div class="flex flex-wrap gap-2" id="active-filters">
                    @if(request('price') && request('price') != 'all')
                        <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm flex items-center">
                            @switch(request('price'))
                                @case('0-50') Under $50 @break
                                @case('50-100') $50 - $100 @break
                                @case('100-200') $100 - $200 @break
                                @case('200+') Over $200 @break
                                @default {{ request('price') }}
                            @endswitch
                            <button class="ml-1 hover:text-red-500" onclick="removePriceFilter()">×</button>
                        </span>
                    @endif
                    @if(request('brands'))
                        @foreach(explode(',', request('brands')) as $brand)
                            <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm flex items-center">
                                {{ ucfirst($brand) }}
                                <button class="ml-1 hover:text-red-500" onclick="removeBrandFilter('{{ $brand }}')">×</button>
                            </span>
                        @endforeach
                    @endif
                    @if(request('colorways'))
                        @foreach(explode(',', request('colorways')) as $colorway)
                            <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm flex items-center">
                                {{ ucfirst($colorway) }}
                                <button class="ml-1 hover:text-red-500" onclick="removeColorwayFilter('{{ $colorway }}')">×</button>
                            </span>
                        @endforeach
                    @endif
                    @if(request('status'))
                        @foreach(explode(',', request('status')) as $status)
                            <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm flex items-center">
                                {{ ucfirst($status) }}
                                <button class="ml-1 hover:text-red-500" onclick="removeStatusFilter('{{ $status }}')">×</button>
                            </span>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Products Grid -->
            <div id="products-container">
                @if($products->count() > 0)
                    <!-- Grid View -->
                    <div id="grid-view-container" class="products-view">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($products as $product)
                            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300 group product-card">
                                <div class="relative">
                                    <img src="{{ $product['image'] }}" 
                                         alt="{{ $product['name'] }}" 
                                         class="w-full h-64 object-cover group-hover:scale-105 transition duration-500">
                                    
                                    <!-- Product Badge -->
                                    @if(isset($product['tag']) && $product['tag'])
                                    <div class="absolute top-4 right-4">
                                        @switch($product['tag'])
                                            @case('sale')
                                                <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">Sale</span>
                                                @break
                                            @case('new')
                                                <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">New</span>
                                                @break
                                            @case('popular')
                                                <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold">Popular</span>
                                                @break
                                            @default
                                                <span class="bg-gray-500 text-white px-3 py-1 rounded-full text-sm font-semibold">{{ ucfirst($product['tag']) }}</span>
                                        @endswitch
                                    </div>
                                    @endif
                                    
                                    <!-- Sale Badge -->
                                    @if(isset($product['sale_price']) && $product['sale_price'] && $product['sale_price'] != $product['price'])
                                    <div class="absolute top-4 left-4">
                                        <span class="bg-red-500 text-white px-2 py-1 rounded text-xs font-semibold">SAVE {{ $product['discount_percentage'] ?? 0 }}%</span>
                                    </div>
                                    @endif
                                </div>
                                
                                <div class="p-4">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-sm text-gray-500">{{ $product['brand'] }}</span>
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                            <span class="text-sm text-gray-600 ml-1">{{ $product['rating'] }}</span>
                                        </div>
                                    </div>
                                    
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $product['name'] }}</h3>
                                    
                                    <!-- Colorway -->
                                    @if(isset($product['colorway']))
                                    <div class="mb-2">
                                        <span class="text-sm text-gray-600">Colorway: <span class="font-medium">{{ $product['colorway'] }}</span></span>
                                    </div>
                                    @endif
                                    
                                    <!-- Release Date -->
                                    @if(isset($product['release_date']))
                                    <div class="mb-2">
                                        <span class="text-sm text-gray-600">Released: <span class="font-medium">{{ $product['formatted_release_date'] ?? $product['release_date'] }}</span></span>
                                    </div>
                                    @endif
                                    
                                    <p class="text-gray-600 text-sm mb-3">{{ \Illuminate\Support\Str::limit($product['description'], 80) }}</p>
                                    
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-2">
                                            @if(isset($product['sale_price']) && $product['sale_price'] && $product['sale_price'] != $product['price'])
                                                <span class="text-lg font-bold text-gray-900">{{ $product['sale_price'] }}</span>
                                                <span class="text-sm text-gray-500 line-through">{{ $product['price'] }}</span>
                                            @else
                                                <span class="text-lg font-bold text-gray-900">{{ $product['price'] }}</span>
                                            @endif
                                        </div>
                                        <!-- Only Add to Cart Button -->
                                        <button class="bg-black text-white px-6 py-2 rounded-lg font-semibold hover:bg-gray-800 transition duration-150 transform group-hover:scale-105 add-to-cart-btn"
                                                data-product-id="{{ $product['id'] }}"
                                                data-product-name="{{ $product['name'] }}"
                                                data-product-price="{{ isset($product['sale_price']) && $product['sale_price'] ? $product['sale_price'] : $product['price'] }}"
                                                data-product-image="{{ $product['image'] }}">
                                            Add to Cart
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- List View -->
                    <div id="list-view-container" class="products-view hidden">
                        <div class="space-y-6">
                            @foreach($products as $product)
                            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300 group product-card">
                                <div class="flex flex-col md:flex-row">
                                    <div class="md:w-1/3 relative">
                                        <img src="{{ $product['image'] }}" 
                                             alt="{{ $product['name'] }}" 
                                             class="w-full h-64 md:h-full object-cover group-hover:scale-105 transition duration-500">
                                        
                                        <!-- Product Badge -->
                                        @if(isset($product['tag']) && $product['tag'])
                                        <div class="absolute top-4 right-4">
                                            @switch($product['tag'])
                                                @case('sale')
                                                    <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">Sale</span>
                                                    @break
                                                @case('new')
                                                    <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">New</span>
                                                    @break
                                                @case('popular')
                                                    <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold">Popular</span>
                                                    @break
                                                @default
                                                    <span class="bg-gray-500 text-white px-3 py-1 rounded-full text-sm font-semibold">{{ ucfirst($product['tag']) }}</span>
                                            @endswitch
                                        </div>
                                        @endif
                                        
                                        <!-- Sale Badge -->
                                        @if(isset($product['sale_price']) && $product['sale_price'] && $product['sale_price'] != $product['price'])
                                        <div class="absolute top-4 left-4">
                                            <span class="bg-red-500 text-white px-2 py-1 rounded text-xs font-semibold">SAVE {{ $product['discount_percentage'] ?? 0 }}%</span>
                                        </div>
                                        @endif
                                    </div>
                                    
                                    <div class="md:w-2/3 p-6">
                                        <div class="flex items-center justify-between mb-3">
                                            <span class="text-sm text-gray-500">{{ $product['brand'] }}</span>
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                </svg>
                                                <span class="text-sm text-gray-600 ml-1">{{ $product['rating'] }}</span>
                                            </div>
                                        </div>
                                        
                                        <h3 class="text-xl font-semibold text-gray-800 mb-3">{{ $product['name'] }}</h3>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                            <!-- Colorway -->
                                            @if(isset($product['colorway']))
                                            <div>
                                                <span class="text-sm text-gray-600">Colorway: <span class="font-medium">{{ $product['colorway'] }}</span></span>
                                            </div>
                                            @endif
                                            
                                            <!-- Release Date -->
                                            @if(isset($product['release_date']))
                                            <div>
                                                <span class="text-sm text-gray-600">Released: <span class="font-medium">{{ $product['formatted_release_date'] ?? $product['release_date'] }}</span></span>
                                            </div>
                                            @endif
                                        </div>
                                        
                                        <p class="text-gray-600 mb-4">{{ $product['description'] }}</p>
                                        
                                        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
                                            <div class="flex items-center space-x-2">
                                                @if(isset($product['sale_price']) && $product['sale_price'] && $product['sale_price'] != $product['price'])
                                                    <span class="text-xl font-bold text-gray-900">{{ $product['sale_price'] }}</span>
                                                    <span class="text-lg text-gray-500 line-through">{{ $product['price'] }}</span>
                                                @else
                                                    <span class="text-xl font-bold text-gray-900">{{ $product['price'] }}</span>
                                                @endif
                                            </div>
                                            <!-- Only Add to Cart Button -->
                                            <button class="bg-black text-white px-8 py-3 rounded-lg font-semibold hover:bg-gray-800 transition duration-150 add-to-cart-btn"
                                                    data-product-id="{{ $product['id'] }}"
                                                    data-product-name="{{ $product['name'] }}"
                                                    data-product-price="{{ isset($product['sale_price']) && $product['sale_price'] ? $product['sale_price'] : $product['price'] }}"
                                                    data-product-image="{{ $product['image'] }}">
                                                Add to Cart
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <!-- No Products Found -->
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m8-8V4a1 1 0 00-1-1h-2a1 1 0 00-1 1v1M9 7h6"></path>
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">No products found</h3>
                        <p class="text-gray-600 mb-4">Try adjusting your search or filters</p>
                        <a href="{{ url('/products') }}" class="bg-black text-white px-6 py-2 rounded-lg font-semibold hover:bg-gray-800 transition duration-150">
                            Browse All Products
                        </a>
                    </div>
                @endif
            </div>

            <!-- Simple Pagination -->
            @if($products->count() >= 12)
            <div class="text-center mt-8">
                <a href="{{ request()->fullUrlWithQuery(['page' => (request('page', 1) + 1)]) }}" class="bg-black text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-800 transition duration-150">
                    Load More Products
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Add to Cart Success Modal -->
<div id="cart-success-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg p-6 max-w-sm mx-4">
        <div class="flex items-center mb-4">
            <svg class="w-6 h-6 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            <h3 class="text-lg font-semibold">Added to Cart</h3>
        </div>
        <p class="text-gray-600 mb-4" id="cart-success-message"></p>
        <div class="flex justify-end space-x-2">
            <button id="continue-shopping" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-300 transition duration-150">
                Continue Shopping
            </button>
            <a href="{{ url('/cart') }}" class="bg-black text-white px-4 py-2 rounded-lg font-semibold hover:bg-gray-800 transition duration-150">
                View Cart
            </a>
        </div>
    </div>
</div>

<!-- Top Notification (shows briefly when item added) -->
<div id="cart-top-notification" class="fixed top-4 left-1/2 transform -translate-x-1/2 z-50 hidden">
    <div class="bg-green-600 text-white px-4 py-3 rounded-lg shadow-lg flex items-center space-x-3">
        <svg class="w-5 h-5 text-white flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
        <div class="text-sm font-medium" id="cart-top-notification-message">Added to cart</div>
    </div>
</div>

@endsection

@push('scripts')
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // View Toggle Functionality
        const gridViewBtn = document.getElementById('grid-view');
        const listViewBtn = document.getElementById('list-view');
        const gridViewContainer = document.getElementById('grid-view-container');
        const listViewContainer = document.getElementById('list-view-container');

        if (gridViewBtn && listViewBtn) {
            gridViewBtn.addEventListener('click', function() {
                gridViewContainer.classList.remove('hidden');
                listViewContainer.classList.add('hidden');
                gridViewBtn.classList.add('bg-black', 'text-white');
                gridViewBtn.classList.remove('bg-white', 'text-gray-600');
                listViewBtn.classList.add('bg-white', 'text-gray-600');
                listViewBtn.classList.remove('bg-black', 'text-white');
            });

            listViewBtn.addEventListener('click', function() {
                listViewContainer.classList.remove('hidden');
                gridViewContainer.classList.add('hidden');
                listViewBtn.classList.add('bg-black', 'text-white');
                listViewBtn.classList.remove('bg-white', 'text-gray-600');
                gridViewBtn.classList.add('bg-white', 'text-gray-600');
                gridViewBtn.classList.remove('bg-black', 'text-white');
            });
        }

        // Apply Filters Button Functionality
        const applyFiltersBtn = document.getElementById('apply-filters');
        const clearFiltersBtn = document.getElementById('clear-filters');
        const sortSelect = document.getElementById('sort-select');

        if (applyFiltersBtn) {
            applyFiltersBtn.addEventListener('click', function() {
                applyFilters();
            });
        }

        if (clearFiltersBtn) {
            clearFiltersBtn.addEventListener('click', function() {
                window.location.href = "{{ url('/products') }}";
            });
        }

        if (sortSelect) {
            sortSelect.addEventListener('change', function() {
                applyFilters();
            });
        }

        function applyFilters() {
            // Get all currently checked filters
            const priceFilter = document.querySelector('input[name="price"]:checked').value;
            const brandFilters = Array.from(document.querySelectorAll('.brand-filter:checked')).map(cb => cb.value);
            const colorwayFilters = Array.from(document.querySelectorAll('.colorway-filter:checked')).map(cb => cb.value);
            const statusFilters = Array.from(document.querySelectorAll('.status-filter:checked')).map(cb => cb.value);
            const sortValue = sortSelect.value;

            // Build URL with all selected filters
            let url = "{{ url('/products') }}?";
            let hasFilters = false;

            // Add price filter if not "all"
            if (priceFilter && priceFilter !== 'all') {
                url += `price=${priceFilter}&`;
                hasFilters = true;
            }

            // Add brand filters if any selected
            if (brandFilters.length > 0) {
                url += `brands=${brandFilters.join(',')}&`;
                hasFilters = true;
            }

            // Add colorway filters if any selected
            if (colorwayFilters.length > 0) {
                url += `colorways=${colorwayFilters.join(',')}&`;
                hasFilters = true;
            }

            // Add status filters if any selected
            if (statusFilters.length > 0) {
                url += `status=${statusFilters.join(',')}&`;
                hasFilters = true;
            }

            // Add sort if not default
            if (sortValue && sortValue !== 'featured') {
                url += `sort=${sortValue}&`;
                hasFilters = true;
            }

            // Remove trailing & if present
            if (url.endsWith('&')) {
                url = url.slice(0, -1);
            }

            // If no filters and default sort, go to base URL
            if (!hasFilters) {
                url = "{{ url('/products') }}";
            }

            // Navigate to the filtered URL
            window.location.href = url;
        }

        // ADD TO CART FUNCTIONALITY - FIXED VERSION
        function initializeAddToCart() {
            const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
            const cartSuccessModal = document.getElementById('cart-success-modal');
            const cartSuccessMessage = document.getElementById('cart-success-message');
            const continueShoppingBtn = document.getElementById('continue-shopping');

            console.log('Found add to cart buttons:', addToCartButtons.length);

            addToCartButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const productId = this.getAttribute('data-product-id');
                    const productName = this.getAttribute('data-product-name');
                    const productPrice = this.getAttribute('data-product-price');
                    const productImage = this.getAttribute('data-product-image');

                    console.log('Adding to cart:', { productId, productName, productPrice, productImage });

                    // Show loading state
                    const originalText = this.textContent;
                    this.textContent = 'Adding...';
                    this.disabled = true;

                    // Use FormData instead of JSON - more reliable
                    // Sanitize price on the frontend: strip currency symbols and commas
                    // so the server receives a numeric value and validation passes.
                    const rawPrice = productPrice || '';
                    const sanitizedPrice = parseFloat(rawPrice.replace(/[^0-9.]/g, '')) || 0;

                    const formData = new FormData();
                    formData.append('product_id', productId);
                    formData.append('product_name', productName);
                    formData.append('product_price', sanitizedPrice);
                    formData.append('product_image', productImage);
                    formData.append('quantity', '1');

                    // Use absolute URL instead of route helper to avoid issues
                    fetch('/cart/add', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest'
                            // Remove Content-Type header for FormData - let browser set it
                        },
                        body: formData
                    })
                    .then(response => {
                        console.log('Response status:', response.status, response.statusText);
                        if (!response.ok) {
                            // If validation failed (422) Laravel returns JSON with errors — parse and show them
                            if (response.status === 422) {
                                return response.json().then(errData => {
                                    const message = errData.message || JSON.stringify(errData.errors || errData);
                                    throw new Error(message);
                                });
                            }

                            throw new Error(`HTTP error! status: ${response.status}`);
                        }

                        return response.json();
                    })
                    .then(data => {
                        console.log('Cart add response:', data);
                        if (data.success) {
                            // Update cart count in header
                            updateCartHeader(data.cart_count);

                            // Show a small top notification instead of modal
                            const topNotify = document.getElementById('cart-top-notification');
                            const topNotifyMessage = document.getElementById('cart-top-notification-message');

                            if (topNotify && topNotifyMessage) {
                                topNotifyMessage.textContent = `${productName} has been added to your cart.`;
                                topNotify.classList.remove('hidden');

                                // Auto-hide after 3.5 seconds
                                setTimeout(() => {
                                    topNotify.classList.add('hidden');
                                }, 3500);
                            } else if (cartSuccessModal && cartSuccessMessage) {
                                // Fallback to modal if notification element missing
                                cartSuccessMessage.textContent = `${productName} has been added to your cart.`;
                                cartSuccessModal.classList.remove('hidden');
                            } else {
                                // Final fallback alert
                                alert(`✅ ${productName} has been added to your cart!`);
                            }
                        } else {
                            alert('❌ Error: ' + (data.message || 'Failed to add to cart'));
                        }
                    })
                    .catch(error => {
                        console.error('Error details:', error);
                        alert('❌ Network error: ' + error.message + '. Please check console for details.');
                    })
                    .finally(() => {
                        // Reset button state
                        this.textContent = originalText;
                        this.disabled = false;
                    });
                });
            });

            // Update cart header count
            function updateCartHeader(cartCount) {
                const cartCountElements = document.querySelectorAll('.cart-count');
                console.log('Updating cart count to:', cartCount);
                cartCountElements.forEach(element => {
                    element.textContent = cartCount;
                    if (cartCount > 0) {
                        element.style.display = 'flex';
                    } else {
                        element.style.display = 'none';
                    }
                });
                
                // Also update the global cart count function if it exists
                if (typeof window.updateCartHeader === 'function') {
                    window.updateCartHeader(cartCount);
                }
            }

            // Continue shopping button
            if (continueShoppingBtn) {
                continueShoppingBtn.addEventListener('click', function() {
                    if (cartSuccessModal) {
                        cartSuccessModal.classList.add('hidden');
                    }
                });
            }

            // Close modal when clicking outside
            if (cartSuccessModal) {
                cartSuccessModal.addEventListener('click', function(e) {
                    if (e.target === cartSuccessModal) {
                        cartSuccessModal.classList.add('hidden');
                    }
                });
            }
        }

        // Initialize add to cart functionality
        initializeAddToCart();

        // Make the function available globally
        window.initializeAddToCart = initializeAddToCart;
    });

    // Filter removal functions
    function removePriceFilter() {
        const url = new URL(window.location.href);
        url.searchParams.delete('price');
        window.location.href = url.toString();
    }

    function removeBrandFilter(brand) {
        const url = new URL(window.location.href);
        const currentBrands = url.searchParams.get('brands') ? url.searchParams.get('brands').split(',') : [];
        const updatedBrands = currentBrands.filter(b => b !== brand);
        
        if (updatedBrands.length > 0) {
            url.searchParams.set('brands', updatedBrands.join(','));
        } else {
            url.searchParams.delete('brands');
        }
        window.location.href = url.toString();
    }

    function removeColorwayFilter(colorway) {
        const url = new URL(window.location.href);
        const currentColorways = url.searchParams.get('colorways') ? url.searchParams.get('colorways').split(',') : [];
        const updatedColorways = currentColorways.filter(c => c !== colorway);
        
        if (updatedColorways.length > 0) {
            url.searchParams.set('colorways', updatedColorways.join(','));
        } else {
            url.searchParams.delete('colorways');
        }
        window.location.href = url.toString();
    }

    function removeStatusFilter(status) {
        const url = new URL(window.location.href);
        const currentStatus = url.searchParams.get('status') ? url.searchParams.get('status').split(',') : [];
        const updatedStatus = currentStatus.filter(s => s !== status);
        
        if (updatedStatus.length > 0) {
            url.searchParams.set('status', updatedStatus.join(','));
        } else {
            url.searchParams.delete('status');
        }
        window.location.href = url.toString();
    }
</script>
@endpush