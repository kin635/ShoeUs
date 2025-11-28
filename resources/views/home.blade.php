@extends('layouts.app')

@section('title', 'Shoesus - Premium Shoes & Sneakers')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700;800&display=swap" rel="stylesheet">

<style>
    /* Base animations */
    .parallax-section {
        transition: transform 0.5s ease-out;
    }
    
    .fade-in-up {
        opacity: 0;
        transform: translateY(50px);
        transition: all 0.8s ease-out;
    }
    
    .fade-in-up.active {
        opacity: 1;
        transform: translateY(0);
    }
    
    .scale-in {
        opacity: 0;
        transform: scale(0.9);
        transition: all 0.6s ease-out;
    }
    
    .scale-in.active {
        opacity: 1;
        transform: scale(1);
    }
    
    .slide-in-left {
        opacity: 0;
        transform: translateX(-100px);
        transition: all 0.8s ease-out;
    }
    
    .slide-in-left.active {
        opacity: 1;
        transform: translateX(0);
    }
    
    .slide-in-right {
        opacity: 0;
        transform: translateX(100px);
        transition: all 0.8s ease-out;
    }
    
    .slide-in-right.active {
        opacity: 1;
        transform: translateX(0);
    }
    
    .stagger-animation > * {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease-out;
    }
    
    .stagger-animation.active > *:nth-child(1) { transition-delay: 0.1s; opacity: 1; transform: translateY(0); }
    .stagger-animation.active > *:nth-child(2) { transition-delay: 0.2s; opacity: 1; transform: translateY(0); }
    .stagger-animation.active > *:nth-child(3) { transition-delay: 0.3s; opacity: 1; transform: translateY(0); }
    .stagger-animation.active > *:nth-child(4) { transition-delay: 0.4s; opacity: 1; transform: translateY(0); }
    
    .hero-content {
        opacity: 0;
        animation: heroFadeIn 1.2s ease-out forwards;
    }
    
    @keyframes heroFadeIn {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* New styles based on the provided image */
    .category-card-new {
        position: relative;
        overflow: hidden;
        border-radius: 12px;
        background: white;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
        cursor: pointer;
        height: 100%;
        display: flex;
        flex-direction: column;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .category-card-new:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }
    
    .category-image-container {
        position: relative;
        overflow: hidden;
        height: 240px;
    }
    
    .category-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.7s ease;
    }
    
    .category-card-new:hover .category-image {
        transform: scale(1.08);
    }
    
    .category-content {
        padding: 24px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    
    .category-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 8px;
        color: #333;
    }
    
    .category-count {
        font-size: 1rem;
        color: #666;
        margin-bottom: 16px;
    }
    
    .shop-now-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #000;
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.3s ease;
        text-decoration: none;
        border: none;
        width: 100%;
    }
    
    .shop-now-btn:hover {
        background: #333;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .shop-now-btn i {
        margin-left: 8px;
        transition: transform 0.3s ease;
    }
    
    .shop-now-btn:hover i {
        transform: translateX(4px);
    }
    
    /* New summer collection section */
    .new-collection-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 80px 0;
        position: relative;
        overflow: hidden;
    }
    
    .new-collection-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4, #feca57);
        background-size: 500% 500%;
        animation: gradientShift 8s ease infinite;
    }
    
    @keyframes gradientShift {
        0% { background-position: 0% 50% }
        50% { background-position: 100% 50% }
        100% { background-position: 0% 50% }
    }
    
    .collection-title {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 16px;
        background: linear-gradient(135deg, #333, #666);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    .collection-subtitle {
        font-size: 1.25rem;
        color: #666;
        margin-bottom: 40px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .explore-btn {
        display: inline-flex;
        align-items: center;
        background: #000;
        color: white;
        padding: 12px 32px;
        border-radius: 30px;
        font-weight: 500;
        transition: all 0.3s ease;
        text-decoration: none;
        border: 2px solid #000;
    }
    
    .explore-btn:hover {
        background: transparent;
        color: #000;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    
    .explore-btn i {
        margin-left: 8px;
        transition: transform 0.3s ease;
    }
    
    .explore-btn:hover i {
        transform: translateX(5px);
    }
    
    /* Divider style */
    .divider {
        height: 1px;
        background: rgba(0, 0, 0, 0.1);
        margin: 40px 0;
        width: 100%;
    }
    
    /* Enhanced product card animations */
    .product-card {
        transition: all 0.4s ease;
        overflow: hidden;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }
    
    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }
    
    .product-image-container {
        position: relative;
        overflow: hidden;
    }
    
    .product-image {
        transition: transform 0.7s ease;
    }
    
    .product-card:hover .product-image {
        transform: scale(1.1);
    }
    
    .product-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .product-card:hover .product-overlay {
        opacity: 1;
    }
    
    .quick-view-btn {
        background: white;
        color: #333;
        border: none;
        padding: 10px 20px;
        border-radius: 30px;
        font-weight: 500;
        transform: translateY(20px);
        transition: all 0.3s ease;
    }
    
    .product-card:hover .quick-view-btn {
        transform: translateY(0);
    }
    
    /* Floating animation for special elements */
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }
    
    .floating {
        animation: float 5s ease-in-out infinite;
    }
    
    /* Glow effect for special offers */
    .glow {
        box-shadow: 0 0 20px rgba(255, 107, 107, 0.5);
        animation: glowPulse 2s ease-in-out infinite alternate;
    }
    
    @keyframes glowPulse {
        from { box-shadow: 0 0 20px rgba(255, 107, 107, 0.5); }
        to { box-shadow: 0 0 30px rgba(255, 107, 107, 0.8); }
    }
    
    /* Text highlight effect */
    .highlight-text {
        position: relative;
        display: inline-block;
    }
    
    .highlight-text::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 30%;
        background: rgba(255, 215, 0, 0.3);
        z-index: -1;
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.3s ease;
    }
    
    .highlight-text:hover::after {
        transform: scaleX(1);
    }

    .highlight-text {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        color: #1E3A8A; /* deep premium blue */
        letter-spacing: -1px;
    }

