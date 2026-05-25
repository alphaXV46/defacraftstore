<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Component;
use Livewire\Attributes\On;

class HeaderCartCount extends Component
{
    #[On('cart-updated')]
    public function refresh()
    {
        // Just refresh the component
    }

    public function render()
    {
        $cartCount = 0;
        if (auth()->check()) {
            $cartCount = app(CartService::class)->getItems()->count();
        }

        return view('livewire.header-cart-count', compact('cartCount'));
    }
}
