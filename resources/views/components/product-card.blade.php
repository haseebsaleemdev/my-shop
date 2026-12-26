@props(['product', 'livewire' => false])
@php use App\Models\StoreSetting; @endphp

<article class="product-card">
    <a href="{{ route('shop.show', $product->slug) }}" class="product-thumb">
        <img
            src="{{ $product->display_image }}"
            alt="{{ $product->name }}"
            loading="lazy"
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
    </a>

    <div class="product-body">
        <div class="product-cat">{{ $product->category?->name ?? 'Collection' }}</div>
        <a href="{{ route('shop.show', $product->slug) }}">
            <h3 class="product-name">{{ $product->name }}</h3>
        </a>

        <div class="price-row">
            <span class="price-now {{ $product->is_on_sale ? 'is-sale' : '' }}">
                {{ StoreSetting::money($product->effective_price) }}
            </span>
            @if($product->is_on_sale)
                <span class="price-old">{{ StoreSetting::money($product->price) }}</span>
            @endif
        </div>

        <div class="card-actions">
            @if($product->stock > 0)
                @if($livewire)
                    <button type="button" wire:click="buyNow({{ $product->id }})" class="btn btn-primary btn-sm">
                        Buy Now
                    </button>
                    <button type="button" wire:click="addToCart({{ $product->id }})" class="btn btn-outline btn-sm" title="Add to Bag" aria-label="Add to Bag">
                        +
                    </button>
                @else
                    <form action="{{ route('cart.quick-add') }}" method="POST" style="margin:0;">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="buy_now" value="1">
                        <button type="submit" class="btn btn-primary btn-sm btn-block">Buy Now</button>
                    </form>
                    <form action="{{ route('cart.quick-add') }}" method="POST" style="margin:0;">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit" class="btn btn-outline btn-sm" title="Add to Bag" aria-label="Add to Bag">+</button>
                    </form>
                @endif
            @else
                <span class="btn btn-soft btn-sm btn-block" style="grid-column:1/-1;opacity:.65;cursor:not-allowed;">Out of Stock</span>
            @endif
        </div>
    </div>
</article>
