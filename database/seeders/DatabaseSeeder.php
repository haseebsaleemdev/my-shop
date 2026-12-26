<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@myshop.test'],
            [
                'name' => 'Shop Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'phone' => '0300-1234567',
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'customer@myshop.test'],
            [
                'name' => 'Ayesha Khan',
                'password' => Hash::make('password'),
                'is_admin' => false,
                'phone' => '0321-7654321',
            ]
        );

        $settings = [
            'store_name' => 'LUNA SHOP',
            'store_tagline' => 'Modern Essentials & Fashion',
            'currency_symbol' => 'Rs.',
            'currency_code' => 'PKR',
            'currency_decimals' => '0',
            'announcement_text' => 'SEASON SALE: Up to 40% OFF + Extra 10% OFF with code WELCOME10 • Free Delivery above Rs. 5,000',
            'hero_eyebrow' => 'NEW SEASON • LIMITED DROP',
            'hero_title' => 'Effortless Style, Crafted for Everyday.',
            'hero_subtitle' => 'Curated fashion, accessories & lifestyle essentials delivered fast across Pakistan with Cash on Delivery.',
            'hero_cta_text' => 'Shop Sale Collection',
            'hero_image_url' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1000&q=80',
            'flash_sale_title' => 'Flash Sale Deals',
            'flash_sale_ends_at' => now()->addDays(3)->toIso8601String(),
            'free_shipping_threshold' => '5000',
            'flat_shipping_fee' => '250',
            'whatsapp_number' => '+92 300 1234567',
            'support_email' => 'support@myshop.pk',
        ];

        foreach ($settings as $key => $value) {
            StoreSetting::setValue($key, $value);
        }

        $categoriesData = [
            ['name' => 'New In', 'icon' => 'sparkles', 'description' => 'Fresh arrivals curated for the season.', 'sort_order' => 1],
            ['name' => 'Dresses', 'icon' => 'shirt', 'description' => 'Minimal silhouettes and evening edits.', 'sort_order' => 2],
            ['name' => 'Outerwear', 'icon' => 'layers', 'description' => 'Tailored coats, jackets, and knits.', 'sort_order' => 3],
            ['name' => 'Bags', 'icon' => 'bag', 'description' => 'Structured totes, crossbodies & clutches.', 'sort_order' => 4],
            ['name' => 'Footwear', 'icon' => 'shoe', 'description' => 'Everyday heels, loafers, and sneakers.', 'sort_order' => 5],
            ['name' => 'Accessories', 'icon' => 'watch', 'description' => 'Watches, eyewear, and minimal jewelry.', 'sort_order' => 6],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $slug = Str::slug($cat['name']);
            $categories[$slug] = Category::updateOrCreate(
                ['slug' => $slug],
                array_merge($cat, ['slug' => $slug, 'is_active' => true])
            );
        }

        $productsData = [
            [
                'category' => 'dresses',
                'name' => 'Satin Draped Midi Dress',
                'sku' => 'LUN-1001',
                'short_description' => 'Fluid champagne-ivory satin midi with soft waist drape.',
                'description' => "Crafted from lightweight matte satin that moves effortlessly from daytime gatherings to evening dinners. Breathable lining, hidden side zip, and tailored silhouette.",
                'price' => 8900,
                'sale_price' => 5990,
                'sale_ends_at' => now()->addDays(3),
                'stock' => 26,
                'image_url' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=700&q=80',
                'badge' => 'Flash Sale',
                'rating' => 4.9,
                'reviews_count' => 184,
                'is_featured' => true,
            ],
            [
                'category' => 'outerwear',
                'name' => 'Sandstone Tailored Trench Coat',
                'sku' => 'LUN-1002',
                'short_description' => 'Double-breasted warm stone trench with tie belt.',
                'description' => "Our signature relaxed-fit trench coat in water-repellent cotton twill. Features tortoise-shell buttons, deep welt pockets, and timeless storm-flap detailing.",
                'price' => 14500,
                'sale_price' => 9800,
                'sale_ends_at' => now()->addDays(4),
                'stock' => 18,
                'image_url' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=700&q=80',
                'badge' => 'Best Seller',
                'rating' => 4.9,
                'reviews_count' => 231,
                'is_featured' => true,
            ],
            [
                'category' => 'bags',
                'name' => 'Luna Structured Mini Tote',
                'sku' => 'LUN-1003',
                'short_description' => 'Pebbled vegan leather mini tote with detachable strap.',
                'description' => "Compact yet roomy enough for your phone, wallet, sunglasses, and daily essentials. Finished with brushed gold hardware and magnetic top closure.",
                'price' => 6500,
                'sale_price' => 4490,
                'sale_ends_at' => now()->addDays(2),
                'stock' => 35,
                'image_url' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=700&q=80',
                'badge' => 'Hot Deal',
                'rating' => 4.8,
                'reviews_count' => 149,
                'is_featured' => true,
            ],
            [
                'category' => 'footwear',
                'name' => 'Cloud Knit Minimal Sneakers',
                'sku' => 'LUN-1004',
                'short_description' => 'Featherlight breathable sneaker with cushioned sole.',
                'description' => "Engineered for all-day comfort from city errands to travel days. Neutral warm-white colorway pairs effortlessly with denim, linen, and tailored trousers.",
                'price' => 7800,
                'sale_price' => 5490,
                'sale_ends_at' => now()->addDays(3),
                'stock' => 42,
                'image_url' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=700&q=80',
                'badge' => '30% Off',
                'rating' => 4.9,
                'reviews_count' => 278,
                'is_featured' => true,
            ],
            [
                'category' => 'accessories',
                'name' => 'Noir Minimalist Steel Watch',
                'sku' => 'LUN-1005',
                'short_description' => 'Ultra-slim dial, sapphire glass, Japanese quartz.',
                'description' => "Understated luxury on your wrist. 38mm brushed case with quick-release leather strap and 5ATM splash resistance.",
                'price' => 9500,
                'sale_price' => 6490,
                'sale_ends_at' => now()->addDays(5),
                'stock' => 22,
                'image_url' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=700&q=80',
                'badge' => 'Flash Sale',
                'rating' => 4.8,
                'reviews_count' => 116,
                'is_featured' => true,
            ],
            [
                'category' => 'new-in',
                'name' => 'Organic Cotton Relaxed Hoodie',
                'sku' => 'LUN-1006',
                'short_description' => 'Heavyweight 400gsm combed cotton fleece in warm oat.',
                'description' => "Garment-washed for a cloud-soft hand feel. Dropped shoulders, double-layered hood, and clean minimalist seam work.",
                'price' => 5600,
                'sale_price' => 3990,
                'sale_ends_at' => now()->addDays(4),
                'stock' => 48,
                'image_url' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=700&q=80',
                'badge' => 'Trending',
                'rating' => 4.9,
                'reviews_count' => 195,
                'is_featured' => true,
            ],
            [
                'category' => 'accessories',
                'name' => 'Riviera Polarized Sunglasses',
                'sku' => 'LUN-1007',
                'short_description' => 'UV400 polarized lenses in lightweight acetate frame.',
                'description' => "Everyday sun protection with editorial silhouette. Includes hard magnetic case and microfiber cloth.",
                'price' => 3800,
                'sale_price' => 2290,
                'sale_ends_at' => now()->addDays(2),
                'stock' => 60,
                'image_url' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?auto=format&fit=crop&w=700&q=80',
                'badge' => '40% Off',
                'rating' => 4.7,
                'reviews_count' => 92,
                'is_featured' => false,
            ],
            [
                'category' => 'new-in',
                'name' => 'Linen Blend Oversized Shirt',
                'sku' => 'LUN-1008',
                'short_description' => 'Breathable cotton-linen weave tailored for warm weather.',
                'description' => "A wardrobe staple designed for effortless layering. Crisp collar, mother-of-pearl buttons, and relaxed drape.",
                'price' => 4500,
                'sale_price' => null,
                'sale_ends_at' => null,
                'stock' => 54,
                'image_url' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=700&q=80',
                'badge' => 'New Arrival',
                'rating' => 4.8,
                'reviews_count' => 64,
                'is_featured' => true,
            ],
            [
                'category' => 'bags',
                'name' => 'Heritage Leather Crossbody',
                'sku' => 'LUN-1009',
                'short_description' => 'Full-grain saddle crossbody with adjustable strap.',
                'description' => "Hand-finished warm caramel leather that ages beautifully. Interior zip pocket and dedicated card slots.",
                'price' => 8200,
                'sale_price' => 6150,
                'sale_ends_at' => now()->addDays(3),
                'stock' => 14,
                'image_url' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=700&q=80',
                'badge' => '25% Off',
                'rating' => 4.9,
                'reviews_count' => 83,
                'is_featured' => false,
            ],
            [
                'category' => 'outerwear',
                'name' => 'Cashmere-Touch Ribbed Cardigan',
                'sku' => 'LUN-1010',
                'short_description' => 'Soft-knit neutral cardigan with relaxed sleeves.',
                'description' => "Cozy, breathable, and endlessly versatile. Layer over dresses or pair with high-waisted trousers.",
                'price' => 6800,
                'sale_price' => null,
                'sale_ends_at' => null,
                'stock' => 31,
                'image_url' => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?auto=format&fit=crop&w=700&q=80',
                'badge' => 'New Arrival',
                'rating' => 4.8,
                'reviews_count' => 57,
                'is_featured' => false,
            ],
        ];

        $seededProducts = [];
        foreach ($productsData as $item) {
            $catSlug = $item['category'];
            unset($item['category']);
            $slug = Str::slug($item['name']);
            $seededProducts[$item['sku']] = Product::updateOrCreate(
                ['sku' => $item['sku']],
                array_merge($item, [
                    'category_id' => $categories[$catSlug]->id,
                    'slug' => $slug,
                    'is_active' => true,
                ])
            );
        }

        $coupons = [
            [
                'code' => 'WELCOME10',
                'description' => '10% off your order (min Rs. 2,000)',
                'type' => 'percent',
                'value' => 10,
                'min_order_amount' => 2000,
                'max_discount_amount' => 2500,
                'usage_limit' => 500,
                'used_count' => 48,
                'expires_at' => now()->addMonths(3),
                'is_active' => true,
            ],
            [
                'code' => 'PAK20',
                'description' => '20% off orders above Rs. 10,000 (max Rs. 4,000)',
                'type' => 'percent',
                'value' => 20,
                'min_order_amount' => 10000,
                'max_discount_amount' => 4000,
                'usage_limit' => 150,
                'used_count' => 21,
                'expires_at' => now()->addDays(20),
                'is_active' => true,
            ],
            [
                'code' => 'FLAT500',
                'description' => 'Flat Rs. 500 off on orders above Rs. 3,500',
                'type' => 'fixed',
                'value' => 500,
                'min_order_amount' => 3500,
                'max_discount_amount' => null,
                'usage_limit' => 300,
                'used_count' => 33,
                'expires_at' => now()->addMonths(1),
                'is_active' => true,
            ],
        ];

        foreach ($coupons as $c) {
            Coupon::updateOrCreate(['code' => $c['code']], $c);
        }

        if (Order::count() === 0) {
            $sampleOrders = [
                [
                    'user_id' => $customer->id,
                    'customer_name' => 'Ayesha Khan',
                    'customer_email' => 'customer@myshop.test',
                    'customer_phone' => '0321-7654321',
                    'shipping_address' => 'House 14-B, Street 7, DHA Phase 5',
                    'shipping_city' => 'Lahore',
                    'shipping_postal_code' => '54792',
                    'status' => 'delivered',
                    'payment_method' => 'cod',
                    'payment_status' => 'paid',
                    'coupon_code' => 'WELCOME10',
                    'days_ago' => 4,
                    'lines' => [
                        ['sku' => 'LUN-1001', 'qty' => 1],
                        ['sku' => 'LUN-1003', 'qty' => 1],
                    ],
                ],
                [
                    'user_id' => null,
                    'customer_name' => 'Bilal Ahmed',
                    'customer_email' => 'bilal.ahmed@example.pk',
                    'customer_phone' => '0300-8841290',
                    'shipping_address' => 'Flat 402, Clifton Block 4',
                    'shipping_city' => 'Karachi',
                    'shipping_postal_code' => '75600',
                    'status' => 'shipped',
                    'payment_method' => 'easypaisa',
                    'payment_status' => 'paid',
                    'coupon_code' => 'FLAT500',
                    'days_ago' => 2,
                    'lines' => [
                        ['sku' => 'LUN-1002', 'qty' => 1],
                    ],
                ],
                [
                    'user_id' => null,
                    'customer_name' => 'Zainab Tariq',
                    'customer_email' => 'zainab.t@example.pk',
                    'customer_phone' => '0333-5190822',
                    'shipping_address' => 'House 22, Sector F-7/2',
                    'shipping_city' => 'Islamabad',
                    'shipping_postal_code' => '44000',
                    'status' => 'processing',
                    'payment_method' => 'jazzcash',
                    'payment_status' => 'paid',
                    'coupon_code' => 'PAK20',
                    'days_ago' => 1,
                    'lines' => [
                        ['sku' => 'LUN-1004', 'qty' => 1],
                        ['sku' => 'LUN-1005', 'qty' => 1],
                    ],
                ],
                [
                    'user_id' => $customer->id,
                    'customer_name' => 'Ayesha Khan',
                    'customer_email' => 'customer@myshop.test',
                    'customer_phone' => '0321-7654321',
                    'shipping_address' => 'House 14-B, Street 7, DHA Phase 5',
                    'shipping_city' => 'Lahore',
                    'shipping_postal_code' => '54792',
                    'status' => 'pending',
                    'payment_method' => 'cod',
                    'payment_status' => 'unpaid',
                    'coupon_code' => null,
                    'days_ago' => 0,
                    'lines' => [
                        ['sku' => 'LUN-1006', 'qty' => 1],
                        ['sku' => 'LUN-1007', 'qty' => 1],
                    ],
                ],
                [
                    'user_id' => null,
                    'customer_name' => 'Hamza Malik',
                    'customer_email' => 'hamza.m@example.pk',
                    'customer_phone' => '0345-9012345',
                    'shipping_address' => 'Plot 9, Bahria Town Phase 7',
                    'shipping_city' => 'Rawalpindi',
                    'shipping_postal_code' => '46220',
                    'status' => 'pending',
                    'payment_method' => 'bank_transfer',
                    'payment_status' => 'unpaid',
                    'coupon_code' => null,
                    'days_ago' => 0,
                    'lines' => [
                        ['sku' => 'LUN-1009', 'qty' => 1],
                    ],
                ],
            ];

            foreach ($sampleOrders as $idx => $so) {
                $subtotal = 0;
                $productDiscount = 0;
                $orderItemsPayload = [];

                foreach ($so['lines'] as $line) {
                    $prod = $seededProducts[$line['sku']];
                    $unit = $prod->effective_price;
                    $orig = (float) $prod->price;
                    $qty = $line['qty'];
                    $lineTotal = round($unit * $qty, 2);
                    $subtotal += $lineTotal;
                    $productDiscount += max(0, ($orig - $unit) * $qty);
                    $orderItemsPayload[] = [
                        'product_id' => $prod->id,
                        'product_name' => $prod->name,
                        'product_sku' => $prod->sku,
                        'product_image' => $prod->image_url,
                        'original_price' => $orig,
                        'unit_price' => $unit,
                        'quantity' => $qty,
                        'line_total' => $lineTotal,
                    ];
                }

                $couponDiscount = 0;
                if ($so['coupon_code']) {
                    $coupon = Coupon::where('code', $so['coupon_code'])->first();
                    if ($coupon) {
                        $couponDiscount = $coupon->calculateDiscount($subtotal);
                    }
                }

                $afterCoupon = max(0, $subtotal - $couponDiscount);
                $shipping = $afterCoupon >= 5000 ? 0.0 : 250.0;
                $total = round($afterCoupon + $shipping, 2);
                $createdAt = now()->subDays($so['days_ago'])->subHours($idx * 2);

                $order = Order::create([
                    'order_number' => 'ORD-'.$createdAt->format('Ymd').'-'.str_pad((string) (1001 + $idx), 4, '0', STR_PAD_LEFT),
                    'user_id' => $so['user_id'],
                    'customer_name' => $so['customer_name'],
                    'customer_email' => $so['customer_email'],
                    'customer_phone' => $so['customer_phone'],
                    'shipping_address' => $so['shipping_address'],
                    'shipping_city' => $so['shipping_city'],
                    'shipping_postal_code' => $so['shipping_postal_code'],
                    'subtotal' => round($subtotal, 2),
                    'product_discount_total' => round($productDiscount, 2),
                    'coupon_code' => $so['coupon_code'],
                    'coupon_discount' => round($couponDiscount, 2),
                    'shipping_cost' => $shipping,
                    'total' => $total,
                    'status' => $so['status'],
                    'payment_method' => $so['payment_method'],
                    'payment_status' => $so['payment_status'],
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                foreach ($orderItemsPayload as $itemPayload) {
                    $order->items()->create($itemPayload);
                }
            }
        }
    }
}
