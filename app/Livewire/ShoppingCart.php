<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Component;

class ShoppingCart extends Component
{
    public string $couponInput = '';
    public ?string $feedback = null;
    public bool $feedbackError = false;

    public function increment(int $productId): void
    {
        $cart = app(CartService::class);
        $raw = $cart->getRawCart();
        $cart->updateQuantity($productId, ($raw[$productId] ?? 0) + 1);
        $this->dispatch('cart-updated', count: $cart->count());
    }

    public function decrement(int $productId): void
    {
        $cart = app(CartService::class);
        $raw = $cart->getRawCart();
        $cart->updateQuantity($productId, ($raw[$productId] ?? 1) - 1);
        $this->dispatch('cart-updated', count: $cart->count());
    }

    public function removeItem(int $productId): void
    {
        $cart = app(CartService::class);
        $cart->remove($productId);
        $this->dispatch('cart-updated', count: $cart->count());
    }

    public function applyCoupon(): void
    {
        if (trim($this->couponInput) === '') {
            $this->feedback = 'Please enter a promo code.';
            $this->feedbackError = true;

            return;
        }

        $cart = app(CartService::class);
        [$ok, $msg] = $cart->applyCoupon($this->couponInput);
        $this->feedback = $msg;
        $this->feedbackError = ! $ok;
        if ($ok) {
            $this->couponInput = '';
        }
    }

    public function removeCoupon(): void
    {
        app(CartService::class)->removeCoupon();
        $this->feedback = 'Coupon removed.';
        $this->feedbackError = false;
    }

    public function render()
    {
        $summary = app(CartService::class)->summary();

        return view('livewire.shopping-cart', [
            'summary' => $summary,
        ]);
    }
}
