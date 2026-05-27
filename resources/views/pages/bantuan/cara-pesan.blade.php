@extends('layouts.app')

@section('title', 'Cara Pemesanan - DefaCraftStore')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl shadow-soft-md border border-slate-100 overflow-hidden">
        <div class="p-6 md:p-10">
            <h2 class="text-3xl font-extrabold font-display text-[#4A3F5C] mb-6">Panduan Cara Pemesanan</h2>
            
            <p class="text-slate-600 mb-8 leading-relaxed">Berbelanja Blind Box & Action Figure favorit Anda di DefaCraftStore sangatlah mudah dan cepat. Ikuti langkah-langkah praktis berikut:</p>
            
            <div class="space-y-6">
                <div class="flex items-start gap-4">
                    <div class="bg-amber-500 text-white rounded-full flex items-center justify-center flex-shrink-0 w-9 h-9 font-bold shadow-soft-sm">1</div>
                    <div>
                        <h5 class="font-bold text-slate-800 text-lg mb-1">Cari Produk</h5>
                        <p class="text-slate-500 text-sm leading-relaxed">Jelajahi koleksi Blind Box & Figure impian Anda melalui menu navigasi atau halaman <a href="{{ route('produk.index') }}" class="text-amber-500 hover:text-amber-600 font-semibold underline">Semua Produk</a>.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="bg-amber-500 text-white rounded-full flex items-center justify-center flex-shrink-0 w-9 h-9 font-bold shadow-soft-sm">2</div>
                    <div>
                        <h5 class="font-bold text-slate-800 text-lg mb-1">Masukkan ke Keranjang</h5>
                        <p class="text-slate-500 text-sm leading-relaxed">Pilih produk yang Anda sukai, lalu klik tombol "Masukkan Keranjang". Anda juga bisa langsung menekan tombol Beli Langsung jika hanya membeli satu item.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="bg-amber-500 text-white rounded-full flex items-center justify-center flex-shrink-0 w-9 h-9 font-bold shadow-soft-sm">3</div>
                    <div>
                        <h5 class="font-bold text-slate-800 text-lg mb-1">Checkout & Pengiriman</h5>
                        <p class="text-slate-500 text-sm leading-relaxed">Buka Keranjang Anda, centang produk yang akan dibeli, lalu klik "Checkout". Isi alamat pengiriman Anda secara detail dan pilih kurir pengiriman (JNE, POS, atau TIKI).</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="bg-amber-500 text-white rounded-full flex items-center justify-center flex-shrink-0 w-9 h-9 font-bold shadow-soft-sm">4</div>
                    <div>
                        <h5 class="font-bold text-slate-800 text-lg mb-1">Selesaikan Pembayaran</h5>
                        <p class="text-slate-500 text-sm leading-relaxed">Pilih metode pembayaran melalui platform aman Midtrans (Virtual Account, E-Wallet, atau QRIS). Segera selesaikan pembayaran sebelum batas waktu berakhir.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="bg-amber-500 text-white rounded-full flex items-center justify-center flex-shrink-0 w-9 h-9 font-bold shadow-soft-sm">5</div>
                    <div>
                        <h5 class="font-bold text-slate-800 text-lg mb-1">Pesanan Diproses</h5>
                        <p class="text-slate-500 text-sm leading-relaxed">Voila! Pesanan Anda sedang kami proses dan segera kami kirim ke alamat Anda. Anda dapat melacak status pesanan di halaman "Riwayat Transaksi".</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
