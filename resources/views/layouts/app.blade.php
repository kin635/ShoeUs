<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Shoesus - Premium Shoes')</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    
    <!-- Additional Styles -->
    @yield('styles')
    
    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#fef2f2',
                            100: '#fee2e2',
                            500: '#ef4444',
                            600: '#dc2626',
                            700: '#b91c1c',
                            900: '#7f1d1d',
                        },
                        dark: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            800: '#1e293b',
                            900: '#0f172a',
                        }
                    },
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.3s ease-out',
                        'slide-down': 'slideDown 0.3s ease-out',
                        'pulse-gentle': 'pulseGentle 2s infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(10px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        slideDown: {
                            '0%': { transform: 'translateY(-10px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        pulseGentle: {
                            '0%, 100%': { opacity: '1' },
                            '50%': { opacity: '0.8' },
                        }
                    },
                    boxShadow: {
                        'nav': '0 4px 20px rgba(0, 0, 0, 0.08)',
                        'nav-hover': '0 8px 30px rgba(0, 0, 0, 0.12)',
                        'icon': '0 2px 10px rgba(0, 0, 0, 0.1)',
                    }
                }
            }
        }
    </script>
    
    <!-- Additional Head Scripts -->
    @yield('head-scripts')
    
    <style>
        .navbar-gradient {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        }
        
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background-color: #000;
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .nav-link.active::after {
            width: 100%;
        }
        
        .icon-container {
            transition: all 0.3s ease;
            border-radius: 50%;
            padding: 8px;
        }
        
        .icon-container:hover {
            background-color: rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .logo-text {
            background: linear-gradient(135deg, #000000 0%, #4b5563 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
        }
        
        .logo-text::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 2px;
            bottom: -2px;
            left: 0;
            background: linear-gradient(90deg, #000000 0%, #4b5563 100%);
            transform: scaleX(0);
            transform-origin: bottom right;
            transition: transform 0.3s ease;
        }
        
        .logo-text:hover::after {
            transform: scaleX(1);
            transform-origin: bottom left;
        }
        
        .mobile-menu-item {
            transition: all 0.2s ease;
            border-radius: 8px;
            margin: 2px 0;
        }
        
        .mobile-menu-item:hover {
            background-color: rgba(0, 0, 0, 0.03);
            transform: translateX(4px);
        }
        
        .sale-badge {
            position: relative;
            overflow: hidden;
        }
        
        .sale-badge::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(239, 68, 68, 0.1), transparent);
            transform: rotate(45deg);
            animation: shimmer 3s infinite;
        }
        
        @keyframes shimmer {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }
        
        .cart-badge {
            animation: pulseGentle 2s infinite;
        }
        
        .sticky-nav {
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        
        @media (max-width: 768px) {
            .sticky-nav {
                backdrop-filter: none;
                -webkit-backdrop-filter: none;
            }
        }
    </style>
</head>

<body class="bg-white text-gray-900 font-sans antialiased">
    <!-- Enhanced Header -->
    <header class="navbar-gradient shadow-nav border-b border-gray-100 sticky top-0 z-50 sticky-nav transition-all duration-300">
        <nav class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-8">
            <div class="flex justify-between items-center h-16 sm:h-20 lg:h-24">
                <!-- Left Section: Logo + Navigation -->
                <div class="flex items-center space-x-4 sm:space-x-8 lg:space-x-12">
               <!-- Logo - Extra Large with More Left Shift -->
                    <a href="{{ url('/') }}" class="flex-shrink-0 -ml-6 sm:-ml-8 lg:-ml-12">
                        <img 
                            src="{{ asset('img/logo.png') }}" 
                            alt="Shoesus - Premium Shoes"
                            class="h-12 sm:h-16 lg:h-20 w-auto"  
                        >
                    </a>             <!-- Navigation Menu -->
                    <div class="hidden md:flex space-x-1 lg:space-x-2">
                        <a href="{{ url('/') }}" class="nav-link px-3 py-2 text-gray-700 hover:text-black font-medium text-sm lg:text-base transition duration-150 ease-in-out {{ request()->is('/') ? 'active text-black' : '' }}">
                            Home
                        </a>
                        <a href="{{ route('products.index') }}" class="nav-link px-3 py-2 text-gray-700 hover:text-black font-medium text-sm lg:text-base transition duration-150 ease-in-out {{ request()->is('products*') ? 'active text-black' : '' }}">
                            Products
                        </a>
                        <a href="{{ route('categories.index') }}" class="nav-link px-3 py-2 text-gray-700 hover:text-black font-medium text-sm lg:text-base transition duration-150 ease-in-out {{ request()->is('categories*') ? 'active text-black' : '' }}">
                            Categories
                        </a>
                        <a href="{{ route('brands.index') }}" class="nav-link px-3 py-2 text-gray-700 hover:text-black font-medium text-sm lg:text-base transition duration-150 ease-in-out {{ request()->is('brands*') ? 'active text-black' : '' }}">
                            Brands
                        </a>
                        <a href="{{ route('sale.index') }}" class="sale-badge nav-link px-3 py-2 text-red-600 hover:text-red-700 font-semibold text-sm lg:text-base transition duration-150 ease-in-out {{ request()->is('sale*') ? 'active' : '' }} relative overflow-hidden rounded-lg">
                            Sale
                            <span class="absolute -top-1 -right-1 flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                            </span>
                        </a>
                    </div>
                </div>

                <!-- Right Section: User + Cart -->
                <div class="flex items-center space-x-1 sm:space-x-2 lg:space-x-3">
                    <!-- Search Icon -->
                    <button class="icon-container text-gray-600 hover:text-black transition duration-150 ease-in-out group relative">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <span class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity duration-150 text-xs bg-black text-white px-2 py-1 rounded whitespace-nowrap hidden sm:block">
                            Search
                        </span>
                    </button>

                    <!-- User Icon with Modal Trigger -->
                    <button onclick="openAuthModal()" class="icon-container text-gray-600 hover:text-black transition duration-150 ease-in-out group relative">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity duration-150 text-xs bg-black text-white px-2 py-1 rounded whitespace-nowrap hidden sm:block">
                            Account
                        </span>
                    </button>

                    <!-- Cart Icon - Goes to Cart Page -->
                    <a href="{{ route('cart.index') }}" class="icon-container text-gray-600 hover:text-black transition duration-150 ease-in-out relative group">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <!-- Cart Item Count Badge -->
                        <span class="cart-badge absolute -top-1 -right-1 bg-black text-white text-xs rounded-full h-4 w-4 sm:h-5 sm:w-5 flex items-center justify-center font-medium border border-white">
                            @php
                                $cartCount = 0;
                                $cart = Session::get('cart', []);
                                foreach ($cart as $item) {
                                    $cartCount += $item['quantity'];
                                }
                            @endphp
                            {{ $cartCount }}
                        </span>
                        <span class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity duration-150 text-xs bg-black text-white px-2 py-1 rounded whitespace-nowrap hidden sm:block">
                            Cart
                        </span>
                    </a>

                    <!-- Mobile Menu Button -->
                    <button id="mobileMenuButton" class="md:hidden icon-container text-gray-600 hover:text-black transition duration-150 ease-in-out ml-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="md:hidden bg-white border-t border-gray-100 py-3 absolute top-full left-0 right-0 z-50 shadow-lg hidden animate-slide-down">
                <div class="px-3 pt-2 pb-3 space-y-1">
                    <a href="{{ url('/') }}" class="mobile-menu-item block px-3 py-3 text-gray-700 font-medium text-base hover:text-black hover:bg-gray-50 rounded-lg transition duration-150 {{ request()->is('/') ? 'text-black bg-gray-50' : '' }}">
                        <i class="fas fa-home mr-3 w-5 text-center"></i> Home
                    </a>
                    <a href="{{ route('products.index') }}" class="mobile-menu-item block px-3 py-3 text-gray-700 font-medium text-base hover:text-black hover:bg-gray-50 rounded-lg transition duration-150 {{ request()->is('products*') ? 'text-black bg-gray-50' : '' }}">
                        <i class="fas fa-shoe-prints mr-3 w-5 text-center"></i> Products
                    </a>
                    <a href="{{ route('categories.index') }}" class="mobile-menu-item block px-3 py-3 text-gray-700 font-medium text-base hover:text-black hover:bg-gray-50 rounded-lg transition duration-150 {{ request()->is('categories*') ? 'text-black bg-gray-50' : '' }}">
                        <i class="fas fa-th-large mr-3 w-5 text-center"></i> Categories
                    </a>
                    <a href="{{ route('brands.index') }}" class="mobile-menu-item block px-3 py-3 text-gray-700 font-medium text-base hover:text-black hover:bg-gray-50 rounded-lg transition duration-150 {{ request()->is('brands*') ? 'text-black bg-gray-50' : '' }}">
                        <i class="fas fa-tag mr-3 w-5 text-center"></i> Brands
                    </a>
                    <a href="{{ route('sale.index') }}" class="mobile-menu-item block px-3 py-3 text-red-600 font-semibold text-base hover:text-red-700 hover:bg-red-50 rounded-lg transition duration-150 {{ request()->is('sale*') ? 'bg-red-50' : '' }}">
                        <i class="fas fa-fire mr-3 w-5 text-center"></i> Sale
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Simple Footer -->
    <footer class="bg-gray-900 text-white py-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <p class="text-gray-400">&copy; {{ date('Y') }} Shoesus. All rights reserved.</p>
                <div class="mt-4 flex justify-center space-x-6">
                    <a href="#" class="text-gray-400 hover:text-white transition duration-150">Privacy Policy</a>
                    <a href="#" class="text-gray-400 hover:text-white transition duration-150">Terms of Service</a>
                    <a href="#" class="text-gray-400 hover:text-white transition duration-150">Contact Us</a>
                </div>
            </div>
        </div>
    </footer>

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

    <!-- Flash Messages -->
    @if(session('success'))
        <div id="flash-message" class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-fade-in">
            <div class="flex items-center space-x-2">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div id="flash-error" class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-fade-in">
            <div class="flex items-center space-x-2">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Loading Spinner -->
    <div id="loading-spinner" class="fixed inset-0 bg-white bg-opacity-80 flex items-center justify-center z-50 hidden">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-black"></div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="{{ asset('js/app.js') }}"></script>
    
    <!-- Additional Scripts -->
    @yield('scripts')
    @stack('scripts')

    <!-- Combined JavaScript -->
    <script>
        // Mobile Menu Toggle
        document.getElementById('mobileMenuButton').addEventListener('click', function(e) {
            e.stopPropagation();
            const mobileMenu = document.getElementById('mobileMenu');
            mobileMenu.classList.toggle('hidden');
        });

        // Close mobile menu when clicking on links
        document.querySelectorAll('#mobileMenu a').forEach(link => {
            link.addEventListener('click', function() {
                const mobileMenu = document.getElementById('mobileMenu');
                mobileMenu.classList.add('hidden');
            });
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobileMenu');
            const mobileMenuButton = document.getElementById('mobileMenuButton');
            
            if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                if (!mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
                    mobileMenu.classList.add('hidden');
                }
            }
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

        // Close modals when clicking outside
        document.getElementById('authModal').addEventListener('click', function(e) {
            if (e.target.id === 'authModal') {
                closeAuthModal();
            }
        });

        // Global loading state
        function showLoading() {
            const spinner = document.getElementById('loading-spinner');
            if (spinner) spinner.classList.remove('hidden');
        }

        function hideLoading() {
            const spinner = document.getElementById('loading-spinner');
            if (spinner) spinner.classList.add('hidden');
        }

        // CSRF token for AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        // Global fetch with CSRF token
        async function fetchWithAuth(url, options = {}) {
            const defaultOptions = {
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            };

            const mergedOptions = {
                ...defaultOptions,
                ...options,
                headers: {
                    ...defaultOptions.headers,
                    ...options.headers
                }
            };

            showLoading();
            try {
                const response = await fetch(url, mergedOptions);
                return await response.json();
            } catch (error) {
                console.error('Fetch error:', error);
                showMessage('An error occurred. Please try again.', 'error');
                throw error;
            } finally {
                hideLoading();
            }
        }

        // Global message function
        function showMessage(message, type = 'info') {
            const types = {
                success: { bg: 'bg-green-500', icon: 'fa-check-circle' },
                error: { bg: 'bg-red-500', icon: 'fa-exclamation-circle' },
                warning: { bg: 'bg-yellow-500', icon: 'fa-exclamation-triangle' },
                info: { bg: 'bg-blue-500', icon: 'fa-info-circle' }
            };

            const { bg, icon } = types[type] || types.info;

            const toast = document.createElement('div');
            toast.className = `fixed top-4 right-4 ${bg} text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-fade-in flex items-center space-x-2`;
            toast.innerHTML = `
                <i class="fas ${icon}"></i>
                <span>${message}</span>
            `;

            document.body.appendChild(toast);

            setTimeout(() => {
                if (toast.parentNode) {
                    toast.remove();
                }
            }, 4000);
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Update cart count on page load
            updateCartCount();
            
            // Close flash messages after 3 seconds
            const flashMessages = document.querySelectorAll('[id^="flash-"]');
            flashMessages.forEach(message => {
                setTimeout(() => {
                    if (message && message.parentNode) {
                        message.remove();
                    }
                }, 3000);
            });
        });

        // Cart count function
        async function updateCartCount() {
            try {
                const response = await fetch('{{ route("cart.count") }}', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    const cartCountElements = document.querySelectorAll('.cart-count');
                    cartCountElements.forEach(element => {
                        element.textContent = data.cart_count;
                        if (data.cart_count === 0) {
                            element.classList.add('hidden');
                        } else {
                            element.classList.remove('hidden');
                        }
                    });
                }
            } catch (error) {
                console.log('Cart count not available yet');
            }
        }

        // Global function to update cart count (called from product pages)
        function updateCartHeader(cartCount) {
            const cartCountElements = document.querySelectorAll('.cart-count');
            cartCountElements.forEach(element => {
                element.textContent = cartCount;
                if (cartCount === 0) {
                    element.classList.add('hidden');
                } else {
                    element.classList.remove('hidden');
                }
            });
        }

        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeAuthModal();
            }
        });

        // Update login form handler
