@extends('layouts.app')

@section('title', 'Kebijakan Pengembalian - DefaCraftStore')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl shadow-soft-md border border-slate-100 overflow-hidden">
        <div class="p-6 md:p-10">
            <h2 class="text-3xl font-extrabold font-display text-[#4A3F5C] mb-6">Kebijakan Pengembalian (Return Policy)</h2>
            
            <p class="text-slate-600 text-sm leading-relaxed mb-6">Di DefaCraftStore, kepuasan Anda adalah prioritas kami. Jika Anda menerima barang yang cacat atau tidak sesuai dengan pesanan, Anda dapat mengajukan pengembalian dengan syarat dan ketentuan berikut:</p>
            
            <h5 class="text-lg font-bold text-slate-800 mt-6 mb-3">1. Syarat Pengembalian</h5>
            <ul class="list-disc list-inside space-y-2 text-slate-600 text-sm pl-4 mb-6">
                <li>Pengajuan pengembalian maksimal <strong>3x24 jam</strong> setelah barang berstatus "Diterima".</li>
                <li>Barang harus dalam kondisi awal, belum dipakai, belum dicuci, dan tag/label masih utuh.</li>
                <li>Harus menyertakan <strong>video unboxing</strong> tanpa jeda/potongan sebagai bukti kerusakan atau ketidaksesuaian.</li>
            </ul>

            <h5 class="text-lg font-bold text-slate-800 mt-6 mb-3">2. Barang yang Tidak Dapat Dikembalikan</h5>
            <ul class="list-disc list-inside space-y-2 text-slate-600 text-sm pl-4 mb-6">
                <li>Barang rusak akibat kesalahan pemakaian oleh pembeli.</li>
                <li>Produk custom/pesanan khusus yang sudah disetujui desainnya sebelum dikirim.</li>
                <li>Pengajuan tanpa video unboxing.</li>
            </ul>

            <h5 class="text-lg font-bold text-slate-800 mt-6 mb-3">3. Proses Refund / Penukaran</h5>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">Setelah pengajuan disetujui, Anda dapat memilih untuk:</p>
            <ul class="list-disc list-inside space-y-2 text-slate-600 text-sm pl-4 mb-6">
                <li><strong>Penukaran Barang:</strong> Kami akan mengirim ulang produk yang sesuai tanpa biaya tambahan.</li>
                <li><strong>Refund Dana:</strong> Dana akan dikembalikan penuh ke rekening Anda dalam waktu 1-3 hari kerja.</li>
            </ul>
            
            <hr class="border-slate-100 my-6">
            <p class="text-slate-500 text-sm">Untuk mengajukan klaim pengembalian, silakan hubungi tim Support kami melalui menu <a href="{{ route('bantuan.kontak') }}" class="text-amber-500 hover:text-amber-600 font-semibold underline">Kontak Kami</a>.</p>
        </div>
    </div>
</div>
@endsection
