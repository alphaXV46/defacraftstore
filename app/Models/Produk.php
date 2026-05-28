<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    
    protected $fillable = [
        'nama',
        'slug',
        'kategori_id',
        'kategori', // Keeping this if needed as fallback, but kategori_id is the new standard
        'harga',
        'harga_diskon',
        'stok',
        'deskripsi',
        'gambar',
        'status'
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    protected static function booted()
    {
        static::saving(function ($produk) {
            if (empty($produk->slug) || $produk->isDirty('nama')) {
                $slug = \Illuminate\Support\Str::slug($produk->nama);
                $originalSlug = $slug;
                $count = 1;
                while (static::where('slug', $slug)->where('id', '!=', $produk->id)->exists()) {
                    $slug = $originalSlug . '-' . $count;
                    $count++;
                }
                $produk->slug = $slug;
            }
        });
    }

    // Helper untuk mengecek apakah sedang diskon
    public function getHargaFinalAttribute()
    {
        return ($this->harga_diskon > 0) ? $this->harga_diskon : $this->harga;
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function keranjang()
    {
        return $this->hasMany(Keranjang::class);
    }
    
    public function transaksiDetail()
    {
        return $this->hasMany(TransaksiDetail::class);
    }
    
    // Method helper untuk cek stok
    public function hasStock($jumlah)
    {
        return $this->stok >= $jumlah;
    }
    
    // Method untuk kurangi stok
    public function decreaseStock($jumlah)
    {
        if ($this->hasStock($jumlah)) {
            $this->decrement('stok', $jumlah);
            return true;
        }
        return false;
    }
    
    // Method untuk tambah stok (kalau cancel order)
    public function increaseStock($jumlah)
    {
        $this->increment('stok', $jumlah);
    }
}