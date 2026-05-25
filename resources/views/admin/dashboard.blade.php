@extends('layouts.admin')

@section('title', 'Admin Dashboard - DefaCraftStore')

@section('content')
<div class="min-h-screen py-8 bg-slate-50/50 font-sans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Title --}}
        <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-slate-800 flex items-center gap-3 mb-1 font-display relative pb-3 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-16 after:h-1 after:bg-gradient-to-r after:from-amber-200 after:via-amber-500 after:to-yellow-400 after:rounded-full">
            <x-heroicon-o-cog class="w-8 h-8 text-amber-500 animate-spin-slow" />
            Admin Dashboard
        </h1>
        <p class="text-sm text-slate-450 mb-6">Selamat datang kembali, <span class="font-semibold text-slate-700">{{ auth()->user()->name }}</span> — {{ now()->format('l, d F Y') }}</p>

        <div class="flex justify-between items-center mb-6">
            <div></div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold text-sm transition shadow-soft-sm no-underline">
                <x-heroicon-o-arrow-left class="w-4 h-4" /> Kembali ke Home
            </a>
        </div>

        <!-- Statistik Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-gradient-to-br from-indigo-500 to-indigo-700 text-white rounded-2xl shadow-soft-md hover:shadow-soft-lg transition p-6 relative overflow-hidden group">
                <div class="flex justify-between items-center z-10 relative">
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-indigo-100 mb-1">Total Produk</div>
                        <div class="text-3xl font-extrabold font-display leading-tight">{{ $totalProduk }}</div>
                        <div class="text-xs text-indigo-200 mt-2 flex items-center gap-1"><x-heroicon-o-cube class="w-3.5 h-3.5" /> Item terdaftar</div>
                    </div>
                    <x-heroicon-o-cube class="w-16 h-16 absolute -right-2 -bottom-2 text-indigo-400/20 group-hover:scale-110 transition duration-500" />
                </div>
                <div class="mt-4 h-1.5 bg-white/20 rounded-full overflow-hidden">
                    <div class="h-full bg-white/50 rounded-full transition-all duration-1000" style="width: {{ min($totalProduk * 10, 100) }}%"></div>
                </div>
            </div>
            
            <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 text-white rounded-2xl shadow-soft-md hover:shadow-soft-lg transition p-6 relative overflow-hidden group">
                <div class="flex justify-between items-center z-10 relative">
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-100 mb-1">Total Transaksi</div>
                        <div class="text-3xl font-extrabold font-display leading-tight">{{ $totalTransaksi }}</div>
                        <div class="text-xs text-emerald-200 mt-2 flex items-center gap-1"><x-heroicon-o-shopping-cart class="w-3.5 h-3.5" /> Pesanan masuk</div>
                    </div>
                    <x-heroicon-o-shopping-cart class="w-16 h-16 absolute -right-2 -bottom-2 text-emerald-400/20 group-hover:scale-110 transition duration-500" />
                </div>
                <div class="mt-4 h-1.5 bg-white/20 rounded-full overflow-hidden">
                    <div class="h-full bg-white/50 rounded-full transition-all duration-1000" style="width: {{ min($totalTransaksi * 5, 100) }}%"></div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-sky-400 to-sky-600 text-white rounded-2xl shadow-soft-md hover:shadow-soft-lg transition p-6 relative overflow-hidden group">
                <div class="flex justify-between items-center z-10 relative">
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-sky-100 mb-1">Total User</div>
                        <div class="text-3xl font-extrabold font-display leading-tight">{{ $totalUser }}</div>
                        <div class="text-xs text-sky-200 mt-2 flex items-center gap-1"><x-heroicon-o-users class="w-3.5 h-3.5" /> Member aktif</div>
                    </div>
                    <x-heroicon-o-users class="w-16 h-16 absolute -right-2 -bottom-2 text-sky-300/20 group-hover:scale-110 transition duration-500" />
                </div>
                <div class="mt-4 h-1.5 bg-white/20 rounded-full overflow-hidden">
                    <div class="h-full bg-white/50 rounded-full transition-all duration-1000" style="width: {{ min($totalUser * 15, 100) }}%"></div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-amber-500 to-yellow-500 text-white rounded-2xl shadow-soft-md hover:shadow-soft-lg transition p-6 relative overflow-hidden group">
                <div class="flex justify-between items-center z-10 relative">
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-amber-100 mb-1">Pendapatan</div>
                        <div class="text-2xl font-extrabold font-display leading-tight truncate">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                        <div class="text-xs text-amber-200 mt-2 flex items-center gap-1"><x-heroicon-o-banknotes class="w-3.5 h-3.5" /> Total revenue</div>
                    </div>
                    <x-heroicon-o-banknotes class="w-16 h-16 absolute -right-2 -bottom-2 text-amber-400/20 group-hover:scale-110 transition duration-500" />
                </div>
                <div class="mt-4 h-1.5 bg-white/20 rounded-full overflow-hidden">
                    <div class="h-full bg-white/50 rounded-full transition-all duration-1000" style="width: {{ min($totalPendapatan / 50000, 100) }}%"></div>
                </div>
            </div>
        </div>

        <!-- Menu Admin -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <a href="{{ route('admin.produk.index') }}" class="group bg-white border border-slate-100 rounded-2xl shadow-soft-sm hover:border-amber-200 hover:shadow-soft-md hover:-translate-y-0.5 transition duration-300 overflow-hidden flex flex-col h-full no-underline">
                <div class="h-1 bg-gradient-to-r from-indigo-500 to-purple-600"></div>
                <div class="p-6 text-center flex-1 flex flex-col justify-center">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl mx-auto mb-4 group-hover:scale-110 transition duration-300">
                        <x-heroicon-o-cube class="w-6 h-6" />
                    </div>
                    <h4 class="font-display font-bold text-slate-800 text-sm mb-1">Kelola Produk</h4>
                    <p class="text-xs text-slate-455 leading-relaxed m-0">Tambah, edit & hapus produk toko</p>
                </div>
            </a>

            <a href="{{ route('admin.transaksi.index') }}" class="group bg-white border border-slate-100 rounded-2xl shadow-soft-sm hover:border-emerald-200 hover:shadow-soft-md hover:-translate-y-0.5 transition duration-300 overflow-hidden flex flex-col h-full no-underline">
                <div class="h-1 bg-gradient-to-r from-emerald-500 to-teal-600"></div>
                <div class="p-6 text-center flex-1 flex flex-col justify-center items-center">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mx-auto mb-4 group-hover:scale-110 transition duration-300">
                        <x-heroicon-o-presentation-chart-bar class="w-6 h-6" />
                    </div>
                    <h4 class="font-display font-bold text-slate-800 text-sm mb-1">Kelola Transaksi</h4>
                    <p class="text-xs text-slate-455 leading-relaxed m-0">Approve pembayaran & update status</p>
                    @if($pendingCount > 0)
                    <span class="inline-block mt-3 bg-amber-50 border border-amber-100/50 text-amber-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full">{{ $pendingCount }} menunggu</span>
                    @endif
                </div>
            </a>

            <a href="{{ route('admin.users.index') }}" class="group bg-white border border-slate-100 rounded-2xl shadow-soft-sm hover:border-sky-200 hover:shadow-soft-md hover:-translate-y-0.5 transition duration-300 overflow-hidden flex flex-col h-full no-underline">
                <div class="h-1 bg-gradient-to-r from-sky-400 to-blue-500"></div>
                <div class="p-6 text-center flex-1 flex flex-col justify-center items-center">
                    <div class="w-14 h-14 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl mx-auto mb-4 group-hover:scale-110 transition duration-300">
                        <x-heroicon-o-users class="w-6 h-6" />
                    </div>
                    <h4 class="font-display font-bold text-slate-800 text-sm mb-1">Kelola Pelanggan</h4>
                    <p class="text-xs text-slate-455 leading-relaxed m-0">Moderasi, edit & reset password pembeli</p>
                    <span class="inline-block mt-3 bg-sky-50 border border-sky-100 text-sky-750 text-[10px] font-bold px-2.5 py-0.5 rounded-full">{{ $totalUser }} terdaftar</span>
                </div>
            </a>

            {{-- LAPORAN CARD --}}
            <div onclick="openLaporan()" role="button" tabindex="0" onkeydown="if(event.key==='Enter')openLaporan()" class="group bg-white border border-slate-100 rounded-2xl shadow-soft-sm hover:border-amber-250 hover:shadow-soft-md hover:-translate-y-0.5 transition duration-300 overflow-hidden flex flex-col h-full cursor-pointer">
                <div class="h-1 bg-gradient-to-r from-amber-500 to-yellow-500"></div>
                <div class="p-6 text-center flex-1 flex flex-col justify-center items-center">
                    <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl mx-auto mb-4 group-hover:scale-110 transition duration-300">
                        <x-heroicon-o-document-chart-bar class="w-6 h-6" />
                    </div>
                    <h4 class="font-display font-bold text-slate-800 text-sm mb-1">Laporan</h4>
                    <p class="text-xs text-slate-455 leading-relaxed m-0">Ringkasan penjualan & transaksi</p>
                    <span class="inline-block mt-3 bg-amber-50 border border-amber-100/50 text-amber-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full">{{ $totalTransaksi }} data</span>
                </div>
            </div>
        </div>

        <!-- Dua kolom bawah -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            {{-- Kiri: Transaksi Terbaru --}}
            <div class="lg:col-span-8 space-y-6">
                <div class="bg-white border border-slate-100 rounded-2xl shadow-soft-sm p-6 space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <h5 class="font-display font-extrabold text-base text-slate-800 flex items-center gap-2">
                            <x-heroicon-o-list-bullet class="w-5 h-5 text-amber-500" />
                            Transaksi Terbaru
                        </h5>
                        <a href="{{ route('admin.transaksi.index') }}" class="text-xs font-semibold text-amber-500 hover:text-amber-600 transition no-underline">Lihat Semua →</a>
                    </div>

                    @if($transaksi->isEmpty())
                        <div class="text-center py-12 text-slate-400">
                            <span class="text-3xl block mb-2"><x-heroicon-o-document-magnifying-glass class="w-12 h-12 text-slate-300 mx-auto" /></span>
                            <p class="text-sm">Belum ada transaksi</p>
                        </div>
                    @else
                        <div class="overflow-x-auto rounded-xl">
                            <table class="w-full text-sm text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-slate-100 bg-slate-50/50">
                                        <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">ID</th>
                                        <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Pembeli</th>
                                        <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Total</th>
                                        <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Metode</th>
                                        <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Status</th>
                                        <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transaksi as $item)
                                        @php
                                            $sc = ['bg' => 'bg-slate-100 text-slate-700', 'icon' => 'question-circle'];
                                            switch($item->status) {
                                                case 'pending': $sc = ['bg' => 'bg-amber-50 text-amber-700 border border-amber-100/50', 'icon' => 'clock']; break;
                                                case 'paid': $sc = ['bg' => 'bg-blue-50 text-blue-700 border border-blue-100/50', 'icon' => 'credit-card']; break;
                                                case 'processing': $sc = ['bg' => 'bg-purple-50 text-purple-700 border border-purple-100/50', 'icon' => 'cube']; break;
                                                case 'shipped': $sc = ['bg' => 'bg-indigo-50 text-indigo-750 border border-indigo-100', 'icon' => 'truck']; break;
                                                case 'completed': $sc = ['bg' => 'bg-emerald-50 text-emerald-700 border border-emerald-100', 'icon' => 'check-circle']; break;
                                                case 'cancelled': $sc = ['bg' => 'bg-rose-50 text-rose-700 border border-rose-100', 'icon' => 'x-circle']; break;
                                                case 'expired': $sc = ['bg' => 'bg-rose-50 text-rose-700 border border-rose-100', 'icon' => 'clock']; break;
                                            }
                                        @endphp
                                    <tr class="border-b border-slate-50 hover:bg-slate-50/40 transition">
                                        <td class="p-3 font-bold text-slate-800">#{{ $item->id }}</td>
                                        <td class="p-3 text-slate-600 font-semibold">{{ $item->nama_pembeli }}</td>
                                        <td class="p-3 font-extrabold text-slate-800">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                                        <td class="p-3">
                                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200/50">
                                                {{ $item->metode_pembayaran }}
                                            </span>
                                        </td>
                                        <td class="p-3">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $sc['bg'] }}">
                                                @if($sc['icon'] === 'clock') <x-heroicon-o-clock class="w-3.5 h-3.5" />
                                                @elseif($sc['icon'] === 'credit-card') <x-heroicon-o-credit-card class="w-3.5 h-3.5" />
                                                @elseif($sc['icon'] === 'cube') <x-heroicon-o-cube class="w-3.5 h-3.5" />
                                                @elseif($sc['icon'] === 'truck') <x-heroicon-o-truck class="w-3.5 h-3.5" />
                                                @elseif($sc['icon'] === 'check-circle') <x-heroicon-o-check-circle class="w-3.5 h-3.5" />
                                                @elseif($sc['icon'] === 'x-circle') <x-heroicon-o-x-circle class="w-3.5 h-3.5" />
                                                @endif
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        </td>
                                        <td class="p-3 text-slate-400 text-xs whitespace-nowrap">{{ $item->created_at->format('d M Y') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Kanan: Sidebar --}}
            <div class="lg:col-span-4 space-y-6">
                <!-- Status Distribution -->
                <div class="bg-white border border-slate-100 rounded-2xl shadow-soft-sm p-5 space-y-4">
                    <h5 class="font-display font-extrabold text-sm text-slate-800 flex items-center gap-2 pb-2 border-b border-slate-100">
                        <x-heroicon-o-chart-bar class="w-4.5 h-4.5 text-amber-500" />
                        Distribusi Status
                    </h5>
                    <div class="space-y-3">
                        @foreach($statusData as $sd)
                        <div>
                            <div class="flex justify-between items-center text-xs mb-1.5">
                                <span class="font-semibold text-slate-600">{{ $sd['label'] }}</span>
                                <span class="font-bold text-slate-800">{{ $sd['count'] }}</span>
                            </div>
                            <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-1000" style="background: {{ $sd['color'] }}; width: {{ ($sd['count'] / max($totalAll, 1)) * 100 }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="text-center pt-3 border-t border-slate-100">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ round(($completedCount / max($totalAll, 1)) * 100) }}% completion rate</span>
                    </div>
                </div>

                <!-- Info Cepat -->
                <div class="bg-white border border-slate-100 rounded-2xl shadow-soft-sm p-5 space-y-4">
                    <h5 class="font-display font-extrabold text-sm text-slate-800 flex items-center gap-2 pb-2 border-b border-slate-100">
                        <x-heroicon-o-information-circle class="w-4.5 h-4.5 text-amber-500" />
                        Info Cepat
                    </h5>
                    <div class="space-y-3">
                        @if($pendingCount > 0)
                        <div class="flex items-center gap-3 p-3 bg-amber-50/75 border border-amber-100/50 rounded-xl">
                            <x-heroicon-o-bell class="w-5 h-5 text-amber-650 flex-shrink-0 animate-bounce" />
                            <div>
                                <div class="text-xs font-extrabold text-amber-800">{{ $pendingCount }} pesanan menunggu</div>
                                <div class="text-[10px] text-amber-600">Perlu diproses segera</div>
                            </div>
                        </div>
                        @endif
                        @if($shippedCount > 0)
                        <div class="flex items-center gap-3 p-3 bg-blue-50/70 border border-blue-100/50 rounded-xl">
                            <x-heroicon-o-truck class="w-5 h-5 text-blue-600 flex-shrink-0" />
                            <div>
                                <div class="text-xs font-extrabold text-blue-800">{{ $shippedCount }} sedang dikirim</div>
                                <div class="text-[10px] text-blue-600">Dalam perjalanan ke pembeli</div>
                            </div>
                        </div>
                        @endif
                        <div class="flex items-center gap-3 p-3 bg-emerald-50/70 border border-emerald-100/50 rounded-xl">
                            <span class="text-lg">💎</span>
                            <div>
                                <div class="text-xs font-extrabold text-emerald-800">Rata-rata pesanan</div>
                                <div class="text-[10px] text-emerald-600">Rp {{ number_format($totalTransaksi > 0 ? $totalPendapatan / $totalTransaksi : 0, 0, ',', '.') }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 p-3 bg-purple-50/70 border border-purple-100/50 rounded-xl">
                            <span class="text-lg">👥</span>
                            <div>
                                <div class="text-xs font-extrabold text-purple-800">Konversi user</div>
                                <div class="text-[10px] text-purple-650">{{ $totalUser > 0 ? round(($totalTransaksi / $totalUser) * 100, 1) : 0 }}% transaksi/user</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sistem Info -->
                <div class="bg-white border border-slate-100 rounded-2xl shadow-soft-sm p-5 space-y-3">
                    <h5 class="font-display font-extrabold text-sm text-slate-800 flex items-center gap-2 pb-2 border-b border-slate-100">
                        <x-heroicon-o-cpu-chip class="w-4.5 h-4.5 text-amber-500" />
                        Sistem
                    </h5>
                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Laravel</span>
                            <span class="font-bold text-slate-700">{{ app()->version() }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">PHP</span>
                            <span class="font-bold text-slate-700">{{ PHP_VERSION }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Environment</span>
                            <span class="font-extrabold px-2 py-0.5 rounded text-[10px] {{ app()->environment('production') ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">{{ app()->environment() }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Waktu</span>
                            <span class="font-bold text-slate-700">{{ now()->format('H:i:s') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ==================== LAPORAN PANEL ==================== -->
<div id="lpOverlay" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-modal opacity-0 invisible transition-all duration-300 pointer-events-none" onclick="closeLaporan()"></div>
<div id="lpModal" class="fixed top-0 right-0 w-[88%] max-w-[880px] h-full bg-slate-50 z-toast transition-transform duration-500 ease-out overflow-hidden flex flex-col shadow-soft-2xl translate-x-full">
    <div class="bg-gradient-to-r from-indigo-900 via-indigo-950 to-[#4A3F5C] px-8 py-5 flex items-center justify-between flex-shrink-0 text-white">
        <h3 class="text-lg font-extrabold flex items-center gap-3 font-display">
            <span class="w-11 h-11 bg-white/10 rounded-xl flex items-center justify-center text-lg text-amber-400">
                <x-heroicon-o-document-chart-bar class="w-6 h-6" />
            </span>
            Laporan Penjualan
        </h3>
        <button onclick="closeLaporan()" class="w-10 h-10 bg-white/10 hover:bg-amber-500 hover:text-white rounded-xl flex items-center justify-center transition border-0 text-white cursor-pointer" aria-label="Tutup Panel">✕</button>
    </div>
    
    <div id="lpBody" class="flex-1 overflow-y-auto p-8 space-y-8 bg-slate-50">
        {{-- RINGKASAN --}}
        <div>
            <div class="font-bold uppercase tracking-wider text-xs text-slate-400 mb-4 flex items-center gap-3 select-none">
                <span>Ringkasan</span>
                <span class="flex-1 h-[1px] bg-slate-200"></span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-soft-sm">
                    <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-2">Total Pendapatan</div>
                    <div class="text-2xl font-black text-emerald-600 font-display">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-soft-sm">
                    <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-2">Total Transaksi</div>
                    <div class="text-2xl font-black text-blue-600 font-display">{{ $totalTransaksi }}</div>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-soft-sm">
                    <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-2">Rata-rata / Transaksi</div>
                    <div class="text-2xl font-black text-amber-600 font-display">Rp {{ number_format($totalTransaksi > 0 ? $totalPendapatan / $totalTransaksi : 0, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        {{-- STATUS --}}
        <div>
            <div class="font-bold uppercase tracking-wider text-xs text-slate-400 mb-4 flex items-center gap-3 select-none">
                <span>Status Pesanan</span>
                <span class="flex-1 h-[1px] bg-slate-200"></span>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-white rounded-2xl p-5 border border-slate-100 text-center relative overflow-hidden shadow-soft-sm">
                    <div class="w-12 h-12 rounded-full mx-auto mb-3 flex items-center justify-center text-sm font-bold text-white bg-gradient-to-r from-amber-400 to-yellow-500">{{ $pendingCount }}</div>
                    <div class="text-xl font-extrabold text-slate-800 font-display leading-tight">{{ $pendingCount }}</div>
                    <div class="text-xs text-slate-400 mt-1 font-semibold">Menunggu</div>
                    <div class="text-[10px] text-slate-300 mt-0.5">{{ round(($pendingCount / max($totalAll, 1)) * 100) }}%</div>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-slate-100 text-center relative overflow-hidden shadow-soft-sm">
                    <div class="w-12 h-12 rounded-full mx-auto mb-3 flex items-center justify-center text-sm font-bold text-white bg-gradient-to-r from-blue-400 to-indigo-500">{{ $shippedCount }}</div>
                    <div class="text-xl font-extrabold text-slate-800 font-display leading-tight">{{ $shippedCount }}</div>
                    <div class="text-xs text-slate-400 mt-1 font-semibold">Dikirim</div>
                    <div class="text-[10px] text-slate-300 mt-0.5">{{ round(($shippedCount / max($totalAll, 1)) * 100) }}%</div>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-slate-100 text-center relative overflow-hidden shadow-soft-sm">
                    <div class="w-12 h-12 rounded-full mx-auto mb-3 flex items-center justify-center text-sm font-bold text-white bg-gradient-to-r from-emerald-400 to-teal-500">{{ $completedCount }}</div>
                    <div class="text-xl font-extrabold text-slate-800 font-display leading-tight">{{ $completedCount }}</div>
                    <div class="text-xs text-slate-400 mt-1 font-semibold">Selesai</div>
                    <div class="text-[10px] text-slate-300 mt-0.5">{{ round(($completedCount / max($totalAll, 1)) * 100) }}%</div>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-slate-100 text-center relative overflow-hidden shadow-soft-sm">
                    <div class="w-12 h-12 rounded-full mx-auto mb-3 flex items-center justify-center text-sm font-bold text-white bg-gradient-to-r from-rose-400 to-pink-500">{{ $cancelledCount }}</div>
                    <div class="text-xl font-extrabold text-slate-800 font-display leading-tight">{{ $cancelledCount }}</div>
                    <div class="text-xs text-slate-400 mt-1 font-semibold">Dibatalkan</div>
                    <div class="text-[10px] text-slate-300 mt-0.5">{{ round(($cancelledCount / max($totalAll, 1)) * 100) }}%</div>
                </div>
            </div>
        </div>

        {{-- METODE PEMBAYARAN --}}
        @if(count($metodeMap) > 0)
        <div>
            <div class="font-bold uppercase tracking-wider text-xs text-slate-400 mb-4 flex items-center gap-3 select-none">
                <span>Metode Pembayaran</span>
                <span class="flex-1 h-[1px] bg-slate-200"></span>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 p-6 space-y-4 shadow-soft-sm">
                <div class="text-sm font-extrabold text-slate-800 font-display">Distribusi Metode</div>
                @php
                    $metodeIdx = 0;
                    $barColors = ['bg-indigo-500', 'bg-emerald-500', 'bg-sky-500', 'bg-amber-500'];
                    $barTextColors = ['text-white', 'text-white', 'text-white', 'text-white'];
                @endphp
                @foreach($metodeMap as $metodeName => $metodeCount)
                    @php
                        $barWidth = max(8, ($metodeCount / max($maxMetode, 1)) * 100);
                        $bc = $barColors[$metodeIdx % count($barColors)];
                        $tc = $barTextColors[$metodeIdx % count($barTextColors)];
                        $metodeIdx++;
                    @endphp
                    <div class="flex items-center gap-4">
                        <span class="w-32 text-xs font-bold text-slate-600 text-right truncate" title="{{ $metodeName }}">{{ $metodeName }}</span>
                        <div class="flex-1 h-9 bg-slate-100 rounded-lg overflow-hidden relative">
                            <div class="h-full rounded-lg flex items-center pl-3 text-xs font-extrabold {{ $bc }} {{ $tc }} min-w-fit" style="width: {{ $barWidth }}%">
                                {{ $metodeCount }}x
                            </div>
                        </div>
                        <span class="w-28 text-xs font-bold text-slate-700 text-right font-display">Rp {{ number_format($metodeRevenue[$metodeName], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- DAFTAR TRANSAKSI --}}
        <div>
            <div class="font-bold uppercase tracking-wider text-xs text-slate-400 mb-4 flex items-center gap-3 select-none">
                <span>Daftar Transaksi</span>
                <span class="flex-1 h-[1px] bg-slate-200"></span>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-soft-sm">
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                    <span class="text-sm font-extrabold text-slate-800 font-display">{{ $transaksi->count() }} Transaksi</span>
                </div>
                @if($transaksi->isEmpty())
                    <div class="text-center py-12 text-slate-400">
                        <span class="text-3xl block mb-2"><x-heroicon-o-document-magnifying-glass class="w-12 h-12 text-slate-300 mx-auto" /></span>
                        <p class="text-sm">Belum ada transaksi</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/50 border-b border-slate-100">
                                    <th class="p-3 text-[10px] font-bold uppercase tracking-wider text-slate-400">ID</th>
                                    <th class="p-3 text-[10px] font-bold uppercase tracking-wider text-slate-400">Tanggal</th>
                                    <th class="p-3 text-[10px] font-bold uppercase tracking-wider text-slate-400">Pembeli</th>
                                    <th class="p-3 text-[10px] font-bold uppercase tracking-wider text-slate-400">Metode</th>
                                    <th class="p-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 text-right">Total</th>
                                    <th class="p-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transaksi as $item)
                                    @php
                                        $sl = ['Unknown', 'bg-slate-100 text-slate-600', 'question-circle'];
                                        switch($item->status) {
                                            case 'pending': $sl = ['Menunggu', 'bg-amber-50 text-amber-700 border border-amber-100/50', 'clock']; break;
                                            case 'paid': $sl = ['Dibayar', 'bg-blue-50 text-blue-700 border border-blue-100/50', 'credit-card']; break;
                                            case 'processing': $sl = ['Diproses', 'bg-purple-50 text-purple-700 border border-purple-100/50', 'cube']; break;
                                            case 'shipped': $sl = ['Dikirim', 'bg-indigo-50 text-indigo-750 border border-indigo-100', 'truck']; break;
                                            case 'completed': $sl = ['Selesai', 'bg-emerald-50 text-emerald-700 border border-emerald-100', 'check-circle']; break;
                                            case 'cancelled': $sl = ['Dibatalkan', 'bg-rose-50 text-rose-700 border border-rose-100', 'x-circle']; break;
                                            case 'expired': $sl = ['Kadaluarsa', 'bg-rose-50 text-rose-700 border border-rose-100', 'clock']; break;
                                        }
                                    @endphp
                                    <tr class="border-b border-slate-50 hover:bg-slate-50/20 transition">
                                        <td class="p-3 font-bold text-slate-800">#{{ $item->id }}</td>
                                        <td class="p-3 text-slate-500">{{ $item->created_at->format('d M Y') }}</td>
                                        <td class="p-3 text-slate-655 font-semibold">{{ $item->nama_pembeli }}</td>
                                        <td class="p-3 text-slate-400 font-semibold">{{ $item->metode_pembayaran }}</td>
                                        <td class="p-3 text-right font-extrabold text-slate-800">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                                        <td class="p-3 text-right">
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $sl[1] }}">
                                                @if($sl[2] === 'clock') <x-heroicon-o-clock class="w-3 h-3" />
                                                @elseif($sl[2] === 'credit-card') <x-heroicon-o-credit-card class="w-3 h-3" />
                                                @elseif($sl[2] === 'cube') <x-heroicon-o-cube class="w-3 h-3" />
                                                @elseif($sl[2] === 'truck') <x-heroicon-o-truck class="w-3 h-3" />
                                                @elseif($sl[2] === 'check-circle') <x-heroicon-o-check-circle class="w-3 h-3" />
                                                @elseif($sl[2] === 'x-circle') <x-heroicon-o-x-circle class="w-3 h-3" />
                                                @endif
                                                {{ $sl[0] }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="px-8 py-4 bg-white border-t border-slate-100 flex items-center justify-between flex-shrink-0">
        <span class="text-xs text-slate-300">Data per {{ now()->format('d F Y') }}</span>
        <button onclick="printLaporan()" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-indigo-900 to-[#4A3F5C] hover:from-indigo-950 hover:to-[#3D3350] text-white font-extrabold text-sm transition shadow-soft-sm border-0 cursor-pointer">
            <x-heroicon-o-printer class="w-4.5 h-4.5" /> Cetak Laporan
        </button>
    </div>
</div>

<script>
function openLaporan() {
    const overlay = document.getElementById('lpOverlay');
    const modal = document.getElementById('lpModal');
    
    overlay.classList.remove('opacity-0', 'invisible', 'pointer-events-none');
    overlay.classList.add('opacity-100', 'visible', 'pointer-events-auto');
    
    modal.classList.remove('translate-x-full');
    modal.classList.add('translate-x-0');
    
    document.body.style.overflow = 'hidden';
}

function closeLaporan() {
    const overlay = document.getElementById('lpOverlay');
    const modal = document.getElementById('lpModal');
    
    overlay.classList.remove('opacity-100', 'visible', 'pointer-events-auto');
    overlay.classList.add('opacity-0', 'invisible', 'pointer-events-none');
    
    modal.classList.remove('translate-x-0');
    modal.classList.add('translate-x-full');
    
    document.body.style.overflow = '';
}

function printLaporan() {
    var c = document.getElementById('lpBody').innerHTML;
    var w = window.open('','_blank','width=900,height=700');
    if(!w){alert('Izinkan pop-up untuk mencetak.');return;}
    var t = new Date().toLocaleDateString('id-ID',{weekday:'long',year:'numeric',month:'long',day:'numeric'});
    w.document.write('<!DOCTYPE html><html><head><title>Laporan - DefaCraft</title><style>body{font-family:system-ui, -apple-system, sans-serif;padding:2rem;color:#333;font-size:14px;}h2{margin:0 0 .2rem;}.sub{color:#888;font-size:12px;margin-bottom:1.5rem;}table{width:100%;border-collapse:collapse;margin-bottom:1rem;}th,td{padding:.5rem .7rem;text-align:left;border-bottom:1px solid #eee;font-size:13px;}th{background:#f8f8f8;font-weight:700;font-size:11px;text-transform:uppercase;letter-spacing:.5px;color:#777;}.r{text-align:right;}.b{padding:.15rem .45rem;border-radius:50px;font-size:11px;font-weight:600;}</style></head><body>');
    w.document.write('<h2>Laporan Penjualan</h2><p class="sub">DefaCraft — '+t+'</p>');
    w.document.write(c);
    w.document.write('</body></html>');
    w.document.close();
    w.focus();
    setTimeout(function(){w.print();},400);
}

document.addEventListener('keydown', function(e) {
    if(e.key === 'Escape') closeLaporan();
});
</script>
@endsection