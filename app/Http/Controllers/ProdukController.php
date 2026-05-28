<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function show($param)
    {
        if (is_numeric($param)) {
            $produk = Produk::where('status', 'published')->findOrFail($param);
            return redirect()->route('produk.show', $produk->slug, 301);
        }

        $produk = Produk::where('status', 'published')->where('slug', $param)->firstOrFail();
        
        $produkTerkait = Produk::where('kategori_id', $produk->kategori_id)
                            ->where('status', 'published')
                            ->where('id', '!=', $produk->id)
                            ->limit(4)
                            ->get();
        
        return view('produk.show', compact('produk', 'produkTerkait'));
    }
}