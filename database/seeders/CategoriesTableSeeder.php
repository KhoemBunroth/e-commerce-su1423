<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoriesTableSeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Electronics', 'description' => 'Latest electronic gadgets'],
            ['name' => 'Fashion', 'description' => 'Trending fashion items'],
            ['name' => 'Home & Kitchen', 'description' => 'Home essentials and kitchenware'],
            ['name' => 'Beauty', 'description' => 'Beauty and personal care products'],
            ['name' => 'Sports', 'description' => 'Sports equipment and accessories'],
            ['name' => 'Books', 'description' => 'Books and educational materials'],
        ];

        foreach ($categories as $category) {
            $slug = Str::slug($category['name']);
            if (!Category::where('slug', $slug)->exists()) {
                Category::create([
                    'name' => $category['name'],
                    'slug' => $slug,
                    'description' => $category['description'],
                    'is_active' => true,
                ]);
                $this->command->info("Category {$category['name']} created successfully!");
            } else {
                $this->command->info("Category {$category['name']} already exists, skipping...");
            }
        }
    }
}