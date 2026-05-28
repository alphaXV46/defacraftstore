<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now();

        // Kosongkan tabel produk dan kategori secara aman dengan menonaktifkan foreign key checks sementara
        Schema::disableForeignKeyConstraints();
        DB::table('produk')->truncate();
        DB::table('kategori')->truncate();
        Schema::enableForeignKeyConstraints();

        // 1. Seed Tabel Kategori
        $kategoriIds = [];
        
        $kategoris = [
            'blind-box' => [
                'nama' => 'Blind Box',
                'slug' => 'blind-box',
                'created_at' => $now,
                'updated_at' => $now
            ],
            'action-figure' => [
                'nama' => 'Action Figure',
                'slug' => 'action-figure',
                'created_at' => $now,
                'updated_at' => $now
            ],
            'boneka' => [
                'nama' => 'Boneka',
                'slug' => 'boneka',
                'created_at' => $now,
                'updated_at' => $now
            ]
        ];

        foreach ($kategoris as $key => $kat) {
            $id = DB::table('kategori')->insertGetId($kat);
            $kategoriIds[$key] = $id;
        }

        // 2. Seed Tabel Produk terasosiasi dengan Kategori
        $produks = [
            // --- BONEKA ---
            [
                'nama' => 'Nanci Premium 1',
                'kategori_id' => $kategoriIds['boneka'],
                'kategori' => 'Boneka',
                'deskripsi' => 'Boneka Nanci handmade rajutan dengan kualitas premium, bahan wol halus dan detail yang sangat rapi.',
                'harga' => 150000.00,
                'harga_diskon' => 142500.00, // 5% discount
                'gambar' => '1776375834_nanci 1.webp',
                'stok' => 15,
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Nanci Edition 2',
                'kategori_id' => $kategoriIds['boneka'],
                'kategori' => 'Boneka',
                'deskripsi' => 'Varian kedua dari koleksi rajut boneka Nanci, sangat cocok untuk kado ulang tahun atau pajangan dekoratif spesial.',
                'harga' => 125000.00,
                'harga_diskon' => null, // No discount
                'gambar' => '1776375938_nanci 2.webp',
                'stok' => 10,
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Nanci Classic 3',
                'kategori_id' => $kategoriIds['boneka'],
                'kategori' => 'Boneka',
                'deskripsi' => 'Edisi klasik Nanci handmade dengan balutan gaun warna lembut rajutan tangan.',
                'harga' => 135000.00,
                'harga_diskon' => 124200.00, // 8% discount
                'gambar' => '1776376094_nanci 3.webp',
                'stok' => 8,
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Nanci Blue Edition',
                'kategori_id' => $kategoriIds['boneka'],
                'kategori' => 'Boneka',
                'deskripsi' => 'Edisi terbatas boneka rajut Nanci dengan tema kostum biru laut yang menawan.',
                'harga' => 145000.00,
                'harga_diskon' => 127600.00, // 12% discount
                'gambar' => '1776376253_nanci 4.webp',
                'stok' => 12,
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // --- BLIND BOX ---
            [
                'nama' => 'Nanci Sweet Forest Series',
                'kategori_id' => $kategoriIds['blind-box'],
                'kategori' => 'Blind Box',
                'deskripsi' => 'Dapatkan keseruan kejutan dari koleksi misteri Nanci bertema makhluk hutan manis.',
                'harga' => 160000.00,
                'harga_diskon' => 136000.00, // 15% discount
                'gambar' => '1776376372_nanci 5.webp',
                'stok' => 20,
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Laura Trend Toy Series',
                'kategori_id' => $kategoriIds['blind-box'],
                'kategori' => 'Blind Box',
                'deskripsi' => 'Koleksi mainan kotak misteri Laura yang sedang tren secara global dengan kualitas premium.',
                'harga' => 180000.00,
                'harga_diskon' => 167400.00, // 7% discount
                'gambar' => '1776376419_nanci 6.webp',
                'stok' => 15,
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Nanci Teatime Mystery',
                'kategori_id' => $kategoriIds['blind-box'],
                'kategori' => 'Blind Box',
                'deskripsi' => 'Seri teko teh sore yang misterius dari Nanci, temukan karakter favorit Anda di dalam kotak.',
                'harga' => 155000.00,
                'harga_diskon' => null, // No discount
                'gambar' => '1776376477_nanci 7.webp',
                'stok' => 18,
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // --- ACTION FIGURE ---
            [
                'nama' => 'Nanci Royal Edition',
                'kategori_id' => $kategoriIds['action-figure'],
                'kategori' => 'Action Figure',
                'deskripsi' => 'Action figure premium edisi kerajaan Nanci yang sangat detail dan mewah.',
                'harga' => 250000.00,
                'harga_diskon' => 225000.00, // 10% discount
                'gambar' => '1776376584_nanci 8.webp',
                'stok' => 5,
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Nanci Steampunk Figure',
                'kategori_id' => $kategoriIds['action-figure'],
                'kategori' => 'Action Figure',
                'deskripsi' => 'Gaya steampunk retro modern eksklusif dengan detail mesin dan sayap rajutan yang megah.',
                'harga' => 280000.00,
                'harga_diskon' => 240800.00, // 14% discount
                'gambar' => '1776376686_nanci 9.webp',
                'stok' => 6,
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Nanci Cyberpunk Figure',
                'kategori_id' => $kategoriIds['action-figure'],
                'kategori' => 'Action Figure',
                'deskripsi' => 'Tema futuristik cyberpunk neon dengan detail pakaian rajut beraksen modern.',
                'harga' => 295000.00,
                'harga_diskon' => null, // No discount
                'gambar' => '1776376776_nanci 10.webp',
                'stok' => 4,
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Nanci Magic Academy',
                'kategori_id' => $kategoriIds['action-figure'],
                'kategori' => 'Action Figure',
                'deskripsi' => 'Koleksi penyihir cilik akademi sihir Nanci lengkap dengan topi dan jubah rajut yang lucu.',
                'harga' => 270000.00,
                'harga_diskon' => 253800.00, // 6% discount
                'gambar' => '1776376818_nanci 11.webp',
                'stok' => 7,
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($produks as &$produk) {
            $produk['slug'] = Str::slug($produk['nama']);
        }

        DB::table('produk')->insert($produks);
    }
}