<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Product;
use App\Models\StoreSetting;

class CartService
{
    private const CART_KEY = 'myshop_cart';
    private const COUPON_KEY = 'myshop_coupon';

    public function getRawCart(): array
    {
        return session(self::CART_KEY, []);
    }

    public function add(int $productId, int $quantity = 1): array
    {
        $product = Product::active()->find($productId);
        if (! $product) {
            return [false, 'Product not found.'];
        }
        if ($product->stock <= 0) {
            return [false, 'This product is out of stock.'];
        }

        $cart = $this->getRawCart();
        $current = $cart[$productId] ?? 0;
        $newQty = min($current + max(1, $quantity), $product->stock);
        $cart[$productId] = $newQty;
        session([self::CART_KEY => $cart]);

        return [true, "{$product->name} added to cart."];
    }

    public function updateQuantity(int $productId, int $quantity): void
    {
        $cart = $this->getRawCart();
        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            $product = Product::active()->find($productId);
            if ($product) {
                $cart[$productId] = min($quantity, max(1, $product->stock));
            }
        }
        session([self::CART_KEY => $cart]);
    }

    public function remove(int $productId): void
    {
        $cart = $this->getRawCart();
        unset($cart[$productId]);
        session([self::CART_KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget([self::CART_KEY, self::COUPON_KEY]);
    }

    public function applyCoupon(string $code): array
    {
        $normalized = strtoupper(trim($code));
        $coupon = Coupon::where('code', $normalized)->first();
        if (! $coupon) {
            return [false, 'Invalid coupon code.'];
        }

        $summary = $this->summary(false);
        [$valid, $error] = $coupon->validateForSubtotal($summary['subtotal']);
        if (! $valid) {
            return [false, $error];
        }

        session([self::COUPON_KEY => $coupon->code]);

        return [true, "Coupon {$coupon->code} applied!"];
    }

    public function removeCoupon(): void
    {
        session()->forget(self::COUPON_KEY);
    }

    public function count(): int
    {
        return array_sum($this->getRawCart());
    }

    public function summary(bool $includeCoupon = true): array
    {
        $raw = $this->getRawCart();
        if (empty($raw)) {
            return [
                'items' => [],
                'count' => 0,
                'original_subtotal' => 0.0,
                'subtotal' => 0.0,
                'product_discount_total' => 0.0,
                'coupon' => null,
                'coupon_code' => null,
                'coupon_discount' => 0.0,
                'free_shipping_threshold' => (float) StoreSetting::getValue('free_shipping_threshold', 5000),
                'shipping_cost' => 0.0,
                'total' => 0.0,
            ];
        }

        $products = Product::active()
            ->with('category')
            ->whereIn('id', array_keys($raw))
            ->get()
            ->keyBy('id');

        $items = [];
        $originalSubtotal = 0.0;
        $subtotal = 0.0;
        $productDiscountTotal = 0.0;
        $count = 0;

        foreach ($raw as $productId => $qty) {
            $product = $products->get($productId);
            if (! $product || $product->stock <= 0) {
                continue;
            }
            $qty = min((int) $qty, $product->stock);
            $unitPrice = $product->effective_price;
            $origPrice = (float) $product->price;
            $lineTotal = round($unitPrice * $qty, 2);
            $origLineTotal = round($origPrice * $qty, 2);

            $originalSubtotal += $origLineTotal;
            $subtotal += $lineTotal;
            $productDiscountTotal += max(0, $origLineTotal - $lineTotal);
            $count += $qty;

            $items[] = [
                'product' => $product,
                'quantity' => $qty,
                'original_price' => $origPrice,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
                'line_savings' => round(max(0, $origLineTotal - $lineTotal), 2),
            ];
        }

        $coupon = null;
        $couponCode = null;
        $couponDiscount = 0.0;

        if ($includeCoupon && session(self::COUPON_KEY)) {
            $found = Coupon::where('code', session(self::COUPON_KEY))->first();
            if ($found) {
                [$valid] = $found->validateForSubtotal($subtotal);
                if ($valid) {
                    $coupon = $found;
                    $couponCode = $found->code;
                    $couponDiscount = $found->calculateDiscount($subtotal);
                } else {
                    $this->removeCoupon();
                }
            }
        }

        $freeThreshold = (float) StoreSetting::getValue('free_shipping_threshold', 5000);
        $flatShipping = (float) StoreSetting::getValue('flat_shipping_fee', 250);
        $afterCoupon = max(0, $subtotal - $couponDiscount);
        $shippingCost = ($count > 0 && $afterCoupon < $freeThreshold) ? $flatShipping : 0.0;
        $total = round($afterCoupon + $shippingCost, 2);

        return [
            'items' => $items,
            'count' => $count,
            'original_subtotal' => round($originalSubtotal, 2),
            'subtotal' => round($subtotal, 2),
            'product_discount_total' => round($productDiscountTotal, 2),
            'coupon' => $coupon,
            'coupon_code' => $couponCode,
            'coupon_discount' => round($couponDiscount, 2),
            'free_shipping_threshold' => $freeThreshold,
            'shipping_cost' => round($shippingCost, 2),
            'total' => $total,
        ];
    }
}
