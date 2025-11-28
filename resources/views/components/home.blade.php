<header class="bg-white shadow-md border-b border-gray-200 sticky top-0 z-50">
    <nav class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-8">
        <div class="flex justify-between items-center h-16 sm:h-20 lg:h-28">
            <!-- Left Section: Logo + Navigation -->
            <div class="flex items-center space-x-4 sm:space-x-8 lg:space-x-12 -ml-4 sm:-ml-8 lg:-ml-16">
                <!-- Logo -->
                <a href="{{ url('/') }}" class="flex-shrink-0">
                    <!-- If logo image exists -->
                    <img src="{{ asset('img/logo.png') }}" alt="ShoesuS" class="h-12 sm:h-16 lg:h-24 w-auto" 
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <!-- Fallback text logo -->
                    <span class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-900 hidden">ShoesuS</span>
                </a>

                <!-- Navigation Menu -->
                <div class="hidden md:flex space-x-4 lg:space-x-8">
                    <a href="{{ url('/products') }}" class="text-black hover:text-gray-600 font-semibold text-sm lg:text-lg transition duration-150 ease-in-out">Products</a>
                    <a href="{{ url('/categories') }}" class="text-black hover:text-gray-600 font-semibold text-sm lg:text-lg transition duration-150 ease-in-out">Categories</a>
                    <a href="{{ url('/brands') }}" class="text-black hover:text-gray-600 font-semibold text-sm lg:text-lg transition duration-150 ease-in-out">Brands</a>
                    <a href="{{ url('/sale') }}" class="text-red-600 hover:text-red-700 font-semibold text-sm lg:text-lg transition duration-150 ease-in-out">Sale</a>
                </div>
            </div>

            <!-- Right Section: Search + User -->
            <div class="flex items-center space-x-3 sm:space-x-4 lg:space-x-6">
                <!-- Search Bar -->
                <div class="relative hidden md:block">
                    <input type="text" placeholder="Search..." 
                           class="w-48 lg:w-64 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-transparent transition duration-150 text-sm">
                    <div class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Search Icon for Mobile -->
                <button class="md:hidden text-black hover:text-gray-600 transition duration-150 ease-in-out">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>

                <!-- User Icon with Modal Trigger -->
                <button onclick="openAuthModal()" class="text-black hover:text-gray-600 transition duration-150 ease-in-out">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7 lg:w-8 lg:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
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

<!-- Mobile Search Modal -->
<div id="searchModal" class="fixed inset-0 bg-white z-50 hidden">
    <div class="p-4 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold">Search</h2>
            <button onclick="closeSearchModal()" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="mt-4 relative">
            <input type="text" placeholder="Search for products..." 
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-transparent text-base">
            <div class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="p-4">
        <!-- Search results would go here -->
        <p class="text-gray-500 text-center py-8">Type to search for products</p>
    </div>
</div>

<script>
// ===== MOBILE MENU =====
document.getElementById('mobileMenuButton').addEventListener('click', function() {
    const mobileMenu = document.getElementById('mobileMenu');
    mobileMenu.classList.toggle('hidden');
});

// ===== SEARCH FUNCTIONALITY =====
function openSearchModal() {
    document.getElementById('searchModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeSearchModal() {
    document.getElementById('searchModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Mobile search icon click
document.querySelectorAll('.md\\:hidden .text-black').forEach(button => {
    button.addEventListener('click', openSearchModal);
});

// ===== EVENT LISTENERS =====
document.addEventListener('DOMContentLoaded', function() {
    // Close modals when clicking outside
    document.addEventListener('click', function(event) {
        // Search modal
        const searchModal = document.getElementById('searchModal');
        if (searchModal && !searchModal.classList.contains('hidden') && event.target === searchModal) {
            closeSearchModal();
        }

        // Mobile menu
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileMenuButton = document.getElementById('mobileMenuButton');
        if (mobileMenu && mobileMenuButton && 
            !mobileMenu.contains(event.target) && 
            !mobileMenuButton.contains(event.target) &&
            !mobileMenu.classList.contains('hidden')) {
            mobileMenu.classList.add('hidden');
        }
    });

    // Close modals with Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeSearchModal();
            
            const mobileMenu = document.getElementById('mobileMenu');
            if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('hidden');
            }
        }
    });
});
</script>