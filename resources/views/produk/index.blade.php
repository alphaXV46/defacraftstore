@extends('layouts.app')

@section('title', 'Semua Produk - DefaCraftStore')

@section('content')
<div class="max-w-[1400px] mx-auto px-6 sm:px-8 lg:px-12 py-12">
    <div class="flex items-center gap-3 mb-8">
        <h1 class="font-display font-extrabold text-4xl text-gray-800 flex items-center gap-3">
            <span>Semua Produk</span>
            <x-heroicon-o-shopping-bag class="w-8 h-8 text-indigo-650" />
        </h1>
    </div>
    
    <!-- Filter & Search Form -->
    <div class="mb-10 bg-slate-50/55 p-6 rounded-2xl border border-gray-100/80">
        <form action="{{ route('produk.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 m-0">
            <!-- Search Input -->
            <div class="md:col-span-6">
                <input 
                    type="text" 
                    name="search" 
                    class="w-full px-5 py-3 border border-gray-200/80 rounded-xl outline-none focus:border-brand focus:ring-4 focus:ring-brand/10 transition-all duration-300 text-sm bg-white text-dark" 
                    placeholder="Cari produk lucu dan unik..." 
                    value="{{ request('search') }}"
                >
            </div>
            
            <!-- Category Select -->
            <div class="md:col-span-4">
                <select name="kategori" class="w-full px-5 py-3 border border-gray-200/80 rounded-xl outline-none focus:border-brand focus:ring-4 focus:ring-brand/10 transition-all duration-300 text-sm bg-white text-gray-700 cursor-pointer">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $kat)
                        @php
                            $selected = false;
                            $reqKategori = request('kategori');
                            if ($reqKategori != '') {
                                if (is_numeric($reqKategori)) {
                                    $selected = ($reqKategori == $kat->id);
                                } else {
                                    $selected = ($reqKategori == $kat->nama || $reqKategori == $kat->slug);
                                }
                            }
                        @endphp
                        <option value="{{ $kat->id }}" {{ $selected ? 'selected' : '' }}>
                            {{ $kat->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Filter Button -->
            <div class="md:col-span-2">
                <x-button type="submit" variant="primary" class="w-full py-3.5 rounded-xl text-sm font-bold shadow-brand-sm">
                    Filter
                </x-button>
            </div>
        </form>
    </div>
    
    <!-- Daftar Produk -->
    @if($produk->isEmpty())
        <div class="max-w-md mx-auto text-center p-8 bg-amber-50/50 rounded-xl border border-amber-100 text-amber-800 font-medium">
            Tidak ada produk yang ditemukan.
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($produk as $index => $item)
                <div>
                    @include('partials.product-card', ['item' => $item, 'index' => $index])
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection