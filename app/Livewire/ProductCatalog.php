<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Services\CartService;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ProductCatalog extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'category')]
    public string $category = '';

    #[Url(as: 'sale')]
    public bool $onlySale = false;

    #[Url]
    public string $sort = 'featured';

    public ?string $toastMessage = null;

    public function mount(string $initialCategory = '', bool $initialSale = false, string $initialSearch = ''): void
    {
        if ($this->category === '' && $initialCategory !== '') {
            $this->category = $initialCategory;
        }
        if (! $this->onlySale && $initialSale) {
            $this->onlySale = true;
        }
        if ($this->search === '' && $initialSearch !== '') {
            $this->search = $initialSearch;
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategory(): void
    {
        $this->resetPage();
    }

    public function updatingOnlySale(): void
    {
        $this->resetPage();
    }

    public function selectCategory(string $slug): void
    {
        $this->category = $slug;
        $this->resetPage();
    }

    public function toggleSale(): void
    {
        $this->onlySale = ! $this->onlySale;
        $this->resetPage();
    }

    public function addToCart(int $productId): void
    {
        $cart = app(CartService::class);
        [$ok, $msg] = $cart->add($productId, 1);
        $this->toastMessage = $msg;
        $this->dispatch('cart-updated', count: $cart->count());
    }

    public function buyNow(int $productId)
    {
        $cart = app(CartService::class);
        [$ok, $msg] = $cart->add($productId, 1);
        if ($ok) {
            return $this->redirectRoute('checkout');
        }
        $this->toastMessage = $msg;
    }

    public function render()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $query = Product::active()->with('category');

        if ($this->search !== '') {
            $term = '%'.$this->search.'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('short_description', 'like', $term)
                    ->orWhere('sku', 'like', $term);
            });
        }

        if ($this->category !== '') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $this->category));
        }

        if ($this->onlySale) {
            $query->onSale();
        }

        match ($this->sort) {
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, price) DESC'),
            'discount' => $query->orderByRaw('CASE WHEN sale_price IS NOT NULL AND sale_price < price THEN ((price - sale_price) / price) ELSE 0 END DESC'),
            'newest' => $query->latest(),
            default => $query->orderByDesc('is_featured')->latest(),
        };

        return view('livewire.product-catalog', [
            'categories' => $categories,
            'products' => $query->paginate(12),
        ]);
    }
}
