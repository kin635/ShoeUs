// sneaks-server.js
import express from 'express';
import cors from 'cors';
import SneaksAPI from 'sneaks-api';

const sneaks = new SneaksAPI();
const app = express();
app.use(cors());

// Get ALL products with increased limit
app.get('/api/sneaks/products', (req, res) => {
    const limit = parseInt(req.query.limit) || 50; // Increased from 12 to 50
    const search = req.query.search || ''; // Empty search to get all products
    
    console.log(`📦 Fetching products: search="${search}", limit=${limit}`);
    
    sneaks.getProducts(search || 'sneakers', limit, (err, products) => {
        if (err) {
            console.log('❌ Sneaks API error:', err);
            return res.json(getFallbackProducts(limit));
        }
        console.log(`✅ Found ${products.length} products`);
        res.json(transformProducts(products));
    });
});

// Get popular products
app.get('/api/sneaks/popular', (req, res) => {
    const limit = parseInt(req.query.limit) || 20; // Increased limit
    
    console.log(`🔥 Fetching popular products: limit=${limit}`);
    
    sneaks.getMostPopular(limit, (err, products) => {
        if (err) {
            console.log('❌ Sneaks API error:', err);
            return res.json(getFallbackProducts(limit));
        }
        console.log(`✅ Found ${products.length} popular products`);
        res.json(transformProducts(products));
    });
});

// Get available categories
app.get('/api/sneaks/categories', (req, res) => {
    console.log('📂 Fetching categories');
    const categories = [
        'sneakers',
        'running',
        'basketball', 
        'lifestyle',
        'skateboarding',
        'training'
    ];
    res.json(categories);
});

// Get products by category
app.get('/api/sneaks/category/:category', (req, res) => {
    const category = req.params.category;
    const limit = parseInt(req.query.limit) || 30;
    
    console.log(`🏷️ Fetching products for category: ${category}, limit=${limit}`);
    
    // Map categories to search terms
    const categoryMap = {
        'sneakers': '',
        'running': 'running',
        'basketball': 'basketball',
        'lifestyle': 'lifestyle',
        'skateboarding': 'skate',
        'training': 'training'
    };
    
    const searchTerm = categoryMap[category] || category;
    
    sneaks.getProducts(searchTerm || 'sneakers', limit, (err, products) => {
        if (err) {
            console.log('❌ Sneaks API error:', err);
            return res.json(getFallbackProducts(limit));
        }
        console.log(`✅ Found ${products.length} products for category ${category}`);
        res.json(transformProducts(products));
    });
});

function transformProducts(products) {
    return products.map((product, index) => ({
        id: product.styleID || `sneak-${index}-${Date.now()}`,
        brand: extractBrand(product.shoeName),
        name: product.shoeName,
        price: `$${product.retailPrice || (Math.random() * 200 + 50).toFixed(2)}`,
        sale_price: Math.random() > 0.3 ? `$${Math.round((product.retailPrice || 150) * 0.7)}` : null,
        image: product.thumbnail || getRandomShoeImage(),
        rating: (Math.random() * 1.5 + 3.5).toFixed(1),
        tag: ['sale', 'new', 'popular', 'bestseller', null][Math.floor(Math.random() * 5)],
        description: product.description || 'Premium sneakers with latest design and comfort technology.',
        style_id: product.styleID
    }));
}

function extractBrand(shoeName) {
    const brands = ['Nike', 'Adidas', 'Jordan', 'New Balance', 'Puma', 'Converse', 'Vans', 'Reebok', 'Under Armour'];
    for (let brand of brands) {
        if (shoeName.toLowerCase().includes(brand.toLowerCase())) {
            return brand;
        }
    }
    return brands[Math.floor(Math.random() * brands.length)];
}

function getRandomShoeImage() {
    const images = [
        'https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1556906781-2a4125182fbd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1542280756-74b2f55e73ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1560769684-55015cee73a8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1549298916-f52d724204b4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'
    ];
    return images[Math.floor(Math.random() * images.length)];
}

function getFallbackProducts(limit) {
    const products = [
        {
            id: 1,
            brand: 'Nike',
            name: 'Nike Air Max 270',
            price: '$159.99',
            sale_price: '$129.99',
            image: 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            rating: '4.8',
            tag: 'sale',
            description: 'Revolutionary cushioning for all-day comfort'
        },
        {
            id: 2,
            brand: 'Adidas',
            name: 'Adidas Ultraboost 22',
            price: '$179.99',
            sale_price: null,
            image: 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            rating: '4.6',
            tag: null,
            description: 'Maximum energy return for runners'
        },
        {
            id: 3,
            brand: 'Jordan',
            name: 'Air Jordan 1 Retro High',
            price: '$199.99',
            sale_price: null,
            image: 'https://images.unsplash.com/photo-1556906781-2a4125182fbd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            rating: '4.9',
            tag: 'new',
            description: 'Classic basketball style reimagined'
        },
        {
            id: 4,
            brand: 'New Balance',
            name: 'Fresh Foam 1080v12',
            price: '$149.99',
            sale_price: '$129.99',
            image: 'https://images.unsplash.com/photo-1542280756-74b2f55e73ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            rating: '4.7',
            tag: 'sale',
            description: 'Premium running comfort'
        },
        {
            id: 5,
            brand: 'Puma',
            name: 'RS-X Toys',
            price: '$89.99',
            sale_price: null,
            image: 'https://images.unsplash.com/photo-1560769684-55015cee73a8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            rating: '4.4',
            tag: null,
            description: 'Retro-inspired design'
        },
        {
            id: 6,
            brand: 'Vans',
            name: 'Old Skool Classic',
            price: '$59.99',
            sale_price: null,
            image: 'https://images.unsplash.com/photo-1549298916-f52d724204b4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            rating: '4.5',
            tag: 'popular',
            description: 'Timeless skate style'
        }
    ];
    return products.slice(0, limit);
}

const PORT = 3001;
app.listen(PORT, () => {
    console.log(`🛒 Sneaks API running at http://localhost:${PORT}`);
    console.log(`📦 Available Endpoints:`);
    console.log(`   GET /api/sneaks/products?limit=50 (All products)`);
    console.log(`   GET /api/sneaks/popular?limit=20`);
    console.log(`   GET /api/sneaks/categories`);
    console.log(`   GET /api/sneaks/category/:category`);
    console.log(`\n🚀 Server started successfully!`);
});