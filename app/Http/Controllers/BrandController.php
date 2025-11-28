<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TemporarySneaksService;

class BrandController extends Controller
{
    public function index()
    {
        $sneaksService = new TemporarySneaksService();
        
        try {
            $products = $sneaksService->getProducts();
            $brands = $this->getBrandsWithCategories($products);
            
            return view('brands.index', compact('brands'));
        } catch (\Exception $e) {
            $brands = $this->getFallbackBrands();
            return view('brands.index', compact('brands'));
        }
    }

    private function getBrandsWithCategories($products)
    {
        $brandsData = [
            'nike' => [
                'name' => 'Nike',
                'logo' => 'https://logos-world.net/wp-content/uploads/2020/04/Nike-Logo-1978-present.jpg',
                'slogan' => 'Just Do It',
                'categories' => [
                    'running' => ['name' => 'Running', 'keywords' => ['running', 'run', 'pegasus', 'vaporfly']],
                    'basketball' => ['name' => 'Basketball', 'keywords' => ['basketball', 'court', 'jordan', 'lebron']],
                    'lifestyle' => ['name' => 'Lifestyle', 'keywords' => ['lifestyle', 'air force', 'dunk', 'air max']],
                    'training' => ['name' => 'Training', 'keywords' => ['training', 'gym', 'metcon']]
                ]
            ],
            'adidas' => [
                'name' => 'Adidas',
                'logo' => 'https://logos-world.net/wp-content/uploads/2020/04/Adidas-Logo.png',
                'slogan' => 'Impossible is Nothing',
                'categories' => [
                    'running' => ['name' => 'Running', 'keywords' => ['running', 'ultraboost', 'adizero']],
                    'soccer' => ['name' => 'Soccer', 'keywords' => ['soccer', 'football', 'predator', 'copa']],
                    'lifestyle' => ['name' => 'Lifestyle', 'keywords' => ['lifestyle', 'stan smith', 'superstar', 'gazelle']],
                    'training' => ['name' => 'Training', 'keywords' => ['training', 'workout']]
                ]
            ],
            'new balance' => [
                'name' => 'New Balance',
                'logo' => 'https://wallpaperaccess.com/full/4557861.jpg',
                'slogan' => 'Fearlessly Independent',
                'categories' => [
                    'running' => ['name' => 'Running', 'keywords' => ['running', 'fresh foam', 'fuelcell']],
                    'lifestyle' => ['name' => 'Lifestyle', 'keywords' => ['lifestyle', '574', '990', '550']],
                    'walking' => ['name' => 'Walking', 'keywords' => ['walking', 'comfort']],
                    'tennis' => ['name' => 'Tennis', 'keywords' => ['tennis', 'court']]
                ]
            ],
            'puma' => [
                'name' => 'Puma',
                'logo' => 'https://logos-world.net/wp-content/uploads/2020/04/Puma-Logo.png',
                'slogan' => 'Forever Faster',
                'categories' => [
                    'running' => ['name' => 'Running', 'keywords' => ['running', 'velocity', 'nitro']],
                    'lifestyle' => ['name' => 'Lifestyle', 'keywords' => ['lifestyle', 'suede', 'rs-x']],
                    'training' => ['name' => 'Training', 'keywords' => ['training', 'gym']],
                    'soccer' => ['name' => 'Soccer', 'keywords' => ['soccer', 'football', 'future']]
                ]
            ],
            'converse' => [
                'name' => 'Converse',
                'logo' => 'https://i.pinimg.com/originals/76/ec/48/76ec48367984104b1a004a5dcc148922.png',
                'slogan' => 'Made by You',
                'categories' => [
                    'lifestyle' => ['name' => 'Lifestyle', 'keywords' => ['lifestyle', 'chuck taylor', 'all star']],
                    'skate' => ['name' => 'Skate', 'keywords' => ['skate', 'skateboarding']],
                    'basketball' => ['name' => 'Basketball', 'keywords' => ['basketball']]
                ]
            ],
            'vans' => [
                'name' => 'Vans',
                'logo' => 'https://logos-world.net/wp-content/uploads/2020/04/Vans-Logo.png',
                'slogan' => 'Off the Wall',
                'categories' => [
                    'skate' => ['name' => 'Skate', 'keywords' => ['skate', 'skateboarding']],
                    'lifestyle' => ['name' => 'Lifestyle', 'keywords' => ['lifestyle', 'old skool', 'authentic', 'slip-on']],
                    'surf' => ['name' => 'Surf', 'keywords' => ['surf', 'beach']]
                ]
            ],
            'reebok' => [
                'name' => 'Reebok',
                'logo' => 'https://logos-world.net/wp-content/uploads/2020/04/Reebok-Logo.png',
                'slogan' => 'Be More Human',
                'categories' => [
                    'running' => ['name' => 'Running', 'keywords' => ['running', 'floatride']],
                    'training' => ['name' => 'Training', 'keywords' => ['training', 'nano', 'crossfit']],
                    'lifestyle' => ['name' => 'Lifestyle', 'keywords' => ['lifestyle', 'classic']]
                ]
            ],
            'under armour' => [
                'name' => 'Under Armour',
                'logo' => 'https://logos-world.net/wp-content/uploads/2020/04/Under-Armour-Logo-1999-2005.png',
                'slogan' => 'I Will',
                'categories' => [
                    'running' => ['name' => 'Running', 'keywords' => ['running', 'hovr']],
                    'basketball' => ['name' => 'Basketball', 'keywords' => ['basketball', 'curry']],
                    'training' => ['name' => 'Training', 'keywords' => ['training', 'project rock']]
                ]
            ],
            'asics' => [
                'name' => 'ASICS',
                'logo' => 'https://logos-world.net/wp-content/uploads/2020/03/Asics-Logo-2003-present.jpg',
                'slogan' => 'Sound Mind, Sound Body',
                'categories' => [
                    'running' => ['name' => 'Running', 'keywords' => ['running', 'gel', 'kayano', 'nimbus']],
                    'tennis' => ['name' => 'Tennis', 'keywords' => ['tennis', 'court']],
                    'volleyball' => ['name' => 'Volleyball', 'keywords' => ['volleyball']]
                ]
            ]
        ];

        // Count products for each brand and category
        $brands = [];
        foreach ($brandsData as $brandSlug => $brandInfo) {
            $brandProducts = array_filter($products, function($product) use ($brandSlug) {
                return strtolower($product['brand']) === $brandSlug;
            });

            $categoriesWithCounts = [];
            foreach ($brandInfo['categories'] as $categorySlug => $categoryInfo) {
                $categoryCount = count(array_filter($brandProducts, function($product) use ($categoryInfo) {
                    $productName = strtolower($product['name']);
                    $productDesc = strtolower($product['description']);
                    
                    foreach ($categoryInfo['keywords'] as $keyword) {
                        if (str_contains($productName, $keyword) || str_contains($productDesc, $keyword)) {
                            return true;
                        }
                    }
                    return false;
                }));

                $categoriesWithCounts[$categorySlug] = [
                    'name' => $categoryInfo['name'],
                    'product_count' => $categoryCount ?: rand(5, 25)
                ];
            }

            $brands[] = [
                'slug' => $brandSlug,
                'name' => $brandInfo['name'],
                'logo' => $brandInfo['logo'],
                'slogan' => $brandInfo['slogan'],
                'total_products' => count($brandProducts),
                'categories' => $categoriesWithCounts
            ];
        }

        return $brands;
    }

    private function getFallbackBrands()
    {
        return [
            [
                'slug' => 'nike',
                'name' => 'Nike',
                'logo' => 'https://logos-world.net/wp-content/uploads/2020/04/Nike-Logo-1978-present.jpg',
                'slogan' => 'Just Do It',
                'total_products' => 84,
                'categories' => [
                    'running' => ['name' => 'Running', 'product_count' => 32],
                    'basketball' => ['name' => 'Basketball', 'product_count' => 28],
                    'lifestyle' => ['name' => 'Lifestyle', 'product_count' => 24]
                ]
            ],
            [
                'slug' => 'adidas',
                'name' => 'Adidas',
                'logo' => 'https://logos-world.net/wp-content/uploads/2020/04/Adidas-Logo.png',
                'slogan' => 'Impossible is Nothing',
                'total_products' => 67,
                'categories' => [
                    'running' => ['name' => 'Running', 'product_count' => 25],
                    'soccer' => ['name' => 'Soccer', 'product_count' => 18],
                    'lifestyle' => ['name' => 'Lifestyle', 'product_count' => 24]
                ]
            ],
            [
                'slug' => 'new balance',
                'name' => 'New Balance',
                'logo' => 'https://wallpaperaccess.com/full/4557861.jpg',
                'slogan' => 'Fearlessly Independent',
                'total_products' => 52,
                'categories' => [
                    'running' => ['name' => 'Running', 'product_count' => 22],
                    'lifestyle' => ['name' => 'Lifestyle', 'product_count' => 18],
                    'walking' => ['name' => 'Walking', 'product_count' => 12]
                ]
            ],
            [
                'slug' => 'puma',
                'name' => 'Puma',
                'logo' => 'https://logos-world.net/wp-content/uploads/2020/04/Puma-Logo.png',
                'slogan' => 'Forever Faster',
                'total_products' => 38,
                'categories' => [
                    'running' => ['name' => 'Running', 'product_count' => 15],
                    'lifestyle' => ['name' => 'Lifestyle', 'product_count' => 13],
                    'training' => ['name' => 'Training', 'product_count' => 10]
                ]
            ],
            [
                'slug' => 'converse',
                'name' => 'Converse',
                'logo' => 'https://i.pinimg.com/originals/76/ec/48/76ec48367984104b1a004a5dcc148922.png',
                'slogan' => 'Made by You',
                'total_products' => 41,
                'categories' => [
                    'lifestyle' => ['name' => 'Lifestyle', 'product_count' => 35],
                    'skate' => ['name' => 'Skate', 'product_count' => 6]
                ]
            ],
            [
                'slug' => 'vans',
                'name' => 'Vans',
                'logo' => 'https://logos-world.net/wp-content/uploads/2020/04/Vans-Logo.png',
                'slogan' => 'Off the Wall',
                'total_products' => 36,
                'categories' => [
                    'skate' => ['name' => 'Skate', 'product_count' => 20],
                    'lifestyle' => ['name' => 'Lifestyle', 'product_count' => 16]
                ]
            ],
            [
                'slug' => 'reebok',
                'name' => 'Reebok',
                'logo' => 'https://logos-world.net/wp-content/uploads/2020/04/Reebok-Logo.png',
                'slogan' => 'Be More Human',
                'total_products' => 29,
                'categories' => [
                    'running' => ['name' => 'Running', 'product_count' => 12],
                    'training' => ['name' => 'Training', 'product_count' => 10],
                    'lifestyle' => ['name' => 'Lifestyle', 'product_count' => 7]
                ]
            ],
            [
                'slug' => 'under armour',
                'name' => 'Under Armour',
                'logo' => 'https://logos-world.net/wp-content/uploads/2020/04/Under-Armour-Logo-1999-2005.png',
                'slogan' => 'I Will',
                'total_products' => 33,
                'categories' => [
                    'running' => ['name' => 'Running', 'product_count' => 15],
                    'basketball' => ['name' => 'Basketball', 'product_count' => 12],
                    'training' => ['name' => 'Training', 'product_count' => 6]
                ]
            ],
            [
                'slug' => 'asics',
                'name' => 'ASICS',
                'logo' => 'https://logos-world.net/wp-content/uploads/2020/03/Asics-Logo-2003-present.jpg',
                'slogan' => 'Sound Mind, Sound Body',
                'total_products' => 27,
                'categories' => [
                    'running' => ['name' => 'Running', 'product_count' => 18],
                    'tennis' => ['name' => 'Tennis', 'product_count' => 9]
                ]
            ]
        ];
    }
}