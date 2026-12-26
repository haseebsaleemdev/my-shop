<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'description',
        'type',
        'value',
        'min_order_amount',
        'max_discount_amount',
        'usage_limit',
        'used_count',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'min_order_amount' => 'decimal:2',
            'max_discount_amount' => 'decimal:2',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function validateForSubtotal(float $subtotal): array
    {
        if (! $this->is_active) {
            return [false, 'This coupon is no longer active.'];
        }

        $now = now();
        if ($this->starts_at && $now->lt($this->starts_at)) {
            return [false, 'This coupon is not active yet.'];
        }
        if ($this->expires_at && $now->gt($this->expires_at)) {
            return [false, 'This coupon has expired.'];
        }
        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return [false, 'This coupon has reached its usage limit.'];
        }
        if ($subtotal < (float) $this->min_order_amount) {
            return [false, 'Minimum order amount of '.StoreSetting::money($this->min_order_amount).' required.'];
        }

        return [true, null];
    }

    public function calculateDiscount(float $subtotal): float
    {
        if ($subtotal <= 0) {
            return 0.0;
        }

        if ($this->type === 'percent') {
            $discount = ($subtotal * (float) $this->value) / 100;
            if ($this->max_discount_amount !== null) {
                $discount = min($discount, (float) $this->max_discount_amount);
            }
        } else {
            $discount = (float) $this->value;
        }

        return round(min($discount, $subtotal), 2);
    }
}
