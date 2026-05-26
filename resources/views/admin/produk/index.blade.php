@extends('layouts.admin')

@section('title', 'Kelola Produk - Admin')

@section('content')
<div class="min-h-screen py-8 bg-slate-50/50 font-sans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-slate-800 font-display flex items-center gap-3">
                    <x-heroicon-o-cube class="w-8 h-8 text-amber-500" />
                    Kelola Produk
                </h1>
                <p class="text-xs text-slate-400 mt-1">Tambah, edit, atau hapus produk di toko</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold text-sm transition shadow-soft-sm no-underline">
                    <x-heroicon-o-arrow-left class="w-4 h-4" /> Dashboard
                </a>
                <a href="{{ route('admin.produk.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm transition shadow-soft-sm no-underline">
                    <x-heroicon-o-plus class="w-4 h-4" /> Tambah Produk
                </a>
            </div>
        </div>

        {{-- Search & Filter --}}
        <div class="bg-white border border-slate-100 rounded-2xl shadow-soft-sm p-5 mb-6">
            <form action="{{ route('admin.produk.index') }}" method="GET" class="flex flex-col sm:flex-row items-end gap-3">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Cari Produk</label>
                    <input type="text" name="search" placeholder="Cari nama produk..." value="{{ request('search') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all text-slate-700 bg-slate-50/30 text-sm">
                </div>
                <div class="w-full sm:w-56">
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Kategori</label>
                    <select name="kategori" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all text-slate-700 bg-slate-50/30 text-sm">
                        <option value="">Semua Kategori</option>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-sm transition shadow-soft-sm border-0 cursor-pointer">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4" /> Cari
                </button>
                @if(request('search') || request('kategori'))
                    <a href="{{ route('admin.produk.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-500 font-semibold text-sm transition no-underline">
                        <x-heroicon-o-x-mark class="w-4 h-4" /> Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Table Card --}}
        <div class="bg-white border border-slate-100 rounded-2xl shadow-soft-sm overflow-hidden">
            @if($produk->isEmpty())
                <div class="text-center py-16 text-slate-400">
                    <x-heroicon-o-cube class="w-16 h-16 text-slate-300 mx-auto mb-4" />
                    <h4 class="font-display font-bold text-base text-slate-600 mb-1">Belum Ada Produk</h4>
                    <p class="text-sm mb-4">Tambahkan produk pertama Anda!</p>
                    <a href="{{ route('admin.produk.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm transition no-underline">
                        <x-heroicon-o-plus class="w-4 h-4" /> Tambah Produk
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/50">
                                <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400 w-20">Gambar</th>
                                <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Nama Produk</th>
                                <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Kategori</th>
                                <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Harga</th>
                                <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Stok</th>
                                <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Status</th>
                                <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400 text-center w-36">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($produk as $item)
                                <tr class="border-b border-slate-50 hover:bg-slate-50/40 transition">
                                    {{-- Gambar --}}
                                    <td class="p-3">
                                        @if($item->gambar && file_exists(public_path('images/produk/' . $item->gambar)))
                                            <img src="{{ asset('images/produk/' . $item->gambar) }}"
                                                 class="w-14 h-14 rounded-xl object-cover border border-slate-100" alt="{{ $item->nama }}">
                                        @elseif($item->gambar && file_exists(public_path('uploads/produk/' . $item->gambar)))
                                            <img src="{{ asset('uploads/produk/' . $item->gambar) }}"
                                                 class="w-14 h-14 rounded-xl object-cover border border-slate-100" alt="{{ $item->nama }}">
                                        @else
                                            <div class="w-14 h-14 rounded-xl bg-slate-100 flex items-center justify-center">
                                                <x-heroicon-o-cube class="w-6 h-6 text-slate-400" />
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Nama --}}
                                    <td class="p-3 font-semibold text-slate-800">{{ $item->nama }}</td>

                                    {{-- Kategori --}}
                                    <td class="p-3">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-violet-50 text-violet-700 border border-violet-200">
                                            {{ $item->kategori->nama ?? $item->kategori ?? 'Tanpa Kategori' }}
                                        </span>
                                    </td>

                                    {{-- Harga --}}
                                    <td class="p-3">
                                        <span class="font-extrabold text-amber-650 block">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                        @if($item->harga_diskon)
                                            <span class="text-xs text-slate-400 line-through">Rp {{ number_format($item->harga_diskon, 0, ',', '.') }}</span>
                                        @endif
                                    </td>

                                    {{-- Stok --}}
                                    <td class="p-3">
                                        @if($item->stok > 10)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">{{ $item->stok }}</span>
                                        @elseif($item->stok > 0)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">{{ $item->stok }}</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-50 text-red-700 border border-red-200">Habis</span>
                                        @endif
                                    </td>

                                    {{-- Status + Toggle --}}
                                    <td class="p-3">
                                        <div class="flex items-center gap-2">
                                            @if($item->status == 'published')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Tayang</span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">Draf</span>
                                            @endif
                                            <form action="{{ route('admin.produk.toggle-status', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" title="Ubah Status"
                                                        class="p-1 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-500 transition text-xs cursor-pointer">
                                                    <x-heroicon-o-arrow-path class="w-3.5 h-3.5" />
                                                </button>
                                            </form>
                                        </div>
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="p-3 text-center">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <a href="{{ route('produk.show', $item->id) }}" target="_blank" title="Lihat"
                                               class="p-1.5 rounded-lg border border-slate-200 bg-white hover:bg-sky-50 hover:border-sky-200 text-slate-500 hover:text-sky-600 transition no-underline">
                                                <x-heroicon-o-eye class="w-3.5 h-3.5" />
                                            </a>
                                            <a href="{{ route('admin.produk.edit', $item->id) }}" title="Edit"
                                               class="p-1.5 rounded-lg border border-slate-200 bg-white hover:bg-amber-50 hover:border-amber-200 text-slate-500 hover:text-amber-600 transition no-underline">
                                                <x-heroicon-o-pencil-square class="w-3.5 h-3.5" />
                                            </a>
                                            <form action="{{ route('admin.produk.destroy', $item->id) }}" method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus"
                                                        class="p-1.5 rounded-lg border border-slate-200 bg-white hover:bg-red-50 hover:border-red-200 text-slate-500 hover:text-red-600 transition cursor-pointer">
                                                    <x-heroicon-o-trash class="w-3.5 h-3.5" />
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex items-center justify-between p-4 border-t border-slate-100">
                    <p class="text-xs text-slate-400">Total: <strong class="text-slate-700">{{ $produk->count() }}</strong> produk</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection