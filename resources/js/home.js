document.addEventListener('DOMContentLoaded', function() {
    initializeProductInteractions();
    initializeFilterSystem();
    initializeQuickView();
    initializeWishlist();
    initializeSorting();
    initializeImageZoom();
});

function initializeProductInteractions() {
    // Add to cart with animation
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const productCard = this.closest('.product-card');
            const productName = productCard.querySelector('h3').textContent;
            const productPrice = productCard.querySelector('.text-lg.font-bold').textContent;
            
            // Animation feedback
            const originalText = this.textContent;
            const originalBg = this.classList.toString();
            
            this.textContent = 'Adding...';
            this.disabled = true;
            this.classList.remove('hover:bg-gray-800', 'transform', 'group-hover:scale-105');
            this.classList.add('bg-gray-600', 'cursor-not-allowed');
            
            // Simulate API call
            setTimeout(() => {
                this.textContent = '✓ Added!';
                this.classList.remove('bg-gray-600');
                this.classList.add('bg-green-600', 'hover:bg-green-700');
                
                // Update cart count
                updateCartCount(1);
                
                // Show success notification
                showNotification(`${productName} added to cart!`, 'success');
                
                // Reset button after delay
                setTimeout(() => {
                    this.textContent = originalText;
                    this.disabled = false;
                    this.className = originalBg;
                }, 2000);
            }, 600);
        });
    });
}

function initializeFilterSystem() {
    const filterForm = document.querySelector('.filter-sidebar');
    const applyFiltersBtn = document.querySelector('#apply-filters');
    const clearFiltersBtn = document.querySelector('#clear-filters');
    const activeFiltersContainer = document.querySelector('#active-filters');
    
    // Price range slider
    const priceRange = document.querySelector('#price-range');
    const priceValue = document.querySelector('#price-value');
    
    if (priceRange && priceValue) {
        priceRange.addEventListener('input', function() {
            priceValue.textContent = `$${this.value}`;
        });
    }
    
    // Real-time filter updates
    const filterInputs = document.querySelectorAll('input[type="checkbox"], input[type="radio"]');
    filterInputs.forEach(input => {
        input.addEventListener('change', updateActiveFilters);
    });
    
    // Clear all filters
    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', function() {
            filterInputs.forEach(input => {
                input.checked = false;
            });
            if (priceRange) priceRange.value = 500;
            if (priceValue) priceValue.textContent = '$500';
            updateActiveFilters();
        });
    }
}

function updateActiveFilters() {
    const activeFiltersContainer = document.querySelector('#active-filters');
    if (!activeFiltersContainer) return;
    
    activeFiltersContainer.innerHTML = '';
    
    // Get selected filters
    const selectedBrands = Array.from(document.querySelectorAll('input[name="brand"]:checked'))
        .map(cb => cb.nextElementSibling.textContent);
    
    const selectedCategories = Array.from(document.querySelectorAll('input[name="category"]:checked'))
        .map(cb => cb.nextElementSibling.textContent);
    
    const selectedSizes = Array.from(document.querySelectorAll('.size-option input:checked'))
        .map(cb => cb.nextElementSibling.textContent.trim());
    
    const priceRange = document.querySelector('#price-range');
    const selectedPrice = priceRange ? `Under $${priceRange.value}` : null;
    
    // Create filter pills
    const allFilters = [...selectedBrands, ...selectedCategories, ...selectedSizes];
    if (selectedPrice) allFilters.push(selectedPrice);
    
    allFilters.forEach(filterText => {
        const pill = document.createElement('span');
        pill.className = 'filter-pill bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm flex items-center';
        pill.innerHTML = `
            ${filterText}
            <button class="ml-1 hover:text-red-500 transition-colors" onclick="removeFilter('${filterText}')">×</button>
        `;
        activeFiltersContainer.appendChild(pill);
    });
    
    // Show/hide clear all button
    const clearBtn = document.querySelector('#clear-filters');
    if (clearBtn) {
        clearBtn.style.display = allFilters.length > 0 ? 'block' : 'none';
    }
}

function removeFilter(filterText) {
    // Find and uncheck the corresponding filter
    const checkboxes = document.querySelectorAll('input[type="checkbox"], input[type="radio"]');
    checkboxes.forEach(cb => {
        if (cb.nextElementSibling && cb.nextElementSibling.textContent.includes(filterText)) {
            cb.checked = false;
        }
    });
    
    updateActiveFilters();
}

