<div>
    {{-- Live Search + Sort --}}
    <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:12px;">
        <div class="search-pill" style="flex:1;min-width:220px;">
            <svg width="17" height="17" fill="none" stroke="#6E6862" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <input
                type="search"
                wire:model.live.debounce.250ms="search"
                placeholder="Search products, SKU..."
            >
        </div>

        <select wire:model.live="sort" class="form-control" style="width:auto;min-width:170px;border-radius:999px;min-height:42px;">
            <option value="featured">Sort: Featured</option>
            <option value="discount">Biggest Discount</option>
            <option value="price_asc">Price: Low to High</option>
            <option value="price_desc">Price: High to Low</option>
            <option value="newest">Newest First</option>
        </select>
    </div>

    {{-- Horizontal Filter Pills --}}
    <div class="pills-scroll" style="margin-bottom:16px;">
        <button type="button" wire:click="selectCategory('')" class="cat-pill {{ $category === '' ? 'active' : '' }}">
            All
        </button>
        <button type="button" wire:click="toggleSale" class="cat-pill sale-pill {{ $onlySale ? 'active' : '' }}" style="{{ $onlySale ? '' : 'color:#C93B2B;border-color:#F3C6C1;background:#FDF0EE;' }}">
            On Sale Only
        </button>
        @foreach($categories as $cat)
            <button type="button" wire:click="selectCategory('{{ $cat->slug }}')" class="cat-pill {{ $category === $cat->slug ? 'active' : '' }}">
                {{ $cat->name }}
            </button>
        @endforeach
    </div>

    @if($toastMessage)
        <div class="flash-toast flash-success" style="margin-bottom:14px;">
            <span>{{ $toastMessage }}</span>
            <a href="{{ route('cart') }}" style="font-weight:700;text-decoration:underline;">View Bag</a>
        </div>
    @endif

    {{-- Product Grid --}}
    @if($products->isEmpty())
        <div class="card" style="text-align:center;padding:42px 20px;">
            <h3 style="margin:0 0 6px;font-family:var(--font-serif);">No products match your filter</h3>
            <p style="margin:0 0 16px;color:var(--ink-muted);">Try clearing your search or viewing all categories.</p>
            <button type="button" wire:click="$set('search', ''); $set('category', ''); $set('onlySale', false);" class="btn btn-primary btn-sm">
                Reset Filters
            </button>
        </div>
    @else
        <div class="product-grid" wire:loading.style="opacity:0.65">
            @foreach($products as $product)
                <x-product-card :product="$product" :livewire="true" wire:key="prod-{{ $product->id }}" />
            @endforeach
        </div>

        <div style="margin-top:24px;">
            {{ $products->links() }}
        </div>
    @endif
</div>
