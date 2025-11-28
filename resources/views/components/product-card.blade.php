<header class="bg-white shadow-md border-b border-gray-200 sticky top-0 z-50">
    <nav class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-8">
        <div class="flex justify-between items-center h-16 sm:h-20 lg:h-28">
            <!-- Left Section: Logo + Navigation -->
            <div class="flex items-center space-x-4 sm:space-x-8 lg:space-x-12 -ml-4 sm:-ml-8 lg:-ml-16">
                <!-- Logo -->
                <a href="{{ url('/') }}" class="flex-shrink-0">
                    <img src="{{ asset('img/logo.png') }}" alt="Shoesus" class="h-12 sm:h-16 lg:h-24 w-auto">
                </a>

                <!-- Navigation Menu -->
                <div class="hidden md:flex space-x-4 lg:space-x-8">
                    <a href="{{ url('/products') }}" class="text-black hover:text-gray-600 font-semibold text-sm lg:text-lg transition duration-150 ease-in-out">Products</a>
                    <a href="{{ url('/categories') }}" class="text-black hover:text-gray-600 font-semibold text-sm lg:text-lg transition duration-150 ease-in-out">Categories</a>
                    <a href="{{ url('/brands') }}" class="text-black hover:text-gray-600 font-semibold text-sm lg:text-lg transition duration-150 ease-in-out">Brands</a>
                    <a href="{{ url('/sale') }}" class="text-red-600 hover:text-red-700 font-semibold text-sm lg:text-lg transition duration-150 ease-in-out">Sale</a>
                </div>
            </div>

            <!-- Right Section: User + Cart -->
            <div class="flex items-center space-x-3 sm:space-x-4 lg:space-x-6">
                <!-- User Icon with Modal Trigger -->
                <button onclick="openAuthModal()" class="text-black hover:text-gray-600 transition duration-150 ease-in-out">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7 lg:w-8 lg:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </button>

                <!-- Cart Icon -->
                <button onclick="openCartModal()" class="text-black hover:text-gray-600 transition duration-150 ease-in-out relative group">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7 lg:w-8 lg:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <!-- Cart Item Count Badge -->
                    <span class="absolute -top-1 -right-1 sm:-top-2 sm:-right-2 bg-black text-white text-xs sm:text-sm rounded-full h-4 w-4 sm:h-5 sm:w-5 lg:h-6 lg:w-6 flex items-center justify-center font-medium border border-white cart-count">
                        0
                    </span>
                    <span class="absolute -bottom-6 left-1/2 transform -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity duration-150 text-xs bg-black text-white px-2 py-1 rounded whitespace-nowrap hidden sm:block">
                        Cart
                    </span>
                </button>

                <!-- Mobile Menu Button -->
                <button id="mobileMenuButton" class="md:hidden text-black hover:text-gray-600 transition duration-150 ease-in-out">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="md:hidden bg-white border-t border-gray-200 py-3 hidden">
            <div class="px-3 pt-2 pb-3 space-y-1">
                <a href="{{ url('/products') }}" class="block px-3 py-2 text-black font-semibold text-base hover:bg-gray-50 rounded-lg">Products</a>
                <a href="{{ url('/categories') }}" class="block px-3 py-2 text-black font-semibold text-base hover:bg-gray-50 rounded-lg">Categories</a>
                <a href="{{ url('/brands') }}" class="block px-3 py-2 text-black font-semibold text-base hover:bg-gray-50 rounded-lg">Brands</a>
                <a href="{{ url('/sale') }}" class="block px-3 py-2 text-red-600 font-semibold text-base hover:bg-red-50 rounded-lg">Sale</a>
            </div>
        </div>
    </nav>
</header>

