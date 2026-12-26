@extends('layouts.shop')
@section('title', 'Express Checkout')

@php use App\Models\StoreSetting; @endphp

@section('content')
<div class="container">
    <div style="padding-top:16px;display:flex;align-items:center;justify-content:space-between;gap:10px;">
        <div>
            <h1 class="section-title" style="font-size:25px;">Express Checkout</h1>
            <p style="margin:2px 0 0;font-size:13px;color:var(--ink-muted);">Complete your order in under 30 seconds — no account required.</p>
        </div>
        <a href="{{ route('cart') }}" class="section-link">&larr; Edit Bag</a>
    </div>

    <div class="two-col">
        {{-- Short Checkout Form --}}
        <form action="{{ route('checkout.place') }}" method="POST" class="card">
            @csrf
            <h2 style="margin:0 0 14px;font-family:var(--font-serif);font-size:20px;">Delivery Details</h2>

            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label" for="customer_name">Full Name *</label>
                    <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" required placeholder="e.g. Ayesha Khan" class="form-control">
                    @error('customer_name')<div class="error-text">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="customer_phone">Mobile / WhatsApp *</label>
                    <input id="customer_phone" type="tel" name="customer_phone" value="{{ old('customer_phone', auth()->user()?->phone) }}" required placeholder="03XX-XXXXXXX" class="form-control">
                    @error('customer_phone')<div class="error-text">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-row form-row-2">
                <div class="form-group">
                    <label class="form-label" for="shipping_city">City *</label>
                    <select id="shipping_city" name="shipping_city" required class="form-control">
                        <option value="">Select city...</option>
                        @foreach($pakistanCities as $city)
                            <option value="{{ $city }}" {{ old('shipping_city') === $city ? 'selected' : '' }}>{{ $city }}</option>
                        @endforeach
                    </select>
                    @error('shipping_city')<div class="error-text">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="customer_email">Email (Optional)</label>
                    <input id="customer_email" type="email" name="customer_email" value="{{ old('customer_email', auth()->user()?->email) }}" placeholder="For order receipt" class="form-control">
                    @error('customer_email')<div class="error-text">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="shipping_address">Complete Delivery Address *</label>
                <textarea id="shipping_address" name="shipping_address" rows="2" required placeholder="House #, Street, Sector / Block, Landmark" class="form-control">{{ old('shipping_address') }}</textarea>
                @error('shipping_address')<div class="error-text">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Payment Method *</label>
                <div class="pay-grid">
                    @foreach($paymentMethods as $key => $label)
                        <label class="pay-option">
                            <input type="radio" name="payment_method" value="{{ $key }}" {{ old('payment_method', 'cod') === $key ? 'checked' : '' }}>
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                @error('payment_method')<div class="error-text">{{ $message }}</div>@enderror
            </div>

            <div class="form-group" style="margin-bottom:18px;">
                <label class="form-label" for="notes">Order Note (Optional)</label>
                <input id="notes" type="text" name="notes" value="{{ old('notes') }}" placeholder="Size preference, delivery timing..." class="form-control">
            </div>

            <button type="submit" class="btn btn-primary btn-block" style="min-height:50px;font-size:15.5px;">
                Place Order &bull; {{ StoreSetting::money($summary['total']) }}
            </button>
        </form>

        {{-- Right Column: Compact Summary + Inline Coupon --}}
        <div class="card">
            <h3 style="margin:0 0 12px;font-family:var(--font-serif);font-size:20px;">Your Bag ({{ $summary['count'] }})</h3>

            <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:14px;padding-bottom:14px;border-bottom:1px solid var(--border);">
                @foreach($summary['items'] as $item)
                    <div style="display:flex;align-items:center;gap:10px;">
                        <img src="{{ $item['product']->display_image }}" alt="{{ $item['product']->name }}" style="width:52px;height:62px;object-fit:cover;border-radius:10px;background:var(--surface-soft);" onerror="this.src='/images/placeholder-product.svg'">
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:13.5px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $item['product']->name }}</div>
                            <div style="font-size:12px;color:var(--ink-muted);">Qty {{ $item['quantity'] }} &times; {{ StoreSetting::money($item['unit_price']) }}</div>
                        </div>
                        <strong style="font-size:13.5px;">{{ StoreSetting::money($item['line_total']) }}</strong>
                    </div>
                @endforeach
            </div>

            {{-- Inline Promo Code --}}
            <div style="margin-bottom:14px;padding-bottom:14px;border-bottom:1px solid var(--border);">
                @if($summary['coupon_code'])
                    <div style="display:flex;align-items:center;justify-content:space-between;background:var(--success-soft);color:var(--success);padding:8px 12px;border-radius:10px;font-size:13px;font-weight:600;">
                        <span>Coupon {{ $summary['coupon_code'] }} applied</span>
                        <form action="{{ route('checkout.coupon.remove') }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" style="border:none;background:none;color:var(--sale);font-weight:700;cursor:pointer;">Remove</button>
                        </form>
                    </div>
                @else
                    <form action="{{ route('checkout.coupon.apply') }}" method="POST" style="display:flex;gap:8px;">
                        @csrf
                        <input type="text" name="coupon_code" placeholder="Promo code (WELCOME10)" class="form-control" style="text-transform:uppercase;">
                        <button type="submit" class="btn btn-outline btn-sm" style="min-height:44px;">Apply</button>
                    </form>
                @endif
            </div>

            <div class="summary-row">
                <span style="color:var(--ink-muted);">Subtotal</span>
                <span>{{ StoreSetting::money($summary['original_subtotal']) }}</span>
            </div>
            @if($summary['product_discount_total'] > 0)
                <div class="summary-row" style="color:var(--success);">
                    <span>Sale Savings</span>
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
                <span>Grand Total</span>
                <span>{{ StoreSetting::money($summary['total']) }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
