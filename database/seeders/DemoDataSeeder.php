<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Demo Users ─────────────────────────────────────────────────────
        $usersData = [
            ['name' => 'Priya Sharma',    'email' => 'priya.sharma@gmail.com',    'phone' => '9876543210', 'city' => 'Patna, Bihar 800001'],
            ['name' => 'Rahul Verma',     'email' => 'rahul.verma@gmail.com',     'phone' => '9812345678', 'city' => 'Muzaffarpur, Bihar 842001'],
            ['name' => 'Anjali Singh',    'email' => 'anjali.singh@gmail.com',    'phone' => '9765432109', 'city' => 'Motihari, Bihar 845401'],
            ['name' => 'Deepak Kumar',    'email' => 'deepak.kumar@gmail.com',    'phone' => '9654321098', 'city' => 'Vaishali, Bihar 844101'],
            ['name' => 'Sneha Gupta',     'email' => 'sneha.gupta@gmail.com',     'phone' => '9543210987', 'city' => 'Hajipur, Bihar 844101'],
            ['name' => 'Amit Yadav',      'email' => 'amit.yadav@gmail.com',      'phone' => '9432109876', 'city' => 'Darbhanga, Bihar 846001'],
            ['name' => 'Kavita Pandey',   'email' => 'kavita.pandey@gmail.com',   'phone' => '9321098765', 'city' => 'Sitamarhi, Bihar 843301'],
            ['name' => 'Rohit Mishra',    'email' => 'rohit.mishra@gmail.com',    'phone' => '9210987654', 'city' => 'Chapra, Bihar 841301'],
            ['name' => 'Pooja Tiwari',    'email' => 'pooja.tiwari@gmail.com',    'phone' => '9109876543', 'city' => 'Begusarai, Bihar 851101'],
            ['name' => 'Suresh Patel',    'email' => 'suresh.patel@gmail.com',    'phone' => '9098765432', 'city' => 'Ara, Bihar 802301'],
        ];

        $users = [];
        foreach ($usersData as $ud) {
            $users[] = User::firstOrCreate(
                ['email' => $ud['email']],
                [
                    'name'     => $ud['name'],
                    'password' => Hash::make('password123'),
                    'is_admin' => 0,
                ]
            );
        }

        $products = Product::all();
        if ($products->isEmpty()) {
            $this->command->warn('⚠ No products found. Run ProductCategorySeeder first.');
            return;
        }

        // ── 2. Demo Orders ────────────────────────────────────────────────────
        $paymentMethods  = ['cod', 'razorpay', 'cod', 'cod', 'razorpay'];
        $orderStatuses   = ['pending', 'accepted', 'processing', 'shipped', 'delivered', 'delivered', 'delivered'];
        $paymentStatuses = ['completed', 'completed', 'pending', 'completed', 'completed'];

        $addresses = [
            'Near Dharmsamaj Chowk, Motihari, Bihar 845401',
            'Gandhi Maidan Road, Patna, Bihar 800001',
            'Station Road, Muzaffarpur, Bihar 842001',
            'Civil Lines, Darbhanga, Bihar 846001',
            'Sadar Bazar, Hajipur, Bihar 844101',
            'Main Road, Sitamarhi, Bihar 843301',
            'NH-28, Chapra, Bihar 841301',
            'Begusarai Town, Bihar 851101',
            'Bazar Samiti, Ara, Bihar 802301',
            'Vaishali District, Bihar 844101',
        ];

        foreach ($users as $idx => $user) {
            // Each user places 1–3 orders
            $orderCount = rand(1, 3);
            for ($o = 0; $o < $orderCount; $o++) {
                // Pick 1–3 random products for this order
                $pickedProducts = $products->random(min(rand(1, 3), $products->count()));
                $total = 0;
                $items = [];
                foreach ($pickedProducts as $product) {
                    $qty    = rand(1, 2);
                    $price  = $product->price;
                    $total += $qty * $price;
                    $items[] = ['product' => $product, 'qty' => $qty, 'price' => $price];
                }

                $method  = $paymentMethods[array_rand($paymentMethods)];
                $status  = $orderStatuses[array_rand($orderStatuses)];
                $pStatus = ($method === 'cod') ? 'pending' : 'completed';

                $order = Order::create([
                    'user_id'            => $user->id,
                    'total_amount'       => $total,
                    'payment_method'     => $method,
                    'payment_status'     => $pStatus,
                    'order_status'       => $status,
                    'shipping_name'      => $user->name,
                    'shipping_phone'     => $usersData[$idx]['phone'],
                    'shipping_address'   => $addresses[$idx],
                    'razorpay_order_id'  => ($method === 'razorpay') ? 'order_demo_' . strtoupper(substr(md5(uniqid()), 0, 12)) : null,
                    'razorpay_payment_id'=> ($method === 'razorpay') ? 'pay_demo_' . strtoupper(substr(md5(uniqid()), 0, 12)) : null,
                ]);

                foreach ($items as $item) {
                    OrderItem::create([
                        'order_id'   => $order->id,
                        'product_id' => $item['product']->id,
                        'quantity'   => $item['qty'],
                        'price'      => $item['price'],
                    ]);
                }
            }
        }

        // ── 3. Demo Reviews (2–3 per product) ─────────────────────────────────
        $reviewTemplates = [
            5 => [
                ['title' => 'Absolutely love it!',       'body' => 'The fabric quality is top-notch and the fit is perfect. I ordered for my husband and he loves wearing it. Delivery was quick too. Highly recommended!'],
                ['title' => 'Excellent quality!',        'body' => 'Very happy with this purchase. The colour is exactly as shown in the picture and the stitching is very neat. Will definitely buy again from Jyoti Stores.'],
                ['title' => 'Great value for money',     'body' => 'Superb product at this price range. Material feels premium and does not feel cheap at all. Packaging was also very good.'],
                ['title' => 'Perfect fit!',              'body' => 'Ordered medium size and it fits perfectly. The material is breathable and comfortable for all-day wear. Really impressed with the quality.'],
                ['title' => 'Best purchase this year',   'body' => 'I was sceptical ordering online but this product exceeded my expectations. The fabric is soft, colour is vibrant and it washed well too.'],
            ],
            4 => [
                ['title' => 'Very good product',         'body' => 'Good quality fabric and nice design. Fits true to size. Minor issue with one stitch but overall a great buy. Would recommend to friends.'],
                ['title' => 'Satisfied with purchase',   'body' => 'Product is as described. Quality is good for the price. Delivery took 5 days which is acceptable. Happy with my order overall.'],
                ['title' => 'Nice and comfortable',      'body' => 'Comfortable material and good finish. The size chart was accurate. Looks good in person. Packaging was safe and delivery was on time.'],
                ['title' => 'Good buy',                  'body' => 'The product quality is decent. Colour is slightly different from image but looks good in real life. Comfortable to wear daily.'],
            ],
            3 => [
                ['title' => 'Decent quality',            'body' => 'Average product. The stitching is fine but the material could be better. Delivery was timely. Okay for the price but expected slightly better quality.'],
                ['title' => 'Okay for the price',        'body' => 'Not bad. The fit is a bit loose but manageable. Material is average. For the price it is acceptable. May not buy again though.'],
                ['title' => 'Average experience',        'body' => 'The product is as shown. Quality is average, not bad not great. Delivery was on time. Returns policy was easy to understand.'],
            ],
        ];

        // Assign 2-3 reviews to each product from different users
        $userPool = collect($users)->shuffle();

        foreach ($products as $product) {
            $reviewCount     = rand(2, 3);
            $reviewerIndices = $userPool->keys()->shuffle()->take($reviewCount);
            $usedUsers       = [];

            foreach ($reviewerIndices as $ui) {
                $reviewer = $userPool[$ui];
                if (in_array($reviewer->id, $usedUsers)) continue;
                $usedUsers[] = $reviewer->id;

                // Weighted rating: mostly 4-5 stars
                $rating = collect([5, 5, 5, 4, 4, 3])->random();
                $tpl    = collect($reviewTemplates[$rating])->random();

                ProductReview::firstOrCreate(
                    ['product_id' => $product->id, 'user_id' => $reviewer->id],
                    [
                        'rating' => $rating,
                        'title'  => $tpl['title'],
                        'body'   => $tpl['body'],
                    ]
                );
            }
        }

        $orderCount  = Order::count();
        $reviewCount = ProductReview::count();
        $this->command->info("✅ Created " . count($users) . " demo users, {$orderCount} orders, and {$reviewCount} product reviews!");
    }
}
