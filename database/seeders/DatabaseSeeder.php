<?php

namespace Database\Seeders;

use App\Models\BrochureLocation;
use App\Models\BrochureNote;
use App\Models\BrochureProduct;
use App\Models\BrochureReview;
use App\Models\BrochureSetting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Brochure Brand Settings
        BrochureSetting::setValue('brand_name', 'Zxhi Bakes');
        BrochureSetting::setValue('welcome_label', 'Welcome');
        BrochureSetting::setValue('tagline', 'Come and take a lookie');
        BrochureSetting::setValue('sub_tagline', 'Small-batch chunky cookies & handcrafted bento cakes baked warm from our home kitchen.');
        BrochureSetting::setValue('currency_symbol', '₱');
        BrochureSetting::setValue('min_order_text', 'Min. Order 6 Pcs Cookies · Bento Cakes Per Piece');
        BrochureSetting::setValue('notes_badge', 'ZXHI BAKES · FRESH DAILY');
        BrochureSetting::setValue('notes_cta', 'PLEASE CONTACT US FOR CUSTOM BOXES, BULK ORDERS & ANY OTHER QUESTIONS');
        BrochureSetting::setValue('whatsapp_number', '639175550198');
        BrochureSetting::setValue('story_headline', 'Baked warm, shared with joy');
        BrochureSetting::setValue(
            'story_body',
            'Every Zxhi Bakes batch starts with real butter, rich cocoa, toasted brown sugar, and careful oven timing so every cookie stays crisp at the edge and molten in the middle. Whether it is a birthday bento cake or a box of chunky cookies, we bake each order fresh to order.'
        );
        BrochureSetting::setJson('delivery_areas', [
            'Quezon City',
            'Makati',
            'Pasig',
            'Taguig',
            'Manila',
        ]);
        BrochureSetting::setJson('social_links', [
            [
                'platform' => 'whatsapp',
                'label' => 'WhatsApp',
                'handle' => '+63 917 555 0198',
                'url' => 'https://wa.me/639175550198?text=Hi%20Zxhi%20Bakes!%20I%20would%20like%20to%20inquire%20about%20your%20bakes.',
            ],
            [
                'platform' => 'instagram',
                'label' => 'Instagram',
                'handle' => '@zxhibakes',
                'url' => 'https://instagram.com/zxhibakes',
            ],
            [
                'platform' => 'shopee',
                'label' => 'Shopee',
                'handle' => 'Zxhi Bakes Official',
                'url' => 'https://shopee.ph/search?keyword=zxhi%20bakes',
            ],
            [
                'platform' => 'tiktok',
                'label' => 'TikTok',
                'handle' => '@zxhibakes',
                'url' => 'https://tiktok.com/@zxhibakes',
            ],
        ]);

        // 2. Pricelist Products
        $products = [
            [
                'slug' => 'classic-choco-chip',
                'name' => 'Classic Choco Chip',
                'category' => 'Cookies',
                'badge' => 'Best Seller',
                'price' => 65,
                'unit_label' => 'pc',
                'weight_size' => '± 10 cm · 90g',
                'short_description' => 'Golden caramelized edges with molten dark chocolate puddles and flaky sea salt.',
                'flavor_notes' => 'Browned butter, dark couverture chunks, toasted muscovado warmth, and a delicate pinch of sea salt.',
                'allergens' => 'Wheat, Dairy, Eggs, Soy',
                'image_path' => 'images/products/classic-choco-chip.jpg',
                'min_qty' => 2,
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'slug' => 'double-fudge-cocoa',
                'name' => 'Double Fudge Cocoa',
                'category' => 'Cookies',
                'badge' => 'Signature',
                'price' => 70,
                'unit_label' => 'pc',
                'weight_size' => '± 10 cm · 90g',
                'short_description' => 'Deep JB15 cocoa brownie-style cookie loaded with glossy semi-sweet chocolate chips.',
                'flavor_notes' => 'Velvety Dutch-processed cocoa dough with fudge-like chew and double dark chocolate pockets.',
                'allergens' => 'Wheat, Dairy, Eggs, Soy',
                'image_path' => 'images/products/double-fudge-cocoa.jpg',
                'min_qty' => 2,
                'sort_order' => 2,
                'is_featured' => true,
            ],
            [
                'slug' => 'strawberry-cream',
                'name' => 'Strawberry Cream',
                'category' => 'Cookies',
                'badge' => 'Fan Favorite',
                'price' => 75,
                'unit_label' => 'pc',
                'weight_size' => '± 10 cm · 90g',
                'short_description' => 'Pastel pink strawberry-infused dough folded with sweet creamy white chocolate chunks.',
                'flavor_notes' => 'Real freeze-dried strawberries, bright berry aroma, and buttery white chocolate sweetness.',
                'allergens' => 'Wheat, Dairy, Eggs, Soy',
                'image_path' => 'images/products/strawberry-cream.jpg',
                'min_qty' => 2,
                'sort_order' => 3,
                'is_featured' => true,
            ],
            [
                'slug' => 'red-velvet-cheese',
                'name' => 'Red Velvet Cheese',
                'category' => 'Cookies',
                'badge' => 'Best Seller',
                'price' => 80,
                'unit_label' => 'pc',
                'weight_size' => '± 10 cm · 95g',
                'short_description' => 'Deep crimson cocoa dough stuffed with tangy whipped cream cheese & white chips.',
                'flavor_notes' => 'Soft velvety cocoa crumb wrapping a chilled cheesecake center that turns luscious when warmed.',
                'allergens' => 'Wheat, Dairy, Eggs, Soy',
                'image_path' => 'images/products/red-velvet-cheese.jpg',
                'min_qty' => 2,
                'sort_order' => 4,
                'is_featured' => true,
            ],
            [
                'slug' => 'chocolate-bento-cake',
                'name' => 'Choco Bento Cake',
                'category' => 'Bento Cakes',
                'badge' => 'House Special',
                'price' => 350,
                'unit_label' => 'bento',
                'weight_size' => '4-inch · Bento Box',
                'short_description' => 'Moist chocolate bento cake with smooth cocoa frosting, lemon-cream swirls & crispy pearls.',
                'flavor_notes' => 'Our signature moist chocolate sponge layered with silky ganache frosting in a gift-ready sugarcane bento box.',
                'allergens' => 'Wheat, Dairy, Eggs, Soy',
                'image_path' => 'images/products/chocolate-bento-cake.jpg',
                'min_qty' => 1,
                'sort_order' => 5,
                'is_featured' => true,
            ],
            [
                'slug' => 'uji-matcha-whitechoc',
                'name' => 'Uji Matcha White-Choc',
                'category' => 'Cookies',
                'badge' => 'New',
                'price' => 80,
                'unit_label' => 'pc',
                'weight_size' => '± 10 cm · 90g',
                'short_description' => 'Earthy ceremonial Uji matcha dough balanced with pools of caramelized white chocolate.',
                'flavor_notes' => 'Aromatic Japanese green tea notes without bitterness, paired with creamy melted white chocolate.',
                'allergens' => 'Wheat, Dairy, Eggs, Soy',
                'image_path' => 'images/products/uji-matcha-whitechoc.jpg',
                'min_qty' => 2,
                'sort_order' => 6,
                'is_featured' => false,
            ],
        ];

        foreach ($products as $product) {
            BrochureProduct::updateOrCreate(
                ['slug' => $product['slug']],
                array_merge($product, ['is_available' => true])
            );
        }

        // 3. Ordering Notes
        $notes = [
            [
                'title' => 'Min. Order 6 Pcs All Cookie Variants',
                'detail' => 'Mix & match any cookie flavors per box. Bento cakes can be ordered starting at 1 piece.',
                'icon_variant' => 'cookie',
                'sort_order' => 1,
            ],
            [
                'title' => 'Chunky Cookies Size ± 10 cm & 90 gr',
                'detail' => 'Generously portioned and freshly baked so every bite has crisp edges and a gooey center.',
                'icon_variant' => 'scale',
                'sort_order' => 2,
            ],
            [
                'title' => 'Cookies Can Last Up To 7–14 Days',
                'detail' => 'Keep sealed up to 7 days at room temp or 14 days chilled. Reheat 15 seconds for warm melt!',
                'icon_variant' => 'clock',
                'sort_order' => 3,
            ],
            [
                'title' => 'Order Easily Online Or Via Brochure Bag',
                'detail' => 'Tap any treat in Pricelist to build your order bag or message us on WhatsApp, IG, TikTok & Shopee.',
                'icon_variant' => 'bag',
                'sort_order' => 4,
            ],
            [
                'title' => 'Can Deliver Within Metro Manila Areas',
                'detail' => 'Scheduled & same-day courier dispatch across Quezon City, Makati, Pasig, Taguig & Manila.',
                'icon_variant' => 'delivery',
                'sort_order' => 5,
            ],
        ];

        foreach ($notes as $note) {
            BrochureNote::updateOrCreate(
                ['sort_order' => $note['sort_order']],
                array_merge($note, ['is_active' => true])
            );
        }

        // 4. Store & Pickup Locations
        $locations = [
            [
                'name' => 'Zxhi Bakes Home Kitchen',
                'badge' => 'Main Kitchen & Pickup',
                'address_line_1' => '24 Maginhawa St., #206',
                'address_line_2' => 'Teachers Village, Quezon City',
                'hours' => 'Tue – Sun · 9:00 AM – 7:00 PM',
                'map_url' => 'https://maps.google.com/?q=Maginhawa+Street+Quezon+City',
                'sort_order' => 1,
            ],
            [
                'name' => 'Zxhi Bakes Weekend Pop-Up',
                'badge' => 'Weekend Counter',
                'address_line_1' => '27 Salcedo Lane, #209',
                'address_line_2' => 'Salcedo Village, Makati City',
                'hours' => 'Sat – Sun · 10:00 AM – 6:00 PM',
                'map_url' => 'https://maps.google.com/?q=Salcedo+Village+Makati+City',
                'sort_order' => 2,
            ],
        ];

        foreach ($locations as $location) {
            BrochureLocation::updateOrCreate(
                ['sort_order' => $location['sort_order']],
                array_merge($location, ['is_active' => true])
            );
        }

        // 5. Initial Customer Reviews (Zxhi Fam)
        if (BrochureReview::query()->count() === 0) {
            $reviews = [
                [
                    'customer_name' => 'Mika Reyes',
                    'location' => 'Quezon City',
                    'favorite_treat' => 'Classic Choco Chip',
                    'rating' => 5,
                    'message' => 'Still warm when it arrived! The chocolate pools inside are unreal and not overly sweet.',
                ],
                [
                    'customer_name' => 'Jules Navarro',
                    'location' => 'Makati',
                    'favorite_treat' => 'Choco Bento Cake',
                    'rating' => 5,
                    'message' => 'Ordered the Chocolate Bento Cake for my sister’s birthday—super moist sponge and adorable piping!',
                ],
                [
                    'customer_name' => 'Tricia Lim',
                    'location' => 'Pasig',
                    'favorite_treat' => 'Red Velvet Cheese',
                    'rating' => 5,
                    'message' => '15 seconds in the microwave and the cream cheese center melts like magic. Instant office favorite!',
                ],
                [
                    'customer_name' => 'Paolo Santos',
                    'location' => 'Taguig',
                    'favorite_treat' => 'Uji Matcha White-Choc',
                    'rating' => 5,
                    'message' => 'Real earthy matcha flavor with generous white chocolate chunks. Ordering our third box this week.',
                ],
            ];

            foreach ($reviews as $review) {
                BrochureReview::create(array_merge($review, ['is_approved' => true]));
            }
        }
    }
}
