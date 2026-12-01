/**
 * Zxhi Bakes — Static Digital Brochure Content
 * Edit prices, flavors, notes, addresses, or social links right here —
 * no build step or database required!
 */
window.ZXHI_BROCHURE = {
    brand: {
        name: 'Zxhi Bakes',
        welcome_label: 'Welcome',
        tagline: 'Come and take a lookie',
        sub_tagline:
            'Small-batch chunky cookies & handcrafted bento cakes baked warm from our home kitchen.',
        currency: '₱',
        min_order_text: 'Min. Order 6 Pcs Cookies · Bento Cakes Per Piece',
        notes_badge: 'ZXHI BAKES · FRESH DAILY',
        notes_cta: 'PLEASE CONTACT US FOR CUSTOM BOXES, BULK ORDERS & ANY OTHER QUESTIONS',
        whatsapp_number: '639175550198',
        story_headline: 'Baked warm, shared with joy',
        story_body:
            'Every Zxhi Bakes batch starts with real butter, rich cocoa, toasted brown sugar, and careful oven timing so every cookie stays crisp at the edge and molten in the middle. Whether it is a birthday bento cake or a box of chunky cookies, we bake each order fresh to order.',
        logo_url: './assets/images/zxhi-logo.png',
        favicon_url: './assets/images/zxhi-favicon.png',
        intro_video_url: './assets/video/intro.mp4',
        hero_pastry_url: './assets/images/hero-pastries.png',
        pastry_cluster_url: './assets/images/pastry-assortment.png',
        store_icon_url: './assets/images/store-icon.jpg',
    },

    socials: [
        {
            platform: 'whatsapp',
            label: 'WhatsApp',
            handle: '+63 917 555 0198',
            url: 'https://wa.me/639175550198?text=Hi%20Zxhi%20Bakes!%20I%20would%20like%20to%20inquire%20about%20your%20bakes.',
        },
        {
            platform: 'instagram',
            label: 'Instagram',
            handle: '@zxhibakes',
            url: 'https://instagram.com/zxhibakes',
        },
        {
            platform: 'shopee',
            label: 'Shopee',
            handle: 'Zxhi Bakes Official',
            url: 'https://shopee.ph/search?keyword=zxhi%20bakes',
        },
        {
            platform: 'tiktok',
            label: 'TikTok',
            handle: '@zxhibakes',
            url: 'https://tiktok.com/@zxhibakes',
        },
    ],

    products: [
        {
            slug: 'classic-choco-chip',
            name: 'Classic Choco Chip',
            category: 'Cookies',
            badge: 'Best Seller',
            price: 65,
            unit_label: 'pc',
            weight_size: '± 10 cm · 90g',
            short_description:
                'Golden caramelized edges with molten dark chocolate puddles and flaky sea salt.',
            flavor_notes:
                'Browned butter, dark couverture chunks, toasted muscovado warmth, and a delicate pinch of sea salt.',
            allergens: 'Wheat, Dairy, Eggs, Soy',
            image_url: './assets/images/products/classic-choco-chip.jpg',
            min_qty: 2,
        },
        {
            slug: 'double-fudge-cocoa',
            name: 'Double Fudge Cocoa',
            category: 'Cookies',
            badge: 'Signature',
            price: 70,
            unit_label: 'pc',
            weight_size: '± 10 cm · 90g',
            short_description:
                'Deep JB15 cocoa brownie-style cookie loaded with glossy semi-sweet chocolate chips.',
            flavor_notes:
                'Velvety Dutch-processed cocoa dough with fudge-like chew and double dark chocolate pockets.',
            allergens: 'Wheat, Dairy, Eggs, Soy',
            image_url: './assets/images/products/double-fudge-cocoa.jpg',
            min_qty: 2,
        },
        {
            slug: 'strawberry-cream',
            name: 'Strawberry Cream',
            category: 'Cookies',
            badge: 'Fan Favorite',
            price: 75,
            unit_label: 'pc',
            weight_size: '± 10 cm · 90g',
            short_description:
                'Pastel pink strawberry-infused dough folded with sweet creamy white chocolate chunks.',
            flavor_notes:
                'Real freeze-dried strawberries, bright berry aroma, and buttery white chocolate sweetness.',
            allergens: 'Wheat, Dairy, Eggs, Soy',
            image_url: './assets/images/products/strawberry-cream.jpg',
            min_qty: 2,
        },
        {
            slug: 'red-velvet-cheese',
            name: 'Red Velvet Cheese',
            category: 'Cookies',
            badge: 'Best Seller',
            price: 80,
            unit_label: 'pc',
            weight_size: '± 10 cm · 95g',
            short_description:
                'Deep crimson cocoa dough stuffed with tangy whipped cream cheese & white chips.',
            flavor_notes:
                'Soft velvety cocoa crumb wrapping a chilled cheesecake center that turns luscious when warmed.',
            allergens: 'Wheat, Dairy, Eggs, Soy',
            image_url: './assets/images/products/red-velvet-cheese.jpg',
            min_qty: 2,
        },
        {
            slug: 'chocolate-bento-cake',
            name: 'Choco Bento Cake',
            category: 'Bento Cakes',
            badge: 'House Special',
            price: 350,
            unit_label: 'bento',
            weight_size: '4-inch · Bento Box',
            short_description:
                'Moist chocolate bento cake with smooth cocoa frosting, lemon-cream swirls & crispy pearls.',
            flavor_notes:
                'Our signature moist chocolate sponge layered with silky ganache frosting in a gift-ready sugarcane bento box.',
            allergens: 'Wheat, Dairy, Eggs, Soy',
            image_url: './assets/images/products/chocolate-bento-cake.jpg',
            min_qty: 1,
        },
        {
            slug: 'uji-matcha-whitechoc',
            name: 'Uji Matcha White-Choc',
            category: 'Cookies',
            badge: 'New',
            price: 80,
            unit_label: 'pc',
            weight_size: '± 10 cm · 90g',
            short_description:
                'Earthy ceremonial Uji matcha dough balanced with pools of caramelized white chocolate.',
            flavor_notes:
                'Aromatic Japanese green tea notes without bitterness, paired with creamy melted white chocolate.',
            allergens: 'Wheat, Dairy, Eggs, Soy',
            image_url: './assets/images/products/uji-matcha-whitechoc.jpg',
            min_qty: 2,
        },
    ],

    notes: [
        {
            title: 'Min. Order 6 Pcs All Cookie Variants',
            detail: 'Mix & match any cookie flavors per box. Bento cakes can be ordered starting at 1 piece.',
        },
        {
            title: 'Chunky Cookies Size ± 10 cm & 90 gr',
            detail: 'Generously portioned and freshly baked so every bite has crisp edges and a gooey center.',
        },
        {
            title: 'Cookies Can Last Up To 7–14 Days',
            detail: 'Keep sealed up to 7 days at room temp or 14 days chilled. Reheat 15 seconds for warm melt!',
        },
        {
            title: 'Order Easily Online Or Via Brochure Bag',
            detail: 'Tap any treat in Pricelist to build your order bag or message us on WhatsApp, IG, TikTok & Shopee.',
        },
        {
            title: 'Can Deliver Within Metro Manila Areas',
            detail: 'Scheduled & same-day courier dispatch across Quezon City, Makati, Pasig, Taguig & Manila.',
        },
    ],

    locations: [
        {
            name: 'Zxhi Bakes Home Kitchen',
            badge: 'Main Kitchen & Pickup',
            address_line_1: '24 Maginhawa St., #206',
            address_line_2: 'Teachers Village, Quezon City',
            hours: 'Tue – Sun · 9:00 AM – 7:00 PM',
            map_url: 'https://maps.google.com/?q=Maginhawa+Street+Quezon+City',
        },
        {
            name: 'Zxhi Bakes Weekend Pop-Up',
            badge: 'Weekend Counter',
            address_line_1: '27 Salcedo Lane, #209',
            address_line_2: 'Salcedo Village, Makati City',
            hours: 'Sat – Sun · 10:00 AM – 6:00 PM',
            map_url: 'https://maps.google.com/?q=Salcedo+Village+Makati+City',
        },
    ],

    delivery_areas: ['Quezon City', 'Makati', 'Pasig', 'Taguig', 'Manila'],

    reviews: [
        {
            customer_name: 'Mika Reyes',
            location: 'Quezon City',
            favorite_treat: 'Classic Choco Chip',
            rating: 5,
            message:
                'Still warm when it arrived! The chocolate pools inside are unreal and not overly sweet.',
            created_label: 'Verified Order',
        },
        {
            customer_name: 'Jules Navarro',
            location: 'Makati',
            favorite_treat: 'Choco Bento Cake',
            rating: 5,
            message:
                'Ordered the Chocolate Bento Cake for my sister’s birthday—super moist sponge and adorable piping!',
            created_label: 'Verified Order',
        },
        {
            customer_name: 'Tricia Lim',
            location: 'Pasig',
            favorite_treat: 'Red Velvet Cheese',
            rating: 5,
            message:
                '15 seconds in the microwave and the cream cheese center melts like magic. Instant office favorite!',
            created_label: 'Verified Order',
        },
        {
            customer_name: 'Paolo Santos',
            location: 'Taguig',
            favorite_treat: 'Uji Matcha White-Choc',
            rating: 5,
            message:
                'Real earthy matcha flavor with generous white chocolate chunks. Ordering our third box this week.',
            created_label: 'Verified Order',
        },
    ],
};