document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const email = document.getElementById('loginEmail').value;
    const password = document.getElementById('loginPassword').value;
    
    await handleLogin({ email, password });
});

// Update register form handler  
document.getElementById('signupForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const nickname = document.getElementById('signupName').value;
    const email = document.getElementById('signupEmail').value;
    const password = document.getElementById('signupPassword').value;
    const confirmPassword = document.getElementById('signupConfirmPassword').value;
    
    await handleRegister({ 
        nickname, 
        email, 
        password, 
        confirm_password: confirmPassword 
    });
});

// Auth functions
async function handleLogin(credentials) {
    showLoading();
    try {
        const response = await fetchWithAuth('{{ route("login.submit") }}', {
            method: 'POST',
            body: JSON.stringify(credentials)
        });

        if (response.success) {
            showMessage(response.message, 'success');
            closeAuthModal();
            updateUserInterface(response.user);
        } else {
            showMessage(response.message, 'error');
        }
    } catch (error) {
        showMessage('Login failed. Please try again.', 'error');
    } finally {
        hideLoading();
    }
}

async function handleRegister(userData) {
    showLoading();
    try {
        const response = await fetchWithAuth('{{ route("register.submit") }}', {
            method: 'POST',
            body: JSON.stringify(userData)
        });

        if (response.success) {
            showMessage(response.message, 'success');
            closeAuthModal();
            updateUserInterface(response.user);
        } else {
            showMessage(response.message, 'error');
        }
    } catch (error) {
        showMessage('Registration failed. Please try again.', 'error');
    } finally {
        hideLoading();
    }
}

