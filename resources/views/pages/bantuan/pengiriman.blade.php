@extends('layouts.app')

@section('title', 'Informasi Pengiriman - DefaCraftStore')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl shadow-soft-md border border-slate-100 overflow-hidden">
        <div class="p-6 md:p-10">
            <h2 class="text-3xl font-extrabold font-display text-[#4A3F5C] mb-4">Informasi Pengiriman</h2>
            
            <p class="text-slate-600 text-sm leading-relaxed mb-6">Kami memastikan Blind Box dan Action Figure pesanan Anda sampai di rumah dengan aman. DefaCraftStore terintegrasi langsung dengan API RajaOngkir untuk memberikan biaya ongkos kirim yang akurat dan *real-time*.</p>
            
            <h5 class="text-lg font-bold text-slate-800 mt-6 mb-4">Jasa Ekspedisi Tersedia</h5>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 my-6">
                <div class="p-4 border border-slate-200 rounded-xl text-center bg-indigo-50/20 hover:border-indigo-300 transition-all duration-300">
                    <h6 class="font-bold text-indigo-600 mb-1">JNE</h6>
                    <small class="text-slate-500 text-xs">REG, OKE, YES</small>
                </div>
                <div class="p-4 border border-slate-200 rounded-xl text-center bg-amber-50/20 hover:border-amber-300 transition-all duration-300">
                    <h6 class="font-bold text-amber-600 mb-1">POS Indonesia</h6>
                    <small class="text-slate-500 text-xs">Kilat Khusus, Express</small>
                </div>
                <div class="p-4 border border-slate-200 rounded-xl text-center bg-sky-50/20 hover:border-sky-300 transition-all duration-300">
                    <h6 class="font-bold text-sky-600 mb-1">TIKI</h6>
                    <small class="text-slate-500 text-xs">ECO, REG, ONS</small>
                </div>
            </div>

            <h5 class="text-lg font-bold text-slate-800 mt-6 mb-3">Estimasi Waktu Pengemasan</h5>
            <ul class="list-disc list-inside space-y-2 text-slate-600 text-sm pl-4 mb-6">
                <li><strong>Produk Ready Stock:</strong> Membutuhkan waktu 1-2 hari kerja untuk pengemasan sebelum diserahkan ke kurir.</li>
                <li><strong>Produk Pre-Order / Edisi Terbatas:</strong> Estimasi pengemasan adalah 3-7 hari kerja tergantung ketersediaan stok import atau perilisan resmi.</li>
            </ul>

            <h5 class="text-lg font-bold text-slate-800 mt-6 mb-3">Lacak Pesanan</h5>
            <p class="text-slate-600 text-sm leading-relaxed mb-0">Nomor Resi akan otomatis diperbarui di sistem kami setelah paket diserahkan ke kurir. Anda dapat memantau status perjalanan paket secara langsung melalui halaman <strong>Detail Transaksi</strong> pada menu akun Anda.</p>
        </div>
    </div>
</div>
@endsection
