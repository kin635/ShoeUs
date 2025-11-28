@extends('layouts.app')

@section('title', 'Shopping Cart - Shoesus')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Shopping Cart</h1>
        <p class="text-gray-600">Review your items and proceed to checkout</p>
    </div>

    @if(count($cartItems) > 0)
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Cart Items -->
        <div class="lg:w-2/3">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <!-- Cart Header -->
                <div class="border-b border-gray-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">Your Items ({{ count($cartItems) }})</h2>
                </div>

                <!-- Cart Items List -->
                <div class="divide-y divide-gray-200">
                    @foreach($cartItems as $item)
                    <div class="p-6 flex flex-col sm:flex-row items-start sm:items-center gap-4" id="cart-item-{{ $item['id'] }}">
                        <!-- Product Image -->
                        <div class="flex-shrink-0">
                            <img src="{{ $item['image'] }}" 
                                 alt="{{ $item['name'] }}" 
                                 class="w-20 h-20 object-cover rounded-lg">
                        </div>

                        <!-- Product Details -->
                        <div class="flex-1 min-w-0">
                            <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ $item['name'] }}</h3>
                            <p class="text-lg font-bold text-gray-900">${{ number_format($item['price'], 2) }}</p>
                        </div>

                        <!-- Quantity Controls -->
                        <div class="flex items-center gap-3">
                            <button class="quantity-btn decrease-quantity bg-gray-100 hover:bg-gray-200 rounded-lg p-2 transition duration-150"
                                    data-product-id="{{ $item['id'] }}">
                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                </svg>
                            </button>
                            
                            <span class="quantity-display w-12 text-center font-semibold">{{ $item['quantity'] }}</span>
                            
                            <button class="quantity-btn increase-quantity bg-gray-100 hover:bg-gray-200 rounded-lg p-2 transition duration-150"
                                    data-product-id="{{ $item['id'] }}">
                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                            </button>
                        </div>

                        <!-- Item Total -->
                        <div class="text-right">
                            <p class="text-lg font-bold text-gray-900 item-total">
                                ${{ number_format($item['price'] * $item['quantity'], 2) }}
                            </p>
                        </div>

                        <!-- Remove Button -->
                        <button class="remove-from-cart text-red-600 hover:text-red-800 transition duration-150"
                                data-product-id="{{ $item['id'] }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                    @endforeach
                </div>

                <!-- Cart Actions -->
                <div class="border-t border-gray-200 px-6 py-4">
                    <div class="flex justify-between items-center">
                        <a href="{{ route('products.index') }}" 
                           class="text-black hover:text-gray-700 font-semibold transition duration-150">
                            ← Continue Shopping
                        </a>
                        <button id="clear-cart" 
                                class="bg-red-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-red-700 transition duration-150">
                            Clear Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:w-1/3">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 sticky top-32">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Order Summary</h2>

                <div class="space-y-4 mb-6">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-semibold" id="subtotal-display">${{ number_format($subtotal, 2) }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Shipping</span>
                        <span class="font-semibold" id="shipping-display">
                            @if($shipping == 0)
                                FREE
                            @else
                                ${{ number_format($shipping, 2) }}
                            @endif
                        </span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tax</span>
                        <span class="font-semibold" id="tax-display">${{ number_format($tax, 2) }}</span>
                    </div>
                    
                    <div class="border-t border-gray-200 pt-4 flex justify-between">
                        <span class="text-lg font-bold text-gray-900">Total</span>
                        <span class="text-lg font-bold text-gray-900" id="total-display">${{ number_format($total, 2) }}</span>
                    </div>
                </div>

                <!-- Free Shipping Progress -->
                @if($shipping > 0)
                <div class="bg-blue-50 rounded-lg p-4 mb-6">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-sm font-semibold text-blue-900">Free Shipping on orders over $100</span>
                    </div>
                    <div class="w-full bg-blue-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min(($subtotal / 100) * 100, 100) }}%"></div>
                    </div>
                    <p class="text-xs text-blue-700 mt-1">
                        Add ${{ number_format(100 - $subtotal, 2) }} more for free shipping!
                    </p>
                </div>
                @else
                <div class="bg-green-50 rounded-lg p-4 mb-6">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-sm font-semibold text-green-900">You qualify for free shipping!</span>
                    </div>
                </div>
                @endif

                <!-- Checkout Button -->
                <button id="checkout-btn" 
                        class="w-full bg-black text-white py-3 rounded-lg font-semibold hover:bg-gray-800 transition duration-150 mb-4">
                    Proceed to Checkout
                </button>

                <!-- Security Badges -->
                <div class="text-center">
                    <div class="flex justify-center gap-4 mb-2">
                        <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/>
                        </svg>
                        <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                    <p class="text-xs text-gray-500">Secure checkout · SSL encrypted</p>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Empty Cart State -->
    <div class="text-center py-16">
        <svg class="w-24 h-24 text-gray-400 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Your cart is empty</h2>
        <p class="text-gray-600 mb-8 max-w-md mx-auto">
            Looks like you haven't added any products to your cart yet. Start shopping to find your perfect pair!
        </p>
        <a href="{{ route('products.index') }}" 
           class="bg-black text-white px-8 py-3 rounded-lg font-semibold hover:bg-gray-800 transition duration-150 inline-block">
            Start Shopping
        </a>
    </div>
    @endif