</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize AOS
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100,
        easing: 'ease-out-cubic'
    });
    
    // Custom scroll animations
    const observerOptions = {
        threshold: 0.15,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    }, observerOptions);
    
    // Observe all animation elements
    document.querySelectorAll('.fade-in-up, .scale-in, .slide-in-left, .slide-in-right, .stagger-animation').forEach(el => {
        observer.observe(el);
    });
    
    // Parallax effect on scroll
    let ticking = false;
    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                const scrolled = window.pageYOffset;
                const parallaxElements = document.querySelectorAll('.parallax-section');
                
                parallaxElements.forEach(el => {
                    const speed = el.dataset.speed || 0.5;
                    el.style.transform = `translateY(${scrolled * speed}px)`;
                });
                
                ticking = false;
            });
            ticking = true;
        }
    });
    
    // Interactive category cards
    const categoryCards = document.querySelectorAll('.category-card-new');
    categoryCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
        
        // Add click effect
        card.addEventListener('mousedown', function() {
            this.style.transform = 'translateY(-5px) scale(0.98)';
        });
        
        card.addEventListener('mouseup', function() {
            this.style.transform = 'translateY(-10px) scale(1)';
        });
    });
    
    // Add ripple effect to buttons
    const buttons = document.querySelectorAll('.shop-now-btn, .explore-btn');
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple');
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
    
    // Add CSS for ripple effect
    const style = document.createElement('style');
    style.textContent = `
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            transform: scale(0);
            animation: ripple-animation 0.6s linear;
        }
        
        @keyframes ripple-animation {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
        
        .shop-now-btn, .explore-btn {
            position: relative;
            overflow: hidden;
        }
    `;
    document.head.appendChild(style);
});
</script>
@endsection