<!-- Cart Modal -->
<div id="cartModal" class="fixed inset-0 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background Overlay -->
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" onclick="closeCartModal()"></div>

        <!-- Modal Panel -->
        <div class="relative inline-block w-full max-w-2xl px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-2xl shadow-xl sm:my-8 sm:align-middle sm:p-6">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-2xl font-bold text-gray-900">Your Cart (<span class="cart-count">0</span>)</h3>
                <button onclick="closeCartModal()" class="p-2 text-gray-400 hover:text-gray-600 transition duration-150">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Cart Items -->
            <div id="cartItems" class="max-h-96 overflow-y-auto mb-6 space-y-4">
                <!-- Cart items will be dynamically loaded here -->
                <div id="emptyCartMessage" class="text-center py-8">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <h4 class="text-lg font-semibold text-gray-500 mb-2">Your cart is empty</h4>
                    <p class="text-gray-400 text-sm">Add some products to get started!</p>
                </div>
            </div>

            <!-- Order Summary -->
            <div id="cartSummary" class="border-t border-gray-200 pt-4 mb-6 hidden">
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal (<span id="cartItemCount">0</span> items)</span>
                        <span class="text-gray-900">$<span id="cartSubtotal">0.00</span></span>
                    </div>
                    <div class="flex justify-between text-green-600">
                        <span>Discount</span>
                        <span>-$<span id="cartDiscount">0.00</span></span>
                    </div>
                    <div class="flex justify-between text-lg font-semibold border-t border-gray-200 pt-2">
                        <span class="text-gray-900">Total</span>
                        <span class="text-gray-900">$<span id="cartTotal">0.00</span></span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div id="cartActions" class="flex flex-col sm:flex-row gap-3 hidden">
                <a href="{{ url('/cart') }}" 
                   class="flex-1 bg-white border-2 border-black text-black py-3 rounded-lg font-semibold hover:bg-gray-50 transition duration-150 text-center">
                    View Full Cart
                </a>
                <button class="flex-1 bg-black text-white py-3 rounded-lg font-semibold hover:bg-gray-800 transition duration-150">
                    Checkout
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Auth Modal -->
<div id="authModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-2 sm:p-4">
    <div class="bg-white rounded-lg sm:rounded-xl shadow-2xl w-full max-w-xs sm:max-w-sm mx-auto transform transition-all border border-gray-200">
        <!-- Modal Header -->
        <div class="flex justify-between items-center p-3 sm:p-4 border-b border-gray-200">
            <h2 class="text-lg sm:text-xl font-bold text-gray-900">Welcome</h2>
            <button onclick="closeAuthModal()" class="text-gray-400 hover:text-gray-600 transition duration-150">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="p-3 sm:p-4">
            <!-- Tabs -->
            <div class="flex border-b border-gray-200 mb-3 sm:mb-4">
                <button id="loginTab" onclick="switchTab('login')" class="flex-1 py-2 font-semibold text-sm sm:text-base border-b-2 border-black text-black">
                    Login
                </button>
                <button id="signupTab" onclick="switchTab('signup')" class="flex-1 py-2 font-semibold text-sm sm:text-base border-b-2 border-transparent text-gray-500">
                    Sign Up
                </button>
            </div>

            <!-- Login Form -->
            <form id="loginForm" class="space-y-2 sm:space-y-3">
                <div>
                    <label for="loginEmail" class="block text-xs font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" id="loginEmail" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-1 focus:ring-black focus:border-transparent transition duration-150 text-sm" placeholder="Enter your email">
                </div>
                <div>
                    <label for="loginPassword" class="block text-xs font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" id="loginPassword" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-1 focus:ring-black focus:border-transparent transition duration-150 text-sm" placeholder="Enter your password">
                </div>
                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center">
                        <input type="checkbox" class="rounded border-gray-300 text-black focus:ring-black w-3 h-3">
                        <span class="ml-1 text-gray-600">Remember me</span>
                    </label>
                    <a href="#" class="text-black hover:text-gray-600 transition duration-150">Forgot password?</a>
                </div>
                <button type="submit" class="w-full bg-black text-white py-2 px-4 rounded-lg font-semibold text-sm hover:bg-gray-800 transition duration-150 border border-black">
                    Login
                </button>
            </form>

            <!-- Signup Form -->
            <form id="signupForm" class="space-y-2 sm:space-y-3 hidden">
                <div>
                    <label for="signupName" class="block text-xs font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" id="signupName" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-1 focus:ring-black focus:border-transparent transition duration-150 text-sm" placeholder="Enter your full name">
                </div>
                <div>
                    <label for="signupEmail" class="block text-xs font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" id="signupEmail" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-1 focus:ring-black focus:border-transparent transition duration-150 text-sm" placeholder="Enter your email">
                </div>
                <div>
                    <label for="signupPassword" class="block text-xs font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" id="signupPassword" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-1 focus:ring-black focus:border-transparent transition duration-150 text-sm" placeholder="Create a password">
                </div>
                <div>
                    <label for="signupConfirmPassword" class="block text-xs font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input type="password" id="signupConfirmPassword" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-1 focus:ring-black focus:border-transparent transition duration-150 text-sm" placeholder="Confirm your password">
                </div>
                <label class="flex items-start text-xs">
                    <input type="checkbox" class="rounded border-gray-300 text-black focus:ring-black w-3 h-3 mt-0.5">
                    <span class="ml-1 text-gray-600">I agree to the <a href="#" class="text-black hover:text-gray-600 transition duration-150">Terms</a> and <a href="#" class="text-black hover:text-gray-600 transition duration-150">Privacy Policy</a></span>
                </label>
                <button type="submit" class="w-full bg-black text-white py-2 px-4 rounded-lg font-semibold text-sm hover:bg-gray-800 transition duration-150 border border-black">
                    Create Account
                </button>
            </form>

            <!-- Divider -->
            <div class="mt-3 sm:mt-4 pt-2 sm:pt-3 border-t border-gray-200">
                <p class="text-center text-xs text-gray-600 mb-2 sm:mb-3">Or continue with</p>
                <div class="grid grid-cols-2 gap-2">
                    <button class="flex items-center justify-center px-2 sm:px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-150 text-xs">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="currentColor" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="currentColor" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="currentColor" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        Google
                    </button>
                    <button class="flex items-center justify-center px-2 sm:px-3 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-150 text-xs">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                        </svg>
                        Twitter
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Mobile Menu Toggle
document.getElementById('mobileMenuButton').addEventListener('click', function() {
    const mobileMenu = document.getElementById('mobileMenu');
    mobileMenu.classList.toggle('hidden');
});

