<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_pages_load_with_pkr_currency(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertOk()->assertSee('Rs.')->assertSee('LUNA SHOP');
        $this->get('/shop')->assertOk()->assertSee('Satin Draped Midi Dress');

        $product = Product::first();
        $this->get('/product/'.$product->slug)->assertOk()->assertSee($product->name);
    }

    public function test_express_short_checkout_with_coupon_creates_order(): void
    {
        $this->seed(DatabaseSeeder::class);

        $product = Product::where('sku', 'LUN-1001')->firstOrFail();

        $this->post('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
            'buy_now' => 1,
        ])->assertRedirect('/checkout');

        $this->post('/checkout/coupon', ['coupon_code' => 'WELCOME10'])
            ->assertSessionHas('success');

        $response = $this->post('/checkout', [
            'customer_name' => 'Usman Ali',
            'customer_phone' => '0301-5551234',
            'shipping_city' => 'Lahore',
            'shipping_address' => 'House 12, Gulberg III',
            'payment_method' => 'cod',
        ]);

        $order = Order::where('customer_name', 'Usman Ali')->first();
        $this->assertNotNull($order);
        $this->assertSame('WELCOME10', $order->coupon_code);
        $this->assertGreaterThan(0, (float) $order->coupon_discount);
        $response->assertRedirect('/order-success/'.$order->order_number);
    }

    public function test_admin_dashboard_and_order_status_update(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@myshop.test')->firstOrFail();
        $order = Order::firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Dashboard Overview');
        $this->actingAs($admin)->get('/admin/orders')->assertOk()->assertSee($order->order_number);
        $this->actingAs($admin)->get('/admin/products')->assertOk();
        $this->actingAs($admin)->get('/admin/categories')->assertOk();
        $this->actingAs($admin)->get('/admin/coupons')->assertOk();
        $this->actingAs($admin)->get('/admin/settings')->assertOk();

        $this->actingAs($admin)->patch("/admin/orders/{$order->id}/status", [
            'status' => 'shipped',
            'payment_status' => 'paid',
        ])->assertRedirect();

        $this->assertSame('shipped', $order->fresh()->status);
    }
}
