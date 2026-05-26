@extends('layouts.app')

@section('title', 'Pesanan Berhasil - DefaCraftStore')

@section('content')

{{-- Confetti Container --}}
<div class="fixed inset-0 pointer-events-none z-[9999] overflow-hidden" id="confetti"></div>

<div class="min-h-[80vh] flex items-center justify-center py-16 px-4 bg-gradient-to-br from-indigo-50/50 via-slate-50 to-violet-50/50">
    <div class="w-full max-w-xl bg-white border border-gray-150/70 rounded-3xl shadow-soft-xl overflow-hidden">
        
        <!-- Header -->
        <div class="bg-gradient-to-br from-indigo-600 via-violet-600 to-violet-700 py-10 px-6 text-center text-white flex flex-col items-center">
            <div class="w-20 h-20 rounded-full bg-white/20 border-3 border-white/40 flex items-center justify-center text-3xl mb-4 animate-[popIn_0.5s_cubic-bezier(0.175,0.885,0.32,1.275)_forwards]">
                <x-heroicon-o-check-circle class="w-12 h-12 text-white" />
            </div>
            <h2 class="font-display font-extrabold text-2xl mb-1 text-white">Pesanan Berhasil!</h2>
            <p class="text-sm text-white/85 flex items-center gap-1.5 justify-center">
                <span>Terima kasih telah berbelanja di DefaCraftStore</span>
                <x-heroicon-o-sparkles class="w-4 h-4 text-amber-300" />
            </p>
        </div>

        <!-- Order Info -->
        <div class="p-6 md:p-8 bg-white">
            @if($transaksi)
                <!-- Order ID Box -->
                <div class="bg-slate-50 border-2 border-dashed border-gray-200 rounded-2xl p-5 text-center mb-6">
                    <span class="text-xs font-semibold text-slate-400 block mb-1">NOMOR PESANAN</span>
                    <span class="font-mono font-black text-lg text-indigo-600">{{ $transaksi->order_id ?? '#' . $transaksi->id }}</span>
                </div>

                <!-- Detail Rows -->
                <div class="divide-y divide-gray-100 mb-6 text-sm">
                    <div class="flex items-center justify-between py-3">
                        <span class="text-slate-500 font-medium flex items-center gap-2">
                            <x-heroicon-o-calendar class="w-4.5 h-4.5 text-slate-400" />
                            <span>Tanggal</span>
                        </span>
                        <span class="font-semibold text-gray-800 text-right">{{ $transaksi->created_at->format('d M Y, H:i') }}</span>
                    </div>

                    <div class="flex items-center justify-between py-3">
                        <span class="text-slate-500 font-medium flex items-center gap-2">
                            <x-heroicon-o-map-pin class="w-4.5 h-4.5 text-slate-400" />
                            <span>Dikirim ke</span>
                        </span>
                        <span class="font-semibold text-gray-800 text-right truncate max-w-[60%]">{{ $transaksi->nama_pembeli }}, {{ $transaksi->city_name ?? $transaksi->alamat }}</span>
                    </div>

                    @if($transaksi->kurir)
                        <div class="flex items-center justify-between py-3">
                            <span class="text-slate-500 font-medium flex items-center gap-2">
                                <x-heroicon-o-truck class="w-4.5 h-4.5 text-slate-400" />
                                <span>Kurir</span>
                            </span>
                            <span class="font-semibold text-gray-800 text-right">{{ $transaksi->kurir }} {{ $transaksi->layanan_kurir }} ({{ $transaksi->estimasi }})</span>
                        </div>
                    @endif

                    <div class="flex items-center justify-between py-3">
                        <span class="text-slate-500 font-medium flex items-center gap-2">
                            <x-heroicon-o-credit-card class="w-4.5 h-4.5 text-slate-400" />
                            <span>Metode Bayar</span>
                        </span>
                        <span class="font-semibold text-gray-800 text-right">
                            @switch($transaksi->metode_pembayaran)
                                @case('QRIS') QRIS / E-Wallet @break
                                @case('VA')   Virtual Account @break
                                @case('CC')   Kartu Kredit @break
                                @case('COD')  COD (Bayar di Tempat) @break
                                @default {{ $transaksi->metode_pembayaran }}
                            @endswitch
                        </span>
                    </div>

                    <div class="flex items-center justify-between py-3">
                        <span class="text-slate-500 font-medium flex items-center gap-2">
                            <x-heroicon-o-shield-check class="w-4.5 h-4.5 text-slate-400" />
                            <span>Status</span>
                        </span>
                        <span class="font-semibold text-right">{!! $transaksi->getStatusBadge() !!}</span>
                    </div>
                </div>

                <!-- Total Paid Box -->
                <div class="bg-indigo-50 border border-indigo-100/50 rounded-2xl p-5 flex items-center justify-between mb-8">
                    <span class="font-display font-extrabold text-sm text-gray-700">Total Pembayaran</span>
                    <span class="font-display font-black text-xl text-indigo-600">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                </div>
            @else
                <div class="text-center py-6">
                    <p class="text-slate-500">Pesanan kamu sedang diproses.</p>
                </div>
            @endif
        </div>

        <!-- Next Steps Instruction -->
        @if($transaksi)
            <div class="mx-6 md:mx-8 mb-8 bg-amber-50 border border-amber-200/60 rounded-2xl p-5 text-sm">
                <h4 class="font-display font-bold text-amber-805 mb-3 flex items-center gap-2">
                    <x-heroicon-o-list-bullet class="w-4.5 h-4.5" />
                    <span>Langkah Selanjutnya:</span>
                </h4>
                <ul class="flex flex-col gap-2 list-none p-0 m-0 text-xs text-amber-705 leading-relaxed">
                    @if($transaksi->metode_pembayaran === 'COD')
                        <li class="flex items-start gap-2">
                            <x-heroicon-o-check-circle class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" />
                            <span>Pesanan kamu sedang diproses oleh admin.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <x-heroicon-o-cube class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" />
                            <span>Barang akan segera dikemas dan dikirim.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <x-heroicon-o-banknotes class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" />
                            <span>Siapkan uang tunai sesuai tagihan saat kurir tiba.</span>
                        </li>
                    @elseif($transaksi->status === 'pending')
                        <li class="flex items-start gap-2">
                            <x-heroicon-o-clock class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" />
                            <span>Selesaikan pembayaran secepatnya agar pesanan diproses.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <x-heroicon-o-envelope class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" />
                            <span>Cek email Anda untuk mendapatkan rincian instruksi pembayaran.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <x-heroicon-o-cube class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" />
                            <span>Pesanan akan dikirim setelah pembayaran berhasil dikonfirmasi.</span>
                        </li>
                    @else
                        <li class="flex items-start gap-2">
                            <x-heroicon-o-check-circle class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" />
                            <span>Pembayaran berhasil dikonfirmasi secara otomatis.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <x-heroicon-o-cube class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" />
                            <span>Pesanan sedang diproses dan dikemas oleh tim admin.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <x-heroicon-o-truck class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" />
                            <span>Nomor resi pengiriman akan dikirimkan otomatis via WhatsApp.</span>
                        </li>
                    @endif
                </ul>
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="px-6 md:p-8 bg-slate-50/50 border-t border-gray-100 flex flex-col sm:flex-row gap-3">
            <a href="{{ route('transaksi.riwayat') }}" wire:navigate class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-bold py-3 px-6 rounded-full shadow-soft-sm hover:shadow-soft border-0 cursor-pointer text-sm no-underline transition-all duration-350 hover:-translate-y-0.5">
                <x-heroicon-o-clock class="w-4 h-4" />
                <span>Lihat Status Pesanan</span>
            </a>
            <a href="{{ route('produk.index') }}" wire:navigate class="w-full inline-flex items-center justify-center gap-2 border border-gray-300 hover:bg-slate-50 text-slate-655 font-semibold py-3 px-6 rounded-full transition-all duration-300 no-underline text-sm shadow-soft-sm">
                <x-heroicon-o-shopping-bag class="w-4 h-4" />
                <span>Lanjut Belanja</span>
            </a>
        </div>

    </div>
