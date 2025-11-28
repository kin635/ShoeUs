<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TemporarySneaksService
{
    private $baseUrl = 'http://localhost:3001/api/sneaks';

    public function getProducts($search = null, $limit = 50) // Increased limit
    {
        try {
            $params = [
                'limit' => $limit
            ];
            
            if ($search) {
                $params['search'] = $search;
            }
            
            $response = Http::timeout(10)->get($this->baseUrl . '/products', $params);
            
            if ($response->successful()) {
                $products = $response->json();
                \Log::info("Fetched " . count($products) . " products from API");
                return $products;
            } else {
                \Log::warning("API returned error: " . $response->status());
            }
        } catch (\Exception $e) {
            \Log::error("API Error: " . $e->getMessage());
        }
        
        \Log::info("Using fallback products");
        return $this->getFallbackProducts($limit);
    }

    public function getPopularProducts($limit = 20) // Increased limit
    {
        try {
            $response = Http::timeout(10)->get($this->baseUrl . '/popular', [
                'limit' => $limit
            ]);
            
            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            // Silently fail
        }
        
        return $this->getFallbackProducts($limit);
    }

    public function getProduct($id)
    {
        // First try to get from API
        try {
            $products = $this->getProducts(null, 100); // Get more products to find the specific one
            
            foreach ($products as $product) {
                if ($product['id'] == $id) {
                    return $product;
                }
            }
        } catch (\Exception $e) {
            // Fall through to fallback
        }
        
        return $this->getFallbackProduct($id);
    }

    public function getProductsByCategory($category, $limit = 30)
    {
        try {
            $response = Http::timeout(10)->get($this->baseUrl . '/category/' . $category, [
                'limit' => $limit
            ]);
            
            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            // Silently fail
        }
        
        return $this->getFallbackProductsByCategory($category, $limit);
    }

    public function getCategories()
    {
        try {
            $response = Http::timeout(5)->get($this->baseUrl . '/categories');
            
            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            // Silently fail
        }
        
        return ['sneakers', 'running', 'basketball', 'lifestyle', 'skateboarding'];
    }

    private function getFallbackProducts($limit)
    {
        // Extended fallback products array with more items
        $products = [
            [
                'id' => 1,
                'brand' => 'Nike',
                'name' => 'Nike Air Max 270',
                'price' => '$159.99',
                'sale_price' => '$129.99',
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                'rating' => '4.8',
                'tag' => 'sale',
                'description' => 'Revolutionary cushioning for all-day comfort'
            ],
            [
                'id' => 2,
                'brand' => 'Adidas',
                'name' => 'Adidas Ultraboost 22',
                'price' => '$179.99',
                'sale_price' => null,
                'image' => 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                'rating' => '4.6',
                'tag' => null,
                'description' => 'Maximum energy return for runners'
            ],
            // Add more fallback products as needed...
        ];
        
        return array_slice($products, 0, $limit);
    }

    private function getFallbackProduct($id)
    {
        $products = $this->getFallbackProducts(50);
        
        foreach ($products as $product) {
            if ($product['id'] == $id) {
                return $product;
            }
        }
        
        return null;
    }

    private function getFallbackProductsByCategory($category, $limit)
    {
        return $this->getFallbackProducts($limit);
    }
}