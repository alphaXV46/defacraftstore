<?php

namespace App\Livewire;

use App\Services\WishlistService;
use Livewire\Component;

class WishlistPage extends Component
{
    /**
     * Resolve WishlistService dynamically to avoid serialization issues.
     */
    protected function getWishlistService()
    {
        return app(WishlistService::class);
    }

    public function removeItem(int $itemId)
    {
        if ($this->getWishlistService()->removeItem($itemId)) {
            $this->dispatch('wishlist-updated');
            $this->dispatch('toast', type: 'success', message: 'Produk dihapus dari wishlist.');
        }
    }

    public function moveToCart(int $itemId)
    {
        $result = $this->getWishlistService()->moveToCart($itemId);

        if ($result[0]) {
            $this->dispatch('wishlist-updated');
            $this->dispatch('cart-updated');
            $this->dispatch('toast', type: 'success', message: $result[1]);
        } else {
            $this->dispatch('toast', type: 'danger', message: $result[1]);
        }
    }

    public function render()
    {
        $wishlist = $this->getWishlistService()->getItems();

        return view('livewire.wishlist-page', compact('wishlist'))
            ->layout('layouts.app');
    }
}
