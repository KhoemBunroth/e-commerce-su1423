<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Brand;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Categories if they don't exist
        $categories = [
            ['name' => 'Electronics', 'slug' => 'electronics', 'is_active' => true],
            ['name' => 'Fashion', 'slug' => 'fashion', 'is_active' => true],
            ['name' => 'Home & Kitchen', 'slug' => 'home-kitchen', 'is_active' => true],
            ['name' => 'Beauty', 'slug' => 'beauty', 'is_active' => true],
            ['name' => 'Sports', 'slug' => 'sports', 'is_active' => true],
            ['name' => 'Books', 'slug' => 'books', 'is_active' => true],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        // Create Brands if they don't exist
        $brands = [
            // Electronics (1-11)
            ['name' => 'Apple', 'slug' => 'apple', 'is_active' => true],
            ['name' => 'Samsung', 'slug' => 'samsung', 'is_active' => true],
            ['name' => 'Sony', 'slug' => 'sony', 'is_active' => true],
            ['name' => 'PlayStation', 'slug' => 'playstation', 'is_active' => true],
            ['name' => 'Nintendo', 'slug' => 'nintendo', 'is_active' => true],
            ['name' => 'DJI', 'slug' => 'dji', 'is_active' => true],
            ['name' => 'Bose', 'slug' => 'bose', 'is_active' => true],
            ['name' => 'Canon', 'slug' => 'canon', 'is_active' => true],
            ['name' => 'LG', 'slug' => 'lg', 'is_active' => true],
            ['name' => 'Microsoft', 'slug' => 'microsoft', 'is_active' => true],
            ['name' => 'GoPro', 'slug' => 'gopro', 'is_active' => true],
            
            // Fashion (12-26)
            ['name' => 'Nike', 'slug' => 'nike', 'is_active' => true],
            ['name' => 'Adidas', 'slug' => 'adidas', 'is_active' => true],
            ['name' => 'Levi\'s', 'slug' => 'levis', 'is_active' => true],
            ['name' => 'The North Face', 'slug' => 'the-north-face', 'is_active' => true],
            ['name' => 'Ray-Ban', 'slug' => 'ray-ban', 'is_active' => true],
            ['name' => 'Rolex', 'slug' => 'rolex', 'is_active' => true],
            ['name' => 'Gucci', 'slug' => 'gucci', 'is_active' => true],
            ['name' => 'Lululemon', 'slug' => 'lululemon', 'is_active' => true],
            ['name' => 'Converse', 'slug' => 'converse', 'is_active' => true],
            ['name' => 'Calvin Klein', 'slug' => 'calvin-klein', 'is_active' => true],
            ['name' => 'Patagonia', 'slug' => 'patagonia', 'is_active' => true],
            ['name' => 'Michael Kors', 'slug' => 'michael-kors', 'is_active' => true],
            ['name' => 'Under Armour', 'slug' => 'under-armour', 'is_active' => true],
            ['name' => 'Polo Ralph Lauren', 'slug' => 'polo-ralph-lauren', 'is_active' => true],
            ['name' => 'Vans', 'slug' => 'vans', 'is_active' => true],
            
            // Home & Kitchen (27-41)
            ['name' => 'KitchenAid', 'slug' => 'kitchenaid', 'is_active' => true],
            ['name' => 'Ninja', 'slug' => 'ninja', 'is_active' => true],
            ['name' => 'All-Clad', 'slug' => 'all-clad', 'is_active' => true],
            ['name' => 'Vitamix', 'slug' => 'vitamix', 'is_active' => true],
            ['name' => 'Cuisinart', 'slug' => 'cuisinart', 'is_active' => true],
            ['name' => 'Instant Pot', 'slug' => 'instant-pot', 'is_active' => true],
            ['name' => 'Breville', 'slug' => 'breville', 'is_active' => true],
            ['name' => 'Lodge', 'slug' => 'lodge', 'is_active' => true],
            ['name' => 'OXO', 'slug' => 'oxo', 'is_active' => true],
            ['name' => 'Zwilling', 'slug' => 'zwilling', 'is_active' => true],
            ['name' => 'Keurig', 'slug' => 'keurig', 'is_active' => true],
            ['name' => 'Crock-Pot', 'slug' => 'crock-pot', 'is_active' => true],
            ['name' => 'Pyrex', 'slug' => 'pyrex', 'is_active' => true],
            ['name' => 'Rubbermaid', 'slug' => 'rubbermaid', 'is_active' => true],
            ['name' => 'Hamilton Beach', 'slug' => 'hamilton-beach', 'is_active' => true],
            
            // Beauty (42-56)
            ['name' => 'Dyson', 'slug' => 'dyson', 'is_active' => true],
            ['name' => 'La Mer', 'slug' => 'la-mer', 'is_active' => true],
            ['name' => 'Charlotte Tilbury', 'slug' => 'charlotte-tilbury', 'is_active' => true],
            ['name' => 'Olaplex', 'slug' => 'olaplex', 'is_active' => true],
            ['name' => 'Drunk Elephant', 'slug' => 'drunk-elephant', 'is_active' => true],
            ['name' => 'Chanel', 'slug' => 'chanel', 'is_active' => true],
            ['name' => 'Anastasia Beverly Hills', 'slug' => 'anastasia-beverly-hills', 'is_active' => true],
            ['name' => 'Shark', 'slug' => 'shark', 'is_active' => true],
            ['name' => 'Tatcha', 'slug' => 'tatcha', 'is_active' => true],
            ['name' => 'GHD', 'slug' => 'ghd', 'is_active' => true],
            ['name' => 'Fenty Beauty', 'slug' => 'fenty-beauty', 'is_active' => true],
            ['name' => 'Kylie Cosmetics', 'slug' => 'kylie-cosmetics', 'is_active' => true],
            ['name' => 'Sunday Riley', 'slug' => 'sunday-riley', 'is_active' => true],
            ['name' => 'Morphe', 'slug' => 'morphe', 'is_active' => true],
            ['name' => 'The Ordinary', 'slug' => 'the-ordinary', 'is_active' => true],
            
            // Sports (57-69)
            ['name' => 'Peloton', 'slug' => 'peloton', 'is_active' => true],
            ['name' => 'Bowflex', 'slug' => 'bowflex', 'is_active' => true],
            ['name' => 'Wilson', 'slug' => 'wilson', 'is_active' => true],
            ['name' => 'Callaway', 'slug' => 'callaway', 'is_active' => true],
            ['name' => 'YETI', 'slug' => 'yeti', 'is_active' => true],
            ['name' => 'Garmin', 'slug' => 'garmin', 'is_active' => true],
            ['name' => 'Rawlings', 'slug' => 'rawlings', 'is_active' => true],
            ['name' => 'Bauer', 'slug' => 'bauer', 'is_active' => true],
            ['name' => 'Rogue', 'slug' => 'rogue', 'is_active' => true],
            ['name' => 'Brooks', 'slug' => 'brooks', 'is_active' => true],
            ['name' => 'Spalding', 'slug' => 'spalding', 'is_active' => true],
            ['name' => 'Titleist', 'slug' => 'titleist', 'is_active' => true],
            ['name' => 'Hydro Flask', 'slug' => 'hydro-flask', 'is_active' => true],
            
            // Books (70-84)
            ['name' => 'Simon & Schuster', 'slug' => 'simon-schuster', 'is_active' => true],
            ['name' => 'Penguin Random House', 'slug' => 'penguin-random-house', 'is_active' => true],
            ['name' => 'Entangled Publishing', 'slug' => 'entangled-publishing', 'is_active' => true],
            ['name' => 'Atria Books', 'slug' => 'atria-books', 'is_active' => true],
            ['name' => 'Bloomsbury', 'slug' => 'bloomsbury', 'is_active' => true],
            ['name' => 'Celadon Books', 'slug' => 'celadon-books', 'is_active' => true],
            ['name' => 'Houghton Mifflin', 'slug' => 'houghton-mifflin', 'is_active' => true],
            ['name' => 'Scholastic', 'slug' => 'scholastic', 'is_active' => true],
            ['name' => 'Ace Books', 'slug' => 'ace-books', 'is_active' => true],
            ['name' => 'Viking Press', 'slug' => 'viking-press', 'is_active' => true],
            ['name' => 'Ballantine Books', 'slug' => 'ballantine-books', 'is_active' => true],
            ['name' => 'Penguin Books', 'slug' => 'penguin-books', 'is_active' => true],
            ['name' => 'HarperCollins', 'slug' => 'harpercollins', 'is_active' => true],
            ['name' => 'HarperOne', 'slug' => 'harperone', 'is_active' => true],
            ['name' => 'G.P. Putnam\'s Sons', 'slug' => 'gp-putnams-sons', 'is_active' => true],
        ];

        foreach ($brands as $brand) {
            Brand::firstOrCreate(
                ['slug' => $brand['slug']],
                $brand
            );
        }

        // Run the product seeder only if it exists
        if (class_exists(ProductSeeder::class)) {
            $this->call(ProductSeeder::class);
        }
    }
}