async function handleLogout() {
    showLoading();
    try {
        const response = await fetchWithAuth('{{ route("logout") }}', {
            method: 'POST'
        });

        if (response.success) {
            showMessage(response.message, 'success');
            updateUserInterface(null);
            // Close the dropdown menu
            const menu = document.querySelector('.user-dropdown-menu');
            if (menu) menu.remove();
        }
    } catch (error) {
        showMessage('Logout failed. Please try again.', 'error');
    } finally {
        hideLoading();
    }
}

function updateUserInterface(user) {
    const userButton = document.querySelector('button[onclick="openAuthModal()"]');
    
    if (user) {
        // User is logged in - update UI
        userButton.innerHTML = `
            <div class="flex items-center space-x-2">
                <span class="text-sm font-medium">${user.nickname}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
        `;
        userButton.onclick = function() {
            // Show user menu instead of auth modal
            showUserMenu(user);
        };
    } else {
        // User is logged out - reset to default
        userButton.innerHTML = `
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
        `;
        userButton.onclick = openAuthModal;
    }
}

function showUserMenu(user) {
    // Create a simple dropdown menu
    const menuHtml = `
        <div class="absolute top-full right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50">
            <div class="px-4 py-2 border-b border-gray-100">
                <p class="text-sm font-medium text-gray-900">${user.nickname}</p>
                <p class="text-xs text-gray-500">${user.email}</p>
            </div>
            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Profile</a>
            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Orders</a>
            <button type="button" onclick="handleLogout()" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-50 border-t border-gray-100">
    Logout
</button>
        </div>
    `;
    
    // Simple implementation - you might want to use a more robust dropdown solution
    const existingMenu = document.querySelector('.user-dropdown-menu');
    if (existingMenu) {
        existingMenu.remove();
    }
    
    const menu = document.createElement('div');
    menu.className = 'user-dropdown-menu';
    menu.innerHTML = menuHtml;
    
    const userButton = document.querySelector('button[onclick]');
    userButton.parentNode.appendChild(menu);
    
    // Close menu when clicking outside
    setTimeout(() => {
        document.addEventListener('click', function closeMenu(e) {
            if (!menu.contains(e.target) && !userButton.contains(e.target)) {
                menu.remove();
                document.removeEventListener('click', closeMenu);
            }
        });
    }, 100);
}

// Check auth status on page load
document.addEventListener('DOMContentLoaded', async function() {
    try {
        const response = await fetchWithAuth('{{ route("auth.check") }}');
        if (response.authenticated && response.user) {
            updateUserInterface(response.user);
        }
    } catch (error) {
        console.log('Auth check failed');
    }
});
    </script>
</body>
</html>