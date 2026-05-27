@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ isAddOpen: false }">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
        <h1 class="text-3xl font-extrabold font-display text-slate-800">📁 Manajemen Kategori</h1>
        <button @click="isAddOpen = true" 
                class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-600 text-white font-bold py-2.5 px-6 rounded-full transition-all duration-300 shadow-soft-sm text-sm">
            + Kategori Baru
        </button>
    </div>

    <div class="bg-white rounded-2xl shadow-soft-md border border-slate-100 overflow-hidden">
        <div class="p-0">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider w-[80px]">No</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Nama Kategori</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Slug</th>
                            <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-wider w-[150px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($kategori as $key => $item)
                        <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                            <td class="px-6 py-4 text-sm text-slate-500 whitespace-nowrap">{{ $key + 1 }}</td>
                            <td class="px-6 py-4 text-sm font-bold text-slate-800 whitespace-nowrap">{{ $item->nama }}</td>
                            <td class="px-6 py-4 text-sm whitespace-nowrap">
                                <span class="inline-block px-2.5 py-0.5 text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200 rounded-md">
                                    {{ $item->slug }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <form action="{{ route('admin.kategori.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')" class="inline-block">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:text-rose-600 font-semibold text-sm transition-colors duration-250">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-slate-400 text-sm">Belum ada kategori.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Alpine.js Add Kategori Modal -->
    <div x-show="isAddOpen" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-cloak>
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="isAddOpen = false"></div>
        
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-md transform overflow-hidden rounded-2xl bg-white shadow-soft-xl border border-slate-100 transition-all"
                 x-show="isAddOpen"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95">
                 
                <!-- Header -->
                <div class="bg-[#4A3F5C] text-white px-6 py-4 flex items-center justify-between">
                    <h3 class="text-lg font-bold font-display">Tambah Kategori</h3>
                    <button type="button" @click="isAddOpen = false" class="text-white/80 hover:text-white text-lg">✕</button>
                </div>
                
                <form action="{{ route('admin.kategori.store') }}" method="POST">
                    @csrf
                    <!-- Body -->
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Kategori</label>
                            <input type="text" name="nama" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring focus:ring-amber-200 focus:ring-opacity-50 text-sm focus:outline-none" placeholder="Contoh: Boneka" required>
                        </div>
                    </div>
                    
                    <!-- Footer -->
                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" @click="isAddOpen = false" class="px-4 py-2 text-sm font-semibold text-slate-500 hover:text-slate-700 bg-white border border-slate-200 rounded-xl transition-all duration-300">Batal</button>
                        <button type="submit" class="px-5 py-2 text-sm font-bold text-white bg-amber-500 hover:bg-amber-600 rounded-xl transition-all duration-300 shadow-soft-sm">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection