<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UrlOptimizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_id_redirects_to_slug(): void
    {
        $kategori = Kategori::create(['nama' => 'Kerajinan', 'slug' => 'kerajinan']);
        
        $produk = Produk::create([
            'nama' => 'Tas Kulit Unik',
            'harga' => 150000,
            'stok' => 10,
            'deskripsi' => 'Deskripsi tas kulit',
            'gambar' => 'tas.jpg',
            'kategori_id' => $kategori->id,
            'kategori' => 'Kerajinan',
            'status' => 'published',
        ]);

        // Access via numeric ID
        $response = $this->get('/produk/' . $produk->id);

        // Assert 301 Permanent Redirect
        $response->assertStatus(301);
        $response->assertRedirect('/produk/tas-kulit-unik');

        // Access via Slug
        $responseSlug = $this->get('/produk/tas-kulit-unik');
        $responseSlug->assertStatus(200);
        $responseSlug->assertSee('Tas Kulit Unik');
    }

    public function test_transaction_id_redirects_to_uuid(): void
    {
        $user = User::factory()->create([
            'is_active' => true,
        ]);

        $transaksi = Transaksi::create([
            'user_id' => $user->id,
            'order_id' => 'ORDER-12345',
            'total_harga' => 150000,
            'ongkir' => 15000,
            'metode_pembayaran' => 'COD',
            'nama_pembeli' => $user->name,
            'alamat' => 'Bogor',
            'nomor_wa' => '081234567890',
            'status' => 'pending',
        ]);

        // Access via numeric ID (Unauthenticated should redirect to login)
        $responseUnauth = $this->get('/transaksi/' . $transaksi->id);
        $responseUnauth->assertRedirect('/login');

        // Access via numeric ID (Authenticated)
        $responseAuth = $this->actingAs($user)->get('/transaksi/' . $transaksi->id);
        $responseAuth->assertStatus(301);
        $responseAuth->assertRedirect('/transaksi/' . $transaksi->uuid);

        // Access via UUID
        $responseUuid = $this->actingAs($user)->get('/transaksi/' . $transaksi->uuid);
        $responseUuid->assertStatus(200);
        $responseUuid->assertSee('ORDER-12345');
    }
}
