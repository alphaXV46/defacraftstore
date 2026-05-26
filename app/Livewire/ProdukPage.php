<?php

namespace App\Livewire;

use App\Models\Kategori;
use App\Models\Produk;
use Livewire\Component;
use Livewire\Attributes\Url;

class ProdukPage extends Component
{
    #[Url(as: 'search', history: true, keep: true)]
    public $search = '';

    #[Url(as: 'kategori', history: true, keep: true)]
    public $kategori = '';

    public function render()
    {
        $kategoriList = Kategori::all();
        
        // Hanya ambil produk yang statusnya published
        $query = Produk::where('status', 'published'); 
        
        // Filter kategori jika ada
        if ($this->kategori != '') {
            if (is_numeric($this->kategori)) {
                $query->where('kategori_id', $this->kategori);
            } else {
                $kategoriModel = Kategori::where('nama', $this->kategori)
                                         ->orWhere('slug', $this->kategori)
                                         ->first();
                if ($kategoriModel) {
                    $query->where('kategori_id', $kategoriModel->id);
                } else {
                    $query->where('kategori_id', 0);
                }
            }
        }
        
        // Search jika ada
        if ($this->search != '') {
            $searchVal = $this->search;
            $query->where(function($q) use ($searchVal) {
                $q->where('nama', 'LIKE', '%' . $searchVal . '%')
                  ->orWhere('deskripsi', 'LIKE', '%' . $searchVal . '%')
                  ->orWhereHas('kategori', function($kQuery) use ($searchVal) {
                      $kQuery->where('nama', 'LIKE', '%' . $searchVal . '%');
                  });
            });
        }
        
        $produk = $query->get();

        return view('livewire.produk-page', [
            'produk' => $produk,
            'kategoriList' => $kategoriList,
        ])->extends('layouts.app')->section('content');
    }
}
