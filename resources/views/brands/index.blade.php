@extends('layouts.app')

@section('title', 'Brands - Shoesus')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Our Brands</h1>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Discover the world's leading footwear brands. Each brand brings unique style, innovation, and quality to our collection.
        </p>
    </div>

    <!-- Brands Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-8 mb-16">
        <!-- Nike -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 group p-6">
            <div class="aspect-square flex items-center justify-center mb-4">
                <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center group-hover:scale-110 transition duration-300 p-4">
                    <img src="https://logos-world.net/wp-content/uploads/2020/04/Nike-Logo-1978-present.jpg" 
                         alt="Nike" 
                         class="w-full h-full object-contain">
                </div>
            </div>
            <div class="text-center">
                <h3 class="text-lg font-bold text-gray-900 mb-2">Nike</h3>
                <p class="text-gray-600 text-sm mb-3">Just Do It</p>
                <div class="flex justify-center items-center text-sm text-gray-500">
                    <span class="bg-gray-100 px-3 py-1 rounded-full">84 Products</span>
                </div>
            </div>
        </div>

        <!-- Adidas -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 group p-6">
            <div class="aspect-square flex items-center justify-center mb-4">
                <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center group-hover:scale-110 transition duration-300 p-4">
                    <img src="https://logos-world.net/wp-content/uploads/2020/04/Adidas-Logo.png" 
                         alt="Adidas" 
                         class="w-full h-full object-contain">
                </div>
            </div>
            <div class="text-center">
                <h3 class="text-lg font-bold text-gray-900 mb-2">Adidas</h3>
                <p class="text-gray-600 text-sm mb-3">Impossible is Nothing</p>
                <div class="flex justify-center items-center text-sm text-gray-500">
                    <span class="bg-gray-100 px-3 py-1 rounded-full">67 Products</span>
                </div>
            </div>
        </div>

        <!-- n -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 group p-6">
            <div class="aspect-square flex items-center justify-center mb-4">
                <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center group-hover:scale-110 transition duration-300 p-4">
                    <img src="https://static.vecteezy.com/system/resources/previews/023/871/616/original/jordan-logo-brand-symbol-with-name-design-clothes-sportwear-illustration-free-vector.jpg" 
                         alt="Jordan" 
                         class="w-full h-full object-contain">
                </div>
            </div>
            <div class="text-center">
                <h3 class="text-lg font-bold text-gray-900 mb-2">Jordan</h3>
                <p class="text-gray-600 text-sm mb-3">Flight Legacy</p>
                <div class="flex justify-center items-center text-sm text-gray-500">
                    <span class="bg-gray-100 px-3 py-1 rounded-full">45 Products</span>
                </div>
            </div>
        </div>

        <!-- New Balance -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 group p-6">
            <div class="aspect-square flex items-center justify-center mb-4">
                <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center group-hover:scale-110 transition duration-300 p-4">
                    <img src="https://wallpaperaccess.com/full/4557861.jpg" 
                         alt="New Balance" 
                         class="w-full h-full object-contain">
                </div>
            </div>
            <div class="text-center">
                <h3 class="text-lg font-bold text-gray-900 mb-2">New Balance</h3>
                <p class="text-gray-600 text-sm mb-3">Fearlessly Independent</p>
                <div class="flex justify-center items-center text-sm text-gray-500">
                    <span class="bg-gray-100 px-3 py-1 rounded-full">52 Products</span>
                </div>
            </div>
        </div>

        <!-- Puma -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 group p-6">
            <div class="aspect-square flex items-center justify-center mb-4">
                <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center group-hover:scale-110 transition duration-300 p-4">
                    <img src="https://logos-world.net/wp-content/uploads/2020/04/Puma-Logo.png" 
                         alt="Puma" 
                         class="w-full h-full object-contain">
                </div>
            </div>
            <div class="text-center">
                <h3 class="text-lg font-bold text-gray-900 mb-2">Puma</h3>
                <p class="text-gray-600 text-sm mb-3">Forever Faster</p>
                <div class="flex justify-center items-center text-sm text-gray-500">
                    <span class="bg-gray-100 px-3 py-1 rounded-full">38 Products</span>
                </div>
            </div>
        </div>

        <!-- Converse -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 group p-6">
            <div class="aspect-square flex items-center justify-center mb-4">
                <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center group-hover:scale-110 transition duration-300 p-4">
                    <img src="https://i.pinimg.com/originals/76/ec/48/76ec48367984104b1a004a5dcc148922.png" 
                         alt="Converse" 
                         class="w-full h-full object-contain">
                </div>
            </div>
            <div class="text-center">
                <h3 class="text-lg font-bold text-gray-900 mb-2">Converse</h3>
                <p class="text-gray-600 text-sm mb-3">Made by You</p>
                <div class="flex justify-center items-center text-sm text-gray-500">
                    <span class="bg-gray-100 px-3 py-1 rounded-full">41 Products</span>
                </div>
            </div>
        </div>

        <!-- Vans -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 group p-6">
            <div class="aspect-square flex items-center justify-center mb-4">
                <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center group-hover:scale-110 transition duration-300 p-4">
                    <img src="https://logos-world.net/wp-content/uploads/2020/04/Vans-Logo.png" 
                         alt="Vans" 
                         class="w-full h-full object-contain">
                </div>
            </div>
            <div class="text-center">
                <h3 class="text-lg font-bold text-gray-900 mb-2">Vans</h3>
                <p class="text-gray-600 text-sm mb-3">Off the Wall</p>
                <div class="flex justify-center items-center text-sm text-gray-500">
                    <span class="bg-gray-100 px-3 py-1 rounded-full">36 Products</span>
                </div>
            </div>
        </div>

        <!-- Reebok -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 group p-6">
            <div class="aspect-square flex items-center justify-center mb-4">
                <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center group-hover:scale-110 transition duration-300 p-4">
                    <img src="https://logos-world.net/wp-content/uploads/2020/04/Reebok-Logo.png    " 
                         alt="Reebok" 
                         class="w-full h-full object-contain">
                </div>
            </div>
            <div class="text-center">
                <h3 class="text-lg font-bold text-gray-900 mb-2">Reebok</h3>
                <p class="text-gray-600 text-sm mb-3">Be More Human</p>
                <div class="flex justify-center items-center text-sm text-gray-500">
                    <span class="bg-gray-100 px-3 py-1 rounded-full">29 Products</span>
                </div>
            </div>
        </div>

        <!-- Under Armour -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 group p-6">
            <div class="aspect-square flex items-center justify-center mb-4">
                <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center group-hover:scale-110 transition duration-300 p-4">
                    <img src="https://logos-world.net/wp-content/uploads/2020/04/Under-Armour-Logo-1999-2005.png" 
                         alt="Under Armour" 
                         class="w-full h-full object-contain">
                </div>
            </div>
            <div class="text-center">
                <h3 class="text-lg font-bold text-gray-900 mb-2">Under Armour</h3>
                <p class="text-gray-600 text-sm mb-3">I Will</p>
                <div class="flex justify-center items-center text-sm text-gray-500">
                    <span class="bg-gray-100 px-3 py-1 rounded-full">33 Products</span>
                </div>
            </div>
        </div>

        <!-- ASICS -->
        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 group p-6">
            <div class="aspect-square flex items-center justify-center mb-4">
                <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center group-hover:scale-110 transition duration-300 p-4">
                    <img src="https://logos-world.net/wp-content/uploads/2020/03/Asics-Logo-2003-present.jpg" 
                         alt="ASICS" 
                         class="w-full h-full object-contain">
                </div>
            </div>
            <div class="text-center">
                <h3 class="text-lg font-bold text-gray-900 mb-2">ASICS</h3>
                <p class="text-gray-600 text-sm mb-3">Sound Mind, Sound Body</p>
                <div class="flex justify-center items-center text-sm text-gray-500">
                    <span class="bg-gray-100 px-3 py-1 rounded-full">27 Products</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Brand Statistics -->
    <div class="bg-gray-50 rounded-2xl p-8 mb-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-3xl font-bold text-gray-900 mb-2">15+</div>
                <div class="text-gray-600">Premium Brands</div>
            </div>
            <div>
                <div class="text-3xl font-bold text-gray-900 mb-2">500+</div>
                <div class="text-gray-600">Products Available</div>
            </div>
            <div>
                <div class="text-3xl font-bold text-gray-900 mb-2">50K+</div>
                <div class="text-gray-600">Happy Customers</div>
            </div>
            <div>
                <div class="text-3xl font-bold text-gray-900 mb-2">100%</div>
                <div class="text-gray-600">Authentic Products</div>
            </div>
        </div>
    </div>

    <!-- Brand Categories -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-900 text-center mb-8">Brand Categories</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-200">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-black rounded-full flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Performance Brands</h3>
                </div>
                <p class="text-gray-600 text-sm">Technical footwear for athletes and runners featuring advanced cushioning and support technologies.</p>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-200">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-black rounded-full flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Lifestyle Brands</h3>
                </div>
                <p class="text-gray-600 text-sm">Fashion-forward footwear for everyday wear, combining style with comfort for urban environments.</p>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-200">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-black rounded-full flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Heritage Brands</h3>
                </div>
                <p class="text-gray-600 text-sm">Iconic brands with rich histories, offering timeless designs that have stood the test of time.</p>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="text-center bg-black text-white rounded-2xl p-12">
        <h2 class="text-3xl font-bold mb-4">Ready to Find Your Perfect Pair?</h2>
        <p class="text-gray-300 text-lg mb-6 max-w-2xl mx-auto">
            Explore our complete collection of shoes from the world's best brands. Quality, style, and comfort guaranteed.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ url('/products') }}" class="bg-white text-black px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300">
                Shop All Products
            </a>
            <a href="{{ url('/categories') }}" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-black transition duration-300">
                Browse Categories
            </a>
        </div>
    </div>
</div>
@endsection