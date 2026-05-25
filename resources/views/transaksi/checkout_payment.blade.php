@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto px-4 py-16 text-center">
    <div class="bg-white border border-gray-150/70 rounded-3xl shadow-soft-sm p-8 md:p-10 flex flex-col items-center">
        <!-- Title and Icon -->
        <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 shadow-soft">
            <x-heroicon-o-credit-card class="w-7 h-7" />
        </div>
        <h2 class="font-display font-extrabold text-2xl text-gray-800 tracking-tight mb-2 flex items-center gap-2">
            <span>Selesaikan Pembayaran</span>
            <x-heroicon-o-sparkles class="w-5 h-5 text-brand" />
        </h2>
        <p class="text-sm text-slate-450 mb-8">
            Pesanan <strong class="text-indigo-600 font-semibold">#{{ $transaksi->id }}</strong> berhasil dibuat.
        </p>

        <!-- Total Price Card -->
        <div class="w-full bg-slate-50 border border-gray-100 rounded-2xl p-5 mb-8">
            <span class="text-xs font-semibold text-slate-400 block mb-1">TOTAL BAYAR</span>
            <span class="font-display font-black text-2xl text-indigo-600">
                Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
            </span>
        </div>

        <!-- Primary Payment Button -->
        <button id="pay-button" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-bold py-3.5 px-6 rounded-full shadow-soft-md hover:shadow-soft-lg hover:-translate-y-0.5 transition-all duration-300 border-0 cursor-pointer text-sm mb-4">
            <x-heroicon-o-qr-code class="w-5 h-5" />
            <span>Bayar Sekarang (Snap/QRIS)</span>
        </button>
        <p class="text-xs text-slate-400 mb-6">Jika popup Snap pembayaran tidak muncul secara otomatis, klik tombol di atas.</p>

        <hr class="w-full border-gray-100 mb-6">

        <!-- Check status instructions -->
        <p class="text-xs text-slate-450 mb-4 leading-relaxed">
            Sudah selesai melakukan pembayaran di simulator? Klik tombol di bawah untuk memperbarui status pesanan Anda.
        </p>
        <button id="cek-status-btn" class="w-full inline-flex items-center justify-center gap-2 border border-indigo-200 bg-indigo-50/50 hover:bg-indigo-50 text-indigo-600 font-bold py-3 px-6 rounded-full transition-all duration-250 border-0 cursor-pointer text-xs mb-4" onclick="cekStatusPembayaran()">
            <x-heroicon-o-arrow-path class="w-4 h-4" id="cek-status-icon" />
            <span id="cek-status-text">Cek Status Pembayaran</span>
        </button>

        <!-- Feedback Alert Container -->
        <div id="cek-status-result" class="w-full text-left" style="display:none;"></div>

        <div class="mt-8">
            <a href="{{ route('transaksi.show', $transaksi->id) }}" class="inline-flex items-center gap-1.5 text-xs text-indigo-500 hover:text-indigo-600 hover:underline no-underline font-semibold">
                <x-heroicon-o-eye class="w-4 h-4" />
                <span>Lihat Detail Pesanan</span>
            </a>
        </div>
    </div>
</div>

<script src="{{ config('services.midtrans.snap_url') }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>

<script type="text/javascript">
    const payButton = document.getElementById('pay-button');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const checkStatusUrl = "{{ route('transaksi.check.status', $transaksi->id) }}";

    function triggerSnap() {
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
                cekStatusPembayaran(true);
            },
            onPending: function(result) {
                window.location.href = "{{ route('transaksi.riwayat') }}";
            },
            onError: function(result) {
                alert("Pembayaran gagal! Silakan coba lagi.");
            },
            onClose: function() {
                const resultDiv = document.getElementById('cek-status-result');
                resultDiv.style.display = 'block';
                resultDiv.innerHTML =
                    '<div class="bg-amber-50 border border-amber-100 rounded-2xl p-4 text-xs text-amber-700 leading-relaxed"><strong class="font-bold">Popup ditutup.</strong> Jika Anda sudah menyelesaikan pembayaran, silakan klik tombol Cek Status Pembayaran di atas.</div>';
            }
        });
    }

    async function cekStatusPembayaran(autoRedirect = false) {
        const btn = document.getElementById('cek-status-btn');
        const icon = document.getElementById('cek-status-icon');
        const text = document.getElementById('cek-status-text');
        const resultDiv = document.getElementById('cek-status-result');

        btn.disabled = true;
        text.innerText = 'Mengecek...';
        icon.classList.add('animate-spin');
        resultDiv.style.display = 'none';

        try {
            const res = await fetch(checkStatusUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                }
            });

            const data = await res.json();

            if (data.status === 'paid') {
                resultDiv.innerHTML = '<div class="bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl p-4 text-xs flex items-start gap-2"><svg class="w-4 h-4 text-emerald-500 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg><span>Pembayaran berhasil! Mengalihkan ke halaman sukses...</span></div>';
                resultDiv.style.display = 'block';
                setTimeout(() => {
                    window.location.href = "{{ route('transaksi.success', $transaksi->id) }}";
                }, 1500);
            } else {
                resultDiv.innerHTML = '<div class="bg-amber-50 border border-amber-100 text-amber-700 rounded-2xl p-4 text-xs flex items-start gap-2"><svg class="w-4 h-4 text-amber-500 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg><span>Status: <strong class="font-bold">' + (data.status ?? 'pending') + '</strong>. Jika sudah bayar, silakan tunggu sebentar lalu coba lagi.</span></div>';
                resultDiv.style.display = 'block';
                btn.disabled = false;
                text.innerText = 'Cek Status Pembayaran';
                icon.classList.remove('animate-spin');
            }
        } catch (e) {
            resultDiv.innerHTML = '<div class="bg-rose-50 border border-rose-100 text-rose-700 rounded-2xl p-4 text-xs">Gagal mengecek status pembayaran. Silakan coba lagi beberapa saat.</div>';
            resultDiv.style.display = 'block';
            btn.disabled = false;
            text.innerText = 'Cek Status Pembayaran';
            icon.classList.remove('animate-spin');
        }
    }

    window.onload = triggerSnap;
    payButton.onclick = triggerSnap;
</script>
@endsection