function initializeQuickView() {
    // Quick view functionality
    const quickViewButtons = document.querySelectorAll('.quick-view-btn');
    
    quickViewButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const productCard = this.closest('.product-card');
            openQuickView(productCard);
        });
    });
}

function openQuickView(productCard) {
    // In a real app, this would fetch product details via AJAX
    const productName = productCard.querySelector('h3').textContent;
    const productPrice = productCard.querySelector('.text-lg.font-bold').textContent;
    const productImage = productCard.querySelector('img').src;
    
    // Create quick view modal
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 quick-view-modal';
    modal.innerHTML = `
        <div class="bg-white rounded-lg max-w-4xl w-full mx-4 max-h-90vh overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-2xl font-bold">Quick View</h3>
                    <button class="text-gray-500 hover:text-gray-700 text-2xl" onclick="this.closest('.quick-view-modal').remove()">&times;</button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <img src="${productImage}" alt="${productName}" class="w-full h-96 object-cover rounded-lg">
                    </div>
                    <div>
                        <h4 class="text-xl font-semibold mb-2">${productName}</h4>
                        <p class="text-gray-600 mb-4">Product description would go here with full details about materials, features, and specifications.</p>
                        <div class="text-2xl font-bold mb-4">${productPrice}</div>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium mb-2">Size</label>
                                <div class="grid grid-cols-4 gap-2">
                                    ${[6,7,8,9,10,11,12,13].map(size => `
                                        <label class="size-option">
                                            <input type="radio" name="size" value="${size}" class="absolute opacity-0">
                                            <span class="block text-center border border-gray-300 rounded-lg py-2 text-sm hover:border-black cursor-pointer transition duration-150">${size}</span>
                                        </label>
                                    `).join('')}
                                </div>
                            </div>
                            <div class="flex space-x-4">
                                <button class="flex-1 bg-black text-white py-3 rounded-lg font-semibold hover:bg-gray-800 transition duration-150 add-to-cart">
                                    Add to Cart
                                </button>
                                <button class="p-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-150 wishlist-btn">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Close modal on background click
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            this.remove();
        }
    });
}

function initializeWishlist() {
    const wishlistButtons = document.querySelectorAll('.wishlist-btn');
    
    wishlistButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            this.classList.toggle('active');
            
            if (this.classList.contains('active')) {
                showNotification('Added to wishlist!', 'success');
            } else {
                showNotification('Removed from wishlist', 'info');
            }
        });
    });
}

function initializeSorting() {
    const sortSelect = document.querySelector('#sort-select');
    
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            // Show loading state
            const productsGrid = document.querySelector('.products-grid');
            productsGrid.classList.add('opacity-50');
            
            // Simulate sorting delay
            setTimeout(() => {
                productsGrid.classList.remove('opacity-50');
                showNotification(`Sorted by: ${this.options[this.selectedIndex].text}`, 'info');
            }, 800);
        });
    }
}

function initializeImageZoom() {
    const productImages = document.querySelectorAll('.product-image');
    
    productImages.forEach(img => {
        img.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.1)';
        });
        
        img.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
}

function updateCartCount(increment = 1) {
    const cartCount = document.querySelector('.cart-count');
    if (cartCount) {
        const currentCount = parseInt(cartCount.textContent) || 0;
        cartCount.textContent = currentCount + increment;
        
        // Add animation to cart count
        cartCount.classList.add('animate-ping');
        setTimeout(() => {
            cartCount.classList.remove('animate-ping');
        }, 600);
    }
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500';
    
    notification.className = `fixed top-4 right-4 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    // Remove after delay
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Infinite scroll functionality (optional)
function initializeInfiniteScroll() {
    let loading = false;
    
    window.addEventListener('scroll', () => {
        if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 1000 && !loading) {
            loading = true;
            loadMoreProducts();
        }
    });
}

function loadMoreProducts() {
    // Show loading indicator
    const loadingIndicator = document.createElement('div');
    loadingIndicator.className = 'col-span-full flex justify-center py-8';
    loadingIndicator.innerHTML = `
        <div class="loading-spinner w-8 h-8 border-4 border-gray-300 border-t-black rounded-full"></div>
    `;
    
    document.querySelector('.products-grid').appendChild(loadingIndicator);
    
    // Simulate API call
    setTimeout(() => {
        loadingIndicator.remove();
        // In real app, you would append new products here
        showNotification('More products loaded!', 'info');
        loading = false;
    }, 1500);
}