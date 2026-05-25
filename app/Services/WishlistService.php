<?php

namespace App\Services;

use App\Models\Wishlist;
use App\Models\Produk;
use Illuminate\Support\Facades\Auth;

class WishlistService
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Get all wishlist items for the authenticated user.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getItems()
    {
        return Wishlist::where('user_id', Auth::id())
            ->with('produk')
            ->latest()
            ->get();
    }

    /**
     * Toggle a product in the wishlist.
     *
     * @param int $produkId
     * @return array [string $status ('added'|'removed'), string $message]
     */
    public function toggle(int $produkId): array
    {
        $existing = Wishlist::where('user_id', Auth::id())
            ->where('produk_id', $produkId)
            ->first();

        if ($existing) {
            $existing->delete();
            return [
                'status' => 'removed',
                'message' => 'Dihapus dari wishlist'
            ];
        } else {
            Wishlist::create([
                'user_id' => Auth::id(),
                'produk_id' => $produkId
            ]);
            return [
                'status' => 'added',
                'message' => 'Ditambahkan ke wishlist'
            ];
        }
    }

    /**
     * Remove item from wishlist.
     *
     * @param int $itemId
     * @return bool
     */
    public function removeItem(int $itemId): bool
    {
        $wishlist = Wishlist::where('user_id', Auth::id())
            ->where('id', $itemId)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            return true;
        }

        return false;
    }

    /**
     * Move item from wishlist to cart.
     *
     * @param int $itemId
     * @return array [bool $success, string $message]
     */
    public function moveToCart(int $itemId): array
    {
        $wishlist = Wishlist::where('user_id', Auth::id())
            ->where('id', $itemId)
            ->with('produk')
            ->firstOrFail();

        // Cek stok produk
        if (!$wishlist->produk->hasStock(1)) {
            return [false, 'Stok produk tidak tersedia untuk dipindahkan!'];
        }

        // Tambah ke keranjang via CartService
        $cartResult = $this->cartService->addItem($wishlist->produk_id, 1);

        if ($cartResult[0]) {
            // Hapus dari wishlist
            $wishlist->delete();
            return [true, 'Produk berhasil dipindahkan ke keranjang!'];
        }

        return [false, $cartResult[1]];
    }
}
