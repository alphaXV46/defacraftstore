@extends('layouts.app')

@section('title', 'Riwayat Pesanan - DefaCraftStore')

@section('content')
<div class="max-w-[1000px] mx-auto px-4 sm:px-6 lg:px-8 py-12" x-data="{ activeFilter: 'all' }">
    
    <!-- Top Bar -->
    <div class="flex items-center justify-between mb-8 pb-5 border-b border-gray-100">
        <div class="flex items-center gap-3">
            <a href="{{ url()->previous() }}" wire:navigate class="inline-flex items-center justify-center w-10 h-10 rounded-full border border-gray-200 hover:bg-slate-50 text-slate-650 no-underline transition-colors duration-200">
                <x-heroicon-o-arrow-left class="w-5 h-5" />
            </a>
            <div>
                <h1 class="font-display font-extrabold text-2xl text-gray-805 tracking-tight">Riwayat Pesanan</h1>
                <p class="text-xs text-slate-450">Lihat status dan riwayat pembelian kamu</p>
            </div>
        </div>
        <a href="{{ route('produk.index') }}" wire:navigate class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-indigo-50 hover:bg-indigo-100 text-indigo-600 transition-colors duration-200" title="Mulai Belanja">
            <x-heroicon-o-shopping-bag class="w-5 h-5" />
        </a>
    </div>

    @if($transaksi->isEmpty())
        <!-- Empty State Premium Card -->
        <div class="bg-white border border-gray-150/70 rounded-3xl shadow-soft-sm p-12 text-center max-w-md mx-auto flex flex-col items-center justify-center">
            <div class="w-20 h-20 bg-indigo-50 text-indigo-500 rounded-full flex items-center justify-center mb-5 animate-pulse-soft">
                <x-heroicon-o-clock class="w-10 h-10" />
            </div>
            <h3 class="font-display font-extrabold text-lg text-gray-800 mb-2">Belum Ada Pesanan</h3>
            <p class="text-xs text-slate-450 mb-6 leading-relaxed">Kamu belum melakukan pemesanan apa pun. Yuk mulai cari koleksi unik kami sekarang!</p>
            <a href="{{ route('produk.index') }}" wire:navigate class="inline-flex items-center justify-center bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-bold py-2.5 px-6 rounded-full shadow-soft transition-all duration-300 no-underline text-xs">
                Mulai Belanja
            </a>
        </div>
    @else

        <!-- Stats Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white border border-gray-100 rounded-2xl p-4 flex items-center gap-3.5 shadow-soft-sm">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0">
                    <x-heroicon-o-list-bullet class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-2xl font-black text-gray-800 block leading-tight">{{ $semua }}</span>
                    <span class="text-[11px] font-semibold text-slate-450 uppercase">Semua</span>
                </div>
            </div>
            <div class="bg-white border border-gray-100 rounded-2xl p-4 flex items-center gap-3.5 shadow-soft-sm">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
                    <x-heroicon-o-clock class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-2xl font-black text-gray-800 block leading-tight">{{ $menunggu }}</span>
                    <span class="text-[11px] font-semibold text-slate-450 uppercase">Menunggu</span>
                </div>
            </div>
            <div class="bg-white border border-gray-100 rounded-2xl p-4 flex items-center gap-3.5 shadow-soft-sm">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                    <x-heroicon-o-check-circle class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-2xl font-black text-gray-800 block leading-tight">{{ $selesai }}</span>
                    <span class="text-[11px] font-semibold text-slate-450 uppercase">Selesai</span>
                </div>
            </div>
            <div class="bg-white border border-gray-100 rounded-2xl p-4 flex items-center gap-3.5 shadow-soft-sm">
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0">
                    <x-heroicon-o-x-circle class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-2xl font-black text-gray-800 block leading-tight">{{ $batal }}</span>
                    <span class="text-[11px] font-semibold text-slate-450 uppercase">Batal</span>
                </div>
            </div>
        </div>

        <div class="bg-amber-50/60 border border-amber-200/60 rounded-2xl p-4 flex items-start gap-3 mb-8">
            <x-heroicon-o-light-bulb class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" />
            <p class="text-xs text-amber-700 leading-relaxed">
                <strong class="font-bold">Butuh bantuan pesanan?</strong> Hubungi admin dengan menekan tombol chat WhatsApp berwarna hijau, atau tekan tombol <strong class="font-semibold">Detail</strong> untuk informasi selengkapnya mengenai pengiriman, rincian biaya, dan resi kurir.
            </p>
        </div>

        <!-- Filters Chips -->
        <div class="flex flex-wrap items-center gap-2 mb-8 select-none">
            @php
                $filters = [
                    'all' => 'Semua',
                    'pending' => 'Menunggu',
                    'paid' => 'Dibayar',
                    'processing' => 'Diproses',
                    'shipped' => 'Dikirim',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan'
                ];
            @endphp
            @foreach($filters as $val => $label)
                <button 
                    type="button" 
                    class="px-4 py-1.5 rounded-full text-xs font-semibold border transition-all duration-200 cursor-pointer shadow-soft-sm"
                    :class="activeFilter === '{{ $val }}' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white border-gray-200 text-slate-600 hover:bg-slate-50'"
                    @click="activeFilter = '{{ $val }}'"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <!-- Order Cards List -->
        <div class="flex flex-col gap-6">
            @foreach($transaksi as $order)
                @php
                    $badgeStyles = [
                        'pending'     => 'bg-amber-50 border-amber-100 text-amber-700',
                        'paid'        => 'bg-indigo-50 border-indigo-100 text-indigo-700',
                        'processing'  => 'bg-blue-50 border-blue-100 text-blue-700',
                        'shipped'     => 'bg-purple-50 border-purple-100 text-purple-700',
                        'completed'   => 'bg-emerald-50 border-emerald-100 text-emerald-700',
                        'cancelled'   => 'bg-rose-50 border-rose-100 text-rose-700',
                        'expired'     => 'bg-slate-100 border-slate-200 text-slate-500',
                        'cod_pending' => 'bg-amber-50 border-amber-100 text-amber-700',
                    ];
                    $badgeLabels = [
                        'pending'     => 'Menunggu',
                        'paid'        => 'Dibayar',
                        'processing'  => 'Diproses',
                        'shipped'     => 'Dikirim',
                        'completed'   => 'Selesai',
                        'cancelled'   => 'Dibatalkan',
                        'expired'     => 'Kedaluwarsa',
                        'cod_pending' => 'COD - Menunggu',
                    ];
                    $badgeStyle = $badgeStyles[$order->status] ?? 'bg-slate-100 border-slate-200 text-slate-500';
                    $badgeLabel = $badgeLabels[$order->status] ?? $order->status;
                @endphp
                
                <div 
                    class="bg-white border border-gray-150/75 rounded-3xl shadow-soft-sm overflow-hidden"
                    x-show="activeFilter === 'all' || activeFilter === '{{ $order->status }}'"
                    x-transition:enter="transition ease-out duration-250"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                >
                    <!-- Card Head -->
                    <div class="px-6 py-4 bg-slate-50/50 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <span class="font-display font-extrabold text-sm text-gray-800">#{{ $order->id }}</span>
                            <span class="text-slate-400 font-semibold">{{ $order->created_at->format('d M Y, H:i') }} ({{ $order->created_at->diffForHumans() }})</span>
                            @if($order->order_id)
                                <span class="font-mono text-slate-550 bg-slate-100 px-2 py-0.5 rounded border border-gray-200/50">{{ $order->order_id }}</span>
                            @endif
                        </div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold border {{ $badgeStyle }}">
                            {{ $badgeLabel }}
                        </span>
                    </div>

                    <!-- Products List inside Card -->
                    <div class="p-6 divide-y divide-gray-100">
                        @foreach($order->details as $detail)
                            <div class="flex items-center gap-4 py-3.5 first:pt-0 last:pb-0">
                                <!-- Image -->
                                <div class="w-16 h-16 bg-slate-100 border border-gray-100 rounded-xl overflow-hidden flex-shrink-0 flex items-center justify-center">
                                    @if($detail->produk && $detail->produk->gambar && file_exists(public_path('images/produk/' . $detail->produk->gambar)))
                                        <img src="{{ asset('images/produk/' . $detail->produk->gambar) }}" class="w-full h-full object-cover" alt="{{ $detail->nama_produk }}">
                                    @else
                                        <x-heroicon-o-cube class="w-6 h-6 text-slate-400" />
                                    @endif
                                </div>
                                
                                <!-- Meta Details -->
                                <div class="flex-grow min-w-0">
                                    <h4 class="font-display font-bold text-sm text-gray-800 truncate">{{ $detail->nama_produk }}</h4>
                                    <div class="text-xs text-slate-400 mt-0.5">
                                        {{ $detail->jumlah }}x · Rp {{ number_format($detail->harga, 0, ',', '.') }}
                                    </div>
                                </div>

                                <!-- Total Detail Price -->
                                <div class="font-display font-extrabold text-sm text-gray-800 flex-shrink-0">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Card Foot -->
                    <div class="px-6 py-4 bg-slate-50/20 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold text-slate-450">Total Pembayaran:</span>
                            <span class="font-display font-black text-base text-indigo-600">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex flex-wrap items-center gap-2 self-end sm:self-auto">
                            <!-- Pay / Check Status buttons -->
                            @if($order->status === 'pending' && $order->metode_pembayaran !== 'COD' && $order->snap_token)
                                <button class="inline-flex items-center justify-center gap-1 bg-indigo-650 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded-full shadow-soft-sm border-0 cursor-pointer text-xs" onclick="bayarSekarang('{{ $order->snap_token }}')">
                                    <x-heroicon-o-credit-card class="w-4 h-4" />
                                    <span>Bayar</span>
                                </button>
                                <form action="{{ route('transaksi.check.status', $order->id) }}" method="POST" style="display:contents;">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center justify-center gap-1 border border-indigo-200 bg-indigo-50/50 hover:bg-indigo-50 text-indigo-600 font-bold py-2 px-4 rounded-full cursor-pointer text-xs">
                                        <x-heroicon-o-arrow-path class="w-4 h-4" />
                                        <span>Cek Status</span>
                                    </button>
                                </form>
                            @endif

                            <!-- Courier tracking -->
                            @if($order->status === 'shipped' && $order->resi)
                                <a href="https://www.google.com/search?q=cek+resi+{{ $order->resi }}" target="_blank" class="inline-flex items-center justify-center gap-1 border border-indigo-200 bg-indigo-50/50 hover:bg-indigo-50 text-indigo-600 font-bold py-2 px-4 rounded-full text-xs no-underline">
                                    <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                                    <span>Lacak</span>
                                </a>
                            @endif

                            <!-- Order received confirmation -->
                            @if($order->status === 'shipped')
                                <form action="{{ route('transaksi.received', $order->id) }}" method="POST" style="display:contents;" onsubmit="return confirm('Konfirmasi pesanan sudah diterima?')">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center justify-center gap-1 bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-2 px-4 rounded-full border-0 cursor-pointer text-xs">
                                        <x-heroicon-o-check-circle class="w-4 h-4" />
                                        <span>Diterima</span>
                                    </button>
                                </form>
                            @endif

                            <!-- Cancel pending order -->
                            @if($order->status === 'pending' && !$order->snap_token)
                                <form action="{{ route('transaksi.cancel', $order->id) }}" method="POST" style="display:contents;" onsubmit="return confirm('Yakin ingin membatalkan pesanan?')">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center justify-center border border-rose-200 hover:bg-rose-50 text-rose-600 font-bold py-2 px-4 rounded-full cursor-pointer text-xs">
                                        <span>Batalkan</span>
                                    </button>
                                </form>
                            @endif

                            <!-- WhatsApp chat -->
                            <a href="https://wa.me/6281234567890?text=Halo, saya ingin bertanya tentang pesanan %23{{ $order->id }}" target="_blank" class="inline-flex items-center justify-center w-8 h-8 rounded-full border border-emerald-250 bg-emerald-50/30 hover:bg-emerald-50 text-emerald-600 transition-colors duration-200 text-xs no-underline" title="Hubungi Admin">
                                <svg class="w-4.5 h-4.5" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12.012 2C6.5 2 2.012 6.5 2.012 12c0 2.1.6 4.1 1.8 5.8L2.012 22l4.3-1.8c1.7.9 3.6 1.8 5.7 1.8 5.5 0 9.988-4.5 9.988-10S17.5 2 12.012 2zm5.7 14.1c-.2.6-1.2 1.1-1.7 1.2-.5.1-1.1.2-3.1-.6-2.6-1-4.3-3.7-4.4-3.9 0-.2-.9-1.2-.9-2.3 0-1.1.6-1.6.8-1.8.2-.2.5-.3.8-.3h.3c.2 0 .5-.1.7.4.3.6.9 2.1 1 2.3.1.2.1.4 0 .6-.1.2-.2.3-.4.5-.2.2-.4.4-.6.6-.2.2-.4.4-.2.8.2.4.9 1.5 2 2.5 1.4 1.2 2.6 1.6 3 1.8.4.2.6.1.8-.1.2-.3.9-1.1 1.2-1.5.2-.4.4-.3.7-.2.3.1 2 1 2.3 1.2.3.2.5.3.6.4.1.2.1.8-.1 1.4z"/>
                                </svg>
                            </a>
                            
                            <a href="{{ route('transaksi.show', $order->id) }}" wire:navigate class="inline-flex items-center justify-center border border-gray-300 hover:bg-slate-100 text-slate-650 font-semibold py-2 px-4 rounded-full text-xs no-underline">
                                <span>Detail</span>
                            </a>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center" x-init="
            $nextTick(() => {
                $el.querySelectorAll('a').forEach(a => a.setAttribute('wire:navigate', ''));
            })
        ">
            {{ $transaksi->links() }}
        </div>

    @endif

</div>
@endsection

@push('scripts')
<script src="{{ config('services.midtrans.snap_url') }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
function bayarSekarang(snapToken) {
    snap.pay(snapToken, {
        onSuccess: function(result) {
            window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'success', message: 'Pembayaran berhasil dikonfirmasi!' } }));
            setTimeout(() => window.location.reload(), 2000);
        },
        onPending: function(result) {
            window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'warning', message: 'Menunggu proses pembayaran...' } }));
        },
        onError: function(result) {
            window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'danger', message: 'Pembayaran gagal. Silakan coba lagi.' } }));
        },
        onClose: function() {
            window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'info', message: 'Pembayaran dibatalkan.' } }));
        }
    });
}
</script>
@endpush