<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\User;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 10 produk untuk ditampilkan di home, pilih kolom yang diperlukan saja
        // Gunakan caching selama 1 jam untuk mempercepat respon server
        $produk = Cache::remember('home_products_v5', 3600, function() {
            return Produk::select('id', 'nama', 'slug', 'harga', 'gambar', 'kategori_id', 'harga_diskon')
                ->where('status', 'published')
                ->limit(8)
                ->get();
        });

        // Ambil data statistik dari database (cached 10 menit)
        $stats = Cache::remember('home_stats', 600, function() {
            $total = Transaksi::count();
            $batalOrExpired = Transaksi::whereIn('status', ['cancelled', 'expired'])->count();
            
            // Formula tingkat kepuasan dinamis berdasarkan rasio transaksi sukses
            $kepuasan = $total > 0 ? round((($total - $batalOrExpired) / $total) * 100) : 99;
            
            return [
                'produk'    => Produk::where('status', 'published')->count(),
                'pelanggan' => User::where('role', 'user')->count(),
                'pesanan'   => $total,
                'kepuasan'  => max($kepuasan, 95) // Minimal 95% untuk estetik marketing
            ];
        });
        
        return view('home', compact('produk', 'stats'));
    }
}