<?php

namespace App\Livewire;

use App\Services\WishlistService;
use Livewire\Component;
use Livewire\Attributes\On;

class HeaderWishlistCount extends Component
{
    #[On('wishlist-updated')]
    public function refresh()
    {
        // Just refresh the component
    }

    public function render()
    {
        $wishlistCount = 0;
        if (auth()->check()) {
            $wishlistCount = app(WishlistService::class)->getItems()->count();
        }

        return view('livewire.header-wishlist-count', compact('wishlistCount'));
    }
}
