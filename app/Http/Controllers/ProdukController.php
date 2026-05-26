<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // Halaman detail produk
    public function show($id)
    {
        $produk = Produk::where('status', 'published')->findOrFail($id);
        
        $produkTerkait = Produk::where('kategori_id', $produk->kategori_id)
                            ->where('status', 'published')
                            ->where('id', '!=', $produk->id)
                            ->limit(4)
                            ->get();
        
        return view('produk.show', compact('produk', 'produkTerkait'));
    }
}