</div>

<style>
    @keyframes popIn {
        0% { transform: scale(0); opacity: 0; }
        100% { transform: scale(1); opacity: 1; }
    }
    .confetti-piece {
        position: absolute;
        width: 10px;
        height: 10px;
        animation: confettiFall linear forwards;
    }
    @keyframes confettiFall {
        0% { transform: translateY(-20px) rotate(0deg); opacity: 1; }
        100% { transform: translateY(100vh) rotate(720deg); opacity: 0; }
    }
</style>
@endsection

@push('scripts')
<script data-navigate-once>
function createConfetti() {
    const confetti = document.getElementById('confetti');
    if (!confetti) return;
    const colors  = ['#4f46e5', '#7c3aed', '#06b6d4', '#10b981', '#f59e0b', '#ef4444'];
    const count   = 65;

    for (let i = 0; i < count; i++) {
        const piece = document.createElement('div');
        piece.className = 'confetti-piece';

        const color    = colors[Math.floor(Math.random() * colors.length)];
        const left     = Math.random() * 100;
        const duration = 2 + Math.random() * 2.5;
        const delay    = Math.random() * 1.5;
        const size     = 6 + Math.random() * 8;

        piece.style.cssText = `
            left: ${left}%;
            background: ${color};
            width: ${size}px;
            height: ${size}px;
            animation-duration: ${duration}s;
            animation-delay: ${delay}s;
            border-radius: ${Math.random() > 0.5 ? '50%' : '2px'};
        `;

        confetti.appendChild(piece);
    }

    setTimeout(() => {
        if(confetti) confetti.innerHTML = '';
    }, 5500);
}

document.addEventListener('livewire:navigated', createConfetti);
</script>
@endpush