<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BrandsTableSeeder extends Seeder
{
    public function run()
    {
        $brands = [
            ['name' => 'Apple', 'description' => 'Technology company'],
            ['name' => 'Samsung', 'description' => 'Electronics manufacturer'],
            ['name' => 'Sony', 'description' => 'Entertainment and electronics'],
            ['name' => 'Nike', 'description' => 'Sports apparel and equipment'],
            ['name' => 'Adidas', 'description' => 'Sports shoes and clothing'],
            ['name' => 'Dell', 'description' => 'Computer technology company'],
        ];

        foreach ($brands as $brand) {
            $slug = Str::slug($brand['name']);
            if (!Brand::where('slug', $slug)->exists()) {
                Brand::create([
                    'name' => $brand['name'],
                    'slug' => $slug,
                    'description' => $brand['description'],
                    'is_active' => true,
                ]);
                $this->command->info("Brand {$brand['name']} created successfully!");
            } else {
                $this->command->info("Brand {$brand['name']} already exists, skipping...");
            }
        }
    }
}