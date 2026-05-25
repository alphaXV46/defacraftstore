<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UserTransaksiLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $now = Carbon::now();

        // Kosongkan tabel transaksi, transaksi_detail, dan logs secara aman terlebih dahulu
        Schema::disableForeignKeyConstraints();
        DB::table('transaksi_detail')->truncate();
        DB::table('transaksi')->truncate();
        DB::table('logs')->truncate();
        Schema::enableForeignKeyConstraints();

        // 1. Create Users
        $siti = User::updateOrCreate(
            ['email' => 'siti@defacraft.com'],
            [
                'name' => 'Siti Aminah',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'nomor_wa' => '081298765432',
                'is_active' => true,
            ]
        );

        $budi = User::updateOrCreate(
            ['email' => 'budi@defacraft.com'],
            [
                'name' => 'Budi Prasetyo',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'nomor_wa' => '082187654321',
                'is_active' => true,
            ]
        );

        $dewi = User::updateOrCreate(
            ['email' => 'dewi@defacraft.com'],
            [
                'name' => 'Dewi Lestari',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'nomor_wa' => '083176543210',
                'is_active' => true,
            ]
        );

        // Ambil produk berdasarkan nama untuk memastikan keakuratan data seeder
        $pSweetForest = Produk::where('nama', 'Nanci Sweet Forest Series')->first();
        $pTrendToy = Produk::where('nama', 'Laura Trend Toy Series')->first();
        $pTeatime = Produk::where('nama', 'Nanci Teatime Mystery')->first();

        $pRoyal = Produk::where('nama', 'Nanci Royal Edition')->first();
        $pSteampunk = Produk::where('nama', 'Nanci Steampunk Figure')->first();
        $pMagic = Produk::where('nama', 'Nanci Magic Academy')->first();

        $pPremium1 = Produk::where('nama', 'Nanci Premium 1')->first();
        $pClassic3 = Produk::where('nama', 'Nanci Classic 3')->first();

        // 2. Transaksi Siti Aminah (Membeli 3 Blind Box)
        if ($pSweetForest && $pTrendToy && $pTeatime) {
            $subtotalSiti = $pSweetForest->harga + $pTrendToy->harga + $pTeatime->harga;
            $ongkirSiti = 0;
            $totalSiti = $subtotalSiti + $ongkirSiti;
            $orderIdSiti = 'ORDER-SITI-' . strtoupper(Str::random(8)) . '-' . time();

            $transSiti = Transaksi::create([
                'user_id' => $siti->id,
                'order_id' => $orderIdSiti,
                'total_harga' => $totalSiti,
                'ongkir' => $ongkirSiti,
                'metode_pembayaran' => 'QRIS',
                'nama_pembeli' => $siti->name,
                'alamat' => 'Jl. Kemang Raya No. 12, Jakarta Selatan, DKI Jakarta',
                'nomor_wa' => $siti->nomor_wa,
                'status' => 'completed',
                'city_name' => 'Jakarta Selatan',
                'kurir' => 'JNE',
                'layanan_kurir' => 'REG',
                'stock_reduced' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            TransaksiDetail::create([
                'transaksi_id' => $transSiti->id,
                'produk_id' => $pSweetForest->id,
                'nama_produk' => $pSweetForest->nama,
                'harga' => $pSweetForest->harga,
                'jumlah' => 1,
                'subtotal' => $pSweetForest->harga,
            ]);

            TransaksiDetail::create([
                'transaksi_id' => $transSiti->id,
                'produk_id' => $pTrendToy->id,
                'nama_produk' => $pTrendToy->nama,
                'harga' => $pTrendToy->harga,
                'jumlah' => 1,
                'subtotal' => $pTrendToy->harga,
            ]);

            TransaksiDetail::create([
                'transaksi_id' => $transSiti->id,
                'produk_id' => $pTeatime->id,
                'nama_produk' => $pTeatime->nama,
                'harga' => $pTeatime->harga,
                'jumlah' => 1,
                'subtotal' => $pTeatime->harga,
            ]);

            // Catat log aktivitas checkout
            DB::table('logs')->insert([
                'user_id' => $siti->id,
                'activity' => 'Checkout',
                'description' => $siti->name . ' berhasil melakukan checkout 3 produk Blind Box dengan total Rp ' . number_format($totalSiti, 0, ',', '.') . ' (Order ID: ' . $orderIdSiti . ')',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 3. Transaksi Budi Prasetyo (Membeli 3 Action Figure)
        if ($pRoyal && $pSteampunk && $pMagic) {
            $subtotalBudi = $pRoyal->harga + $pSteampunk->harga + $pMagic->harga;
            $ongkirBudi = 0;
            $totalBudi = $subtotalBudi + $ongkirBudi;
            $orderIdBudi = 'ORDER-BUDI-' . strtoupper(Str::random(8)) . '-' . time();

            $transBudi = Transaksi::create([
                'user_id' => $budi->id,
                'order_id' => $orderIdBudi,
                'total_harga' => $totalBudi,
                'ongkir' => $ongkirBudi,
                'metode_pembayaran' => 'VA',
                'nama_pembeli' => $budi->name,
                'alamat' => 'Jl. Dago No. 45, Bandung, Jawa Barat',
                'nomor_wa' => $budi->nomor_wa,
                'status' => 'completed',
                'city_name' => 'Bandung',
                'kurir' => 'J&T',
                'layanan_kurir' => 'EZ',
                'stock_reduced' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            TransaksiDetail::create([
                'transaksi_id' => $transBudi->id,
                'produk_id' => $pRoyal->id,
                'nama_produk' => $pRoyal->nama,
                'harga' => $pRoyal->harga,
                'jumlah' => 1,
                'subtotal' => $pRoyal->harga,
            ]);

            TransaksiDetail::create([
                'transaksi_id' => $transBudi->id,
                'produk_id' => $pSteampunk->id,
                'nama_produk' => $pSteampunk->nama,
                'harga' => $pSteampunk->harga,
                'jumlah' => 1,
                'subtotal' => $pSteampunk->harga,
            ]);

            TransaksiDetail::create([
                'transaksi_id' => $transBudi->id,
                'produk_id' => $pMagic->id,
                'nama_produk' => $pMagic->nama,
                'harga' => $pMagic->harga,
                'jumlah' => 1,
                'subtotal' => $pMagic->harga,
            ]);

            // Catat log aktivitas checkout
            DB::table('logs')->insert([
                'user_id' => $budi->id,
                'activity' => 'Checkout',
                'description' => $budi->name . ' berhasil melakukan checkout 3 produk Action Figure dengan total Rp ' . number_format($totalBudi, 0, ',', '.') . ' (Order ID: ' . $orderIdBudi . ')',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // 4. Transaksi Dewi Lestari (Membeli 2 Boneka Rajut dan 1 Blind Box)
        if ($pPremium1 && $pClassic3 && $pSweetForest) {
            $subtotalDewi = $pPremium1->harga + $pClassic3->harga + $pSweetForest->harga;
            $ongkirDewi = 0;
            $totalDewi = $subtotalDewi + $ongkirDewi;
            $orderIdDewi = 'ORDER-DEWI-' . strtoupper(Str::random(8)) . '-' . time();

            $transDewi = Transaksi::create([
                'user_id' => $dewi->id,
                'order_id' => $orderIdDewi,
                'total_harga' => $totalDewi,
                'ongkir' => $ongkirDewi,
                'metode_pembayaran' => 'COD',
                'nama_pembeli' => $dewi->name,
                'alamat' => 'Jl. Dharmahusada No. 89, Surabaya, Jawa Timur',
                'nomor_wa' => $dewi->nomor_wa,
                'status' => 'completed',
                'city_name' => 'Surabaya',
                'kurir' => 'Sicepat',
                'layanan_kurir' => 'SIUNT',
                'stock_reduced' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            TransaksiDetail::create([
                'transaksi_id' => $transDewi->id,
                'produk_id' => $pPremium1->id,
                'nama_produk' => $pPremium1->nama,
                'harga' => $pPremium1->harga,
                'jumlah' => 1,
                'subtotal' => $pPremium1->harga,
            ]);

            TransaksiDetail::create([
                'transaksi_id' => $transDewi->id,
                'produk_id' => $pClassic3->id,
                'nama_produk' => $pClassic3->nama,
                'harga' => $pClassic3->harga,
                'jumlah' => 1,
                'subtotal' => $pClassic3->harga,
            ]);

            TransaksiDetail::create([
                'transaksi_id' => $transDewi->id,
                'produk_id' => $pSweetForest->id,
                'nama_produk' => $pSweetForest->nama,
                'harga' => $pSweetForest->harga,
                'jumlah' => 1,
                'subtotal' => $pSweetForest->harga,
            ]);

            // Catat log aktivitas checkout
            DB::table('logs')->insert([
                'user_id' => $dewi->id,
                'activity' => 'Checkout',
                'description' => $dewi->name . ' berhasil melakukan checkout 2 Boneka Rajut dan 1 Blind Box dengan total Rp ' . number_format($totalDewi, 0, ',', '.') . ' (Order ID: ' . $orderIdDewi . ')',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
