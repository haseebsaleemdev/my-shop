<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CouponController extends Controller
{
    public function index(): View
    {
        $coupons = Coupon::latest()->get();
        $categories = Category::orderBy('name')->get();
        $onSaleCount = Product::onSale()->count();

        return view('admin.coupons.index', compact('coupons', 'categories', 'onSaleCount'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'description' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:percent,fixed'],
            'value' => ['required', 'numeric', 'min:1'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0'],
            'max_discount_amount' => ['nullable', 'numeric', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $data['code'] = strtoupper(trim($data['code']));
        $data['min_order_amount'] = $data['min_order_amount'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', true);

        Coupon::create($data);

        return back()->with('success', "Coupon {$data['code']} created.");
    }

    public function toggle(Coupon $coupon): RedirectResponse
    {
        $coupon->update(['is_active' => ! $coupon->is_active]);

        return back()->with('success', "Coupon {$coupon->code} status updated.");
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();

        return back()->with('success', 'Coupon deleted.');
    }

    public function applyBulkSale(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'discount_percent' => ['required', 'numeric', 'min:1', 'max:90'],
            'sale_ends_at' => ['nullable', 'date'],
            'badge' => ['nullable', 'string', 'max:60'],
        ]);

        $query = Product::query();
        if (! empty($data['category_id'])) {
            $query->where('category_id', $data['category_id']);
        }

        $products = $query->get();
        $factor = 1 - ((float) $data['discount_percent'] / 100);
        foreach ($products as $product) {
            $product->update([
                'sale_price' => round((float) $product->price * $factor),
                'sale_starts_at' => now(),
                'sale_ends_at' => $data['sale_ends_at'] ?? null,
                'badge' => $data['badge'] ?: ($data['discount_percent'].'% Off'),
            ]);
        }

        return back()->with('success', "Applied {$data['discount_percent']}% sale to {$products->count()} products!");
    }

    public function clearBulkSale(Request $request): RedirectResponse
    {
        $query = Product::query();
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }
        $count = $query->update([
            'sale_price' => null,
            'sale_starts_at' => null,
            'sale_ends_at' => null,
        ]);

        return back()->with('success', "Cleared active sales on {$count} products.");
    }
}
