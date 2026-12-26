<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function home(): View
    {
        $categories = Category::where('is_active', true)
            ->withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $flashSaleProducts = Product::active()
            ->onSale()
            ->with('category')
            ->orderByRaw('((price - sale_price) / price) DESC')
            ->take(8)
            ->get();

        $featuredProducts = Product::active()
            ->with('category')
            ->orderByDesc('is_featured')
            ->latest()
            ->take(8)
            ->get();

        $activeCoupons = Coupon::where('is_active', true)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()))
            ->latest()
            ->take(3)
            ->get();

        return view('shop.home', [
            'categories' => $categories,
            'flashSaleProducts' => $flashSaleProducts,
            'featuredProducts' => $featuredProducts,
            'activeCoupons' => $activeCoupons,
            'settings' => StoreSetting::allMap(),
        ]);
    }

    public function index(Request $request): View
    {
        return view('shop.index', [
            'initialCategory' => (string) $request->query('category', ''),
            'initialSale' => $request->boolean('sale'),
            'initialSearch' => (string) $request->query('q', ''),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);
        $product->load('category');

        $related = Product::active()
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'related'));
    }

    public function quickAdd(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
            'buy_now' => ['nullable', 'boolean'],
        ]);

        [$ok, $message] = $this->cart->add((int) $data['product_id'], (int) ($data['quantity'] ?? 1));

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => $ok,
                'message' => $message,
                'count' => $this->cart->count(),
            ], $ok ? 200 : 422);
        }

        if ($ok && ! empty($data['buy_now'])) {
            return redirect()->route('checkout')->with('success', 'Ready for express checkout!');
        }

        return back()->with($ok ? 'success' : 'error', $message);
    }

    public function cart(): View
    {
        return view('shop.cart');
    }

    public function checkout(): View|RedirectResponse
    {
        $summary = $this->cart->summary();
        if ($summary['count'] === 0) {
            return redirect()->route('shop.index')->with('error', 'Your bag is empty. Add items to checkout.');
        }

        $pakistanCities = [
            'Lahore', 'Karachi', 'Islamabad', 'Rawalpindi', 'Faisalabad',
            'Multan', 'Peshawar', 'Quetta', 'Sialkot', 'Gujranwala',
            'Hyderabad', 'Bahawalpur', 'Sargodha', 'Abbottabad', 'Other',
        ];

        return view('shop.checkout', [
            'summary' => $summary,
            'paymentMethods' => Order::PAYMENT_METHODS,
            'pakistanCities' => $pakistanCities,
        ]);
    }

    public function applyCheckoutCoupon(Request $request): RedirectResponse
    {
        $request->validate(['coupon_code' => ['required', 'string', 'max:50']]);
        [$ok, $msg] = $this->cart->applyCoupon($request->string('coupon_code')->toString());

        return back()->with($ok ? 'success' : 'error', $msg);
    }

    public function removeCheckoutCoupon(): RedirectResponse
    {
        $this->cart->removeCoupon();

        return back()->with('success', 'Coupon removed.');
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $summary = $this->cart->summary();
        if ($summary['count'] === 0) {
            return redirect()->route('shop.index')->with('error', 'Your bag is empty.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:40'],
            'shipping_city' => ['required', 'string', 'max:120'],
            'shipping_address' => ['required', 'string', 'max:500'],
            'customer_email' => ['nullable', 'email', 'max:150'],
            'payment_method' => ['required', 'in:'.implode(',', array_keys(Order::PAYMENT_METHODS))],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $order = DB::transaction(function () use ($validated, $summary, $request) {
            $email = ($validated['customer_email'] ?? null)
                ?: ($request->user()?->email ?? 'guest+'.preg_replace('/\D+/', '', $validated['customer_phone']).'@myshop.pk');

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => $request->user()?->id,
                'customer_name' => $validated['customer_name'],
                'customer_email' => $email,
                'customer_phone' => $validated['customer_phone'],
                'shipping_address' => $validated['shipping_address'],
                'shipping_city' => $validated['shipping_city'],
                'shipping_postal_code' => null,
                'notes' => $validated['notes'] ?? null,
                'subtotal' => $summary['subtotal'],
                'product_discount_total' => $summary['product_discount_total'],
                'coupon_code' => $summary['coupon_code'],
                'coupon_discount' => $summary['coupon_discount'],
                'shipping_cost' => $summary['shipping_cost'],
                'total' => $summary['total'],
                'status' => 'pending',
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'unpaid',
            ]);

            foreach ($summary['items'] as $item) {
                $product = $item['product'];
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'product_image' => $product->image_url,
                    'original_price' => $item['original_price'],
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'line_total' => $item['line_total'],
                ]);

                Product::where('id', $product->id)
                    ->where('stock', '>=', $item['quantity'])
                    ->decrement('stock', $item['quantity']);
            }

            if ($summary['coupon']) {
                $summary['coupon']->increment('used_count');
            }

            return $order;
        });

        $this->cart->clear();

        return redirect()->route('order.success', $order->order_number);
    }

    public function orderSuccess(string $orderNumber): View
    {
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        return view('shop.order-success', compact('order'));
    }

    public function trackOrder(Request $request): View
    {
        $order = null;
        $searched = false;

        if ($request->filled('order_number')) {
            $searched = true;
            $order = Order::with('items')
                ->where('order_number', trim($request->string('order_number')->toString()))
                ->first();
        }

        return view('shop.track-order', compact('order', 'searched'));
    }
}
