@extends('layouts.admin')

@section('title', 'Kelola Transaksi - Admin')

@section('content')
<div class="min-h-screen py-8 bg-slate-50/50 font-sans" x-data="buktiModalManager()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Title --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-slate-800 font-display flex items-center gap-3">
                    <x-heroicon-o-presentation-chart-bar class="w-8 h-8 text-amber-500" />
                    Kelola Transaksi
                </h1>
                <p class="text-xs text-slate-400 mt-1">Approve pembayaran & update status pesanan</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold text-sm transition shadow-soft-sm no-underline">
                <x-heroicon-o-arrow-left class="w-4 h-4" /> Dashboard
            </a>
        </div>

        {{-- Filter Status --}}
        <div class="bg-white border border-slate-100 rounded-2xl shadow-soft-sm p-5 mb-6">
            <form action="{{ route('admin.transaksi.index') }}" method="GET" class="flex flex-col sm:flex-row items-end gap-4">
                <div class="w-full sm:w-72">
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Filter Status</label>
                    <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all text-slate-700 bg-slate-50/30" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Dibayar (Perlu Konfirmasi)</option>
                        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Diproses</option>
                        <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                @if(request('status'))
                    <a href="{{ route('admin.transaksi.index') }}" class="inline-flex items-center gap-1.5 px-3 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-500 font-semibold text-sm transition">
                        <x-heroicon-o-x-mark class="w-4 h-4" /> Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Tabel Transaksi --}}
        <div class="bg-white border border-slate-100 rounded-2xl shadow-soft-sm overflow-hidden">
            @if($transaksi->isEmpty())
                <div class="text-center py-16 text-slate-400">
                    <x-heroicon-o-document-magnifying-glass class="w-16 h-16 text-slate-300 mx-auto mb-4" />
                    <h4 class="font-display font-bold text-base text-slate-600 mb-1">Belum Ada Transaksi</h4>
                    <p class="text-sm">Transaksi akan muncul di sini</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/50">
                                <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">ID</th>
                                <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Tanggal</th>
                                <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Customer</th>
                                <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Total</th>
                                <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Metode</th>
                                <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Status</th>
                                <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400 text-center">Bukti Bayar</th>
                                <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi as $order)
                                <tr class="border-b border-slate-50 hover:bg-slate-50/40 transition">
                                    {{-- ID --}}
                                    <td class="p-3 font-bold text-slate-800">#{{ $order->id }}</td>

                                    {{-- Tanggal --}}
                                    <td class="p-3">
                                        <span class="text-slate-700 font-medium block">{{ $order->created_at->format('d M Y') }}</span>
                                        <span class="text-xs text-slate-400">{{ $order->created_at->format('H:i') }}</span>
                                    </td>

                                    {{-- Customer --}}
                                    <td class="p-3">
                                        <span class="font-semibold text-slate-800 block">{{ $order->nama_pembeli }}</span>
                                        <span class="text-xs text-slate-400">{{ $order->user->email }}</span>
                                    </td>

                                    {{-- Total --}}
                                    <td class="p-3 font-extrabold text-amber-650">
                                        Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                    </td>

                                    {{-- Metode --}}
                                    <td class="p-3">
                                        @if($order->metode_pembayaran == 'QRIS')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                                <x-heroicon-o-credit-card class="w-3.5 h-3.5" /> QRIS
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <x-heroicon-o-banknotes class="w-3.5 h-3.5" /> COD
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Status --}}
                                    <td class="p-3">
                                        {!! $order->getStatusBadge() !!}
                                    </td>

                                    {{-- Bukti Bayar --}}
                                    <td class="p-3 text-center">
                                        @if($order->bukti_bayar)
                                            <button type="button"
                                                @click="open({{ $order->id }}, '{{ asset('images/bukti_bayar/' . $order->bukti_bayar) }}')"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-bold text-xs transition cursor-pointer">
                                                <x-heroicon-o-eye class="w-3.5 h-3.5" /> Lihat
                                            </button>
                                        @else
                                            <span class="text-slate-300 text-xs">—</span>
                                        @endif
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="p-3 text-center">
                                        <a href="{{ route('admin.transaksi.show', $order->id) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs transition shadow-soft-sm no-underline">
                                            <x-heroicon-o-arrow-right class="w-3.5 h-3.5" /> Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="p-4 border-t border-slate-100">
                    {{ $transaksi->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Alpine.js Bukti Bayar Modal --}}
<div x-show="isOpen"
     x-cloak
     class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-modal flex items-center justify-center p-4"
     @click.self="close()"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">
    <div class="bg-white rounded-2xl w-full max-w-2xl shadow-soft-2xl overflow-hidden transform"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h5 class="font-display font-extrabold text-slate-800 text-base flex items-center gap-1.5">
                <x-heroicon-o-credit-card class="w-5 h-5 text-amber-500" />
                Bukti Pembayaran — Order <span x-text="'#' + currentOrderId"></span>
            </h5>
            <button @click="close()" class="text-slate-400 hover:text-slate-600 transition text-lg font-bold border-0 bg-transparent cursor-pointer">✕</button>
        </div>
        <div class="p-6 flex justify-center bg-slate-50/30">
            <img :src="currentImageSrc" class="max-h-[60vh] w-auto rounded-xl shadow-soft-md border border-slate-100 object-contain" alt="Bukti Bayar">
        </div>
        <div class="flex justify-end gap-2 px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            <a :href="currentImageSrc" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-bold text-sm transition no-underline">
                <x-heroicon-o-arrow-top-right-on-square class="w-4 h-4" /> Buka Full Size
            </a>
            <button @click="close()" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-sm transition border-0 cursor-pointer">Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function buktiModalManager() {
    return {
        isOpen: false,
        currentOrderId: null,
        currentImageSrc: '',
        open(orderId, imageSrc) {
            this.currentOrderId = orderId;
            this.currentImageSrc = imageSrc;
            this.isOpen = true;
        },
        close() {
            this.isOpen = false;
            this.currentOrderId = null;
            this.currentImageSrc = '';
        }
    }
}
</script>
@endpush