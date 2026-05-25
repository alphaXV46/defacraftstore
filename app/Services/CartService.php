<?php

namespace App\Services;

use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Support\Facades\Auth;

class CartService
{
    /**
     * Get all cart items for the authenticated user.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getItems()
    {
        return Keranjang::where('user_id', Auth::id())
            ->with('produk')
            ->get();
    }

    /**
     * Get checked total price.
     *
     * @return float|int
     */
    public function getCheckedTotal()
    {
        return $this->getItems()
            ->where('checked', true)
            ->sum(function ($item) {
                $harga = $item->produk->harga_diskon > 0 ? $item->produk->harga_diskon : $item->produk->harga;
                return $harga * $item->jumlah;
            });
    }

    /**
     * Get checked items count.
     *
     * @return int
     */
    public function getCheckedCount()
    {
        return Keranjang::where('user_id', Auth::id())
            ->where('checked', true)
            ->count();
    }

    /**
     * Add or increment product in cart.
     *
     * @param int $produkId
     * @param int $jumlah
     * @return array [bool $success, string $message]
     */
    public function addItem(int $produkId, int $jumlah = 1): array
    {
        $produk = Produk::findOrFail($produkId);

        // Cek stok tersedia
        if (!$produk->hasStock($jumlah)) {
            return [false, 'Stok tidak mencukupi! Stok tersedia: ' . $produk->stok];
        }

        $hargaYangDigunakan = $produk->harga_diskon > 0 ? $produk->harga_diskon : $produk->harga;

        $existing = Keranjang::where('user_id', Auth::id())
            ->where('produk_id', $produkId)
            ->first();

        if ($existing) {
            $jumlahBaru = $existing->jumlah + $jumlah;
            if (!$produk->hasStock($jumlahBaru)) {
                return [false, 'Stok tidak mencukupi! Stok tersedia: ' . $produk->stok];
            }

            $existing->update([
                'jumlah' => $jumlahBaru,
                'harga' => $hargaYangDigunakan,
                'checked' => true
            ]);
        } else {
            Keranjang::create([
                'user_id' => Auth::id(),
                'produk_id' => $produkId,
                'jumlah' => $jumlah,
                'harga' => $hargaYangDigunakan,
                'checked' => true
            ]);
        }

        return [true, 'Produk berhasil ditambahkan ke keranjang!'];
    }

    /**
     * Update cart item quantity.
     *
     * @param int $itemId
     * @param int $jumlah
     * @return array [bool $success, string $message]
     */
    public function updateQuantity(int $itemId, int $jumlah): array
    {
        if ($jumlah < 1) {
            return [false, 'Jumlah minimal adalah 1.'];
        }

        $keranjang = Keranjang::where('user_id', Auth::id())
            ->where('id', $itemId)
            ->firstOrFail();

        if (!$keranjang->produk->hasStock($jumlah)) {
            return [false, 'Stok tidak mencukupi! Stok tersedia: ' . $keranjang->produk->stok];
        }

        $keranjang->jumlah = $jumlah;
        $keranjang->save();

        return [true, 'Jumlah produk berhasil diperbarui!'];
    }

    /**
     * Remove item from cart.
     *
     * @param int $itemId
     * @return bool
     */
    public function removeItem(int $itemId): bool
    {
        $keranjang = Keranjang::where('user_id', Auth::id())
            ->where('id', $itemId)
            ->first();

        if ($keranjang) {
            $keranjang->delete();
            return true;
        }

        return false;
    }

    /**
     * Toggle checked status.
     *
     * @param int $itemId
     * @return bool New checked status
     */
    public function toggleCheck(int $itemId): bool
    {
        $keranjang = Keranjang::where('user_id', Auth::id())
            ->where('id', $itemId)
            ->firstOrFail();

        $keranjang->checked = !$keranjang->checked;
        $keranjang->save();

        return $keranjang->checked;
    }

    /**
     * Select all or uncheck all items.
     *
     * @param bool $checked
     * @return void
     */
    public function selectAll(bool $checked)
    {
        Keranjang::where('user_id', Auth::id())->update(['checked' => $checked]);
    }

    /**
     * Direct purchase (beli langsung) bypass logic.
     *
     * @param int $produkId
     * @param int $jumlah
     * @return array [bool $success, string $message]
     */
    public function beliLangsung(int $produkId, int $jumlah): array
    {
        $produk = Produk::findOrFail($produkId);

        if (!$produk->hasStock($jumlah)) {
            return [false, 'Stok tidak mencukupi! Stok tersedia: ' . $produk->stok];
        }

        $hargaYangDigunakan = $produk->harga_diskon > 0 ? $produk->harga_diskon : $produk->harga;
        $userId = Auth::id();

        // 1. Uncheck semua item di keranjang user
        Keranjang::where('user_id', $userId)->update(['checked' => false]);

        // 2. Cek apakah produk sudah ada di keranjang
        $existing = Keranjang::where('user_id', $userId)
            ->where('produk_id', $produkId)
            ->first();

        if ($existing) {
            $existing->update([
                'jumlah' => $jumlah,
                'checked' => true,
                'harga' => $hargaYangDigunakan
            ]);
        } else {
            Keranjang::create([
                'user_id' => $userId,
                'produk_id' => $produkId,
                'jumlah' => $jumlah,
                'checked' => true,
                'harga' => $hargaYangDigunakan
            ]);
        }

        return [true, 'Redirecting ke checkout...'];
    }
}
