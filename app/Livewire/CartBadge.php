<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Attributes\On;
use Livewire\Component;

class CartBadge extends Component
{
    public int $count = 0;

    public function mount(): void
    {
        $this->count = app(CartService::class)->count();
    }

    #[On('cart-updated')]
    public function updateCount(?int $count = null): void
    {
        $this->count = $count ?? app(CartService::class)->count();
    }

    public function render()
    {
        return <<<'BLADE'
        <span class="cart-badge {{ $count > 0 ? '' : 'hidden' }}">{{ $count }}</span>
        BLADE;
    }
}
