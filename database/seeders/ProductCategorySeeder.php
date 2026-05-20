<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        // ── Clothing Categories ───────────────────────────────────────────────
        $categories = [
            [
                'name'        => "Men's Wear",
                'slug'        => 'mens-wear',
                'description' => 'Shirts, trousers, kurtas, jackets and complete ethnic & western wear for men.',
            ],
            [
                'name'        => "Women's Wear",
                'slug'        => 'womens-wear',
                'description' => 'Sarees, salwar suits, kurtis, dresses and western wear for women.',
            ],
            [
                'name'        => "Kids' Wear",
                'slug'        => 'kids-wear',
                'description' => 'Adorable and comfortable clothing for boys and girls of all ages.',
            ],
            [
                'name'        => 'Traditional & Ethnic',
                'slug'        => 'traditional-ethnic',
                'description' => 'Lehengas, sherwanis, sarees, dhoti kurtas and festive Indian wear.',
            ],
            [
                'name'        => 'Winterwear',
                'slug'        => 'winterwear',
                'description' => 'Sweaters, hoodies, coats, jackets and warm accessories for the cold season.',
            ],
            [
                'name'        => 'Activewear & Sports',
                'slug'        => 'activewear-sports',
                'description' => 'Track pants, gym wear, sports t-shirts and yoga wear for an active lifestyle.',
            ],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        $cat = Category::pluck('id', 'slug');

        // ── Clothing Products ─────────────────────────────────────────────────
        $products = [

            // ══ MEN'S WEAR ══════════════════════════════════════════════════
            [
                'name'        => 'Classic White Oxford Shirt',
                'slug'        => 'classic-white-oxford-shirt',
                'description' => 'A timeless white Oxford shirt crafted from 100% premium cotton. Features a button-down collar, chest pocket, and a relaxed fit perfect for office, casual outings, or semi-formal events. Easy to iron and breathable all day.',
                'price'       => 1299,
                'image_url'   => 'https://images.unsplash.com/photo-1598033129183-c4f50c736f10?w=600&q=80',
                'category_id' => $cat['mens-wear'],
            ],
            [
                'name'        => 'Slim-Fit Navy Chinos',
                'slug'        => 'slim-fit-navy-chinos',
                'description' => 'Tailored slim-fit chinos in rich navy blue made from stretch-cotton blend. These versatile trousers pair well with shirts or polos for a smart casual look. Side and back pockets, zip fly with button closure.',
                'price'       => 1799,
                'image_url'   => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=600&q=80',
                'category_id' => $cat['mens-wear'],
            ],
            [
                'name'        => 'Men\'s Printed Cotton Kurta',
                'slug'        => 'mens-printed-cotton-kurta',
                'description' => 'Relaxed and elegant block-printed cotton kurta perfect for festive occasions, family gatherings, and casual wear. Available in multiple prints. Pairs beautifully with churidar or jeans.',
                'price'       => 1099,
                'image_url'   => 'https://images.unsplash.com/photo-1583396618422-e5e1e5c8e27b?w=600&q=80',
                'category_id' => $cat['mens-wear'],
            ],
            [
                'name'        => 'Men\'s Denim Jacket',
                'slug'        => 'mens-denim-jacket',
                'description' => 'A classic mid-wash denim jacket with chest flap pockets, button-up front, and slightly relaxed fit. A wardrobe staple that layers perfectly over tees, shirts, or hoodies in any season.',
                'price'       => 2499,
                'image_url'   => 'https://images.unsplash.com/photo-1523205771623-e0faa4d2813d?w=600&q=80',
                'category_id' => $cat['mens-wear'],
            ],
            [
                'name'        => 'Men\'s Graphic Print T-Shirt',
                'slug'        => 'mens-graphic-tshirt',
                'description' => 'Ultra-soft 180 GSM jersey cotton graphic tee with a bold front print. Ribbed crew neck, short sleeves, and a relaxed unisex fit. Machine washable and colour-fast.',
                'price'       => 699,
                'image_url'   => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=600&q=80',
                'category_id' => $cat['mens-wear'],
            ],
            [
                'name'        => 'Men\'s Formal Black Trousers',
                'slug'        => 'mens-formal-black-trousers',
                'description' => 'Well-structured formal trousers in jet black with a flat front, mid-rise waist, and straight leg cut. Made from wrinkle-resistant polyester-viscose blend. Ideal for corporate settings.',
                'price'       => 1599,
                'image_url'   => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=600&q=80',
                'category_id' => $cat['mens-wear'],
            ],
            [
                'name'        => 'Men\'s Linen Beach Shirt',
                'slug'        => 'mens-linen-beach-shirt',
                'description' => 'Breathable 100% linen half-sleeve shirt with a relaxed open collar. Perfect for summer holidays, beach outings, or casual weekend brunches. Available in pastels and earth tones.',
                'price'       => 1199,
                'image_url'   => 'https://images.unsplash.com/photo-1503341504253-dff4815485f1?w=600&q=80',
                'category_id' => $cat['mens-wear'],
            ],

            // ══ WOMEN'S WEAR ═════════════════════════════════════════════════
            [
                'name'        => 'Floral Wrap Midi Dress',
                'slug'        => 'floral-wrap-midi-dress',
                'description' => 'Elegant floral-print wrap dress in lightweight viscose fabric. Features a deep V-neck, adjustable waist tie, and a flowy midi skirt silhouette. Perfect for brunches, dates, and summer outings.',
                'price'       => 1899,
                'image_url'   => 'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?w=600&q=80',
                'category_id' => $cat['womens-wear'],
            ],
            [
                'name'        => 'Women\'s Cotton Kurti – Block Print',
                'slug'        => 'womens-cotton-kurti-block-print',
                'description' => 'Hand block-printed pure cotton kurti with mandarin collar and side slits for ease of movement. Breathable, lightweight, and ideal for everyday wear. Machine washable.',
                'price'       => 899,
                'image_url'   => 'https://images.unsplash.com/photo-1583744946564-b52ac1c389c8?w=600&q=80',
                'category_id' => $cat['womens-wear'],
            ],
            [
                'name'        => 'Women\'s High-Waist Palazzo Pants',
                'slug'        => 'womens-high-waist-palazzo',
                'description' => 'Wide-leg palazzo pants in flowy georgette fabric with an elasticated high waistband. These versatile bottoms can be dressed up with a crop top or down with a kurti.',
                'price'       => 999,
                'image_url'   => 'https://images.unsplash.com/photo-1594938298603-c8148c4b4057?w=600&q=80',
                'category_id' => $cat['womens-wear'],
            ],
            [
                'name'        => 'Embroidered Anarkali Suit Set',
                'slug'        => 'embroidered-anarkali-suit-set',
                'description' => 'A stunning 3-piece Anarkali suit with delicate thread embroidery on the bodice, palazzo-style bottoms, and matching dupatta. Ideal for festivals, weddings, and special occasions.',
                'price'       => 2999,
                'image_url'   => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=600&q=80',
                'category_id' => $cat['womens-wear'],
            ],
            [
                'name'        => 'Women\'s Blazer – Structured Fit',
                'slug'        => 'womens-structured-blazer',
                'description' => 'Sharp, structured single-button blazer in premium suiting fabric. Features notch lapels, a chest pocket, and side flap pockets. Perfect for power dressing at the office or evening events.',
                'price'       => 2299,
                'image_url'   => 'https://images.unsplash.com/photo-1591369822096-ffd140ec948f?w=600&q=80',
                'category_id' => $cat['womens-wear'],
            ],
            [
                'name'        => 'Women\'s Striped Maxi Dress',
                'slug'        => 'womens-striped-maxi-dress',
                'description' => 'Breezy vertical-stripe maxi dress with spaghetti straps, a flowy A-line silhouette, and a side slit. Made from lightweight rayon. A holiday wardrobe essential.',
                'price'       => 1499,
                'image_url'   => 'https://images.unsplash.com/photo-1496217590455-aa63a8550c23?w=600&q=80',
                'category_id' => $cat['womens-wear'],
            ],
            [
                'name'        => 'Women\'s Casual Denim Shirt',
                'slug'        => 'womens-casual-denim-shirt',
                'description' => 'A relaxed-fit chambray denim shirt with classic button-down front, chest pockets, and a longer back hem. Wear it open over a cami or tucked into jeans for a cool everyday look.',
                'price'       => 1299,
                'image_url'   => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=600&q=80',
                'category_id' => $cat['womens-wear'],
            ],

            // ══ KIDS' WEAR ═══════════════════════════════════════════════════
            [
                'name'        => 'Boys\' Dinosaur Printed T-Shirt',
                'slug'        => 'boys-dinosaur-tshirt',
                'description' => 'Fun and vibrant dinosaur-print cotton T-shirt for boys aged 3–12. Soft jersey fabric, ribbed crew neck, and bright colours that stay vivid wash after wash.',
                'price'       => 499,
                'image_url'   => 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=600&q=80',
                'category_id' => $cat['kids-wear'],
            ],
            [
                'name'        => 'Girls\' Floral Summer Frock',
                'slug'        => 'girls-floral-summer-frock',
                'description' => 'Sweet floral cotton frock with smocked bodice, puff sleeves, and a full skirt. Lightweight, breathable, and available in multiple prints for girls aged 2–10.',
                'price'       => 699,
                'image_url'   => 'https://images.unsplash.com/photo-1522771930-78848d9293e8?w=600&q=80',
                'category_id' => $cat['kids-wear'],
            ],
            [
                'name'        => 'Kids\' Ethnic Kurta Pyjama Set',
                'slug'        => 'kids-ethnic-kurta-pyjama',
                'description' => 'Festive kurta and matching pyjama set for boys aged 2–14. Made from soft cotton silk with subtle digital print and contrast collar. Perfect for Diwali, Eid, and family functions.',
                'price'       => 899,
                'image_url'   => 'https://images.unsplash.com/photo-1503944583220-79d4487a5f04?w=600&q=80',
                'category_id' => $cat['kids-wear'],
            ],
            [
                'name'        => 'Girls\' Lehenga Choli Set',
                'slug'        => 'girls-lehenga-choli-set',
                'description' => 'Gorgeous embellished lehenga choli with dupatta for girls aged 4–12. Features contrast embroidery, flared lehenga, and a matching sequinned blouse. Ideal for weddings and festive occasions.',
                'price'       => 1499,
                'image_url'   => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=600&q=80',
                'category_id' => $cat['kids-wear'],
            ],
            [
                'name'        => 'Kids\' Track Suit Set',
                'slug'        => 'kids-track-suit-set',
                'description' => 'Comfortable 2-piece tracksuit (jacket + pants) in soft French terry cotton. Elastic waistband, side pockets, ribbed cuffs and hem. Great for play, sports, and school.',
                'price'       => 799,
                'image_url'   => 'https://images.unsplash.com/photo-1471286174890-9c112ffca5b4?w=600&q=80',
                'category_id' => $cat['kids-wear'],
            ],

            // ══ TRADITIONAL & ETHNIC ════════════════════════════════════════
            [
                'name'        => 'Banarasi Silk Saree – Royal Blue',
                'slug'        => 'banarasi-silk-saree-royal-blue',
                'description' => 'Authentic handwoven Banarasi silk saree in royal blue with intricate zari work borders and pallav. Comes with an unstitched blouse piece. A heritage piece for weddings and grand celebrations.',
                'price'       => 7999,
                'image_url'   => 'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?w=600&q=80',
                'category_id' => $cat['traditional-ethnic'],
            ],
            [
                'name'        => 'Men\'s Sherwani – Ivory & Gold',
                'slug'        => 'mens-sherwani-ivory-gold',
                'description' => 'Luxurious ivory sherwani with gold thread embroidery on collar and cuffs. Includes churidar and matching dupatta. Perfect for wedding ceremonies and sangeet nights.',
                'price'       => 8999,
                'image_url'   => 'https://images.unsplash.com/photo-1614252235316-8c857d38b5f4?w=600&q=80',
                'category_id' => $cat['traditional-ethnic'],
            ],
            [
                'name'        => 'Women\'s Bridal Lehenga – Red & Maroon',
                'slug'        => 'womens-bridal-lehenga-red',
                'description' => 'Stunning bridal lehenga in rich red and maroon with heavy zardosi and resham embroidery. Comes with blouse and net dupatta with border work. Your dream wedding outfit.',
                'price'       => 14999,
                'image_url'   => 'https://images.unsplash.com/photo-1583391265165-74b24a37c06b?w=600&q=80',
                'category_id' => $cat['traditional-ethnic'],
            ],
            [
                'name'        => 'Men\'s Nehru Jacket – Embroidered',
                'slug'        => 'mens-nehru-jacket-embroidered',
                'description' => 'Mandarin-collar Nehru jacket in premium brocade fabric with all-over floral embroidery. Layer over a kurta for a complete ethnic ensemble at any occasion.',
                'price'       => 2499,
                'image_url'   => 'https://images.unsplash.com/photo-1602464729960-f95937746b68?w=600&q=80',
                'category_id' => $cat['traditional-ethnic'],
            ],
            [
                'name'        => 'Chanderi Cotton Salwar Suit',
                'slug'        => 'chanderi-cotton-salwar-suit',
                'description' => 'Elegant 3-piece salwar suit in Chanderi cotton with delicate block print and embroidered neckline. Includes matching bottom and dupatta. Light, breezy, and perfect for day functions.',
                'price'       => 2199,
                'image_url'   => 'https://images.unsplash.com/photo-1624456735729-03594a40c900?w=600&q=80',
                'category_id' => $cat['traditional-ethnic'],
            ],
            [
                'name'        => 'Dhoti Kurta Set – Festive Edition',
                'slug'        => 'dhoti-kurta-set-festive',
                'description' => 'Crisp cotton-silk dhoti paired with a long kurta featuring contrast piping and covered buttons. A sophisticated ethnic look for Puja, Diwali, and family celebrations.',
                'price'       => 1899,
                'image_url'   => 'https://images.unsplash.com/photo-1630491245164-7f3e9eddfe1b?w=600&q=80',
                'category_id' => $cat['traditional-ethnic'],
            ],

            // ══ WINTERWEAR ═══════════════════════════════════════════════════
            [
                'name'        => 'Men\'s Wool-Blend Overcoat',
                'slug'        => 'mens-wool-blend-overcoat',
                'description' => 'Classic mid-length overcoat in charcoal grey wool-polyester blend. Double-breasted front, notch lapel, welt pockets, and fully lined interior. Smart and warm for winter office and evening wear.',
                'price'       => 4999,
                'image_url'   => 'https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=600&q=80',
                'category_id' => $cat['winterwear'],
            ],
            [
                'name'        => 'Women\'s Puffer Jacket – Quilted',
                'slug'        => 'womens-puffer-jacket-quilted',
                'description' => 'Lightweight yet super-warm quilted puffer jacket with a high neck, zip closure, and two side zip pockets. Packable into its own pocket for travel. Available in multiple colours.',
                'price'       => 3499,
                'image_url'   => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=600&q=80',
                'category_id' => $cat['winterwear'],
            ],
            [
                'name'        => 'Unisex Fleece Hoodie',
                'slug'        => 'unisex-fleece-hoodie',
                'description' => 'Cosy anti-pill fleece hoodie with kangaroo pocket, adjustable drawstring hood, and ribbed cuffs. Relaxed unisex fit. A must-have layering piece for cold mornings and evenings.',
                'price'       => 1299,
                'image_url'   => 'https://images.unsplash.com/photo-1556821840-3a63f15732ce?w=600&q=80',
                'category_id' => $cat['winterwear'],
            ],
            [
                'name'        => 'Men\'s Cable-Knit Sweater',
                'slug'        => 'mens-cable-knit-sweater',
                'description' => 'Classic cable-knit crew-neck sweater in 100% merino wool. Chunky texture, ribbed hem and cuffs, and a warm mid-layer perfect for layering under a coat or wearing on its own.',
                'price'       => 2199,
                'image_url'   => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?w=600&q=80',
                'category_id' => $cat['winterwear'],
            ],
            [
                'name'        => 'Women\'s Turtleneck Pullover',
                'slug'        => 'womens-turtleneck-pullover',
                'description' => 'Soft ribbed-knit turtleneck pullover in a versatile neutral palette. Slim fit, long sleeves, and a high neck for maximum warmth. Pairs effortlessly with jeans, skirts, or trousers.',
                'price'       => 1599,
                'image_url'   => 'https://images.unsplash.com/photo-1576871337622-98d48d1cf531?w=600&q=80',
                'category_id' => $cat['winterwear'],
            ],

            // ══ ACTIVEWEAR & SPORTS ═══════════════════════════════════════════
            [
                'name'        => 'Men\'s Dry-Fit Polo T-Shirt',
                'slug'        => 'mens-dryfit-polo-tshirt',
                'description' => 'Moisture-wicking dry-fit polo with quick-dry technology, UV protection, and flat-knit collar. Ideal for gym sessions, sports practice, and active outdoor activities.',
                'price'       => 849,
                'image_url'   => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&q=80',
                'category_id' => $cat['activewear-sports'],
            ],
            [
                'name'        => 'Women\'s Yoga Leggings – High Waist',
                'slug'        => 'womens-yoga-leggings-high-waist',
                'description' => 'Ultra-soft 4-way stretch high-waist yoga leggings with hidden waistband pocket and flatlock seams. Squat-proof, moisture-wicking, and available in solid and printed patterns.',
                'price'       => 1199,
                'image_url'   => 'https://images.unsplash.com/photo-1506629082955-511b1aa562c8?w=600&q=80',
                'category_id' => $cat['activewear-sports'],
            ],
            [
                'name'        => 'Men\'s Running Track Pants',
                'slug'        => 'mens-running-track-pants',
                'description' => 'Lightweight running track pants with zippered side pockets, elastic waistband with drawstring, and reflective strips for visibility. Breathable mesh panels for ventilation.',
                'price'       => 1099,
                'image_url'   => 'https://images.unsplash.com/photo-1594938298603-c8148c4b4057?w=600&q=80',
                'category_id' => $cat['activewear-sports'],
            ],
            [
                'name'        => 'Women\'s Sports Bra – Medium Support',
                'slug'        => 'womens-sports-bra-medium-support',
                'description' => 'Medium-support sports bra with a racerback design, removable padding, wide elastic underband, and moisture-wicking fabric. Perfect for yoga, pilates, and low-impact training.',
                'price'       => 799,
                'image_url'   => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=600&q=80',
                'category_id' => $cat['activewear-sports'],
            ],
            [
                'name'        => 'Unisex Zip-Up Track Jacket',
                'slug'        => 'unisex-zip-up-track-jacket',
                'description' => 'Classic zip-up track jacket in polyester tricot fabric with contrast panels, side pockets, and rib-knit cuffs. Lightweight warmth for pre/post workout or casual streetwear.',
                'price'       => 1599,
                'image_url'   => 'https://images.unsplash.com/photo-1622560480605-d83c853bc5c3?w=600&q=80',
                'category_id' => $cat['activewear-sports'],
            ],
            [
                'name'        => 'Men\'s Compression Shorts',
                'slug'        => 'mens-compression-shorts',
                'description' => '4-way stretch compression shorts with inner tights lining, wide waistband, and quick-dry fabric. Reduce muscle fatigue during intense training, cycling, or football.',
                'price'       => 699,
                'image_url'   => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=600&q=80',
                'category_id' => $cat['activewear-sports'],
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }

        $this->command->info('✅ Seeded ' . count($categories) . ' clothing categories and ' . count($products) . ' products!');
    }
}
