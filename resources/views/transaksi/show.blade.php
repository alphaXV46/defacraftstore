@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $transaksi->id . ' - DefaCraftStore')

@section('content')
<div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-12" x-data="{}">

    {{-- Notification Toast / Flash --}}
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 flex items-center gap-3 text-sm shadow-soft-sm">
            <x-heroicon-o-check-circle class="w-5 h-5 text-emerald-500 flex-shrink-0" />
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl p-4 flex items-center gap-3 text-sm shadow-soft-sm">
            <x-heroicon-o-x-circle class="w-5 h-5 text-rose-500 flex-shrink-0" />
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="font-display font-extrabold text-2xl md:text-3xl text-gray-850 tracking-tight flex items-center gap-2">
                <x-heroicon-o-list-bullet class="w-7 h-7 text-indigo-600" />
                <span>Detail Pesanan</span>
            </h1>
            <p class="text-xs text-slate-450 mt-1">
                Order <strong class="font-semibold text-gray-700">#{{ $transaksi->id }}</strong>
                @if($transaksi->order_id)
                    · <span class="font-mono text-slate-500 bg-slate-100 px-2 py-0.5 rounded border border-gray-250/50">{{ $transaksi->order_id }}</span>
                @endif
            </p>
        </div>
        <a href="{{ route('transaksi.riwayat') }}" wire:navigate class="inline-flex items-center gap-1.5 border border-gray-300 hover:bg-slate-50 text-slate-655 font-semibold py-2 px-5 rounded-full transition-colors duration-200 text-xs no-underline shadow-soft-sm">
            <x-heroicon-o-arrow-left class="w-4 h-4" />
            <span>Kembali ke Riwayat</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        {{-- ── Left Column (Main Content) ── --}}
        <div class="lg:col-span-8 flex flex-col gap-6">

            {{-- Status & Timeline Card --}}
            <div class="bg-white border border-gray-150/70 rounded-3xl shadow-soft-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-100 bg-slate-50/50 flex items-center justify-between">
                    <span class="font-display font-bold text-sm text-gray-700 flex items-center gap-2">
                        <x-heroicon-o-chart-bar class="w-5 h-5 text-slate-400" />
                        <span>Status Pesanan</span>
                    </span>
                    <span class="inline-flex">
                        {!! $transaksi->getStatusBadge() !!}
                    </span>
                </div>
                <div class="p-6">
                    @if(!in_array($transaksi->status, ['cancelled', 'expired']))
                        <!-- Horizontal Status Timeline -->
                        <div class="relative flex justify-between py-6 my-2">
                            <!-- Background connector line -->
                            <div class="absolute top-[38px] left-[8%] right-[8%] h-0.5 bg-gray-200 z-0"></div>

                            @php
                                $steps = [
                                    ['icon' => 'pencil', 'label' => 'Pesanan Dibuat', 'statuses' => ['pending','paid','processing','shipped','completed','cod_pending']],
                                    ['icon' => 'credit-card', 'label' => 'Pembayaran', 'statuses' => ['paid','processing','shipped','completed'], 'active' => ['pending','cod_pending']],
                                    ['icon' => 'cube', 'label' => 'Diproses', 'statuses' => ['processing','shipped','completed'], 'active' => ['paid']],
                                    ['icon' => 'truck', 'label' => 'Dikirim', 'statuses' => ['shipped','completed'], 'active' => ['processing']],
                                    ['icon' => 'check-circle', 'label' => 'Selesai', 'statuses' => ['completed'], 'active' => ['shipped']],
                                ];
                            @endphp

                            @foreach($steps as $step)
                                @php
                                    $isCompleted = in_array($transaksi->status, $step['statuses']);
                                    $isActive    = isset($step['active']) && in_array($transaksi->status, $step['active']);
                                    
                                    $iconBg = 'bg-slate-200 text-slate-400';
                                    $labelColor = 'text-slate-400';
                                    if ($isCompleted) {
                                        $iconBg = 'bg-emerald-500 text-white';
                                        $labelColor = 'text-emerald-600 font-semibold';
                                    } elseif ($isActive) {
                                        $iconBg = 'bg-indigo-600 text-white ring-4 ring-indigo-150';
                                        $labelColor = 'text-indigo-650 font-bold';
                                    }
                                @endphp
                                <div class="relative z-10 flex flex-col items-center flex-1 text-center">
                                    <div class="w-11 h-11 rounded-full flex items-center justify-center border-2 border-white shadow-soft transition-all duration-300 {{ $iconBg }}">
                                        @switch($step['icon'])
                                            @case('pencil') <x-heroicon-o-pencil class="w-5 h-5" /> @break
                                            @case('credit-card') <x-heroicon-o-credit-card class="w-5 h-5" /> @break
                                            @case('cube') <x-heroicon-o-cube class="w-5 h-5" /> @break
                                            @case('truck') <x-heroicon-o-truck class="w-5 h-5" /> @break
                                            @case('check-circle') <x-heroicon-o-check-circle class="w-5 h-5" /> @break
                                        @endswitch
                                    </div>
                                    <span class="text-[10px] sm:text-xs mt-2 leading-tight {{ $labelColor }}">{{ $step['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-rose-50 border border-rose-100 text-rose-805 rounded-2xl p-4 text-xs flex items-center gap-2">
                            <x-heroicon-o-x-circle class="w-5 h-5 text-rose-500" />
                            <span>Pesanan ini telah {{ $transaksi->status === 'cancelled' ? 'dibatalkan' : 'kedaluwarsa (tidak dibayar)' }}</span>
                        </div>
                    @endif

                    {{-- Shipping Receipt Resi Details --}}
                    @if($transaksi->resi)
                        <div class="mt-6 bg-gradient-to-br from-indigo-50/50 to-blue-50/50 border border-indigo-100 rounded-2xl p-5">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div>
                                    <div class="text-xs font-semibold text-slate-450 flex items-center gap-1.5 mb-1">
                                        <x-heroicon-o-truck class="w-4 h-4" />
                                        <span>Nomor Resi Pengiriman</span>
                                    </div>
                                    <div class="font-mono font-black text-xl text-indigo-700 tracking-wider">{{ $transaksi->resi }}</div>
                                    <div class="text-[11px] text-slate-450 mt-1 uppercase font-bold">
                                        {{ $transaksi->kurir }} {{ $transaksi->layanan_kurir }}
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button class="inline-flex items-center gap-1 border border-indigo-200 bg-white hover:bg-indigo-50/50 text-indigo-600 font-bold py-2 px-4 rounded-full cursor-pointer text-xs shadow-soft-sm transition-colors" onclick="copyResi('{{ $transaksi->resi }}')">
                                        <x-heroicon-o-document-duplicate class="w-4 h-4" />
                                        <span>Salin Resi</span>
                                    </button>
                                    <a href="https://www.google.com/search?q=cek+resi+{{ $transaksi->resi }}" target="_blank" class="inline-flex items-center gap-1 bg-indigo-600 hover:bg-indigo-550 text-white font-bold py-2 px-4 rounded-full text-xs shadow-soft no-underline transition-transform duration-200 hover:-translate-y-0.5">
                                        <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                                        <span>Lacak Paket</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Customer confirmation banner --}}
                    @if($transaksi->status === 'shipped')
                        <div class="mt-6 bg-gradient-to-br from-emerald-50 to-emerald-100 border border-emerald-250 rounded-2xl p-5">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                                <div class="flex-grow">
                                    <h4 class="font-display font-bold text-emerald-805 text-sm mb-1 flex items-center gap-1.5">
                                        <x-heroicon-o-cube class="w-5 h-5 text-emerald-500" />
                                        <span>Paket Sudah Sampai?</span>
                                    </h4>
                                    <p class="text-xs text-emerald-705 leading-relaxed">
                                        Silakan konfirmasi bahwa barang sudah Anda terima dengan kondisi baik. Setelah dikonfirmasi, status pesanan akan diselesaikan secara permanen.
                                    </p>
                                </div>
                                <form action="{{ route('transaksi.received', $transaksi->id) }}" method="POST" id="formDiterima" class="m-0 flex-shrink-0">
                                    @csrf
                                    <button type="button" class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-2.5 px-5 rounded-full border-0 cursor-pointer text-xs shadow-soft transition-transform hover:-translate-y-0.5" x-on:click="$dispatch('open-modal', 'modalKonfirmasi')">
                                        <x-heroicon-o-check-circle class="w-4 h-4" />
                                        <span>Konfirmasi Diterima</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif

                    {{-- Finished transaction banner --}}
                    @if($transaksi->status === 'completed')
                        <div class="mt-6 bg-emerald-50 border border-emerald-150 text-emerald-805 rounded-2xl p-4 text-xs flex items-center gap-2 shadow-soft-sm">
                            <x-heroicon-o-check-circle class="w-5 h-5 text-emerald-500 flex-shrink-0" />
                            <span class="flex items-center gap-1">
                                <span>Pesanan telah selesai. Terima kasih banyak sudah berbelanja di DefaCraftStore!</span>
                                <x-heroicon-o-sparkles class="w-4 h-4 text-amber-500" />
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Products Table List --}}
            <div class="bg-white border border-gray-150/70 rounded-3xl shadow-soft-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-100 bg-slate-50/50">
                    <span class="font-display font-bold text-sm text-gray-700 flex items-center gap-2">
                        <x-heroicon-o-cube class="w-5 h-5 text-slate-400" />
                        <span>Produk yang Dibeli</span>
                    </span>
                </div>
                <div class="p-6">
                    <div class="flex flex-col gap-4">
                        @foreach($transaksi->details as $detail)
                            <div class="flex items-center justify-between gap-4 p-4 rounded-2xl border border-gray-150 bg-slate-50/50">
                                <div class="flex items-center gap-4">
                                    <!-- Image -->
                                    <div class="w-16 h-16 bg-white border border-gray-150 rounded-xl overflow-hidden flex-shrink-0 flex items-center justify-center">
                                        @if($detail->produk && $detail->produk->gambar && file_exists(public_path('images/produk/' . $detail->produk->gambar)))
                                            <img src="{{ asset('images/produk/' . $detail->produk->gambar) }}" class="w-full h-full object-cover" alt="{{ $detail->nama_produk }}">
                                        @else
                                            <x-heroicon-o-cube class="w-6 h-6 text-slate-400" />
                                        @endif
                                    </div>
                                    
                                    <div>
                                        <h4 class="font-display font-bold text-sm text-gray-800 leading-snug">{{ $detail->nama_produk }}</h4>
                                        <div class="text-xs text-slate-400 mt-1">
                                            {{ $detail->jumlah }}× @ Rp {{ number_format($detail->harga, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-4 flex-shrink-0">
                                    <span class="font-display font-extrabold text-sm text-indigo-600">
                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </span>
                                    @if($transaksi->status === 'completed' && $detail->produk)
                                        <a href="{{ route('produk.show', $detail->produk_id) }}" wire:navigate class="inline-flex items-center gap-1 border border-gray-300 hover:bg-slate-50 text-slate-655 font-semibold py-1.5 px-3.5 rounded-full text-[11px] no-underline shadow-soft-sm transition-colors">
                                            <span>Beli Lagi</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Invoice Totals breakdown -->
                    <div class="border-t border-gray-100 pt-6 mt-6 flex flex-col gap-2.5 text-xs text-slate-500">
                        <div class="flex items-center justify-between">
                            <span>Subtotal Produk</span>
                            <span class="font-semibold text-gray-700">Rp {{ number_format($transaksi->total_harga - $transaksi->ongkir, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Ongkos Kirim</span>
                            <span class="font-semibold text-gray-700">Rp {{ number_format($transaksi->ongkir, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between border-t border-gray-100 pt-4 mt-2">
                            <span class="font-display font-extrabold text-sm text-gray-800">Total Pembayaran</span>
                            <span class="font-display font-black text-lg text-indigo-600">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Notes Box --}}
            @if($transaksi->catatan || $transaksi->notes)
                <div class="bg-white border border-gray-150/70 rounded-3xl shadow-soft-sm p-6 flex flex-col gap-2">
                    <span class="font-display font-bold text-sm text-gray-700 flex items-center gap-2">
                        <x-heroicon-o-pencil-square class="w-5 h-5 text-slate-400" />
                        <span>Catatan:</span>
                    </span>
                    <p class="text-xs text-slate-500 leading-relaxed pl-7">{{ $transaksi->catatan ?? $transaksi->notes }}</p>
                </div>
            @endif

        </div>

        {{-- ── Right Column (Info sidebar) ── --}}
        <div class="lg:col-span-4 flex flex-col gap-6">

            {{-- Order Summary Information --}}
            <div class="bg-white border border-gray-150/70 rounded-3xl shadow-soft-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-100 bg-slate-50/50">
                    <span class="font-display font-bold text-sm text-gray-700">Info Pesanan</span>
                </div>
                <div class="p-6 flex flex-col gap-5 text-xs text-gray-700 leading-relaxed">
                    
                    <div class="border-b border-gray-50 pb-4 last:border-0 last:pb-0">
                        <span class="text-slate-400 font-semibold uppercase block mb-1">Tanggal Pesan</span>
                        <div class="font-medium">{{ $transaksi->created_at->format('d M Y, H:i') }}</div>
                        <div class="text-[10px] text-slate-400 font-medium">{{ $transaksi->created_at->diffForHumans() }}</div>
                    </div>

                    <div class="border-b border-gray-50 pb-4 last:border-0 last:pb-0">
                        <span class="text-slate-400 font-semibold uppercase block mb-1">Metode Pembayaran</span>
                        <div class="flex items-center gap-1.5 mt-1">
                            @switch($transaksi->metode_pembayaran)
                                @case('QRIS')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-cyan-50 border border-cyan-150 text-cyan-700">QRIS / E-Wallet</span> @break
                                @case('VA')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-indigo-50 border border-indigo-150 text-indigo-700">Virtual Account</span> @break
                                @case('CC')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-amber-50 border border-amber-150 text-amber-700">Kartu Kredit</span> @break
                                @case('COD')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-emerald-50 border border-emerald-150 text-emerald-700">COD</span> @break
                                @default
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-slate-100 border border-slate-200 text-slate-600">{{ $transaksi->metode_pembayaran }}</span>
                            @endswitch
                        </div>
                        @if($transaksi->payment_type)
                            <div class="text-[10px] text-slate-400 font-medium mt-1 uppercase">{{ $transaksi->payment_type }}</div>
                        @endif
                        @if($transaksi->paid_at)
                            <div class="text-emerald-600 font-semibold mt-1 flex items-center gap-1">
                                <x-heroicon-o-check-circle class="w-4.5 h-4.5 text-emerald-500" />
                                <span>Lunas: {{ $transaksi->paid_at->format('d M Y, H:i') }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="border-b border-gray-50 pb-4 last:border-0 last:pb-0">
                        <span class="text-slate-400 font-semibold uppercase block mb-1">Alamat Pengiriman</span>
                        <div class="font-bold text-gray-805">{{ $transaksi->nama_pembali ?? $transaksi->nama_pembeli }}</div>
                        <div class="text-slate-500 mt-1 leading-snug">{{ $transaksi->alamat }}</div>
                        @if($transaksi->city_name)
                            <div class="text-slate-500 mt-0.5">{{ $transaksi->city_name }}</div>
                        @endif
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $transaksi->nomor_wa) }}" target="_blank" class="inline-flex items-center gap-1.5 text-indigo-500 hover:text-indigo-600 mt-2 font-semibold no-underline">
                            <x-heroicon-o-phone class="w-4 h-4" />
                            <span>{{ $transaksi->nomor_wa }}</span>
                        </a>
                    </div>

                    @if($transaksi->kurir)
                        <div class="border-b border-gray-50 pb-4 last:border-0 last:pb-0">
                            <span class="text-slate-400 font-semibold uppercase block mb-1">Layanan Pengiriman</span>
                            <div class="font-bold text-gray-805 uppercase">{{ $transaksi->kurir }} {{ $transaksi->layanan_kurir }}</div>
                            @if($transaksi->estimasi)
                                <div class="text-[10px] text-slate-400 font-medium">Estimasi tiba: {{ $transaksi->estimasi }}</div>
                            @endif
                            <div class="text-indigo-600 font-semibold mt-1">Ongkos Kirim: Rp {{ number_format($transaksi->ongkir, 0, ',', '.') }}</div>
                        </div>
                    @endif

                </div>
            </div>

            {{-- Action buttons panel --}}
            <div class="bg-white border border-gray-150/70 rounded-3xl shadow-soft-sm p-6 flex flex-col gap-2.5">
                
                {{-- Pay Now button --}}
                @if($transaksi->status === 'pending' && $transaksi->metode_pembayaran !== 'COD' && $transaksi->snap_token)
                    <button class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-bold py-3 px-6 rounded-full shadow-soft border-0 cursor-pointer text-xs hover:-translate-y-0.5 transition-transform" onclick="bayarSekarang('{{ $transaksi->snap_token }}')">
                        <x-heroicon-o-credit-card class="w-4 h-4" />
                        <span>Bayar Sekarang</span>
                    </button>
                    
                    <form action="{{ route('transaksi.check.status', $transaksi->id) }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 border border-indigo-205 bg-indigo-50/50 hover:bg-indigo-50 text-indigo-600 font-bold py-3 px-6 rounded-full cursor-pointer text-xs transition-colors">
                            <x-heroicon-o-arrow-path class="w-4 h-4" />
                            <span>Cek Status Pembayaran</span>
                        </button>
                    </form>
                @endif

                {{-- Cancel order button --}}
                @if($transaksi->status === 'pending' && !$transaksi->snap_token)
                    <form action="{{ route('transaksi.cancel', $transaksi->id) }}" method="POST" class="m-0" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                        @csrf
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 border border-rose-200 bg-white hover:bg-rose-50 text-rose-600 font-bold py-3 px-6 rounded-full cursor-pointer text-xs transition-colors">
                            <x-heroicon-o-x-circle class="w-4 h-4" />
                            <span>Batalkan Pesanan</span>
                        </button>
                    </form>
                @endif

                <!-- Contact admin WhatsApp -->
                <a href="https://wa.me/6281234567890?text=Halo,%20saya%20ingin%20bertanya%20tentang%20pesanan%20%23{{ $transaksi->id }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 border border-emerald-250 bg-emerald-50/20 hover:bg-emerald-50 text-emerald-650 font-bold py-3 px-6 rounded-full text-xs no-underline transition-colors">
                    <svg class="w-4.5 h-4.5" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12.012 2C6.5 2 2.012 6.5 2.012 12c0 2.1.6 4.1 1.8 5.8L2.012 22l4.3-1.8c1.7.9 3.6 1.8 5.7 1.8 5.5 0 9.988-4.5 9.988-10S17.5 2 12.012 2zm5.7 14.1c-.2.6-1.2 1.1-1.7 1.2-.5.1-1.1.2-3.1-.6-2.6-1-4.3-3.7-4.4-3.9 0-.2-.9-1.2-.9-2.3 0-1.1.6-1.6.8-1.8.2-.2.5-.3.8-.3h.3c.2 0 .5-.1.7.4.3.6.9 2.1 1 2.3.1.2.1.4 0 .6-.1.2-.2.3-.4.5-.2.2-.4.4-.6.6-.2.2-.4.4-.2.8.2.4.9 1.5 2 2.5 1.4 1.2 2.6 1.6 3 1.8.4.2.6.1.8-.1.2-.3.9-1.1 1.2-1.5.2-.4.4-.3.7-.2.3.1 2 1 2.3 1.2.3.2.5.3.6.4.1.2.1.8-.1 1.4z"/>
                    </svg>
                    <span>Hubungi Penjual</span>
                </a>

                <a href="{{ route('transaksi.riwayat') }}" wire:navigate class="w-full inline-flex items-center justify-center border border-gray-300 hover:bg-slate-50 text-slate-600 font-semibold py-3 px-6 rounded-full text-xs no-underline transition-colors">
                    <span>Kembali ke Riwayat</span>
                </a>

            </div>

        </div>
    </div>
</div>

{{-- Modern Event-Driven Confirmation Modal using x-modal component --}}
<x-modal name="modalKonfirmasi" focusable>
    <x-slot:title>
        Konfirmasi Penerimaan Paket
    </x-slot:title>
    <div class="text-center py-4 flex flex-col items-center">
        <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mb-4">
            <x-heroicon-o-cube class="w-8 h-8" />
        </div>
        <p class="text-sm text-slate-550 mb-6 leading-relaxed max-w-sm">
            Pastikan Anda sudah menerima paket pesanan Anda dalam kondisi baik dan lengkap sebelum melakukan konfirmasi. Tindakan konfirmasi ini tidak dapat dibatalkan.
        </p>
        <div class="flex items-center justify-center gap-3 w-full">
            <button type="button" class="w-32 inline-flex items-center justify-center border border-gray-300 hover:bg-slate-50 text-slate-650 font-semibold py-2.5 rounded-full text-xs cursor-pointer shadow-soft-sm" x-on:click="$dispatch('close-modal', 'modalKonfirmasi')">
                Batal
            </button>
            <button type="button" class="w-48 inline-flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-2.5 rounded-full border-0 cursor-pointer text-xs shadow-soft transition-transform hover:-translate-y-0.5" onclick="document.getElementById('formDiterima').submit()">
                <x-heroicon-o-check-circle class="w-4 h-4" />
                <span>Ya, Sudah Diterima</span>
            </button>
        </div>
    </div>
</x-modal>

@endsection

@push('scripts')
{{-- Midtrans Snap SDK (only load when needed) --}}
@if($transaksi->status === 'pending' && $transaksi->metode_pembayaran !== 'COD' && $transaksi->snap_token)
<script src="{{ config('services.midtrans.snap_url') }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script data-navigate-once>
function bayarSekarang(snapToken) {
    snap.pay(snapToken, {
        onSuccess: function(result) {
            window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'success', message: 'Pembayaran berhasil dikonfirmasi!' } }));
            setTimeout(() => location.reload(), 2000);
        },
        onPending: function(result) {
            window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'warning', message: 'Menunggu pembayaran diproses...' } }));
        },
        onError: function(result) {
            window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'danger', message: 'Pembayaran gagal. Silakan coba lagi.' } }));
        },
        onClose: function() {
            window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'info', message: 'Pembayaran ditutup oleh pengguna.' } }));
        }
    });
}
</script>
@endif

<script data-navigate-once>
function copyResi(resi) {
    navigator.clipboard.writeText(resi).then(() => {
        window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'success', message: 'Nomor resi berhasil disalin ke clipboard!' } }));
    });
}
</script>
@endpush