@php use App\Models\StoreSetting; @endphp

<div>
    @if($summary['count'] === 0)
        <div class="card" style="text-align:center;padding:48px 20px;margin:18px 0 36px;">
            <h2 style="font-family:var(--font-serif);margin:0 0 8px;">Your bag is empty</h2>
            <p style="color:var(--ink-muted);margin:0 0 18px;">Explore our latest drops and flash sale discounts.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary">Start Shopping</a>
        </div>
    @else
        {{-- Free shipping progress banner --}}
        @php
            $remaining = max(0, $summary['free_shipping_threshold'] - max(0, $summary['subtotal'] - $summary['coupon_discount']));
        @endphp
        <div class="flash-toast {{ $remaining <= 0 ? 'flash-success' : '' }}" style="{{ $remaining > 0 ? 'background:var(--surface-soft);color:var(--ink);border:1px solid var(--border);' : '' }}margin-top:12px;">
            @if($remaining <= 0)
                <span>You unlocked <strong>FREE Delivery</strong> across Pakistan!</span>
            @else
                <span>Add <strong>{{ StoreSetting::money($remaining) }}</strong> more for <strong>FREE Delivery</strong></span>
            @endif
        </div>

        <div class="two-col">
            {{-- Cart Items --}}
            <div style="display:flex;flex-direction:column;gap:12px;">
                @foreach($summary['items'] as $item)
                    <div class="card" style="display:flex;gap:14px;align-items:center;padding:14px;" wire:key="cart-{{ $item['product']->id }}">
                        <a href="{{ route('shop.show', $item['product']->slug) }}" style="width:76px;height:94px;flex:0 0 76px;border-radius:12px;overflow:hidden;background:var(--surface-soft);">
                            <img src="{{ $item['product']->display_image }}" alt="{{ $item['product']->name }}" style="width:100%;height:100%;object-fit:cover;" onerror="this.src='/images/placeholder-product.svg'">
                        </a>
                        <div style="flex:1;min-width:0;">
                            <div class="product-cat">{{ $item['product']->category?->name }}</div>
                            <a href="{{ route('shop.show', $item['product']->slug) }}" style="font-weight:600;font-size:14.5px;display:block;margin:2px 0;">
                                {{ $item['product']->name }}
                            </a>
                            <div class="price-row" style="margin-bottom:8px;">
                                <span class="price-now {{ $item['product']->is_on_sale ? 'is-sale' : '' }}">{{ StoreSetting::money($item['unit_price']) }}</span>
                                @if($item['product']->is_on_sale)
                                    <span class="price-old">{{ StoreSetting::money($item['original_price']) }}</span>
                                @endif
                            </div>
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;">
                                <div class="qty-stepper">
                                    <button type="button" wire:click="decrement({{ $item['product']->id }})">&minus;</button>
                                    <span>{{ $item['quantity'] }}</span>
                                    <button type="button" wire:click="increment({{ $item['product']->id }})">+</button>
                                </div>
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <strong>{{ StoreSetting::money($item['line_total']) }}</strong>
                                    <button type="button" wire:click="removeItem({{ $item['product']->id }})" style="border:none;background:none;color:var(--sale);font-size:12.5px;font-weight:600;cursor:pointer;">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Summary + Promo Code --}}
            <div class="card">
                <h3 style="margin:0 0 12px;font-family:var(--font-serif);font-size:20px;">Order Summary</h3>

                {{-- Coupon Box --}}
                <div style="margin-bottom:14px;padding-bottom:14px;border-bottom:1px solid var(--border);">
                    @if($summary['coupon_code'])
                        <div style="display:flex;align-items:center;justify-content:space-between;background:var(--success-soft);color:var(--success);padding:9px 12px;border-radius:12px;font-size:13px;font-weight:600;">
                            <span>Code {{ $summary['coupon_code'] }} applied</span>
                            <button type="button" wire:click="removeCoupon" style="border:none;background:none;color:var(--sale);font-weight:700;cursor:pointer;">Remove</button>
                        </div>
                    @else
                        <form wire:submit="applyCoupon" style="display:flex;gap:8px;">
                            <input
                                type="text"
                                wire:model="couponInput"
                                placeholder="Promo code (e.g. WELCOME10)"
                                class="form-control"
                                style="text-transform:uppercase;"
                            >
                            <button type="submit" class="btn btn-outline btn-sm" style="min-height:44px;">Apply</button>
                        </form>
                    @endif

                    @if($feedback)
                        <div style="margin-top:6px;font-size:12.5px;color:{{ $feedbackError ? 'var(--sale)' : 'var(--success)' }};font-weight:600;">
                            {{ $feedback }}
                        </div>
                    @endif
                </div>

                <div class="summary-row">
                    <span style="color:var(--ink-muted);">Items ({{ $summary['count'] }})</span>
                    <span>{{ StoreSetting::money($summary['original_subtotal']) }}</span>
                </div>
                @if($summary['product_discount_total'] > 0)
                    <div class="summary-row" style="color:var(--success);">
                        <span>Sale Discount</span>
                        <span>-{{ StoreSetting::money($summary['product_discount_total']) }}</span>
                    </div>
                @endif
                @if($summary['coupon_discount'] > 0)
                    <div class="summary-row" style="color:var(--success);">
                        <span>Coupon ({{ $summary['coupon_code'] }})</span>
                        <span>-{{ StoreSetting::money($summary['coupon_discount']) }}</span>
                    </div>
                @endif
                <div class="summary-row">
                    <span style="color:var(--ink-muted);">Delivery</span>
                    <span>{{ $summary['shipping_cost'] > 0 ? StoreSetting::money($summary['shipping_cost']) : 'FREE' }}</span>
                </div>
                <div class="summary-row summary-total">
                    <span>Total</span>
                    <span>{{ StoreSetting::money($summary['total']) }}</span>
                </div>

                <a href="{{ route('checkout') }}" class="btn btn-primary btn-block" style="margin-top:14px;">
                    Express Checkout &rarr;
                </a>
                <a href="{{ route('shop.index') }}" class="btn btn-soft btn-block" style="margin-top:8px;">
                    Continue Shopping
                </a>
            </div>
        </div>
    @endif
</div>
