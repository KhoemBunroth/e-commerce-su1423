<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class ProductImagesTableSeeder extends Seeder
{
    public function run()
    {
        // Clear existing product images
        ProductImage::truncate();

        $products = Product::all();

        foreach ($products as $product) {
            $imageUrls = $this->getProductImageUrls($product->slug, $product->name);
            
            // Add primary image
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $imageUrls['primary'],
                'is_primary' => true,
                'order' => 1,
                'alt_text' => $product->name,
            ]);

            // Add additional images if available
            if (isset($imageUrls['additional'])) {
                foreach ($imageUrls['additional'] as $index => $url) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $url,
                        'is_primary' => false,
                        'order' => $index + 2,
                        'alt_text' => $product->name . ' - View ' . ($index + 1),
                    ]);
                }
            }
        }
    }

    private function getProductImageUrls($slug, $name)
    {
        $imageUrls = [
            // ELECTRONICS (15 products)
            'iphone-15-pro-max' => [
                'primary' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'samsung-galaxy-s24-ultra' => [
                'primary' => 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'sony-wh-1000xm5-headphones' => [
                'primary' => 'https://images.unsplash.com/photo-1583394838336-acd977736f90?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'macbook-air-m3' => [
                'primary' => 'https://images.unsplash.com/photo-1541807084-5c52b6b3adef?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'ipad-pro-12-9-m2' => [
                'primary' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'samsung-85-qled-4k-tv' => [
                'primary' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'playstation-5-console' => [
                'primary' => 'https://images.unsplash.com/photo-1606813907291-d86efa9b94db?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'nintendo-switch-oled' => [
                'primary' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'apple-watch-series-9' => [
                'primary' => 'https://images.unsplash.com/photo-1551816230-ef5deaed4a26?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'dji-mini-3-pro-drone' => [
                'primary' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'bose-quietcomfort-earbuds-ii' => [
                'primary' => 'https://images.unsplash.com/photo-1606220945770-b5b6c2c55bf1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'canon-eos-r5-camera' => [
                'primary' => 'https://images.unsplash.com/photo-1502920917128-1aa500764cbd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'lg-ultrawide-monitor-34' => [
                'primary' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'microsoft-surface-laptop-5' => [
                'primary' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'gopro-hero12-black' => [
                'primary' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],

            // FASHION (15 products)
            'nike-air-jordan-1-retro' => [
                'primary' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'adidas-ultraboost-22' => [
                'primary' => 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'levis-501-original-jeans' => [
                'primary' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'north-face-nuptse-jacket' => [
                'primary' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'ray-ban-aviator-classic' => [
                'primary' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'rolex-submariner-date' => [
                'primary' => 'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'gucci-gg-marmont-bag' => [
                'primary' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'lululemon-align-pant' => [
                'primary' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'converse-chuck-taylor-all-star' => [
                'primary' => 'https://images.unsplash.com/photo-1449505278894-297fdb3edbc1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'calvin-klein-modern-cotton-bralette' => [
                'primary' => 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'patagonia-better-sweater-fleece' => [
                'primary' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'michael-kors-tote-bag' => [
                'primary' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'under-armour-sportstyle-shorts' => [
                'primary' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'polo-ralph-lauren-oxford-shirt' => [
                'primary' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'vans-old-skool-sneakers' => [
                'primary' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],

            // HOME & KITCHEN (15 products)
            'kitchenaid-stand-mixer' => [
                'primary' => 'https://images.unsplash.com/photo-1596176530529-78163a4f7af2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'ninja-foodi-pressure-cooker' => [
                'primary' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'all-clad-stainless-steel-cookware-set' => [
                'primary' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'vitamix-professional-blender' => [
                'primary' => 'https://images.unsplash.com/photo-1570222094114-d054a817e56b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'cuisinart-food-processor' => [
                'primary' => 'https://images.unsplash.com/photo-1570222094114-d054a817e56b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'instant-pot-duo-plus' => [
                'primary' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'breville-barista-express' => [
                'primary' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'lodge-cast-iron-skillet' => [
                'primary' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'oxo-good-grips-utensil-set' => [
                'primary' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'zwilling-knife-block-set' => [
                'primary' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'keurig-k-elite-coffee-maker' => [
                'primary' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'crock-pot-slow-cooker' => [
                'primary' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'pyrex-glass-storage-set' => [
                'primary' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'rubbermaid-brilliance-containers' => [
                'primary' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'hamilton-beach-toaster-oven' => [
                'primary' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],

            // BEAUTY (15 products)
            'dyson-supersonic-hair-dryer' => [
                'primary' => 'https://images.unsplash.com/photo-1522338140262-f46f5913618a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'la-mer-creme-de-la-mer' => [
                'primary' => 'https://images.unsplash.com/photo-1556228578-8c89e6adf883?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'charlotte-tilbury-pillow-talk-lip-kit' => [
                'primary' => 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'olaplex-hair-repair-kit' => [
                'primary' => 'https://images.unsplash.com/photo-1522338140262-f46f5913618a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'drunk-elephant-skincare-set' => [
                'primary' => 'https://images.unsplash.com/photo-1556228578-8c89e6adf883?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'chanel-coco-mademoiselle' => [
                'primary' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'anastasia-beverly-hills-palette' => [
                'primary' => 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'shark-flexstyle-air-styler' => [
                'primary' => 'https://images.unsplash.com/photo-1522338140262-f46f5913618a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'tatcha-the-silk-cream' => [
                'primary' => 'https://images.unsplash.com/photo-1556228578-8c89e6adf883?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'ghd-platinum-styler' => [
                'primary' => 'https://images.unsplash.com/photo-1522338140262-f46f5913618a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'fenty-beauty-pro-filtr-foundation' => [
                'primary' => 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'kylie-cosmetics-lip-kit' => [
                'primary' => 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'sunday-riley-good-genes' => [
                'primary' => 'https://images.unsplash.com/photo-1556228578-8c89e6adf883?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'morphe-35-palette' => [
                'primary' => 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'the-ordinary-niacinamide-serum' => [
                'primary' => 'https://images.unsplash.com/photo-1556228578-8c89e6adf883?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],

            // SPORTS (15 products)
            'peloton-bike-plus' => [
                'primary' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'bowflex-selecttech-dumbbells' => [
                'primary' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'wilson-evolution-basketball' => [
                'primary' => 'https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'callaway-rogue-driver' => [
                'primary' => 'https://images.unsplash.com/photo-1535131749006-b7f58c99034b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'yeti-tundra-cooler' => [
                'primary' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'garmin-fenix-7-smartwatch' => [
                'primary' => 'https://images.unsplash.com/photo-1551816230-ef5deaed4a26?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'rawlings-heart-of-the-hide-glove' => [
                'primary' => 'https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'bauer-vapor-ice-skates' => [
                'primary' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'rogue-ohio-power-bar' => [
                'primary' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'brooks-ghost-running-shoes' => [
                'primary' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'spalding-nba-street-basketball' => [
                'primary' => 'https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'titleist-pro-v1-golf-balls' => [
                'primary' => 'https://images.unsplash.com/photo-1535131749006-b7f58c99034b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'under-armour-heatgear-shirt' => [
                'primary' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'nike-dri-fit-running-shorts' => [
                'primary' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'hydro-flask-water-bottle' => [
                'primary' => 'https://images.unsplash.com/photo-1523362628745-0c100150b504?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],

            // BOOKS (15 products)
            'the-seven-husbands-of-evelyn-hugo' => [
                'primary' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'atomic-habits-by-james-clear' => [
                'primary' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'fourth-wing-by-rebecca-yarros' => [
                'primary' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'it-ends-with-us-by-colleen-hoover' => [
                'primary' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'a-court-of-thorns-and-roses' => [
                'primary' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'the-silent-patient-by-alex-michaelides' => [
                'primary' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'the-hobbit-by-jrr-tolkien' => [
                'primary' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'harry-potter-complete-collection' => [
                'primary' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'dune-by-frank-herbert' => [
                'primary' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'the-midnight-library-by-matt-haig' => [
                'primary' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'project-hail-mary-by-andy-weir' => [
                'primary' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'the-thursday-murder-club' => [
                'primary' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'educated-by-tara-westover' => [
                'primary' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'the-alchemist-by-paulo-coelho' => [
                'primary' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ],
            'where-the-crawdads-sing' => [
                'primary' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            ]
        ];

        // Return default image if product slug not found
        return $imageUrls[$slug] ?? [
            'primary' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            'additional' => []
        ];
    }
}