@section('content')
    <!-- Hero Section -->
    <section class="hero-section relative text-white overflow-hidden min-h-screen flex items-center">
        <div class="absolute inset-0 z-0">
            <video src="{{ asset('7337630-uhd_4096_2160_25fps.mp4') }}" 
                class="w-full h-full object-cover"
                autoplay muted loop playsinline>
                Your browser does not support the video tag.
            </video>
            <div class="absolute inset-0 bg-black bg-opacity-50"></div>
        </div>
        
        <div class="container relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="text-center lg:text-left hero-content">
                    <h1 class="text-5xl lg:text-6xl font-bold mb-6" data-aos="fade-right" data-aos-delay="100">
                        <span class="highlight-text">ShoesUS</span> - Authentic Brands, Unbeatable Prices
                    </h1>
                    
                    <!-- New Tagline Section -->
                    <div class="mb-6" data-aos="fade-right" data-aos-delay="200">
                        <p class="text-2xl lg:text-3xl font-light text-white mb-2">
                            100% Original Nike, Adidas & More
                        </p>
                        <p class="text-lg text-gray-300 italic">
                            Your trusted source for genuine footwear at great prices
                        </p>
                    </div>
                    
                    <p class="text-xl mb-8 text-gray-200" data-aos="fade-right" data-aos-delay="300">
                        At ShoesUS, we bring you authentic footwear from the world's top brands. No fakes, no replicas - only original products for kids, men & women with the best deals guaranteed.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start" data-aos="fade-up" data-aos-delay="400">
                        <a href="{{ url('/products') }}" class="bg-white text-black px-8 py-4 rounded-lg font-semibold text-lg hover:bg-gray-100 transition duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                            Shop Collection
                        </a>
                        <a href="{{ url('/sale') }}" class="border-2 border-white text-white px-8 py-4 rounded-lg font-semibold text-lg hover:bg-white hover:text-black transition duration-300 transform hover:scale-105">
                            Limited Offers
                        </a>
                    </div>
                </div>
                
                <div class="relative" data-aos="fade-left" data-aos-delay="200">
                    <div class="bg-white bg-opacity-10 rounded-2xl p-8 backdrop-blur-sm border border-white border-opacity-20 shadow-2xl">
                        <!-- Main Icon & Title -->
                        <div class="text-center mb-6">
                            <i class="fas fa-shield-check text-yellow-400 text-5xl mb-4 floating"></i>
                            <h3 class="text-white text-2xl font-bold mb-3">Why Choose ShoesUS?</h3>
                            <p class="text-gray-200 text-lg">Official Nike, Adidas & Top Brand Retailer</p>
                        </div>

                        <!-- Feature Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Authentic Products -->
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 w-10 h-10 bg-yellow-400 bg-opacity-20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-certificate text-yellow-400 text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="text-white font-semibold mb-1">Genuine Products</h4>
                                    <p class="text-gray-300 text-sm">100% authentic - No fakes, no replicas, only original brands</p>
                                </div>
                            </div>

                            <!-- Top Brands -->
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 w-10 h-10 bg-yellow-400 bg-opacity-20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-star text-yellow-400 text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="text-white font-semibold mb-1">Popular Brands</h4>
                                    <p class="text-gray-300 text-sm">Nike, Adidas, Puma, New Balance & more trusted brands</p>
                                </div>
                            </div>

                            <!-- Affordable Prices -->
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 w-10 h-10 bg-yellow-400 bg-opacity-20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-tag text-yellow-400 text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="text-white font-semibold mb-1">Best Prices</h4>
                                    <p class="text-gray-300 text-sm">Competitive pricing on authentic shoes - great deals guaranteed</p>
                                </div>
                            </div>

                            <!-- For Everyone -->
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 w-10 h-10 bg-yellow-400 bg-opacity-20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-users text-yellow-400 text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="text-white font-semibold mb-1">For Everyone</h4>
                                    <p class="text-gray-300 text-sm">Kids, men, women - we have the perfect fit for all ages</p>
                                </div>
                            </div>
                        </div>

                        <!-- Trusted Badge -->
                        <div class="bg-yellow-400 bg-opacity-20 border border-yellow-400 border-opacity-30 rounded-lg p-4 text-center">
                            <div class="flex items-center justify-center space-x-2 text-yellow-300 mb-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="text-white text-sm font-semibold">Trusted by 10,000+ Happy Customers</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

   <!-- Featured Products Section -->
