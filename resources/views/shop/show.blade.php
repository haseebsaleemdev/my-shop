@extends('layouts.shop')
@section('title', $product->name)

@php use App\Models\StoreSetting; @endphp

@section('content')
<div class="container">
    <div style="padding-top:14px;font-size:13px;color:var(--ink-muted);">
        <a href="{{ route('home') }}">Home</a> /
        <a href="{{ route('shop.index', ['category' => $product->category?->slug]) }}">{{ $product->category?->name ?? 'Shop' }}</a> /
        <span style="color:var(--ink);">{{ $product->name }}</span>
    </div>

    <div class="pdp-grid">
        <div class="pdp-gallery">
            <img
                src="{{ $product->display_image }}"
                alt="{{ $product->name }}"
                onerror="this.src='/images/placeholder-product.svg'"
            >
            <div class="badge-stack">
                @if($product->is_on_sale)
                    <span class="pill-badge pill-sale">-{{ $product->discount_percentage }}% OFF</span>
                @endif
                @if($product->badge)
                    <span class="pill-badge pill-dark">{{ $product->badge }}</span>
                @endif
            </div>
        </div>

        <div>
            <div class="product-cat" style="margin-bottom:6px;">{{ $product->category?->name ?? 'Collection' }} • SKU: {{ $product->sku }}</div>
            <h1 style="font-family:var(--font-serif);font-size:clamp(24px,4vw,34px);line-height:1.18;margin:0 0 10px;">
                {{ $product->name }}
            </h1>

            <div class="price-row" style="margin-bottom:14px;">
                <span class="price-now {{ $product->is_on_sale ? 'is-sale' : '' }}" style="font-size:24px;">
                    {{ StoreSetting::money($product->effective_price) }}
                </span>
                @if($product->is_on_sale)
                    <span class="price-old" style="font-size:16px;">{{ StoreSetting::money($product->price) }}</span>
                    <span class="status-pill status-delivered">You save {{ StoreSetting::money($product->savings_amount) }}</span>
                @endif
            </div>

            <p style="color:var(--ink-muted);margin:0 0 16px;">{{ $product->short_description }}</p>

            <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;font-size:13px;">
                @if($product->stock > 0)
                    <span class="status-pill status-delivered">In Stock ({{ $product->stock }} left)</span>
                @else
                    <span class="status-pill status-cancelled">Out of Stock</span>
                @endif
                <span style="color:var(--ink-muted);">Cash on Delivery available across Pakistan</span>
            </div>

            @if($product->stock > 0)
                <form action="{{ route('cart.quick-add') }}" method="POST" style="display:flex;flex-direction:column;gap:10px;">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div style="display:flex;align-items:center;gap:12px;">
                        <label for="qty" class="form-label" style="margin:0;">Quantity</label>
                        <input
                            id="qty"
                            type="number"
                            name="quantity"
                            value="1"
                            min="1"
                            max="{{ $product->stock }}"
                            class="form-control"
                            style="width:90px;text-align:center;"
                        >
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:4px;">
                        <button type="submit" name="buy_now" value="1" class="btn btn-primary btn-block">
                            Buy Now (Express)
                        </button>
                        <button type="submit" class="btn btn-outline btn-block">
                            Add to Bag
                        </button>
                    </div>
                </form>
            @endif

            @if($product->description)
                <div class="card" style="margin-top:22px;padding:16px;">
                    <h3 style="margin:0 0 8px;font-size:14px;text-transform:uppercase;letter-spacing:0.06em;">Details & Care</h3>
                    <p style="margin:0;color:var(--ink-muted);white-space:pre-line;">{{ $product->description }}</p>
                </div>
            @endif
        </div>
    </div>

    @if($related->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <h2 class="section-title">You May Also Like</h2>
            </div>
            <div class="product-grid">
                @foreach($related as $item)
                    <x-product-card :product="$item" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
