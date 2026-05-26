@extends('layouts.app')

@section('title', $produk->nama . ' - DefaCraftStore')

@section('content')
@php 
    $pathBunglon = 'images/produk/' . $produk->gambar;
    $pathOlif = 'uploads/produk/' . $produk->gambar; 
    $imgSrc = '';
    if ($produk->gambar && file_exists(public_path($pathBunglon))) {
        $imgSrc = asset($pathBunglon);
    } elseif ($produk->gambar && file_exists(public_path($pathOlif))) {
        $imgSrc = asset($pathOlif);
    }
@endphp

<div x-data="{ zoomed: false }" class="bg-slate-100 min-h-screen py-10 font-sans relative overflow-x-hidden">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Main Product Card -->
        <div class="bg-white rounded-3xl border border-gray-150 shadow-soft-xl overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-0">
                <!-- Image Section -->
                <div @click="zoomed = true" class="relative flex items-center justify-center bg-gray-50/50 p-8 min-h-[380px] border-b md:border-b-0 md:border-r border-gray-100 cursor-zoom-in group">
                    @if($imgSrc)
                        <img src="{{ $imgSrc }}"
                             class="w-full h-full max-h-[340px] max-w-[340px] object-contain rounded-2xl shadow-soft-lg border-4 border-white bg-white/80 p-4 group-hover:scale-[1.03] transition-transform duration-500" 
                             alt="{{ $produk->nama }}"
                             loading="eager" fetchpriority="high" decoding="sync">
                        <!-- Zoom Hint -->
                        <span class="absolute bottom-4 right-4 bg-black/50 backdrop-blur-sm text-white text-[10px] font-bold px-3 py-1 rounded-full z-10 pointer-events-none">🔍 Klik untuk memperbesar</span>
                    @else
                        <div class="w-full h-full min-h-[300px] flex items-center justify-center bg-gray-100 text-gray-400 rounded-2xl">
                            <x-heroicon-o-cube class="w-16 h-16" />
                        </div>
                    @endif
                </div>

                <!-- Info Section -->
                <div class="p-8 flex flex-col justify-start">
                    <!-- Back Button -->
                    <a href="{{ route('produk.index') }}" wire:navigate class="inline-flex items-center gap-1.5 border border-gray-200 text-slate-400 hover:text-dark hover:bg-brand hover:border-transparent font-semibold text-xs px-3.5 py-1.5 rounded-full transition-all duration-300 no-underline w-fit mb-4 hover:-translate-y-0.5 shadow-sm border-solid cursor-pointer">
                        <x-heroicon-o-arrow-left class="w-3.5 h-3.5" />
                        <span>Kembali ke Produk</span>
                    </a>

                    <!-- Category Badge -->
                    <div class="bg-gradient-brand text-dark text-[10px] font-extrabold px-3.5 py-1.5 rounded-full tracking-wider uppercase w-fit mb-3.5 shadow-brand-sm border border-brand-dark/10 flex items-center gap-1.5">
                        <x-heroicon-o-tag class="w-3.5 h-3.5 text-brand-dark" />
                        <span>{{ $produk->kategori->nama ?? $produk->kategori ?? 'Tanpa Kategori' }}</span>
                    </div>

                    <!-- Title -->
                    <h1 class="font-display font-extrabold text-3xl text-gray-800 mb-4 leading-tight">{{ $produk->nama }}</h1>
                    
                    <!-- Price -->
                    <div class="mb-5 font-display">
                        @if($produk->harga_diskon && $produk->harga_diskon > 0)
                            <div class="flex flex-col gap-1">
                                <div class="flex items-center gap-3">
                                    <span class="text-3xl font-black text-danger">Rp {{ number_format($produk->harga_diskon, 0, ',', '.') }}</span>
                                    <span class="bg-danger text-white text-xs font-semibold px-2.5 py-1 rounded-full shadow-sm">
                                        Hemat Rp {{ number_format($produk->harga - $produk->harga_diskon, 0, ',', '.') }}
                                    </span>
                                </div>
                                <del class="text-slate-400 text-lg">
                                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                </del>
                            </div>
                        @else
                            <span class="text-3xl font-black text-brand-dark">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                        @endif
                    </div>
                    
                    <!-- Stock Info -->
                    <div class="mb-5 p-3.5 bg-amber-50/30 rounded-xl border-l-4 border-brand flex items-center gap-2.5 flex-wrap text-sm text-slate-600 border-solid">
                        <span class="text-slate-400 font-semibold text-xs uppercase tracking-wider">Ketersediaan:</span>
                        @if($produk->stok > 10)
                            <span class="inline-flex items-center gap-1 bg-green-50 text-green-700 border border-green-200/60 px-2.5 py-0.5 rounded-full font-bold text-xs border-solid">
                                <x-heroicon-o-check-circle class="w-3.5 h-3.5 text-green-500" />
                                <span>Stok Tersedia ({{ $produk->stok }})</span>
                            </span>
                        @elseif($produk->stok > 0)
                            <span class="inline-flex items-center gap-1 bg-yellow-50 text-yellow-755 border border-yellow-250/60 px-2.5 py-0.5 rounded-full font-bold text-xs border-solid">
                                <x-heroicon-o-exclamation-triangle class="w-3.5 h-3.5 text-yellow-600" />
                                <span>Stok Terbatas ({{ $produk->stok }})</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 bg-red-50 text-red-750 border border-red-200/60 px-2.5 py-0.5 rounded-full font-bold text-xs border-solid">
                                <x-heroicon-o-x-circle class="w-3.5 h-3.5 text-red-500" />
                                <span>Stok Habis</span>
                            </span>
                        @endif
                    </div>
                    
                    <!-- Description -->
                    <div class="mb-6 border-t border-dashed border-gray-200 pt-5">
                        <h5 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Deskripsi Produk</h5>
                        <p class="text-sm text-slate-500 leading-relaxed font-sans">{{ $produk->deskripsi }}</p>
                    </div>
                    
                    <!-- Form Section -->
                    <div>
                        @auth
                            @if($produk->stok > 0)
                                <form action="{{ route('keranjang.store') }}" method="POST" class="bg-slate-50/40 border border-gray-100 rounded-2xl p-5 m-0">
                                    @csrf
                                    <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                                    
                                    <label class="block font-semibold text-slate-400 text-[10px] uppercase tracking-wider mb-2">Jumlah</label>
                                    <input 
                                        type="number" 
                                        name="jumlah" 
                                        class="w-full max-w-[120px] px-4 py-2 border border-gray-200 rounded-xl outline-none focus:border-brand focus:ring-4 focus:ring-brand/10 transition-all duration-300 text-sm text-center bg-white text-dark" 
                                        value="1" 
                                        min="1" 
                                        max="{{ $produk->stok }}" 
                                        required
                                    >
                                    
                                    <div class="flex flex-col sm:flex-row gap-3 mt-4">
                                        <button type="submit" class="w-full flex items-center justify-center gap-2 bg-gradient-brand text-dark hover:bg-brand-dark font-bold py-3.5 px-6 rounded-full shadow-brand-sm hover:shadow-brand transition-all duration-300 border-0 cursor-pointer text-sm">
                                            <x-heroicon-o-shopping-cart class="w-4 h-4" />
                                            <span>Tambah ke Keranjang</span>
                                        </button>
                                        <button type="submit" formaction="{{ route('beli-langsung') }}" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-emerald-500 to-teal-655 hover:from-emerald-450 hover:to-teal-500 text-white font-bold py-3.5 px-6 rounded-full shadow-emerald-500/20 shadow-lg hover:shadow-emerald-500/35 hover:-translate-y-0.5 transition-all duration-300 border-0 cursor-pointer text-sm">
                                            <x-heroicon-o-bolt class="w-4 h-4" />
                                            <span>Beli Langsung</span>
                                        </button>
                                    </div>
                                </form>
                            @else
                                <div class="bg-red-50/50 border border-red-100 rounded-2xl p-5 text-red-800 font-semibold text-sm">
                                    <strong>Maaf, produk ini sedang habis.</strong>
                                </div>
                            @endif
                        @else
                            <div class="bg-blue-50/50 border-l-4 border-info border-blue-200/50 rounded-2xl p-5 text-blue-800 text-sm">
                                <p class="mb-3 font-semibold">Silakan login untuk membeli produk ini</p>
                                <a href="{{ route('login') }}" wire:navigate class="inline-flex items-center justify-center bg-gradient-brand text-dark hover:bg-brand-dark font-bold py-2.5 px-6 rounded-full shadow-brand-sm hover:shadow-brand transition-all duration-300 border-0 cursor-pointer text-sm no-underline">
                                    Login Sekarang
                                </a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Related Products Section -->
        <div class="mt-12">
            <h3 class="font-display font-extrabold text-xl text-gray-800 mb-6 border-l-4 border-brand pl-3 border-solid flex items-center gap-2">
                <span>Produk Terkait</span>
                <x-heroicon-o-sparkles class="w-5 h-5 text-brand" />
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @forelse($produkTerkait as $index => $item)
                    <div>
                        @include('partials.product-card', ['item' => $item, 'index' => $index])
                    </div>
                @empty
                    <div class="col-span-full">
                        <p class="text-center text-slate-450 text-base">Tidak ada produk terkait.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Zoom Overlay -->
    @if($imgSrc)
        <div 
            x-show="zoomed" 
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            @click="zoomed = false"
            @keydown.escape.window="zoomed = false"
            class="fixed inset-0 bg-black/90 z-[100000] flex items-center justify-center cursor-zoom-out p-8"
            style="display: none;"
        >
            <button @click="zoomed = false" class="fixed top-4 right-4 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white text-lg flex items-center justify-center border-0 cursor-pointer font-sans transition-colors duration-200">✕</button>
            <img src="{{ $imgSrc }}" class="max-w-[92%] max-h-[90vh] object-contain rounded-2xl shadow-2xl animate-[pdZoomIn_0.3s_ease]">
        </div>
    @endif
</div>
@endsection