@extends('layouts.shop')
@section('title', 'Home')

@php use App\Models\StoreSetting; @endphp

@section('content')
<div class="container">
    {{-- Quick Search Bar on Mobile --}}
    <div style="padding-top:12px;">
        <form action="{{ route('shop.index') }}" method="GET" class="search-pill">
            <svg width="17" height="17" fill="none" stroke="#6E6862" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <input type="search" name="q" placeholder="Search dresses, coats, bags, watches..." autocomplete="off">
        </form>
    </div>

    {{-- Horizontal Category Pills --}}
    <div style="padding-top:12px;">
        <div class="pills-scroll">
            <a href="{{ route('shop.index') }}" class="cat-pill active">All</a>
            <a href="{{ route('shop.index', ['sale' => 1]) }}" class="cat-pill sale-pill" style="color:#C93B2B;border-color:#F3C6C1;background:#FDF0EE;">Flash Sale</a>
            @foreach($categories as $cat)
                <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="cat-pill">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Editorial Hero Banner (Dynamic from Admin Settings) --}}
    <section class="hero-wrap">
        <div class="hero-card">
            <img
                src="{{ $settings['hero_image_url'] ?? '/images/placeholder-product.svg' }}"
                alt="Featured Collection"
                class="hero-bg"
                onerror="this.style.display='none'"
            >
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <span class="hero-eyebrow">{{ $settings['hero_eyebrow'] ?? 'NEW SEASON DROP' }}</span>
                <h1 class="hero-title">{{ $settings['hero_title'] ?? 'Effortless Style, Crafted for Everyday.' }}</h1>
                <p class="hero-subtitle">{{ $settings['hero_subtitle'] ?? 'Fast delivery across Pakistan with Cash on Delivery.' }}</p>
                <div class="hero-actions">
                    <a href="{{ route('shop.index', ['sale' => 1]) }}" class="btn btn-sale">
                        {{ $settings['hero_cta_text'] ?? 'Shop Sale Collection' }}
                    </a>
                    <a href="{{ route('shop.index') }}" class="btn" style="background:rgba(255,255,255,0.16);color:#fff;border-color:rgba(255,255,255,0.35);backdrop-filter:blur(8px);">
                        Explore All
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Active Promo Codes Strip --}}
    @if($activeCoupons->isNotEmpty())
        <section class="section" style="padding-bottom:6px;">
            <div class="coupon-strip">
                @foreach($activeCoupons as $coupon)
                    <div class="coupon-chip">
                        <div>
                            <div style="font-size:13px;font-weight:700;color:#141414;">
                                @if($coupon->type === 'percent')
                                    {{ (int) $coupon->value }}% EXTRA OFF
                                @else
                                    {{ StoreSetting::money($coupon->value) }} OFF
                                @endif
                            </div>
                            <div style="font-size:12px;color:#6E6862;">{{ $coupon->description }}</div>
                        </div>
                        <button
                            type="button"
                            class="coupon-code-tag"
                            style="border:none;cursor:pointer;"
                            onclick="navigator.clipboard?.writeText('{{ $coupon->code }}');this.textContent='COPIED!';setTimeout(()=>this.textContent='{{ $coupon->code }}',1400);"
                            title="Tap to copy code"
                        >{{ $coupon->code }}</button>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Flash Sale Section --}}
    @if($flashSaleProducts->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                    <h2 class="section-title">{{ $settings['flash_sale_title'] ?? 'Flash Sale Deals' }}</h2>
                    <span class="countdown-pill" id="sale-countdown" data-ends="{{ $settings['flash_sale_ends_at'] ?? now()->addDays(2)->toIso8601String() }}">
                        Ends soon
                    </span>
                </div>
                <a href="{{ route('shop.index', ['sale' => 1]) }}" class="section-link">View all &rarr;</a>
            </div>
            <div class="product-grid">
                @foreach($flashSaleProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Featured / Curated Products --}}
    <section class="section">
        <div class="section-head">
            <h2 class="section-title">Curated For You</h2>
            <a href="{{ route('shop.index') }}" class="section-link">Browse all &rarr;</a>
        </div>
        <div class="product-grid">
            @foreach($featuredProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
(function(){
    var el = document.getElementById('sale-countdown');
    if (!el) return;
    var end = new Date(el.dataset.ends).getTime();
    function tick() {
        var diff = Math.max(0, end - Date.now());
        if (diff <= 0) { el.textContent = 'Limited Offer'; return; }
        var d = Math.floor(diff / 86400000);
        var h = Math.floor((diff % 86400000) / 3600000);
        var m = Math.floor((diff % 3600000) / 60000);
        var s = Math.floor((diff % 60000) / 1000);
        el.textContent = (d > 0 ? d + 'd ' : '') + String(h).padStart(2,'0') + 'h : ' + String(m).padStart(2,'0') + 'm : ' + String(s).padStart(2,'0') + 's';
    }
    tick();
    setInterval(tick, 1000);
})();
</script>
@endpush
