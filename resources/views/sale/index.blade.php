@extends('layouts.app')

@section('title', 'Sale - Up to 50% Off | Shoesus')

@section('styles')
<style>
    .sale-badge {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
    
    .countdown-timer {
        background: linear-gradient(45deg, #ff6b6b, #ee5a24);
    }
    
    .discount-ribbon {
        position: absolute;
        top: 10px;
        left: -30px;
        padding: 8px 40px;
        background: #ef4444;
        color: white;
        font-weight: bold;
        transform: rotate(-45deg);
        box-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }
    
    .flash-sale {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
    }
    
    .progress-bar {
        height: 6px;
        background: #e5e7eb;
        border-radius: 3px;
        overflow: hidden;
    }
    
    .progress-fill {
        height: 100%;
        background: #ef4444;
        transition: width 0.3s ease;
    }
</style>
@endsection

@section('content')
<div class="bg-red-50 border-b border-red-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-red-800 font-semibold">Limited Time Offer - Prices slashed for a short period only!</span>
            </div>
            <div class="hidden md:flex items-center space-x-4 text-sm text-red-700">
                <span>🔥 Hot Deals</span>
                <span>•</span>
                <span>🕒 Ending Soon</span>
                <span>•</span>
                <span>🚚 Free Shipping</span>
            </div>
        </div>
    </div>
</div>

<!-- Hero Sale Section -->
<section class="flash-sale text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <span class="inline-block bg-white text-red-600 px-4 py-1 rounded-full text-sm font-bold mb-4 sale-badge">
                FLASH SALE
            </span>
            <h1 class="text-4xl md:text-6xl font-bold mb-4">UP TO 50% OFF</h1>
            <p class="text-xl md:text-2xl mb-6 opacity-90">Don't miss out on these incredible deals. Limited stock available!</p>
            
            <!-- Countdown Timer -->
            <div class="countdown-timer inline-flex items-center space-x-6 bg-white bg-opacity-20 rounded-lg px-6 py-4 backdrop-blur-sm">
                <div class="text-center">
                    <div class="text-3xl font-bold">02</div>
                    <div class="text-sm opacity-80">Days</div>
                </div>
                <div class="text-2xl font-bold">:</div>
                <div class="text-center">
                    <div class="text-3xl font-bold">12</div>
                    <div class="text-sm opacity-80">Hours</div>
                </div>
                <div class="text-2xl font-bold">:</div>
                <div class="text-center">
                    <div class="text-3xl font-bold">45</div>
                    <div class="text-sm opacity-80">Minutes</div>
                </div>
                <div class="text-2xl font-bold">:</div>
                <div class="text-center">
                    <div class="text-3xl font-bold">30</div>
                    <div class="text-sm opacity-80">Seconds</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Stats -->
<section class="bg-white py-8 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div>
                <div class="text-2xl font-bold text-red-600">127</div>
                <div class="text-gray-600 text-sm">Items on Sale</div>
            </div>
            <div>
                <div class="text-2xl font-bold text-red-600">84%</div>
                <div class="text-gray-600 text-sm">Sold Out Soon</div>
            </div>
            <div>
                <div class="text-2xl font-bold text-red-600">2,458</div>
                <div class="text-gray-600 text-sm">Happy Customers</div>
            </div>
            <div>
                <div class="text-2xl font-bold text-red-600">24h</div>
                <div class="text-gray-600 text-sm">Free Shipping</div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filters -->
        <div class="lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 sticky top-32">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Sale Filters</h3>
                
                <!-- Discount Range -->
                <div class="mb-6">
                    <h4 class="font-medium text-gray-900 mb-3">Discount Range</h4>
                    <div class="space-y-2">
                        @foreach([
                            ['id' => 'discount-30', 'label' => '30% & above', 'count' => '45'],
                            ['id' => 'discount-40', 'label' => '40% & above', 'count' => '32'],
                            ['id' => 'discount-50', 'label' => '50% & above', 'count' => '18'],
                            ['id' => 'discount-60', 'label' => '60% & above', 'count' => '12']
                        ] as $discount)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input type="checkbox" id="{{ $discount['id'] }}" class="rounded text-red-600 focus:ring-red-500">
                                <label for="{{ $discount['id'] }}" class="ml-2 text-sm text-gray-700 cursor-pointer">{{ $discount['label'] }}</label>
                            </div>
                            <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">{{ $discount['count'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Price Filter -->
                <div class="mb-6">
                    <h4 class="font-medium text-gray-900 mb-3">Price Range</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>$20</span>
                            <span>$200</span>
                        </div>
                        <input type="range" min="20" max="200" value="100" class="w-full range-slider">
                        <div class="text-center text-sm font-medium text-red-600">Under $100</div>
                    </div>
                </div>

                <!-- Categories -->
                <div class="mb-6">
                    <h4 class="font-medium text-gray-900 mb-3">Categories</h4>
                    <div class="space-y-2">
                        @foreach([
                            ['Running', '28'],
                            ['Casual', '42'],
                            ['Basketball', '15'],
                            ['Formal', '8'],
                            ['Sandals', '12'],
                            ['Hiking', '9']
                        ] as $category)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input type="checkbox" id="cat-{{ strtolower($category[0]) }}" class="rounded text-red-600 focus:ring-red-500">
                                <label for="cat-{{ strtolower($category[0]) }}" class="ml-2 text-sm text-gray-700 cursor-pointer">{{ $category[0] }}</label>
                            </div>
                            <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">{{ $category[1] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Clearance Section -->
                <div class="mb-6 p-4 bg-red-50 rounded-lg border border-red-200">
                    <h4 class="font-medium text-red-900 mb-2">Clearance Items</h4>
                    <p class="text-xs text-red-700 mb-3">Last chance to buy - limited stock!</p>
                    <div class="flex items-center text-red-600">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-sm font-medium">12 items left</span>
                    </div>
                </div>

                <button class="w-full bg-red-600 text-white py-2 rounded-lg font-semibold hover:bg-red-700 transition duration-150">
                    Apply Filters
                </button>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="flex-1">
            <!-- Sale Categories -->
            <div class="flex flex-wrap gap-4 mb-8">
                @foreach([
                    ['All Sale', 'bg-red-600 text-white'],
                    ['Clearance', 'bg-gray-800 text-white'],
                    ['Last Chance', 'bg-orange-500 text-white'],
                    ['Best Deals', 'bg-green-600 text-white'],
                    ['Under $50', 'bg-blue-600 text-white'],
                    ['Popular', 'bg-purple-600 text-white']
                ] as $category)
                <button class="px-4 py-2 rounded-full text-sm font-semibold transition duration-200 hover:scale-105 {{ $category[1] }}">
                    {{ $category[0] }}
                </button>
                @endforeach
            </div>

            <!-- Featured Sale Products -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Featured Sale Items</h2>
                    <div class="flex items-center space-x-2 text-red-600">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="font-semibold">Limited Stock</span>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @php
                    $saleProducts = [
                        [
                            'brand' => 'Nike',
                            'name' => 'Air Max 270 React',
                            'original_price' => '$159.99',
                            'sale_price' => '$95.99',
                            'discount' => '40% OFF',
                            'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                            'rating' => '4.8',
                            'tag' => 'hot',
                            'stock' => '8 left',
                            'progress' => 30
                        ],
                        [
                            'brand' => 'Adidas',
                            'name' => 'Ultraboost 5.0 DNA',
                            'original_price' => '$179.99',
                            'sale_price' => '$107.99',
                            'discount' => '40% OFF',
                            'image' => 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                            'rating' => '4.6',
                            'tag' => 'clearance',
                            'stock' => '3 left',
                            'progress' => 15
                        ],
                        [
                            'brand' => 'Jordan',
                            'name' => 'Air Jordan 1 Mid',
                            'original_price' => '$139.99',
                            'sale_price' => '$83.99',
                            'discount' => '40% OFF',
                            'image' => 'https://images.unsplash.com/photo-1556906781-2a4125182fbd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                            'rating' => '4.9',
                            'tag' => 'popular',
                            'stock' => '12 left',
                            'progress' => 60
                        ],
                        [
                            'brand' => 'New Balance',
                            'name' => 'Fresh Foam 1080v12',
                            'original_price' => '$149.99',
                            'sale_price' => '$89.99',
                            'discount' => '40% OFF',
                            'image' => 'https://images.unsplash.com/photo-1542280756-74b2f55e73ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                            'rating' => '4.7',
                            'tag' => 'sale',
                            'stock' => '15 left',
                            'progress' => 75
                        ],
                        [
                            'brand' => 'Puma',
                            'name' => 'RS-X Reinvention',
                            'original_price' => '$119.99',
                            'sale_price' => '$59.99',
                            'discount' => '50% OFF',
                            'image' => 'https://images.unsplash.com/photo-1560769684-55015cee73a8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                            'rating' => '4.4',
                            'tag' => 'bestseller',
                            'stock' => '20 left',
                            'progress' => 80
                        ],
                        [
                            'brand' => 'Vans',
                            'name' => 'Old Skool Pro',
                            'original_price' => '$79.99',
                            'sale_price' => '$47.99',
                            'discount' => '40% OFF',
                            'image' => 'https://images.unsplash.com/photo-1549298916-f52d724204b4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                            'rating' => '4.5',
                            'tag' => 'limited',
                            'stock' => '5 left',
                            'progress' => 25
                        ]
                    ];
                    @endphp

                    @foreach($saleProducts as $index => $product)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300 group relative">
                        <!-- Discount Ribbon -->
                        <div class="discount-ribbon">{{ $product['discount'] }}</div>
                        
                        <div class="relative overflow-hidden">
                            <img src="{{ $product['image'] }}" 
                                 alt="{{ $product['name'] }}" 
                                 class="w-full h-64 object-cover group-hover:scale-105 transition duration-500">
                            
                            <!-- Stock Progress -->
                            <div class="absolute bottom-0 left-0 right-0 bg-black bg-opacity-50 text-white p-3">
                                <div class="flex justify-between text-xs mb-1">
                                    <span>Limited Stock</span>
                                    <span>{{ $product['stock'] }}</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: {{ $product['progress'] }}%"></div>
                                </div>
                            </div>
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
                            
                            <div class="flex items-center space-x-2 mb-3">
                                <span class="text-xl font-bold text-red-600">{{ $product['sale_price'] }}</span>
                                <span class="text-sm text-gray-500 line-through">{{ $product['original_price'] }}</span>
                                <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full font-semibold">
                                    {{ $product['discount'] }}
                                </span>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-500 flex items-center">
                                    <svg class="w-4 h-4 mr-1 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $product['stock'] }}
                                </span>
                                <button class="bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 transition duration-150 transform group-hover:scale-105">
                                    Buy Now
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Clearance Section -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-gray-900 to-black rounded-2xl p-8 text-white mb-6">
                    <div class="flex flex-col md:flex-row items-center justify-between">
                        <div class="text-center md:text-left mb-4 md:mb-0">
                            <h2 class="text-3xl font-bold mb-2">Final Clearance</h2>
                            <p class="text-gray-300">Last chance to grab these items at unbelievable prices</p>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-red-400 mb-1">70% OFF</div>
                            <div class="text-sm text-gray-300">Selected items only</div>
                        </div>
                    </div>
                </div>

                <!-- Clearance Products -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @php
                    $clearanceProducts = [
                        [
                            'name' => 'Nike Air Force 1 Low',
                            'original_price' => '$129.99',
                            'sale_price' => '$38.99',
                            'discount' => '70% OFF',
                            'image' => 'https://images.unsplash.com/photo-1600269452121-4f2416e55c28?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                            'stock' => '2 left'
                        ],
                        [
                            'name' => 'Adidas Superstar',
                            'original_price' => '$99.99',
                            'sale_price' => '$29.99',
                            'discount' => '70% OFF',
                            'image' => 'https://images.unsplash.com/photo-1587563871167-1ee9c731aefb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                            'stock' => '1 left'
                        ]
                    ];
                    @endphp

                    @foreach($clearanceProducts as $product)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden border-2 border-red-300">
                        <div class="relative">
                            <img src="{{ $product['image'] }}" 
                                 alt="{{ $product['name'] }}" 
                                 class="w-full h-48 object-cover">
                            <div class="absolute top-4 right-4">
                                <span class="bg-red-600 text-white px-3 py-1 rounded-full text-sm font-bold">
                                    {{ $product['discount'] }}
                                </span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $product['name'] }}</h3>
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center space-x-2">
                                    <span class="text-xl font-bold text-red-600">{{ $product['sale_price'] }}</span>
                                    <span class="text-sm text-gray-500 line-through">{{ $product['original_price'] }}</span>
                                </div>
                                <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full font-semibold">
                                    {{ $product['stock'] }}
                                </span>
                            </div>
                            <button class="w-full bg-red-600 text-white py-3 rounded-lg font-semibold hover:bg-red-700 transition duration-150">
                                Grab It Now!
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Newsletter Section -->
            <div class="bg-gradient-to-r from-red-500 to-orange-500 rounded-2xl p-8 text-white text-center">
                <h3 class="text-2xl font-bold mb-2">Get Exclusive Sale Alerts</h3>
                <p class="mb-4 opacity-90">Be the first to know about flash sales and special discounts</p>
                <div class="max-w-md mx-auto flex">
                    <input type="email" placeholder="Enter your email" class="flex-1 px-4 py-3 rounded-l-lg text-gray-900 focus:outline-none">
                    <button class="bg-black text-white px-6 py-3 rounded-r-lg font-semibold hover:bg-gray-800 transition duration-150">
                        Subscribe
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Countdown timer
    function updateCountdown() {
        // This would be your actual countdown logic
        console.log('Countdown updated');
    }
    
    setInterval(updateCountdown, 1000);
    
    // Add to cart functionality for sale items
    const buyButtons = document.querySelectorAll('.bg-red-600');
    buyButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productCard = this.closest('.bg-white');
            const productName = productCard.querySelector('h3').textContent;
            const productPrice = productCard.querySelector('.text-red-600').textContent;
            
            // Show success message
            alert(`🎉 ${productName} added to cart for ${productPrice}!`);
        });
    });
});
</script>
@endsection