<section class="featured-products py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">ShoesUS Featured Collection</h2>
            <p class="text-gray-600 text-lg">Discover our most popular authentic brands</p>
        </div>
        
        @php
            $products = [
                [
                    'name' => 'Nike Air Max 270',
                    'price' => '$149.99',
                    'image' => 'https://static.nike.com/a/images/t_PDP_1728_v1/f_auto,q_auto:eco/3adf34c4-b525-4b12-9d76-140548f8cbcf/air-max-270-shoes-KkLcGR.png',
                    'badge' => 'Bestseller',
                    'description' => 'Experience ultimate comfort with revolutionary Air technology.'
                ],
                [
                    'name' => 'Adidas Ultraboost 22',
                    'price' => '$179.99',
                    'image' => 'https://static.runnea.com/images/202210/adidas-ultraboost-22-interior-800x800x80.png?1',
                    'badge' => 'Top Rated',
                    'description' => 'Boost your run with energy-returning cushioning.'
                ],
                [
                    'name' => 'Puma Suede Classic',
                    'price' => '$129.99',
                    'image' => 'https://images.puma.com/image/upload/f_auto,q_auto,b_rgb:fafafa,w_2000,h_2000/global/398310/01/sv01/fnd/PNA/fmt/png/Suede-Classic-Sneakers',
                    'badge' => 'Trending',
                    'description' => 'Timeless style meets modern comfort in this iconic sneaker.'
                ],
                [
                    'name' => 'New Balance 550 White Green',
                    'price' => '$139.99',
                    'image' => 'https://www.stuartslondon.com/images/new-balance-550-white-green-p57423-831787_image.jpg',
                    'badge' => 'Limited',
                    'description' => 'Retro vibes with premium materials for everyday wear.'
                ]
            ];
        @endphp

        <!-- Bootstrap Carousel for Enhanced Interactivity -->
        <div id="featuredCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                @foreach($products as $index => $product)
                    <button type="button" data-bs-target="#featuredCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}" aria-label="Slide {{ $index + 1 }}"></button>
                @endforeach
            </div>
            <div class="carousel-inner">
                @foreach($products as $index => $product)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <div class="row justify-content-center">
                            <div class="col-lg-8 col-md-10">
                                <div class="card shadow-lg border-0 rounded-3 overflow-hidden">
                                    <div class="row g-0">
                                        <div class="col-md-6">
                                            <img src="{{ $product['image'] }}" class="img-fluid rounded-start h-100 object-fit-cover" alt="{{ $product['name'] }}" style="min-height: 300px;">
                                        </div>
                                        <div class="col-md-6 d-flex flex-column justify-content-center p-4">
                                            <div class="mb-3">
                                                <span class="badge bg-primary fs-6 mb-2">{{ $product['badge'] }}</span>
                                                <h5 class="card-title fw-bold text-dark">{{ $product['name'] }}</h5>
                                                <p class="card-text text-muted">{{ $product['description'] }}</p>
                                                <h6 class="text-success fw-bold">{{ $product['price'] }}</h6>
                                            </div>
                                            <div class="d-flex gap-2">
                                                <button class="btn btn-primary btn-lg" data-bs-toggle="tooltip" data-bs-placement="top" title="Add to Cart">
                                                    <i class="bi bi-cart-plus"></i> Add to Cart
                                                </button>
                                                <button class="btn btn-outline-secondary btn-lg" data-bs-toggle="modal" data-bs-target="#productModal{{ $index }}">
                                                    <i class="bi bi-eye"></i> Quick View
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#featuredCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#featuredCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

        <!-- Modals for Quick View (One for each product) -->
        @foreach($products as $index => $product)
            <div class="modal fade" id="productModal{{ $index }}" tabindex="-1" aria-labelledby="productModalLabel{{ $index }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="productModalLabel{{ $index }}">{{ $product['name'] }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <img src="{{ $product['image'] }}" class="img-fluid rounded" alt="{{ $product['name'] }}">
                                </div>
                                <div class="col-md-6">
                                    <span class="badge bg-primary mb-2">{{ $product['badge'] }}</span>
                                    <p>{{ $product['description'] }}</p>
                                    <h6 class="text-success">{{ $product['price'] }}</h6>
                                    <div class="mt-3">
                                        <button class="btn btn-primary me-2">Add to Cart</button>
                                        <button class="btn btn-outline-secondary">Buy Now</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- Bootstrap JS and Popper.js (Ensure these are included in your layout) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
</script>

        <!-- Fixed Grid Layout -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            @foreach($products as $index => $product)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-2" 
                 data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <!-- Product Image -->
                <div class="relative overflow-hidden">
                    <img src="{{ $product['image'] }}" 
                         alt="{{ $product['name'] }}" 
                         class="w-full h-64 object-cover transition-transform duration-500 hover:scale-105">
                    <span class="absolute top-3 right-3 bg-yellow-400 text-black px-3 py-1 rounded-full text-sm font-bold shadow-md">
                        {{ $product['badge'] }}
                    </span>
                    <!-- Quick View Overlay -->
                    <div class="absolute inset-0 bg-black bg-opacity-0 hover:bg-opacity-70 transition-all duration-300 flex items-center justify-center opacity-0 hover:opacity-100">
                        <button class="bg-white text-gray-900 px-4 py-2 rounded-full font-semibold transform translate-y-4 hover:translate-y-0 transition-transform duration-300">
                            Quick View <i class="fas fa-eye ml-2"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Product Info -->
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $product['name'] }}</h3>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-2xl font-bold text-gray-900">{{ $product['price'] }}</span>
                        <div class="text-yellow-400 flex space-x-1">
                            <i class="fas fa-star text-sm"></i>
                            <i class="fas fa-star text-sm"></i>
                            <i class="fas fa-star text-sm"></i>
                            <i class="fas fa-star text-sm"></i>
                            <i class="fas fa-star text-sm"></i>
                        </div>
                    </div>
                    <a href="{{ url('/products') }}" 
                       class="block w-full bg-black text-white text-center py-3 rounded-lg font-semibold hover:bg-gray-800 transition duration-300">
                        View Details
                    </a>
                </div>
                        </div>
                                @endforeach
                            </div>
                            
                            <div class="text-center mt-8" data-aos="fade-up">
                                <a href="{{ url('/products') }}" 
                                class="inline-block bg-black text-white px-12 py-4 rounded-lg font-semibold text-lg hover:bg-gray-800 transition duration-300 transform hover:scale-105 shadow-lg">
                                    View All Products
                                </a>
                            </div>
                        </div>
                    </section>
    <!-- Customer Reviews -->
<section class="reviews-section py-16 bg-white">
    <div class="container max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4" data-aos="fade-up">What Our Customers Say</h2>
            <p class="text-gray-600 text-lg" data-aos="fade-up" data-aos-delay="100">Real reviews from satisfied shoppers</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['Kent Balalio', '⭐⭐⭐⭐⭐', 'The comfort and quality of these shoes exceeded my expectations! Perfect for all-day wear.', 'https://scontent.fceb6-1.fna.fbcdn.net/v/t1.6435-9/120281512_105351847998950_1944340777309058892_n.jpg?_nc_cat=105&ccb=1-7&_nc_sid=6ee11a&_nc_eui2=AeFo0O7gjCzW9FLSRfc5l_rar7ozP7OY3p2vujM_s5jenffKseGtmA6EqaApbdPszjzHgUhFEhivZMBi1AVljHhy&_nc_ohc=ohLszX3M_ZoQ7kNvwH2iEPs&_nc_oc=AdnLBv5ZnBYyTuUwuerLb8Q5uyXbPBCvS1f7k27dKf25OhG0pyPkQcrRorXaXaCuaiY&_nc_zt=23&_nc_ht=scontent.fceb6-1.fna&_nc_gid=eh49lUScPGXWjfsxRE3Ggw&oh=00_AfjcgBDMABrI05BEgjoYC_oYjDAyI5mS_EKNPDZAtcMCaw&oe=694B8EEB'],
                ['Yin user', '⭐⭐⭐⭐⭐', 'Fast shipping and amazing customer service. The shoes fit perfectly and look even better in person!', 'https://scontent.fceb2-2.fna.fbcdn.net/v/t39.30808-6/320363265_832902671273496_6737317016290135330_n.jpg?_nc_cat=110&ccb=1-7&_nc_sid=6ee11a&_nc_eui2=AeHaM-bhvZI2G3zNAvbt6x_ac9j-hFwcBnlz2P6EXBwGeXPpoGJ-jak172n_622JbYQxb2rPXtpwIgbLeyV1hs89&_nc_ohc=58UBS0UqxTYQ7kNvwGT8sf0&_nc_oc=AdnuHXRMhE_KAevMyQEGSxFAZTSaYrdhEPC5b7csohSAse6Xx_tetDRASNWzVVdSgsE&_nc_zt=23&_nc_ht=scontent.fceb2-2.fna&_nc_gid=YyO4zsNnr_jaHJa5PvfkDw&oh=00_AfifjScD2hHIAuI0u9YNgeNf_cYDRLXoe4J5So9SVy5WIA&oe=692A0AF9'],
                ['James Reid', '⭐⭐⭐⭐⭐', 'I\'ve bought multiple pairs from Shoesus and they never disappoint. Great quality and style!', 'https://assets.myx.global/wp-content/uploads/2022/02/JAMES-1-1024x993.jpg'],
                ['Josh Michael Rey Galeos', '⭐⭐⭐⭐⭐', 'The attention to detail is incredible. You can really feel the premium quality in every stitch.', 'http://contents.pep.ph/images2/images2/2024/05/27/joshua-garcia-pep-best-bets-main-1716817689.jpeg']
            ] as $index => $review)
            <div class="bg-gray-50 rounded-2xl p-6 border-2 border-transparent hover:border-yellow-400 transition-all duration-300 hover:shadow-lg" 
                 data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <div class="flex items-center mb-4">
                    <img src="{{ $review[3] }}" 
                         alt="{{ $review[0] }}" 
                         class="rounded-full w-12 h-12 object-cover mr-3">
                    <div>
                        <h4 class="font-bold text-gray-900 text-sm mb-1">{{ $review[0] }}</h4>
                        <div class="text-yellow-400 text-sm">{{ $review[1] }}</div>
                    </div>
                </div>
                <p class="text-gray-600 text-sm mb-4 flex-grow">{{ $review[2] }}</p>
                <div class="text-right">
                    <span class="inline-block bg-green-500 text-white px-2 py-1 rounded text-xs font-medium">✓ Verified Purchase</span>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-12" data-aos="fade-up">
            <div class="bg-gray-100 rounded-2xl p-6 inline-block shadow-lg border-2 border-yellow-400">
                <div class="flex items-center justify-center mb-3">
                    <div class="text-yellow-400 mr-2">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <span class="font-bold text-gray-900 text-2xl">4.9/5</span>
                </div>
                <p class="text-gray-600 mb-2 font-bold">Over 10,000+ Happy Customers</p>
                <p class="text-gray-500 text-sm">✓ 100% Authentic Products Guaranteed</p>
            </div>
        </div>
    </div>
</section>

   <!-- Features Section -->
<section class="features-section py-20 bg-gradient-to-br from-gray-50 to-white">
    <div class="container max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Why Shop With ShoesUS?</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">We're committed to providing the best shopping experience with premium service and guaranteed satisfaction</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
            <!-- Free Shipping -->
            <div class="text-center group" data-aos="fade-up" data-aos-delay="0">
                <div class="relative mb-6">
                    <div class="bg-black text-white rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4 transform group-hover:scale-110 group-hover:rotate-3 transition-all duration-300 shadow-lg">
                        <i class="fas fa-shipping-fast text-2xl"></i>
                    </div>
                    <div class="absolute -inset-4 bg-blue-100 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 -z-10"></div>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-blue-600 transition-colors duration-300">Free Shipping</h3>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Enjoy free delivery on all orders over $50. We offer fast and reliable shipping worldwide with real-time tracking.
                </p>
                <div class="text-sm text-gray-500 font-medium">
                    🚚 2-5 Business Days Delivery
                </div>
            </div>
            
            <!-- Easy Returns -->
            <div class="text-center group" data-aos="fade-up" data-aos-delay="100">
                <div class="relative mb-6">
                    <div class="bg-black text-white rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4 transform group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300 shadow-lg">
                        <i class="fas fa-exchange-alt text-2xl"></i>
                    </div>
                    <div class="absolute -inset-4 bg-green-100 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 -z-10"></div>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-green-600 transition-colors duration-300">Easy Returns</h3>
                <p class="text-gray-600 leading-relaxed mb-4">
                    30-day hassle-free returns with free return shipping. Your satisfaction is 100% guaranteed - no questions asked.
                </p>
                <div class="text-sm text-gray-500 font-medium">
                    🔄 30-Day Return Policy
                </div>
            </div>
            
            <!-- Secure Payment -->
            <div class="text-center group" data-aos="fade-up" data-aos-delay="200">
                <div class="relative mb-6">
                    <div class="bg-black text-white rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4 transform group-hover:scale-110 group-hover:rotate-3 transition-all duration-300 shadow-lg">
                        <i class="fas fa-shield-alt text-2xl"></i>
                    </div>
                    <div class="absolute -inset-4 bg-purple-100 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 -z-10"></div>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-purple-600 transition-colors duration-300">Secure Payment</h3>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Your security is our priority. We use bank-level encryption and support multiple payment methods including credit cards and PayPal.
                </p>
                <div class="text-sm text-gray-500 font-medium">
                    🔒 256-bit SSL Encryption
                </div>
            </div>
        </div>

        <!-- Additional Features Row -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-16 pt-12 border-t border-gray-200">
            <!-- Authenticity Guarantee -->
            <div class="text-center group" data-aos="fade-up" data-aos-delay="300">
                <div class="bg-yellow-100 text-yellow-600 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 transform group-hover:scale-110 transition-all duration-300">
                    <i class="fas fa-certificate text-xl"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-900 mb-3">100% Authentic</h4>
                <p class="text-gray-600 text-sm">
                    All products are verified authentic with manufacturer warranty
                </p>
            </div>
            
            <!-- Customer Support -->
            <div class="text-center group" data-aos="fade-up" data-aos-delay="400">
                <div class="bg-blue-100 text-blue-600 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 transform group-hover:scale-110 transition-all duration-300">
                    <i class="fas fa-headset text-xl"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-900 mb-3">24/7 Support</h4>
                <p class="text-gray-600 text-sm">
                    Round-the-clock customer service ready to help you
                </p>
            </div>
            
            <!-- Price Match -->
            <div class="text-center group" data-aos="fade-up" data-aos-delay="500">
                <div class="bg-green-100 text-green-600 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4 transform group-hover:scale-110 transition-all duration-300">
                    <i class="fas fa-tag text-xl"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-900 mb-3">Best Price Guarantee</h4>
                <p class="text-gray-600 text-sm">
                    Found a lower price? We'll match it with our price guarantee
                </p>
            </div>
        </div>

        
                </p>
            </div>
        </div>
    </div>
</section>
@endsection 