<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TemporarySneaksService;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $sneaksService = new TemporarySneaksService();
        $search = $request->get('search');
        
        // Get all products first
        $allProducts = $sneaksService->getProducts($search);
        
        // Apply all filters (price, brands, colorways, status, brand/category from URL)
        $filteredProducts = $this->applyAllFilters($allProducts, $request);
        
        // Apply sorting
        $sortedProducts = $this->applySorting($filteredProducts, $request->get('sort', 'featured'));
        
        // Calculate discounts and format data for each product
        $processedProducts = array_map(function($product) {
            // Calculate discount percentage
            if (isset($product['sale_price']) && $product['sale_price'] && $product['sale_price'] != $product['price']) {
                $originalPrice = $this->extractPrice($product['price']);
                $salePrice = $this->extractPrice($product['sale_price']);
                $product['discount_percentage'] = $this->calculateDiscount($originalPrice, $salePrice);
            } else {
                $product['discount_percentage'] = 0;
            }
            
            // Format release date
            if (isset($product['release_date'])) {
                $product['formatted_release_date'] = $this->formatReleaseDate($product['release_date']);
            }
            
            return $product;
        }, $sortedProducts);
        
        // Paginate manually
        $perPage = 12;
        $currentPage = $request->get('page', 1);
        $offset = ($currentPage - 1) * $perPage;
        $paginatedProducts = array_slice($processedProducts, $offset, $perPage);
        
        // Get current filters for display
        $currentBrand = $request->get('brand');
        $currentCategory = $request->get('category');
        
        // Convert to collection for easier handling in blade
        $productsCollection = collect($paginatedProducts);
        
        if ($request->get('ajax')) {
            return view('products.partials.products-grid', ['products' => $productsCollection]);
        }
        
        return view('products.index', [
            'products' => $productsCollection,
            'search' => $search,
            'currentBrand' => $currentBrand,
            'currentCategory' => $currentCategory,
            'totalProducts' => count($filteredProducts)
        ]);
    }

    public function getFeatured(Request $request)
    {
        $sneaksService = new TemporarySneaksService();
        $limit = $request->query('limit', 4);
        $random = $request->query('random', false);
        
        // Get all products from your service
        $allProducts = $sneaksService->getProducts();
        
        // Filter featured products
        $featuredProducts = collect($allProducts)->filter(function ($product) {
            return isset($product['featured']) && $product['featured'] === true ||
                   isset($product['tag']) && in_array($product['tag'], ['featured', 'popular', 'new']);
        });
        
        // Apply randomization if requested
        if ($random) {
            $featuredProducts = $featuredProducts->shuffle();
        }
        
        // Take the limited number
        $products = $featuredProducts->take($limit)->values();
        
        return response()->json([
            'products' => $products,
            'message' => 'Featured products retrieved successfully'
        ]);
    }

    public function show($id)
    {
        $sneaksService = new TemporarySneaksService();
        $product = $sneaksService->getProduct($id);
        
        if (!$product) {
            abort(404);
        }

        return view('products.show', compact('product'));
    }

    /**
     * Apply all filters from request
     */
    private function applyAllFilters($products, $request)
    {
        return collect($products)->filter(function ($product) use ($request) {
            // Brand filter from URL (e.g., ?brand=reebok)
            if ($request->has('brand') && $request->brand) {
                $filterBrand = strtolower(trim($request->brand));
                $productBrand = strtolower(trim($product['brand'] ?? ''));
                if ($productBrand !== $filterBrand) {
                    return false;
                }
            }
            
            // Category filter from URL (e.g., ?category=training)
            if ($request->has('category') && $request->category) {
                $categoryKeywords = $this->getCategoryKeywords($request->category);
                $productName = strtolower(trim($product['name'] ?? ''));
                $productDesc = strtolower(trim($product['description'] ?? ''));
                
                $matchesCategory = false;
                foreach ($categoryKeywords as $keyword) {
                    if (str_contains($productName, $keyword) || str_contains($productDesc, $keyword)) {
                        $matchesCategory = true;
                        break;
                    }
                }
                
                if (!$matchesCategory) {
                    return false;
                }
            }
            
            // Price filter from filter form
            if ($request->has('price') && $request->price !== 'all') {
                $price = $this->extractPrice($product['price'] ?? '0');
                if (!$this->priceInRange($price, $request->price)) {
                    return false;
                }
            }
            
            // Brand filter from filter form (multiple brands)
            if ($request->has('brands') && $request->brands) {
                $selectedBrands = array_map('strtolower', explode(',', $request->brands));
                $productBrand = strtolower($product['brand'] ?? '');
                if (!in_array($productBrand, $selectedBrands)) {
                    return false;
                }
            }
            
            // Colorway filter
            if ($request->has('colorways') && $request->colorways) {
                $selectedColorways = array_map('strtolower', explode(',', $request->colorways));
                $productColorway = strtolower($product['colorway'] ?? '');
                if (!in_array($productColorway, $selectedColorways)) {
                    return false;
                }
            }
            
            // Status filter
            if ($request->has('status') && $request->status) {
                $selectedStatus = explode(',', $request->status);
                $matchesStatus = false;
                
                foreach ($selectedStatus as $status) {
                    if ($status === 'sale' && $this->isOnSale($product)) {
                        $matchesStatus = true;
                        break;
                    } elseif ($status === 'new' && ($product['tag'] ?? '') === 'new') {
                        $matchesStatus = true;
                        break;
                    } elseif ($status === 'popular' && ($product['tag'] ?? '') === 'popular') {
                        $matchesStatus = true;
                        break;
                    }
                }
                
                if (!$matchesStatus) {
                    return false;
                }
            }
            
            return true;
        })->values()->toArray();
    }

    /**
     * Get keywords for each category
     */
    private function getCategoryKeywords($category)
    {
        $categoryKeywords = [
            'running' => ['running', 'run', 'ultraboost', 'adizero', 'pegasus', 'vaporfly', 'fresh foam', 'fuelcell', 'velocity', 'nitro', 'floatride', 'hovr', 'gel', 'kayano', 'nimbus'],
            'soccer' => ['soccer', 'football', 'predator', 'copa', 'cleats'],
            'basketball' => ['basketball', 'court', 'jordan', 'lebron', 'curry', 'hoops'],
            'lifestyle' => ['lifestyle', 'stan smith', 'superstar', 'gazelle', 'air force', 'dunk', 'air max', '574', '990', '550', 'suede', 'rs-x', 'chuck taylor', 'all star', 'old skool', 'authentic', 'slip-on', 'classic', 'retro', 'casual'],
            'training' => ['training', 'gym', 'metcon', 'workout', 'nano', 'crossfit', 'project rock', 'training', 'exercise'],
            'skate' => ['skate', 'skateboarding', 'sk8', 'skater'],
            'walking' => ['walking', 'comfort', 'walk', 'walker'],
            'tennis' => ['tennis', 'court'],
            'volleyball' => ['volleyball'],
            'surf' => ['surf', 'beach', 'surfing']
        ];
        
        return $categoryKeywords[$category] ?? [];
    }

    /**
     * Check if product is on sale
     */
    private function isOnSale($product)
    {
        if (!isset($product['sale_price']) || !isset($product['price'])) {
            return false;
        }
        
        $salePrice = $this->extractPrice($product['sale_price']);
        $regularPrice = $this->extractPrice($product['price']);
        
        return $salePrice > 0 && $salePrice < $regularPrice;
    }

    /**
     * Extract numeric price from price string
     */
    private function extractPrice($priceString)
    {
        if (is_numeric($priceString)) {
            return (float) $priceString;
        }
        
        // Remove dollar sign and commas, then convert to float
        $cleaned = preg_replace('/[^\d.]/', '', $priceString);
        return $cleaned !== '' ? (float) $cleaned : 0;
    }

    /**
     * Check if price is in specified range
     */
    private function priceInRange($price, $range)
    {
        switch ($range) {
            case '0-50': return $price < 50;
            case '50-100': return $price >= 50 && $price < 100;
            case '100-200': return $price >= 100 && $price < 200;
            case '200+': return $price >= 200;
            default: return true;
        }
    }

    /**
     * Apply sorting to products
     */
    private function applySorting($products, $sort)
    {
        return collect($products)->sortBy(function ($product) use ($sort) {
            switch ($sort) {
                case 'price_low_high':
                    return $this->extractPrice($product['price'] ?? '0');
                case 'price_high_low':
                    return -$this->extractPrice($product['price'] ?? '0');
                case 'rating':
                    return -(float) ($product['rating'] ?? 0);
                case 'name':
                    return $product['name'] ?? '';
                case 'newest':
                    return -((int) ($product['id'] ?? 0));
                case 'oldest':
                    return (int) ($product['id'] ?? 0);
                default: // featured
                    $rating = (float) ($product['rating'] ?? 0);
                    $id = (int) ($product['id'] ?? 0);
                    return -($rating * 1000 + $id);
            }
        })->values()->toArray();
    }

    /**
     * Calculate discount percentage
     */
    private function calculateDiscount($originalPrice, $salePrice)
    {
        if (!$originalPrice || $originalPrice <= 0 || !$salePrice || $salePrice <= 0) {
            return 0;
        }
        
        if ($originalPrice <= $salePrice) {
            return 0;
        }
        
        $discount = (($originalPrice - $salePrice) / $originalPrice) * 100;
        return round($discount);
    }

    /**
     * Format release date
     */
    private function formatReleaseDate($date)
    {
        if (!$date) return 'N/A';
        
        try {
            return \Carbon\Carbon::parse($date)->format('M d, Y');
        } catch (\Exception $e) {
            return $date;
        }
    }

    /**
     * Get price filter display text
     */
    private function getPriceFilterText($priceRange)
    {
        switch ($priceRange) {
            case '0-50': return 'Under $50';
            case '50-100': return '$50 - $100';
            case '100-200': return '$100 - $200';
            case '200+': return 'Over $200';
            default: return $priceRange;
        }
    }
}