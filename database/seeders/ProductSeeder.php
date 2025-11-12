<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = $this->getSampleProducts();
        
        foreach ($products as $productData) {
            // Check if product already exists to avoid duplicates
            $existingProduct = Product::where('slug', $productData['slug'])->first();
            if (!$existingProduct) {
                Product::create($productData);
            }
        }
    }

    private function getSampleProducts()
    {
        return [
            // ELECTRONICS - 15 products
            [
                'name' => 'iPhone 15 Pro Max',
                'slug' => 'iphone-15-pro-max',
                'description' => 'Latest iPhone with A17 Pro chip, titanium design, and advanced camera system.',
                'price' => 1199.99,
                'compare_price' => 1299.99,
                'category_id' => 1,
                'brand_id' => 1,
                'is_visible' => true,
                'sku' => 'IP15PM256'
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra',
                'slug' => 'samsung-galaxy-s24-ultra',
                'description' => 'Powerful Android smartphone with S Pen, 200MP camera, and Snapdragon 8 Gen 3.',
                'price' => 1099.99,
                'compare_price' => 1199.99,
                'category_id' => 1,
                'brand_id' => 2,
                'is_visible' => true,
                'sku' => 'SGS24U512'
            ],
            [
                'name' => 'Sony WH-1000XM5 Headphones',
                'slug' => 'sony-wh-1000xm5-headphones',
                'description' => 'Industry-leading noise canceling wireless headphones with 30-hour battery.',
                'price' => 399.99,
                'compare_price' => 449.99,
                'category_id' => 1,
                'brand_id' => 3,
                'is_visible' => true,
                'sku' => 'SONYWHXM5'
            ],
            [
                'name' => 'MacBook Air M3',
                'slug' => 'macbook-air-m3',
                'description' => 'Lightweight laptop with M3 chip, 15-inch Liquid Retina display, and 18-hour battery.',
                'price' => 1299.99,
                'compare_price' => 1399.99,
                'category_id' => 1,
                'brand_id' => 1,
                'is_visible' => true,
                'sku' => 'MBAM315'
            ],
            [
                'name' => 'iPad Pro 12.9" M2',
                'slug' => 'ipad-pro-12-9-m2',
                'description' => 'Professional tablet with M2 chip, Liquid Retina XDR display, and Apple Pencil support.',
                'price' => 1099.99,
                'compare_price' => 1199.99,
                'category_id' => 1,
                'brand_id' => 1,
                'is_visible' => true,
                'sku' => 'IPADPROM2'
            ],
            [
                'name' => 'Samsung 85" QLED 4K TV',
                'slug' => 'samsung-85-qled-4k-tv',
                'description' => 'Massive 85-inch QLED 4K smart TV with Quantum HDR and Alexa built-in.',
                'price' => 1999.99,
                'compare_price' => 2499.99,
                'category_id' => 1,
                'brand_id' => 2,
                'is_visible' => true,
                'sku' => 'SAM85QLED'
            ],
            [
                'name' => 'PlayStation 5 Console',
                'slug' => 'playstation-5-console',
                'description' => 'Next-gen gaming console with 4K/120fps support and ultra-high speed SSD.',
                'price' => 499.99,
                'compare_price' => 549.99,
                'category_id' => 1,
                'brand_id' => 4,
                'is_visible' => true,
                'sku' => 'PS5CONSOLE'
            ],
            [
                'name' => 'Nintendo Switch OLED',
                'slug' => 'nintendo-switch-oled',
                'description' => 'Hybrid gaming console with 7-inch OLED screen and enhanced audio.',
                'price' => 349.99,
                'compare_price' => 399.99,
                'category_id' => 1,
                'brand_id' => 5,
                'is_visible' => true,
                'sku' => 'NSWOLED'
            ],
            [
                'name' => 'Apple Watch Series 9',
                'slug' => 'apple-watch-series-9',
                'description' => 'Advanced smartwatch with S9 chip, Always-On display, and health monitoring.',
                'price' => 399.99,
                'compare_price' => 429.99,
                'category_id' => 1,
                'brand_id' => 1,
                'is_visible' => true,
                'sku' => 'AWS945MM'
            ],
            [
                'name' => 'DJI Mini 3 Pro Drone',
                'slug' => 'dji-mini-3-pro-drone',
                'description' => 'Compact drone with 4K/60fps video, 48MP photos, and 34-minute flight time.',
                'price' => 759.99,
                'compare_price' => 899.99,
                'category_id' => 1,
                'brand_id' => 6,
                'is_visible' => true,
                'sku' => 'DJIM3PRO'
            ],
            [
                'name' => 'Bose QuietComfort Earbuds II',
                'slug' => 'bose-quietcomfort-earbuds-ii',
                'description' => 'True wireless earbuds with world-class noise cancellation and custom-fit comfort.',
                'price' => 279.99,
                'compare_price' => 299.99,
                'category_id' => 1,
                'brand_id' => 7,
                'is_visible' => true,
                'sku' => 'BOSEQC2'
            ],
            [
                'name' => 'Canon EOS R5 Camera',
                'slug' => 'canon-eos-r5-camera',
                'description' => 'Full-frame mirrorless camera with 45MP, 8K video, and in-body stabilization.',
                'price' => 3899.99,
                'compare_price' => 4299.99,
                'category_id' => 1,
                'brand_id' => 8,
                'is_visible' => true,
                'sku' => 'CANONEOSR5'
            ],
            [
                'name' => 'LG UltraWide Monitor 34"',
                'slug' => 'lg-ultrawide-monitor-34',
                'description' => '34-inch curved UltraWide QHD monitor with USB-C connectivity and HDR10.',
                'price' => 499.99,
                'compare_price' => 649.99,
                'category_id' => 1,
                'brand_id' => 9,
                'is_visible' => true,
                'sku' => 'LG34UW'
            ],
            [
                'name' => 'Microsoft Surface Laptop 5',
                'slug' => 'microsoft-surface-laptop-5',
                'description' => 'Sleek laptop with 13.5" touchscreen, Intel Core i7, and Windows 11.',
                'price' => 1299.99,
                'compare_price' => 1399.99,
                'category_id' => 1,
                'brand_id' => 10,
                'is_visible' => true,
                'sku' => 'MSLAP5I7'
            ],
            [
                'name' => 'GoPro HERO12 Black',
                'slug' => 'gopro-hero12-black',
                'description' => 'Action camera with 5.3K video, HyperSmooth 6.0 stabilization, and waterproof design.',
                'price' => 399.99,
                'compare_price' => 449.99,
                'category_id' => 1,
                'brand_id' => 11,
                'is_visible' => true,
                'sku' => 'GPH12BLK'
            ],

            // FASHION - 15 products
            [
                'name' => 'Nike Air Jordan 1 Retro',
                'slug' => 'nike-air-jordan-1-retro',
                'description' => 'Classic basketball sneakers with original colorway and premium leather construction.',
                'price' => 180.99,
                'compare_price' => 220.99,
                'category_id' => 2,
                'brand_id' => 12,
                'is_visible' => true,
                'sku' => 'NIKEAJ1RT'
            ],
            [
                'name' => 'Adidas Ultraboost 22',
                'slug' => 'adidas-ultraboost-22',
                'description' => 'Running shoes with Boost midsole technology and Primeknit upper for comfort.',
                'price' => 189.99,
                'compare_price' => 209.99,
                'category_id' => 2,
                'brand_id' => 13,
                'is_visible' => true,
                'sku' => 'ADIDUB22'
            ],
            [
                'name' => 'Levi\'s 501 Original Jeans',
                'slug' => 'levis-501-original-jeans',
                'description' => 'Classic straight-fit jeans in rigid denim with button fly and iconic red tab.',
                'price' => 89.99,
                'compare_price' => 98.99,
                'category_id' => 2,
                'brand_id' => 14,
                'is_visible' => true,
                'sku' => 'LEVI501BL'
            ],
            [
                'name' => 'The North Face Nuptse Jacket',
                'slug' => 'north-face-nuptse-jacket',
                'description' => 'Iconic puffer jacket with 700-fill down insulation and water-resistant finish.',
                'price' => 299.99,
                'compare_price' => 349.99,
                'category_id' => 2,
                'brand_id' => 15,
                'is_visible' => true,
                'sku' => 'TNFNUPTSE'
            ],
            [
                'name' => 'Ray-Ban Aviator Classic',
                'slug' => 'ray-ban-aviator-classic',
                'description' => 'Timeless aviator sunglasses with G-15 lenses and metal frame.',
                'price' => 159.99,
                'compare_price' => 189.99,
                'category_id' => 2,
                'brand_id' => 16,
                'is_visible' => true,
                'sku' => 'RBAVIATOR'
            ],
            [
                'name' => 'Rolex Submariner Date',
                'slug' => 'rolex-submariner-date',
                'description' => 'Luxury diving watch with Oystersteel case, black dial, and date function.',
                'price' => 8999.99,
                'compare_price' => 9500.99,
                'category_id' => 2,
                'brand_id' => 17,
                'is_visible' => true,
                'sku' => 'ROLEXSUB'
            ],
            [
                'name' => 'Gucci GG Marmont Bag',
                'slug' => 'gucci-gg-marmont-bag',
                'description' => 'Matelassé leather shoulder bag with double G hardware and chain strap.',
                'price' => 2490.99,
                'compare_price' => 2790.99,
                'category_id' => 2,
                'brand_id' => 18,
                'is_visible' => true,
                'sku' => 'GUCCIGGBG'
            ],
            [
                'name' => 'Lululemon Align Pant',
                'slug' => 'lululemon-align-pant',
                'description' => 'Butter-soft yoga pants with Nulu fabric and high-rise waistband.',
                'price' => 98.99,
                'compare_price' => 118.99,
                'category_id' => 2,
                'brand_id' => 19,
                'is_visible' => true,
                'sku' => 'LULUALIGN'
            ],
            [
                'name' => 'Converse Chuck Taylor All Star',
                'slug' => 'converse-chuck-taylor-all-star',
                'description' => 'Classic high-top canvas sneakers with rubber toe cap and ankle patch.',
                'price' => 59.99,
                'compare_price' => 65.99,
                'category_id' => 2,
                'brand_id' => 20,
                'is_visible' => true,
                'sku' => 'CONVCHUCK'
            ],
            [
                'name' => 'Calvin Klein Modern Cotton Bralette',
                'slug' => 'calvin-klein-modern-cotton-bralette',
                'description' => 'Comfortable cotton bralette with logo waistband and stretch fabric.',
                'price' => 39.99,
                'compare_price' => 49.99,
                'category_id' => 2,
                'brand_id' => 21,
                'is_visible' => true,
                'sku' => 'CKCOTBRAL'
            ],
            [
                'name' => 'Patagonia Better Sweater Fleece',
                'slug' => 'patagonia-better-sweater-fleece',
                'description' => 'Mid-weight fleece jacket with sweater-knit face and zippered pockets.',
                'price' => 139.99,
                'compare_price' => 159.99,
                'category_id' => 2,
                'brand_id' => 22,
                'is_visible' => true,
                'sku' => 'PATSWEAT'
            ],
            [
                'name' => 'Michael Kors Tote Bag',
                'slug' => 'michael-kors-tote-bag',
                'description' => 'Large leather tote with gold-tone hardware and spacious interior.',
                'price' => 298.99,
                'compare_price' => 350.99,
                'category_id' => 2,
                'brand_id' => 23,
                'is_visible' => true,
                'sku' => 'MKTOTEBG'
            ],
            [
                'name' => 'Under Armour Sportstyle Shorts',
                'slug' => 'under-armour-sportstyle-shorts',
                'description' => 'Athletic shorts with moisture-wicking fabric and built-in liner.',
                'price' => 34.99,
                'compare_price' => 44.99,
                'category_id' => 2,
                'brand_id' => 24,
                'is_visible' => true,
                'sku' => 'UASHORTS'
            ],
            [
                'name' => 'Polo Ralph Lauren Oxford Shirt',
                'slug' => 'polo-ralph-lauren-oxford-shirt',
                'description' => 'Classic cotton oxford shirt with button-down collar and embroidered pony.',
                'price' => 98.99,
                'compare_price' => 125.99,
                'category_id' => 2,
                'brand_id' => 25,
                'is_visible' => true,
                'sku' => 'POLOOXFD'
            ],
            [
                'name' => 'Vans Old Skool Sneakers',
                'slug' => 'vans-old-skool-sneakers',
                'description' => 'Iconic skate shoes with durable canvas upper and signature side stripe.',
                'price' => 64.99,
                'compare_price' => 74.99,
                'category_id' => 2,
                'brand_id' => 26,
                'is_visible' => true,
                'sku' => 'VANSOLDSK'
            ],

            // HOME & KITCHEN - 15 products
            [
                'name' => 'KitchenAid Stand Mixer',
                'slug' => 'kitchenaid-stand-mixer',
                'description' => 'Professional 5-quart stand mixer with 10-speed control and tilt-head design.',
                'price' => 429.99,
                'compare_price' => 499.99,
                'category_id' => 3,
                'brand_id' => 27,
                'is_visible' => true,
                'sku' => 'KAMIXER5'
            ],
            [
                'name' => 'Ninja Foodi Pressure Cooker',
                'slug' => 'ninja-foodi-pressure-cooker',
                'description' => '8-quart multi-cooker that pressure cooks, air fries, bakes, and more.',
                'price' => 199.99,
                'compare_price' => 229.99,
                'category_id' => 3,
                'brand_id' => 28,
                'is_visible' => true,
                'sku' => 'NINJAFOOD'
            ],
            [
                'name' => 'All-Clad Stainless Steel Cookware Set',
                'slug' => 'all-clad-stainless-steel-cookware-set',
                'description' => '10-piece tri-ply stainless steel cookware set with even heat distribution.',
                'price' => 799.99,
                'compare_price' => 999.99,
                'category_id' => 3,
                'brand_id' => 29,
                'is_visible' => true,
                'sku' => 'ALLCLAD10'
            ],
            [
                'name' => 'Vitamix Professional Blender',
                'slug' => 'vitamix-professional-blender',
                'description' => 'High-performance blender with 64-ounce container and variable speed control.',
                'price' => 449.99,
                'compare_price' => 529.99,
                'category_id' => 3,
                'brand_id' => 30,
                'is_visible' => true,
                'sku' => 'VITAMIX750'
            ],
            [
                'name' => 'Cuisinart Food Processor',
                'slug' => 'cuisinart-food-processor',
                'description' => '14-cup food processor with stainless steel blades and multiple discs.',
                'price' => 199.99,
                'compare_price' => 249.99,
                'category_id' => 3,
                'brand_id' => 31,
                'is_visible' => true,
                'sku' => 'CUISIFP14'
            ],
            [
                'name' => 'Instant Pot Duo Plus',
                'slug' => 'instant-pot-duo-plus',
                'description' => '9-in-1 multi-use pressure cooker with yogurt maker and sterilizer functions.',
                'price' => 129.99,
                'compare_price' => 149.99,
                'category_id' => 3,
                'brand_id' => 32,
                'is_visible' => true,
                'sku' => 'INSTPOT9'
            ],
            [
                'name' => 'Breville Barista Express',
                'slug' => 'breville-barista-express',
                'description' => 'Espresso machine with built-in grinder and steam wand for latte art.',
                'price' => 699.99,
                'compare_price' => 799.99,
                'category_id' => 3,
                'brand_id' => 33,
                'is_visible' => true,
                'sku' => 'BREVBAREX'
            ],
            [
                'name' => 'Lodge Cast Iron Skillet',
                'slug' => 'lodge-cast-iron-skillet',
                'description' => 'Pre-seasoned 12-inch cast iron skillet for even heating and versatile cooking.',
                'price' => 29.99,
                'compare_price' => 39.99,
                'category_id' => 3,
                'brand_id' => 34,
                'is_visible' => true,
                'sku' => 'LODGESK12'
            ],
            [
                'name' => 'OXO Good Grips Utensil Set',
                'slug' => 'oxo-good-grips-utensil-set',
                'description' => '15-piece kitchen utensil set with comfortable non-slip handles.',
                'price' => 89.99,
                'compare_price' => 109.99,
                'category_id' => 3,
                'brand_id' => 35,
                'is_visible' => true,
                'sku' => 'OXOUTIL15'
            ],
            [
                'name' => 'Zwilling Knife Block Set',
                'slug' => 'zwilling-knife-block-set',
                'description' => '18-piece professional knife set with natural acacia wood block.',
                'price' => 299.99,
                'compare_price' => 399.99,
                'category_id' => 3,
                'brand_id' => 36,
                'is_visible' => true,
                'sku' => 'ZWILLKN18'
            ],
            [
                'name' => 'Keurig K-Elite Coffee Maker',
                'slug' => 'keurig-k-elite-coffee-maker',
                'description' => 'Single-serve coffee maker with strong brew setting and iced coffee function.',
                'price' => 179.99,
                'compare_price' => 199.99,
                'category_id' => 3,
                'brand_id' => 37,
                'is_visible' => true,
                'sku' => 'KEURIGKEL'
            ],
            [
                'name' => 'Crock-Pot Slow Cooker',
                'slug' => 'crock-pot-slow-cooker',
                'description' => '7-quart programmable slow cooker with digital timer and warm setting.',
                'price' => 49.99,
                'compare_price' => 69.99,
                'category_id' => 3,
                'brand_id' => 38,
                'is_visible' => true,
                'sku' => 'CROCKPOT7'
            ],
            [
                'name' => 'Pyrex Glass Storage Set',
                'slug' => 'pyrex-glass-storage-set',
                'description' => '18-piece glass food storage containers with plastic lids for leftovers.',
                'price' => 39.99,
                'compare_price' => 49.99,
                'category_id' => 3,
                'brand_id' => 39,
                'is_visible' => true,
                'sku' => 'PYREXST18'
            ],
            [
                'name' => 'Rubbermaid Brilliance Containers',
                'slug' => 'rubbermaid-brilliance-containers',
                'description' => '10-piece BPA-free plastic food storage set with leak-proof lids.',
                'price' => 24.99,
                'compare_price' => 34.99,
                'category_id' => 3,
                'brand_id' => 40,
                'is_visible' => true,
                'sku' => 'RUBBERB10'
            ],
            [
                'name' => 'Hamilton Beach Toaster Oven',
                'slug' => 'hamilton-beach-toaster-oven',
                'description' => '6-slice toaster oven with convection cooking and pizza setting.',
                'price' => 79.99,
                'compare_price' => 99.99,
                'category_id' => 3,
                'brand_id' => 41,
                'is_visible' => true,
                'sku' => 'HAMTOAST6'
            ],

            // BEAUTY - 15 products
            [
                'name' => 'Dyson Supersonic Hair Dryer',
                'slug' => 'dyson-supersonic-hair-dryer',
                'description' => 'Intelligent hair dryer with digital motor and heat protection technology.',
                'price' => 429.99,
                'compare_price' => 499.99,
                'category_id' => 4,
                'brand_id' => 42,
                'is_visible' => true,
                'sku' => 'DYSONHAIR'
            ],
            [
                'name' => 'La Mer Crème de la Mer',
                'slug' => 'la-mer-creme-de-la-mer',
                'description' => 'Luxury moisturizing cream with Miracle Broth™ for intense hydration.',
                'price' => 185.99,
                'compare_price' => 220.99,
                'category_id' => 4,
                'brand_id' => 43,
                'is_visible' => true,
                'sku' => 'LAMERCREM'
            ],
            [
                'name' => 'Charlotte Tilbury Pillow Talk Lip Kit',
                'slug' => 'charlotte-tilbury-pillow-talk-lip-kit',
                'description' => 'Iconic nude pink lip liner and lipstick set for perfect lips.',
                'price' => 54.99,
                'compare_price' => 65.99,
                'category_id' => 4,
                'brand_id' => 44,
                'is_visible' => true,
                'sku' => 'CTPILLOW'
            ],
            [
                'name' => 'Olaplex Hair Repair Kit',
                'slug' => 'olaplex-hair-repair-kit',
                'description' => '3-step bond building system for damaged and compromised hair.',
                'price' => 84.99,
                'compare_price' => 99.99,
                'category_id' => 4,
                'brand_id' => 45,
                'is_visible' => true,
                'sku' => 'OLAPLEX3'
            ],
            [
                'name' => 'Drunk Elephant Skincare Set',
                'slug' => 'drunk-elephant-skincare-set',
                'description' => 'Best-selling skincare routine with T.L.C. Framboos and Protini Polypeptide.',
                'price' => 118.99,
                'compare_price' => 145.99,
                'category_id' => 4,
                'brand_id' => 46,
                'is_visible' => true,
                'sku' => 'DESKINCARE'
            ],
            [
                'name' => 'Chanel Coco Mademoiselle',
                'slug' => 'chanel-coco-mademoiselle',
                'description' => 'Fresh oriental fragrance with orange, jasmine, and patchouli notes.',
                'price' => 135.99,
                'compare_price' => 155.99,
                'category_id' => 4,
                'brand_id' => 47,
                'is_visible' => true,
                'sku' => 'CHANELCM'
            ],
            [
                'name' => 'Anastasia Beverly Hills Palette',
                'slug' => 'anastasia-beverly-hills-palette',
                'description' => 'Modern Renaissance eyeshadow palette with 14 velvety matte and metallic shades.',
                'price' => 45.99,
                'compare_price' => 55.99,
                'category_id' => 4,
                'brand_id' => 48,
                'is_visible' => true,
                'sku' => 'ABHRENAIS'
            ],
            [
                'name' => 'Shark FlexStyle Air Styler',
                'slug' => 'shark-flexstyle-air-styler',
                'description' => '5-in-1 convertible styling system for drying, curling, and waving hair.',
                'price' => 299.99,
                'compare_price' => 349.99,
                'category_id' => 4,
                'brand_id' => 49,
                'is_visible' => true,
                'sku' => 'SHARKFLEX'
            ],
            [
                'name' => 'Tatcha The Silk Cream',
                'slug' => 'tatcha-the-silk-cream',
                'description' => 'Hydrating anti-aging moisturizer with silk extracts and Hadasei-3.',
                'price' => 88.99,
                'compare_price' => 105.99,
                'category_id' => 4,
                'brand_id' => 50,
                'is_visible' => true,
                'sku' => 'TATCHASILK'
            ],
            [
                'name' => 'GHD Platinum+ Styler',
                'slug' => 'ghd-platinum-styler',
                'description' => 'Professional hair straightener with predictive technology and universal voltage.',
                'price' => 279.99,
                'compare_price' => 319.99,
                'category_id' => 4,
                'brand_id' => 51,
                'is_visible' => true,
                'sku' => 'GHDPROST'
            ],
            [
                'name' => 'Fenty Beauty Pro Filt\'r Foundation',
                'slug' => 'fenty-beauty-pro-filtr-foundation',
                'description' => 'Soft matte longwear foundation with climate adaptive technology.',
                'price' => 38.99,
                'compare_price' => 45.99,
                'category_id' => 4,
                'brand_id' => 52,
                'is_visible' => true,
                'sku' => 'FENTYFOUND'
            ],
            [
                'name' => 'Kylie Cosmetics Lip Kit',
                'slug' => 'kylie-cosmetics-lip-kit',
                'description' => 'Matte liquid lipstick and lip liner duo in various shades.',
                'price' => 29.99,
                'compare_price' => 36.99,
                'category_id' => 4,
                'brand_id' => 53,
                'is_visible' => true,
                'sku' => 'KYLIELIPK'
            ],
            [
                'name' => 'Sunday Riley Good Genes',
                'slug' => 'sunday-riley-good-genes',
                'description' => 'Lactic acid treatment for brighter, smoother, and more even-looking skin.',
                'price' => 85.99,
                'compare_price' => 105.99,
                'category_id' => 4,
                'brand_id' => 54,
                'is_visible' => true,
                'sku' => 'SRGOODGEN'
            ],
            [
                'name' => 'Morphe 35 Palette',
                'slug' => 'morphe-35-palette',
                'description' => '35-color eyeshadow palette with matte and shimmer finishes.',
                'price' => 25.99,
                'compare_price' => 32.99,
                'category_id' => 4,
                'brand_id' => 55,
                'is_visible' => true,
                'sku' => 'MORPHE35'
            ],
            [
                'name' => 'The Ordinary Niacinamide Serum',
                'slug' => 'the-ordinary-niacinamide-serum',
                'description' => '10% niacinamide + 1% zinc serum for blemish-prone and congested skin.',
                'price' => 5.99,
                'compare_price' => 8.99,
                'category_id' => 4,
                'brand_id' => 56,
                'is_visible' => true,
                'sku' => 'ORDNIACIN'
            ],

            // SPORTS - 15 products
            [
                'name' => 'Peloton Bike+',
                'slug' => 'peloton-bike-plus',
                'description' => 'Connected fitness bike with rotating screen and auto-follow resistance.',
                'price' => 2495.99,
                'compare_price' => 2695.99,
                'category_id' => 5,
                'brand_id' => 57,
                'is_visible' => true,
                'sku' => 'PELOTONBP'
            ],
            [
                'name' => 'Bowflex SelectTech Dumbbells',
                'slug' => 'bowflex-selecttech-dumbbells',
                'description' => 'Adjustable dumbbells from 5 to 52.5 pounds with dial system.',
                'price' => 399.99,
                'compare_price' => 499.99,
                'category_id' => 5,
                'brand_id' => 58,
                'is_visible' => true,
                'sku' => 'BOWFLEXDB'
            ],
            [
                'name' => 'Wilson Evolution Basketball',
                'slug' => 'wilson-evolution-basketball',
                'description' => 'Official game ball for many high school associations with superior grip.',
                'price' => 69.99,
                'compare_price' => 79.99,
                'category_id' => 5,
                'brand_id' => 59,
                'is_visible' => true,
                'sku' => 'WILSONEVO'
            ],
            [
                'name' => 'Callaway Rogue Driver',
                'slug' => 'callaway-rogue-driver',
                'description' => 'Golf driver with Jailbreak Technology and Triaxial Carbon Crown.',
                'price' => 299.99,
                'compare_price' => 399.99,
                'category_id' => 5,
                'brand_id' => 60,
                'is_visible' => true,
                'sku' => 'CALLAWAYR'
            ],
            [
                'name' => 'YETI Tundra Cooler',
                'slug' => 'yeti-tundra-cooler',
                'description' => '75-quart rotomolded cooler with PermaFrost insulation and T-Rex lid.',
                'price' => 449.99,
                'compare_price' => 499.99,
                'category_id' => 5,
                'brand_id' => 61,
                'is_visible' => true,
                'sku' => 'YETITUN75'
            ],
            [
                'name' => 'Garmin Fenix 7 Smartwatch',
                'slug' => 'garmin-fenix-7-smartwatch',
                'description' => 'Multisport GPS watch with solar charging and advanced training metrics.',
                'price' => 699.99,
                'compare_price' => 799.99,
                'category_id' => 5,
                'brand_id' => 62,
                'is_visible' => true,
                'sku' => 'GARMINF7'
            ],
            [
                'name' => 'Rawlings Heart of the Hide Glove',
                'slug' => 'rawlings-heart-of-the-hide-glove',
                'description' => 'Professional-grade baseball glove made from premium steerhide leather.',
                'price' => 299.99,
                'compare_price' => 349.99,
                'category_id' => 5,
                'brand_id' => 63,
                'is_visible' => true,
                'sku' => 'RAWLHOTH'
            ],
            [
                'name' => 'Bauer Vapor Ice Skates',
                'slug' => 'bauer-vapor-ice-skates',
                'description' => 'Performance hockey skates with Curv Composite and Tuuk Lightspeed Edge.',
                'price' => 899.99,
                'compare_price' => 999.99,
                'category_id' => 5,
                'brand_id' => 64,
                'is_visible' => true,
                'sku' => 'BAUERVAPR'
            ],
            [
                'name' => 'Rogue Ohio Power Bar',
                'slug' => 'rogue-ohio-power-bar',
                'description' => 'Powerlifting barbell with 205,000 PSI tensile strength and aggressive knurling.',
                'price' => 285.99,
                'compare_price' => 325.99,
                'category_id' => 5,
                'brand_id' => 65,
                'is_visible' => true,
                'sku' => 'ROGUEOHIO'
            ],
            [
                'name' => 'Brooks Ghost Running Shoes',
                'slug' => 'brooks-ghost-running-shoes',
                'description' => 'Neutral running shoes with DNA LOFT cushioning and segmented crash pad.',
                'price' => 139.99,
                'compare_price' => 149.99,
                'category_id' => 5,
                'brand_id' => 66,
                'is_visible' => true,
                'sku' => 'BROOKSGST'
            ],
            [
                'name' => 'Spalding NBA Street Basketball',
                'slug' => 'spalding-nba-street-basketball',
                'description' => 'Outdoor basketball with durable rubber cover and deep channel design.',
                'price' => 29.99,
                'compare_price' => 39.99,
                'category_id' => 5,
                'brand_id' => 67,
                'is_visible' => true,
                'sku' => 'SPALDSTR'
            ],
            [
                'name' => 'Titleist Pro V1 Golf Balls',
                'slug' => 'titleist-pro-v1-golf-balls',
                'description' => 'Premium golf balls with spherically-tiled 388 tetrahedral dimple design.',
                'price' => 49.99,
                'compare_price' => 59.99,
                'category_id' => 5,
                'brand_id' => 68,
                'is_visible' => true,
                'sku' => 'TITLEPROV'
            ],
            [
                'name' => 'Under Armour HeatGear Shirt',
                'slug' => 'under-armour-heatgear-shirt',
                'description' => 'Moisture-wicking athletic shirt with UPF 30+ and anti-odor technology.',
                'price' => 24.99,
                'compare_price' => 34.99,
                'category_id' => 5,
                'brand_id' => 24,
                'is_visible' => true,
                'sku' => 'UAHEATSH'
            ],
            [
                'name' => 'Nike Dri-FIT Running Shorts',
                'slug' => 'nike-dri-fit-running-shorts',
                'description' => 'Lightweight running shorts with built-in liner and zippered pocket.',
                'price' => 45.99,
                'compare_price' => 55.99,
                'category_id' => 5,
                'brand_id' => 12,
                'is_visible' => true,
                'sku' => 'NIKEDFSH'
            ],
            [
                'name' => 'Hydro Flask Water Bottle',
                'slug' => 'hydro-flask-water-bottle',
                'description' => '32oz insulated stainless steel water bottle with TempShield technology.',
                'price' => 44.99,
                'compare_price' => 49.99,
                'category_id' => 5,
                'brand_id' => 69,
                'is_visible' => true,
                'sku' => 'HYDROFL32'
            ],

            // BOOKS - 15 products
            [
                'name' => 'The Seven Husbands of Evelyn Hugo',
                'slug' => 'the-seven-husbands-of-evelyn-hugo',
                'description' => 'Aging Hollywood icon Evelyn Hugo tells her life story to unknown journalist Monique Grant.',
                'price' => 16.99,
                'compare_price' => 19.99,
                'category_id' => 6,
                'brand_id' => 70,
                'is_visible' => true,
                'sku' => 'BOOK7HUSB'
            ],
            [
                'name' => 'Atomic Habits by James Clear',
                'slug' => 'atomic-habits-by-james-clear',
                'description' => 'Tiny changes, remarkable results - proven framework for building good habits.',
                'price' => 13.99,
                'compare_price' => 16.99,
                'category_id' => 6,
                'brand_id' => 71,
                'is_visible' => true,
                'sku' => 'BOOKATOMIC'
            ],
            [
                'name' => 'Fourth Wing by Rebecca Yarros',
                'slug' => 'fourth-wing-by-rebecca-yarros',
                'description' => 'Dragon riders of Navarre face deadly challenges in this fantasy romance.',
                'price' => 14.99,
                'compare_price' => 18.99,
                'category_id' => 6,
                'brand_id' => 72,
                'is_visible' => true,
                'sku' => 'BOOK4WING'
            ],
            [
                'name' => 'It Ends With Us by Colleen Hoover',
                'slug' => 'it-ends-with-us-by-colleen-hoover',
                'description' => 'Lily Bloom falls for neurosurgeon Ryle Kincaid in this emotional romance.',
                'price' => 11.99,
                'compare_price' => 14.99,
                'category_id' => 6,
                'brand_id' => 73,
                'is_visible' => true,
                'sku' => 'BOOKITENDS'
            ],
            [
                'name' => 'A Court of Thorns and Roses',
                'slug' => 'a-court-of-thorns-and-roses',
                'description' => 'Feyre is taken to magical kingdom after killing a wolf in the woods.',
                'price' => 12.99,
                'compare_price' => 16.99,
                'category_id' => 6,
                'brand_id' => 74,
                'is_visible' => true,
                'sku' => 'BOOKACOTAR'
            ],
            [
                'name' => 'The Silent Patient by Alex Michaelides',
                'slug' => 'the-silent-patient-by-alex-michaelides',
                'description' => 'Psychological thriller about a woman who shoots her husband and stops speaking.',
                'price' => 9.99,
                'compare_price' => 12.99,
                'category_id' => 6,
                'brand_id' => 75,
                'is_visible' => true,
                'sku' => 'BOOKSILENT'
            ],
            [
                'name' => 'The Hobbit by J.R.R. Tolkien',
                'slug' => 'the-hobbit-by-jrr-tolkien',
                'description' => 'Bilbo Baggins embarks on unexpected journey to reclaim dwarf kingdom.',
                'price' => 10.99,
                'compare_price' => 13.99,
                'category_id' => 6,
                'brand_id' => 76,
                'is_visible' => true,
                'sku' => 'BOOKHOBBIT'
            ],
            [
                'name' => 'Harry Potter Complete Collection',
                'slug' => 'harry-potter-complete-collection',
                'description' => 'All seven books in the magical series about the boy who lived.',
                'price' => 89.99,
                'compare_price' => 119.99,
                'category_id' => 6,
                'brand_id' => 77,
                'is_visible' => true,
                'sku' => 'BOOKHPALL'
            ],
            [
                'name' => 'Dune by Frank Herbert',
                'slug' => 'dune-by-frank-herbert',
                'description' => 'Epic science fiction novel set on desert planet Arrakis with valuable spice.',
                'price' => 9.99,
                'compare_price' => 12.99,
                'category_id' => 6,
                'brand_id' => 78,
                'is_visible' => true,
                'sku' => 'BOOKDUNE'
            ],
            [
                'name' => 'The Midnight Library by Matt Haig',
                'slug' => 'the-midnight-library-by-matt-haig',
                'description' => 'Nora Seed finds library between life and death with infinite book possibilities.',
                'price' => 13.99,
                'compare_price' => 16.99,
                'category_id' => 6,
                'brand_id' => 79,
                'is_visible' => true,
                'sku' => 'BOOKMIDLIB'
            ],
            [
                'name' => 'Project Hail Mary by Andy Weir',
                'slug' => 'project-hail-mary-by-andy-weir',
                'description' => 'A lone astronaut must save Earth from astronomical catastrophe.',
                'price' => 14.99,
                'compare_price' => 18.99,
                'category_id' => 6,
                'brand_id' => 80,
                'is_visible' => true,
                'sku' => 'BOOKPHAILM'
            ],
            [
                'name' => 'The Thursday Murder Club',
                'slug' => 'the-thursday-murder-club',
                'description' => 'Four retirees in peaceful retirement village investigate unsolved murders.',
                'price' => 12.99,
                'compare_price' => 15.99,
                'category_id' => 6,
                'brand_id' => 81,
                'is_visible' => true,
                'sku' => 'BOOKTHUMUR'
            ],
            [
                'name' => 'Educated by Tara Westover',
                'slug' => 'educated-by-tara-westover',
                'description' => 'Memoir about growing up in survivalist family and pursuing education.',
                'price' => 11.99,
                'compare_price' => 14.99,
                'category_id' => 6,
                'brand_id' => 82,
                'is_visible' => true,
                'sku' => 'BOOKEDUCAT'
            ],
            [
                'name' => 'The Alchemist by Paulo Coelho',
                'slug' => 'the-alchemist-by-paulo-coelho',
                'description' => 'Shepherd boy Santiago travels from Spain to Egypt searching for treasure.',
                'price' => 8.99,
                'compare_price' => 11.99,
                'category_id' => 6,
                'brand_id' => 83,
                'is_visible' => true,
                'sku' => 'BOOKALCHEM'
            ],
            [
                'name' => 'Where the Crawdads Sing',
                'slug' => 'where-the-crawdads-sing',
                'description' => 'Kya Clark, the "Marsh Girl," becomes suspect in murder investigation.',
                'price' => 9.99,
                'compare_price' => 12.99,
                'category_id' => 6,
                'brand_id' => 84,
                'is_visible' => true,
                'sku' => 'BOOKCRAWD'
            ]
        ];
    }
}