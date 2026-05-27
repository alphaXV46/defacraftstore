@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ isOpen: false }">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
        <h1 class="text-3xl font-extrabold font-display text-slate-800">Manajemen Admin</h1>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 mb-6 flex items-center justify-between shadow-soft-sm">
            <div class="flex items-center gap-2">
                <span class="text-emerald-500 font-bold">✓</span>
                <span class="text-sm font-semibold">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-soft-md border border-slate-100 overflow-hidden mb-6">
        <div class="px-6 py-5 bg-slate-50 border-b border-slate-100 flex flex-row items-center justify-between">
            <h6 class="font-extrabold font-display text-slate-800">Daftar Akun Admin</h6>
            
            <button type="button" 
                    @click="isOpen = true"
                    class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-5 rounded-full transition-all duration-300 shadow-soft-sm text-sm">
                + Tambah Admin
            </button>
        </div>
        <div class="p-0">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-wider w-[150px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($users as $user)
                        <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                            <td class="px-6 py-4 text-sm font-bold text-slate-800 whitespace-nowrap">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-sm text-slate-500 whitespace-nowrap">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <form action="{{ route('superadmin.delete', $user->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus admin ini? Tindakan ini tidak bisa dibatalkan.')" class="inline-block">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 text-xs bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 hover:border-rose-300 font-semibold py-1.5 px-3.5 rounded-lg transition-all duration-300">
                                        <i class="fas fa-trash text-[10px]"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-slate-400 text-sm">Tidak ada data admin ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Alpine.js Modal -->
    <div x-show="isOpen" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-cloak>
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" @click="isOpen = false"></div>
        
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-md transform overflow-hidden rounded-2xl bg-white shadow-soft-xl border border-slate-100 transition-all"
                 x-show="isOpen"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95">
                 
                <!-- Header -->
                <div class="bg-[#4A3F5C] text-white px-6 py-4 flex items-center justify-between">
                    <h3 class="text-lg font-bold font-display">Tambah Admin Baru</h3>
                    <button type="button" @click="isOpen = false" class="text-white/80 hover:text-white text-lg">✕</button>
                </div>
                
                <form action="{{ route('superadmin.store') }}" method="POST">
                    @csrf
                    <!-- Body -->
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Admin</label>
                            <input type="text" name="name" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring focus:ring-amber-200 focus:ring-opacity-50 text-sm focus:outline-none" placeholder="Masukkan nama admin" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Email</label>
                            <input type="email" name="email" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring focus:ring-amber-200 focus:ring-opacity-50 text-sm focus:outline-none" placeholder="Masukkan email admin" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Password</label>
                            <input type="password" name="password" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring focus:ring-amber-200 focus:ring-opacity-50 text-sm focus:outline-none" placeholder="Minimal 8 karakter" required>
                        </div>
                    </div>
                    
                    <!-- Footer -->
                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" @click="isOpen = false" class="px-4 py-2 text-sm font-semibold text-slate-500 hover:text-slate-700 bg-white border border-slate-200 rounded-xl transition-all duration-300">Batal</button>
                        <button type="submit" class="px-5 py-2 text-sm font-bold text-white bg-amber-500 hover:bg-amber-600 rounded-xl transition-all duration-300 shadow-soft-sm">Simpan Admin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection