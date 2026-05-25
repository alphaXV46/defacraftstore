<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Component;

class CartPage extends Component
{
    /**
     * Resolve CartService dynamically to avoid serialization issues.
     */
    protected function getCartService()
    {
        return app(CartService::class);
    }

    public function toggleCheck(int $itemId)
    {
        $this->getCartService()->toggleCheck($itemId);
        $this->dispatch('cart-updated');
    }

    public function selectAll(bool $checked)
    {
        $this->getCartService()->selectAll($checked);
        $this->dispatch('cart-updated');
    }

    public function incrementQuantity(int $itemId, int $currentJumlah, int $stok)
    {
        if ($currentJumlah >= $stok) {
            $this->dispatch('toast', type: 'warning', message: 'Stok produk tidak mencukupi!');
            return;
        }

        $result = $this->getCartService()->updateQuantity($itemId, $currentJumlah + 1);
        if ($result[0]) {
            $this->dispatch('cart-updated');
        } else {
            $this->dispatch('toast', type: 'danger', message: $result[1]);
        }
    }

    public function decrementQuantity(int $itemId, int $currentJumlah)
    {
        if ($currentJumlah <= 1) {
            return;
        }

        $result = $this->getCartService()->updateQuantity($itemId, $currentJumlah - 1);
        if ($result[0]) {
            $this->dispatch('cart-updated');
        } else {
            $this->dispatch('toast', type: 'danger', message: $result[1]);
        }
    }

    public function updateQuantityInput(int $itemId, int $jumlah)
    {
        $result = $this->getCartService()->updateQuantity($itemId, $jumlah);
        if ($result[0]) {
            $this->dispatch('cart-updated');
            $this->dispatch('toast', type: 'success', message: 'Jumlah produk diperbarui.');
        } else {
            $this->dispatch('toast', type: 'danger', message: $result[1]);
        }
    }

    public function removeItem(int $itemId)
    {
        if ($this->getCartService()->removeItem($itemId)) {
            $this->dispatch('cart-updated');
            $this->dispatch('toast', type: 'success', message: 'Produk berhasil dihapus dari keranjang.');
        }
    }

    public function render()
    {
        $cartService = $this->getCartService();
        $keranjang = $cartService->getItems();
        $total = $cartService->getCheckedTotal();
        $checkedCount = $cartService->getCheckedCount();
        
        $allChecked = $keranjang->count() > 0 && $keranjang->every(fn($item) => $item->checked);

        return view('livewire.cart-page', compact('keranjang', 'total', 'checkedCount', 'allChecked'))
            ->layout('layouts.app');
    }
}
