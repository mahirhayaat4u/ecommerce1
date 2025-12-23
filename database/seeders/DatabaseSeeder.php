<?php
// namespace Database\Seeders;

// use App\Models\User;
// use App\Models\Category;
// use App\Models\Product;
// use Illuminate\Database\Seeder;

// class DatabaseSeeder extends Seeder
// {
//     public function run()
//     {
//         // Create admin user
//         User::create([
//             'name' => 'Admin User',
//             'email' => 'admin@giftshop.com',
//             'password' => bcrypt('password'),
//             'phone' => '1234567890',
//             'role' => 'admin'
//         ]);

//         // Create regular user
//         User::create([
//             'name' => 'John Doe',
//             'email' => 'user@giftshop.com',
//             'password' => bcrypt('password'),
//             'phone' => '9876543210',
//             'role' => 'user'
//         ]);

//         // Create categories
//         $categories = [
//             'Personalized Gifts',
//             'Engraved Items',
//             'Custom Apparel',
//             'Photo Gifts',
//             'Special Occasion',
//             'Corporate Gifts',
//             'Anniversary Gifts'
//         ];

//         foreach ($categories as $category) {
//             Category::create([
//                 'name' => $category,
//                 'slug' => strtolower(str_replace(' ', '-', $category)),
//                 'description' => 'Beautiful ' . strtolower($category) . ' for your loved ones.',
//                 'status' => true
//             ]);
//         }

//         // Create sample products
//         $products = [
//             [
//                 'name' => 'Personalized Wooden Photo Frame',
//                 'slug' => 'personalized-wooden-photo-frame',
//                 'description' => 'Custom wooden photo frame with engraved names and dates. Perfect for anniversaries.',
//                 'price' => 29.99,
//                 'compare_price' => 39.99,
//                 'stock_quantity' => 50,
//                 'sku' => 'PWF001',
//                 'category_id' => 1,
//                 'is_featured' => true,
//                 'is_giftable' => true,
//                 'customization_options' => json_encode([
//                     ['key' => 'name', 'label' => 'Engraved Name', 'type' => 'text', 'placeholder' => 'Enter name'],
//                     ['key' => 'date', 'label' => 'Special Date', 'type' => 'text', 'placeholder' => 'DD/MM/YYYY'],
//                     ['key' => 'message', 'label' => 'Personal Message', 'type' => 'text', 'placeholder' => 'Enter your message']
//                 ]),
//                 'status' => true
//             ],
//             // Add more sample products...
//         ];

//         foreach ($products as $product) {
//             Product::create($product);
//         }
//     }
// }







namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@giftshop.com',
            'password' => bcrypt('admin123'),
            'phone' => '1234567890',
            'role' => 'admin',
            'status' => 'active'
        ]);

        // Create regular user
        User::create([
            'name' => 'John Doe',
            'email' => 'user@giftshop.com',
            'password' => bcrypt('password'),
            'phone' => '9876543210',
            'role' => 'user',
            'status' => 'active'
        ]);

        // Create categories with images
        $categories = [
            ['name' => 'Personalized Gifts', 'image' => 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=200'],
            ['name' => 'Engraved Items', 'image' => 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=200'],
            ['name' => 'Custom Apparel', 'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=200'],
            ['name' => 'Photo Gifts', 'image' => 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=200'],
            ['name' => 'Special Occasion', 'image' => 'https://images.unsplash.com/photo-1518911710364-17ec553bde5d?w=200'],
            ['name' => 'Corporate Gifts', 'image' => 'https://images.unsplash.com/photo-1607344645866-009c320b63e0?w=200'],
            ['name' => 'Anniversary Gifts', 'image' => 'https://images.unsplash.com/photo-1518199266791-5375a83190b7?w=200'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => 'Beautiful ' . strtolower($category['name']) . ' for your loved ones.',
                'image' => $category['image'],
                'status' => true
            ]);
        }

        // Create sample products
        $products = [
            [
                'name' => 'Personalized Wooden Photo Frame',
                'slug' => 'personalized-wooden-photo-frame',
                'description' => 'Custom wooden photo frame with engraved names and dates. Perfect for anniversaries and weddings.',
                'price' => 29.99,
                'compare_price' => 39.99,
                'stock_quantity' => 50,
                'sku' => 'PWF001',
                'category_id' => 1,
                'is_featured' => true,
                'is_giftable' => true,
                'status' => true
            ],
            [
                'name' => 'Custom Engraved Watch',
                'slug' => 'custom-engraved-watch',
                'description' => 'Elegant watch with personalized engraving on the back. Perfect gift for him.',
                'price' => 89.99,
                'compare_price' => null,
                'stock_quantity' => 30,
                'sku' => 'CEW002',
                'category_id' => 2,
                'is_featured' => true,
                'is_giftable' => true,
                'status' => true
            ],
            [
                'name' => 'Personalized Name Mug',
                'slug' => 'personalized-name-mug',
                'description' => 'Custom ceramic mug with your name and photo. Microwave safe.',
                'price' => 14.99,
                'compare_price' => 19.99,
                'stock_quantity' => 100,
                'sku' => 'PNM003',
                'category_id' => 4,
                'is_featured' => true,
                'is_giftable' => true,
                'status' => true
            ],
            [
                'name' => 'Custom Photo Canvas Print',
                'slug' => 'custom-photo-canvas-print',
                'description' => 'High-quality canvas print with your favorite photo. Multiple sizes available.',
                'price' => 49.99,
                'compare_price' => null,
                'stock_quantity' => 40,
                'sku' => 'CPC004',
                'category_id' => 4,
                'is_featured' => true,
                'is_giftable' => true,
                'status' => true
            ],
            [
                'name' => 'Engraved Leather Wallet',
                'slug' => 'engraved-leather-wallet',
                'description' => 'Premium leather wallet with custom initials engraving. Genuine leather.',
                'price' => 45.99,
                'compare_price' => 59.99,
                'stock_quantity' => 25,
                'sku' => 'ELW005',
                'category_id' => 2,
                'is_featured' => true,
                'is_giftable' => true,
                'status' => true
            ],
            [
                'name' => 'Custom T-Shirt Print',
                'slug' => 'custom-tshirt-print',
                'description' => 'Design your own t-shirt with custom text and images. 100% cotton.',
                'price' => 24.99,
                'compare_price' => null,
                'stock_quantity' => 80,
                'sku' => 'CTP006',
                'category_id' => 3,
                'is_featured' => true,
                'is_giftable' => false,
                'status' => true
            ],
            [
                'name' => 'Anniversary Crystal Heart',
                'slug' => 'anniversary-crystal-heart',
                'description' => '3D laser engraved crystal heart with your photo and message.',
                'price' => 69.99,
                'compare_price' => 89.99,
                'stock_quantity' => 20,
                'sku' => 'ACH007',
                'category_id' => 7,
                'is_featured' => true,
                'is_giftable' => true,
                'status' => true
            ],
            [
                'name' => 'Corporate Gift Box Set',
                'slug' => 'corporate-gift-box-set',
                'description' => 'Premium corporate gift set with pen, notebook, and keychain. Custom logo available.',
                'price' => 59.99,
                'compare_price' => null,
                'stock_quantity' => 60,
                'sku' => 'CGS008',
                'category_id' => 6,
                'is_featured' => true,
                'is_giftable' => true,
                'status' => true
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Product images - using Unsplash images
        $productImages = [
            1 => 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=500', // Photo Frame
            2 => 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=500', // Watch
            3 => 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=500', // Mug
            4 => 'https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?w=500', // Canvas
            5 => 'https://images.unsplash.com/photo-1627123424574-724758594e93?w=500', // Wallet
            6 => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500', // T-Shirt
            7 => 'https://images.unsplash.com/photo-1518911710364-17ec553bde5d?w=500', // Crystal Heart
            8 => 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=500', // Gift Box
        ];

        foreach ($productImages as $productId => $imageUrl) {
            ProductImage::create([
                'product_id' => $productId,
                'image_path' => $imageUrl,
                'is_primary' => true
            ]);
        }
    }
}