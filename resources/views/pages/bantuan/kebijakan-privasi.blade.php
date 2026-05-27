@extends('layouts.app')

@section('title', 'Kebijakan Privasi - DefaCraftStore')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl shadow-soft-md border border-slate-100 overflow-hidden">
        <div class="p-6 md:p-10">
            <h1 class="text-3xl font-extrabold font-display text-[#4A3F5C] mb-2">Kebijakan Privasi</h1>
            <p class="text-slate-400 text-xs mb-6 block">Terakhir diperbarui: 19 Mei 2025</p>

            <p class="text-slate-600 text-sm leading-relaxed mb-6">Di <strong>DefaCraftStore</strong>, kami sangat menghargai privasi dan keamanan data pribadi Anda. Kebijakan Privasi ini menjelaskan informasi apa yang kami kumpulkan, bagaimana kami menggunakannya, dan langkah-langkah yang kami ambil untuk melindunginya saat Anda menggunakan layanan kami di <strong class="text-amber-500">defacraftstore.biz.id</strong>.</p>

            <hr class="border-slate-100 my-6">

            <h5 class="text-lg font-bold text-slate-800 mt-6 mb-3">1. Informasi yang Kami Kumpulkan</h5>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">Saat Anda mendaftar atau berbelanja di DefaCraftStore, kami mengumpulkan informasi berikut:</p>
            <ul class="list-disc list-inside space-y-2 text-slate-600 text-sm pl-4 mb-6">
                <li><strong>Data Identitas:</strong> Nama lengkap dan alamat email.</li>
                <li><strong>Data Kontak:</strong> Nomor telepon/WhatsApp aktif.</li>
                <li><strong>Data Pengiriman:</strong> Alamat lengkap (provinsi, kota, kecamatan, kode pos, dan detail rumah) untuk keperluan pengiriman pesanan.</li>
                <li><strong>Data Transaksi:</strong> Riwayat pembelian, detail produk yang dipesan, dan status pembayaran. Kami <strong>tidak</strong> menyimpan informasi kartu kredit/debit Anda — seluruh data pembayaran diproses secara aman oleh pihak ketiga (Midtrans).</li>
                <li><strong>Data Teknis:</strong> Alamat IP dan jenis peramban (browser) yang digunakan untuk keperluan keamanan dan analitik situs.</li>
            </ul>

            <h5 class="text-lg font-bold text-slate-800 mt-6 mb-3">2. Cara Kami Menggunakan Informasi Anda</h5>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">Data yang kami kumpulkan digunakan <strong>semata-mata</strong> untuk keperluan berikut:</p>
            <ul class="list-disc list-inside space-y-2 text-slate-600 text-sm pl-4 mb-6">
                <li>Memproses dan mengirimkan pesanan Anda ke alamat yang benar.</li>
                <li>Menghubungi Anda terkait konfirmasi pesanan, status pengiriman, atau kendala transaksi.</li>
                <li>Meningkatkan kualitas layanan dan pengalaman berbelanja di platform kami.</li>
                <li>Mencegah dan mendeteksi aktivitas penipuan atau penyalahgunaan layanan.</li>
            </ul>

            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-5 flex gap-4 mt-6 mb-6">
                <span class="text-emerald-500 text-2xl"><i class="fas fa-lock"></i></span>
                <div>
                    <strong class="text-emerald-800 block mb-1">Komitmen Perlindungan Data Anda</strong>
                    <p class="text-emerald-700 text-sm leading-relaxed">Kami berkomitmen penuh bahwa nama, alamat, nomor HP, dan alamat email Anda <strong>tidak akan pernah dijual, dipinjamkan, atau dibagikan kepada pihak ketiga mana pun</strong> untuk tujuan komersial atau pemasaran tanpa izin eksplisit dari Anda.</p>
                </div>
            </div>

            <h5 class="text-lg font-bold text-slate-800 mt-6 mb-3">3. Berbagi Data dengan Pihak Ketiga</h5>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">Data Anda hanya dapat dibagikan kepada pihak-pihak berikut <strong>yang secara langsung mendukung layanan kami</strong>:</p>
            <ul class="list-disc list-inside space-y-2 text-slate-600 text-sm pl-4 mb-6">
                <li><strong>Jasa Pengiriman (JNE, TIKI, POS Indonesia):</strong> Nama dan alamat pengiriman Anda akan diberikan kepada kurir yang dipilih untuk memastikan paket sampai ke tangan Anda.</li>
                <li><strong>Midtrans (Gateway Pembayaran):</strong> Data transaksi dasar (nama, email, total pembayaran) digunakan untuk memproses pembayaran Anda dengan aman.</li>
                <li><strong>Pihak Hukum:</strong> Kami dapat mengungkapkan data jika diwajibkan oleh hukum, peraturan, atau perintah pengadilan yang berlaku di Republik Indonesia.</li>
            </ul>

            <h5 class="text-lg font-bold text-slate-800 mt-6 mb-3">4. Keamanan Data</h5>
            <p class="text-slate-600 text-sm leading-relaxed mb-6">Kami menerapkan langkah-langkah keamanan teknis yang wajar untuk melindungi data Anda dari akses tidak sah, pengungkapan, perubahan, atau penghancuran, termasuk enkripsi HTTPS pada seluruh koneksi ke situs kami.</p>

            <h5 class="text-lg font-bold text-slate-800 mt-6 mb-3">5. Hak Anda Atas Data Pribadi</h5>
            <p class="text-slate-600 text-sm leading-relaxed mb-4">Anda memiliki hak untuk:</p>
            <ul class="list-disc list-inside space-y-2 text-slate-600 text-sm pl-4 mb-6">
                <li><strong>Mengakses</strong> informasi pribadi yang kami simpan tentang Anda melalui halaman profil akun.</li>
                <li><strong>Memperbarui atau mengoreksi</strong> data pribadi Anda kapan saja.</li>
                <li><strong>Meminta penghapusan</strong> akun dan data Anda dengan menghubungi tim kami melalui <a href="{{ route('bantuan.kontak') }}" class="text-amber-500 hover:text-amber-600 font-semibold underline">Kontak Kami</a>.</li>
            </ul>

            <h5 class="text-lg font-bold text-slate-800 mt-6 mb-3">6. Cookie</h5>
            <p class="text-slate-600 text-sm leading-relaxed mb-6">Situs kami menggunakan cookie untuk menjaga sesi login Anda tetap aktif dan meningkatkan fungsionalitas situs. Cookie ini bersifat <strong>esensial</strong> dan tidak digunakan untuk melacak aktivitas Anda di situs web pihak lain.</p>

            <h5 class="text-lg font-bold text-slate-800 mt-6 mb-3">7. Perubahan Kebijakan Privasi</h5>
            <p class="text-slate-600 text-sm leading-relaxed mb-6">Kami dapat memperbarui Kebijakan Privasi ini dari waktu ke waktu. Setiap perubahan yang signifikan akan diberitahukan kepada Anda melalui pembaruan tanggal di halaman ini. Kami mendorong Anda untuk meninjau halaman ini secara berkala.</p>

            <hr class="border-slate-100 my-6">
            <p class="text-slate-500 text-sm leading-relaxed">Jika Anda memiliki pertanyaan, kekhawatiran, atau permintaan terkait privasi data Anda, jangan ragu untuk menghubungi kami di <a href="{{ route('bantuan.kontak') }}" class="text-amber-500 hover:text-amber-600 font-semibold underline">halaman Kontak Kami</a>.</p>
        </div>
    </div>
</div>
@endsection