// Auth Modal Functions
function openAuthModal() {
    document.getElementById('authModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    switchTab('login');
}

function closeAuthModal() {
    document.getElementById('authModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

function switchTab(tab) {
    const loginTab = document.getElementById('loginTab');
    const signupTab = document.getElementById('signupTab');
    const loginForm = document.getElementById('loginForm');
    const signupForm = document.getElementById('signupForm');

    if (tab === 'login') {
        loginTab.classList.add('border-black', 'text-black');
        loginTab.classList.remove('border-transparent', 'text-gray-500');
        signupTab.classList.remove('border-black', 'text-black');
        signupTab.classList.add('border-transparent', 'text-gray-500');
        loginForm.classList.remove('hidden');
        signupForm.classList.add('hidden');
    } else {
        signupTab.classList.add('border-black', 'text-black');
        signupTab.classList.remove('border-transparent', 'text-gray-500');
        loginTab.classList.remove('border-black', 'text-black');
        loginTab.classList.add('border-transparent', 'text-gray-500');
        signupForm.classList.remove('hidden');
        loginForm.classList.add('hidden');
    }
}

// Cart Modal Functions
function openCartModal() {
    document.getElementById('cartModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    loadCartItems();
}

function closeCartModal() {
    document.getElementById('cartModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Cart Management Functions
function loadCartItems() {
    // This would typically fetch from your backend
    // For now, we'll use session storage or localStorage
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    
    const cartItemsContainer = document.getElementById('cartItems');
    const cartSummary = document.getElementById('cartSummary');
    const cartActions = document.getElementById('cartActions');
    const emptyCartMessage = document.getElementById('emptyCartMessage');
    
    if (cart.length === 0) {
        emptyCartMessage.classList.remove('hidden');
        cartSummary.classList.add('hidden');
        cartActions.classList.add('hidden');
        updateCartCount(0);
        return;
    }
    
    emptyCartMessage.classList.add('hidden');
    cartSummary.classList.remove('hidden');
    cartActions.classList.remove('hidden');
    
    let itemsHTML = '';
    let totalItems = 0;
    let subtotal = 0;
    
    cart.forEach(item => {
        const itemTotal = parseFloat(item.price.replace('$', '')) * item.quantity;
        subtotal += itemTotal;
        totalItems += item.quantity;
        
        itemsHTML += `
            <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg" data-item-id="${item.id}">
                <img src="${item.image}" alt="${item.name}" class="w-16 h-16 object-cover rounded-lg">
                <div class="flex-1">
                    <h4 class="font-semibold text-gray-900 text-sm">${item.name}</h4>
                    <p class="text-gray-600 text-xs">Size: ${item.size || 'N/A'} • Color: ${item.color || 'N/A'}</p>
                    <div class="flex items-center justify-between mt-1">
                        <div class="flex items-center space-x-2">
                            <button onclick="updateCartQuantity('${item.id}', -1)" class="w-6 h-6 bg-gray-200 rounded flex items-center justify-center text-xs hover:bg-gray-300">−</button>
                            <span class="text-sm font-medium">${item.quantity}</span>
                            <button onclick="updateCartQuantity('${item.id}', 1)" class="w-6 h-6 bg-gray-200 rounded flex items-center justify-center text-xs hover:bg-gray-300">+</button>
                        </div>
                        <div class="text-sm font-semibold text-gray-900">$${itemTotal.toFixed(2)}</div>
                    </div>
                </div>
                <button onclick="removeFromCart('${item.id}')" class="p-1 text-red-500 hover:text-red-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
            </div>
        `;
    });
    
    cartItemsContainer.innerHTML = itemsHTML;
    
    // Update summary
    document.getElementById('cartItemCount').textContent = totalItems;
    document.getElementById('cartSubtotal').textContent = subtotal.toFixed(2);
    document.getElementById('cartTotal').textContent = subtotal.toFixed(2);
    
    updateCartCount(totalItems);
}

function updateCartQuantity(productId, change) {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const itemIndex = cart.findIndex(item => item.id === productId);
    
    if (itemIndex !== -1) {
        cart[itemIndex].quantity += change;
        
        if (cart[itemIndex].quantity <= 0) {
            cart.splice(itemIndex, 1);
        }
        
        localStorage.setItem('cart', JSON.stringify(cart));
        loadCartItems();
    }
}

function removeFromCart(productId) {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const filteredCart = cart.filter(item => item.id !== productId);
    localStorage.setItem('cart', JSON.stringify(filteredCart));
    loadCartItems();
}

function updateCartCount(count) {
    const cartCountElements = document.querySelectorAll('.cart-count');
    cartCountElements.forEach(element => {
        element.textContent = count;
        if (count === 0) {
            element.classList.add('hidden');
        } else {
            element.classList.remove('hidden');
        }
    });
}

// Add to Cart Function (call this from your product pages)
function addToCart(product) {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const existingItemIndex = cart.findIndex(item => item.id === product.id);
    
    if (existingItemIndex !== -1) {
        cart[existingItemIndex].quantity += 1;
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            price: product.price,
            image: product.image,
            quantity: 1
        });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount(cart.reduce((total, item) => total + item.quantity, 0));
    
    // Show success message
    showMessage('Product added to cart!', 'success');
}

function showMessage(message, type) {
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 p-4 rounded-lg text-white ${
        type === 'success' ? 'bg-green-500' : 'bg-red-500'
    } z-50`;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}

// Close modals when clicking outside
document.getElementById('authModal').addEventListener('click', function(e) {
    if (e.target.id === 'authModal') {
        closeAuthModal();
    }
});

document.getElementById('cartModal').addEventListener('click', function(e) {
    if (e.target.id === 'cartModal') {
        closeCartModal();
    }
});

// Close modals with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeAuthModal();
        closeCartModal();
    }
});

// Form submission handlers
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    console.log('Login form submitted');
});

document.getElementById('signupForm').addEventListener('submit', function(e) {
    e.preventDefault();
    console.log('Signup form submitted');
});

// Initialize cart on page load
document.addEventListener('DOMContentLoaded', function() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
    updateCartCount(totalItems);
});
</script>