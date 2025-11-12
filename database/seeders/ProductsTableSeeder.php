<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductsTableSeeder extends Seeder
{
    public function run()
    {
        $categories = Category::all();
        $brands = Brand::all();

        $products = [
            [
                'name' => 'iPhone 15 Pro',
                'description' => 'Latest iPhone with advanced features including A17 Pro chip, titanium design, and professional camera system.',
                'short_description' => 'Advanced smartphone with titanium design',
                'price' => 999.99,
                'compare_price' => 1199.99,
                'cost_per_item' => 700.00,
                'category_id' => $categories->where('name', 'Electronics')->first()->id,
                'brand_id' => $brands->where('name', 'Apple')->first()->id,
                'sku' => 'IP15PRO001',
                'barcode' => '194253708641',
                'quantity' => 50,
                'track_quantity' => true,
                'is_visible' => true,
                'published_at' => now(),
            ],
            [
                'name' => 'Samsung Galaxy S24',
                'description' => 'Powerful Android smartphone with AI features, stunning display, and long-lasting battery.',
                'short_description' => 'AI-powered Android smartphone',
                'price' => 899.99,
                'compare_price' => 999.99,
                'cost_per_item' => 650.00,
                'category_id' => $categories->where('name', 'Electronics')->first()->id,
                'brand_id' => $brands->where('name', 'Samsung')->first()->id,
                'sku' => 'SGS24001',
                'barcode' => '887276234567',
                'quantity' => 30,
                'track_quantity' => true,
                'is_visible' => true,
                'published_at' => now(),
            ],
            [
                'name' => 'Nike Air Max 270',
                'description' => 'Comfortable running shoes with Max Air cushioning for all-day comfort and modern style.',
                'short_description' => 'Comfortable running shoes with Air cushioning',
                'price' => 129.99,
                'compare_price' => 150.00,
                'cost_per_item' => 80.00,
                'category_id' => $categories->where('name', 'Fashion')->first()->id,
                'brand_id' => $brands->where('name', 'Nike')->first()->id,
                'sku' => 'NIKEAM270',
                'barcode' => '123456789012',
                'quantity' => 100,
                'track_quantity' => true,
                'is_visible' => true,
                'published_at' => now(),
            ],
            [
                'name' => 'Sony WH-1000XM5 Headphones',
                'description' => 'Industry-leading noise cancellation with exceptional sound quality and 30-hour battery life.',
                'short_description' => 'Noise-canceling wireless headphones',
                'price' => 349.99,
                'compare_price' => 399.99,
                'cost_per_item' => 250.00,
                'category_id' => $categories->where('name', 'Electronics')->first()->id,
                'brand_id' => $brands->where('name', 'Sony')->first()->id,
                'sku' => 'SONYWHXM5',
                'barcode' => '234567890123',
                'quantity' => 25,
                'track_quantity' => true,
                'is_visible' => true,
                'published_at' => now(),
            ],
            [
                'name' => 'Adidas Ultraboost 22',
                'description' => 'Running shoes with responsive cushioning and comfortable fit for maximum performance.',
                'short_description' => 'Responsive running shoes',
                'price' => 179.99,
                'compare_price' => 200.00,
                'cost_per_item' => 110.00,
                'category_id' => $categories->where('name', 'Fashion')->first()->id,
                'brand_id' => $brands->where('name', 'Adidas')->first()->id,
                'sku' => 'ADIDASUB22',
                'barcode' => '345678901234',
                'quantity' => 75,
                'track_quantity' => true,
                'is_visible' => true,
                'published_at' => now(),
            ],
            [
                'name' => 'Dell XPS 13 Laptop',
                'description' => 'Premium ultrabook with InfinityEdge display, powerful performance, and sleek design.',
                'short_description' => 'Premium ultrabook laptop',
                'price' => 1199.99,
                'compare_price' => 1399.99,
                'cost_per_item' => 900.00,
                'category_id' => $categories->where('name', 'Electronics')->first()->id,
                'brand_id' => $brands->where('name', 'Dell')->first()->id,
                'sku' => 'DELLXPS13',
                'barcode' => '456789012345',
                'quantity' => 15,
                'track_quantity' => true,
                'is_visible' => true,
                'published_at' => now(),
            ],
            [
                'name' => 'KitchenAid Stand Mixer',
                'description' => 'Professional-grade stand mixer with multiple attachments for all your cooking needs.',
                'short_description' => 'Professional stand mixer',
                'price' => 399.99,
                'compare_price' => 449.99,
                'cost_per_item' => 280.00,
                'category_id' => $categories->where('name', 'Home & Kitchen')->first()->id,
                'brand_id' => null,
                'sku' => 'KITCHENAIDSM',
                'barcode' => '567890123456',
                'quantity' => 20,
                'track_quantity' => true,
                'is_visible' => true,
                'published_at' => now(),
            ],
            [
                'name' => 'The Lean Startup Book',
                'description' => 'Essential guide for entrepreneurs on how to create and manage successful startups.',
                'short_description' => 'Entrepreneurship guide book',
                'price' => 24.99,
                'compare_price' => 29.99,
                'cost_per_item' => 12.00,
                'category_id' => $categories->where('name', 'Books')->first()->id,
                'brand_id' => null,
                'sku' => 'LEANSTARTUP',
                'barcode' => '678901234567',
                'quantity' => 200,
                'track_quantity' => true,
                'is_visible' => true,
                'published_at' => now(),
            ],
        ];

        foreach ($products as $product) {
            $slug = Str::slug($product['name']);
            if (!Product::where('slug', $slug)->exists()) {
                Product::create([
                    'name' => $product['name'],
                    'slug' => $slug,
                    'description' => $product['description'],
                    'short_description' => $product['short_description'],
                    'price' => $product['price'],
                    'compare_price' => $product['compare_price'],
                    'cost_per_item' => $product['cost_per_item'],
                    'sku' => $product['sku'],
                    'barcode' => $product['barcode'],
                    'quantity' => $product['quantity'],
                    'track_quantity' => $product['track_quantity'],
                    'is_visible' => $product['is_visible'],
                    'published_at' => $product['published_at'],
                    'category_id' => $product['category_id'],
                    'brand_id' => $product['brand_id'],
                ]);
                $this->command->info("Product {$product['name']} created successfully!");
            } else {
                $this->command->info("Product {$product['name']} already exists, skipping...");
            }
        }
    }
}