</div>

<!-- Loading Spinner -->
<div id="loading-spinner" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg p-6 flex items-center gap-3">
        <div class="w-6 h-6 border-2 border-black border-t-transparent rounded-full animate-spin"></div>
        <span class="text-gray-900 font-semibold">Updating cart...</span>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const loadingSpinner = document.getElementById('loading-spinner');

        // Show loading spinner
        function showLoading() {
            loadingSpinner.classList.remove('hidden');
        }

        // Hide loading spinner
        function hideLoading() {
            loadingSpinner.classList.add('hidden');
        }

        // Update quantity
        function updateQuantity(productId, change) {
            const quantityElement = document.querySelector(`#cart-item-${productId} .quantity-display`);
            let currentQuantity = parseInt(quantityElement.textContent);
            let newQuantity = currentQuantity + change;

            if (newQuantity < 1) return;

            showLoading();

            fetch(`/cart/update/${productId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    quantity: newQuantity
                })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => { throw err; });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    quantityElement.textContent = newQuantity;
                    
                    // Update item total
                    const itemTotalElement = document.querySelector(`#cart-item-${productId} .item-total`);
                    const price = parseFloat(itemTotalElement.textContent.replace('$', '')) / currentQuantity;
                    itemTotalElement.textContent = `$${(price * newQuantity).toFixed(2)}`;
                    
                    // Update cart summary
                    updateCartSummary(data);
                    updateCartHeader(data.cart_count);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating quantity. Please try again.');
            })
            .finally(() => {
                hideLoading();
            });
        }

        // Update cart summary
        function updateCartSummary(data) {
            // This would typically update the subtotal, shipping, tax, and total
            // For now, we'll reload the page to get updated totals
            if (data.cart_count === 0) {
                window.location.reload();
            } else {
                // Update specific elements if needed, or reload for simplicity
                window.location.reload();
            }
        }

        // Update cart header count
        function updateCartHeader(cartCount) {
            const cartCountElements = document.querySelectorAll('.cart-count');
            cartCountElements.forEach(element => {
                element.textContent = cartCount;
            });
        }

        // Event listeners for quantity buttons
        document.querySelectorAll('.increase-quantity').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                updateQuantity(productId, 1);
            });
        });

        document.querySelectorAll('.decrease-quantity').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                updateQuantity(productId, -1);
            });
        });

        // Remove item from cart
        document.querySelectorAll('.remove-from-cart').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                
                if (confirm('Are you sure you want to remove this item from your cart?')) {
                    showLoading();

                    fetch(`/cart/remove/${productId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => { throw err; });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            document.getElementById(`cart-item-${productId}`).remove();
                            updateCartHeader(data.cart_count);

                            if (data.cart_count === 0) {
                                window.location.reload();
                            } else {
                                updateCartSummary(data);
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error removing item:', error);
                        const msg = (error && (error.message || JSON.stringify(error))) || 'Error removing item. Please try again.';
                        alert(msg);
                    })
                    .finally(() => {
                        hideLoading();
                    });
                }
            });
        });

        // Clear cart
        document.getElementById('clear-cart')?.addEventListener('click', function() {
            if (confirm('Are you sure you want to clear your entire cart?')) {
                showLoading();

                fetch('/cart/clear', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => { throw err; });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        window.location.reload();
                    }
                })
                .catch(error => {
                    console.error('Error clearing cart:', error);
                    const msg = (error && (error.message || JSON.stringify(error))) || 'Error clearing cart. Please try again.';
                    alert(msg);
                })
                .finally(() => {
                    hideLoading();
                });
            }
        });

        // Checkout button
        document.getElementById('checkout-btn')?.addEventListener('click', function() {
            alert('Checkout functionality would be implemented here!');
            // In a real application, this would redirect to a checkout page
            // window.location.href = '/checkout';
        });
    });
</script>
@endpush