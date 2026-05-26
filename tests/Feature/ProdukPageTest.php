<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProdukPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_produk_page(): void
    {
        $response = $this->get('/produk');

        $response->assertStatus(200);
    }

    public function test_can_search_produk(): void
    {
        $kategori = Kategori::create(['nama' => 'Test Kategori', 'slug' => 'test-kategori']);
        
        $produk1 = Produk::create([
            'nama' => 'Produk A',
            'harga' => 10000,
            'stok' => 5,
            'deskripsi' => 'Deskripsi A',
            'gambar' => 'test.jpg',
            'kategori_id' => $kategori->id,
            'kategori' => 'Test Kategori',
            'status' => 'published',
        ]);

        $produk2 = Produk::create([
            'nama' => 'Produk B',
            'harga' => 20000,
            'stok' => 2,
            'deskripsi' => 'Deskripsi B',
            'gambar' => 'test.jpg',
            'kategori_id' => $kategori->id,
            'kategori' => 'Test Kategori',
            'status' => 'published',
        ]);

        Livewire::test(\App\Livewire\ProdukPage::class)
            ->assertSee('Produk A')
            ->assertSee('Produk B')
            ->set('search', 'Produk A')
            ->assertSee('Produk A')
            ->assertDontSee('Produk B');
    }
}
