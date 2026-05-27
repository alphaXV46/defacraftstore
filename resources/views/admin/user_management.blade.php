@extends('layouts.admin')

@section('title', 'Manajemen Pelanggan - DefaCraftStore')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="{ 
    isOpen: false,
    user: { id: '', name: '', email: '', nomor_wa: '' },
    openEdit(u) {
        this.user = { ...u };
        this.isOpen = true;
    }
}">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold font-display text-slate-800 relative inline-block pb-2">
                👥 Kelola Pelanggan
                <span class="absolute bottom-0 left-0 w-16 h-1 bg-gradient-to-r from-amber-200 via-amber-500 to-yellow-400 rounded-full"></span>
            </h1>
            <p class="text-slate-400 text-xs mt-2">Mengatur, memoderasi, dan membantu pemulihan akun pelanggan toko Anda.</p>
        </div>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 border border-slate-300 hover:bg-slate-50 text-slate-600 hover:text-slate-700 font-bold py-2.5 px-5 rounded-xl transition-all duration-300 text-sm">
                ← Kembali ke Dashboard
            </a>
        </div>
    </div>

    {{-- Temp Password Alert (Reset Password Success Visualizer) --}}
    @if(session('temp_password'))
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 mb-8 shadow-soft-sm flex items-start gap-4">
            <span class="text-amber-500 text-2xl"><i class="fas fa-key"></i></span>
            <div class="flex-grow">
                <h4 class="font-extrabold font-display text-amber-800 text-base mb-1">Password Sementara Berhasil Dibuat!</h4>
                <p class="text-amber-700 text-sm leading-relaxed mb-4">
                    Password untuk pelanggan <strong>{{ session('temp_user_name') }}</strong> telah direset menjadi acak. Berikan password di bawah ini kepada pelanggan agar mereka bisa login dan segera menggantinya di menu Profil:
                </p>
                <div class="flex items-center gap-3 max-w-md">
                    <input type="text" id="tempPasswordInput" readonly value="{{ session('temp_password') }}" class="w-full px-4 py-2 text-center font-mono font-extrabold text-amber-800 tracking-wider bg-white border border-amber-300 rounded-xl focus:outline-none focus:ring-0 text-lg">
                    <button onclick="copyTempPassword()" class="bg-amber-500 hover:bg-amber-600 text-white font-bold px-5 py-2.5 rounded-xl transition-all duration-300 shadow-soft-sm text-sm whitespace-nowrap">
                        Salin Password
                    </button>
                </div>
                <span id="copyFeedback" class="text-xs font-bold text-emerald-600 mt-2 block hidden">✓ Berhasil disalin ke clipboard!</span>
            </div>
        </div>
        <script>
            function copyTempPassword() {
                var copyText = document.getElementById("tempPasswordInput");
                copyText.select();
                copyText.setSelectionRange(0, 99999);
                navigator.clipboard.writeText(copyText.value);
                
                var feedback = document.getElementById("copyFeedback");
                feedback.classList.remove("hidden");
                setTimeout(function() {
                    feedback.classList.add("hidden");
                }, 3000);
            }
        </script>
    @endif

    {{-- Statistik User --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-gradient-to-br from-sky-400 to-cyan-500 rounded-2xl shadow-soft-md p-6 text-white relative overflow-hidden group">
            <div class="flex justify-between items-center relative z-10">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider opacity-85 mb-1">Total Pelanggan</div>
                    <div class="text-3xl font-extrabold font-display leading-tight">{{ $totalCustomers }}</div>
                    <div class="text-[11px] opacity-75 mt-1.5 flex items-center gap-1"><span>👥</span> Akun pembeli terdaftar</div>
                </div>
                <div class="text-4xl opacity-35 group-hover:scale-110 transition-transform duration-300">👥</div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-emerald-400 to-teal-500 rounded-2xl shadow-soft-md p-6 text-white relative overflow-hidden group">
            <div class="flex justify-between items-center relative z-10">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider opacity-85 mb-1">Pelanggan Aktif</div>
                    <div class="text-3xl font-extrabold font-display leading-tight">{{ $activeCustomers }}</div>
                    <div class="text-[11px] opacity-75 mt-1.5 flex items-center gap-1"><span>✓</span> Akses normal diperbolehkan</div>
                </div>
                <div class="text-4xl opacity-35 group-hover:scale-110 transition-transform duration-300">✓</div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-rose-500 to-red-600 rounded-2xl shadow-soft-md p-6 text-white relative overflow-hidden group">
            <div class="flex justify-between items-center relative z-10">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider opacity-85 mb-1">Ditangguhkan (Banned)</div>
                    <div class="text-3xl font-extrabold font-display leading-tight">{{ $bannedCustomers }}</div>
                    <div class="text-[11px] opacity-75 mt-1.5 flex items-center gap-1"><span>✗</span> Akses masuk diblokir</div>
                </div>
                <div class="text-4xl opacity-35 group-hover:scale-110 transition-transform duration-300">✗</div>
            </div>
        </div>
    </div>

    {{-- Filter & Search Form --}}
    <div class="bg-white rounded-2xl shadow-soft-md border border-slate-100 p-6 mb-8">
        <form action="{{ route('admin.users.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-5">
                <label for="search" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pencarian Pelanggan</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i class="fas fa-search text-xs"></i></span>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, nomor Whatsapp..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring focus:ring-amber-200 focus:ring-opacity-50 text-sm focus:outline-none">
                </div>
            </div>
            <div class="md:col-span-4">
                <label for="status" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Filter Status Akun</label>
                <select id="status" name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white focus:border-amber-500 focus:ring focus:ring-amber-200 focus:ring-opacity-50 text-sm focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>✓ Aktif</option>
                    <option value="banned" {{ request('status') === 'banned' ? 'selected' : '' }}>✗ Ditangguhkan (Banned)</option>
                </select>
            </div>
            <div class="md:col-span-3 flex gap-2">
                <button type="submit" class="flex-grow bg-amber-500 hover:bg-amber-600 text-white font-bold py-2.5 px-4 rounded-xl transition-all duration-300 shadow-soft-sm text-sm">
                    Filter
                </button>
                <a href="{{ route('admin.users.index') }}" class="flex-grow text-center border border-slate-300 hover:bg-slate-50 text-slate-600 hover:text-slate-700 font-bold py-2.5 px-4 rounded-xl transition-all duration-300 text-sm">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-2xl shadow-soft-md border border-slate-100 overflow-hidden mb-6">
        <div class="px-6 py-5 bg-slate-50 border-b border-slate-100">
            <h5 class="font-extrabold font-display text-slate-800 text-base"><i class="fas fa-list-alt text-amber-500 mr-1.5"></i> Daftar Pembeli Terdaftar</h5>
        </div>

        @if($users->isEmpty())
            <div class="text-center py-16 px-4 text-slate-400">
                <div class="text-5xl mb-3">👥</div>
                <p class="font-semibold">Tidak ada pelanggan yang cocok dengan kriteria pencarian.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider w-[80px]">ID</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Profil Pembeli</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">No. Whatsapp</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider w-[120px]">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider w-[140px]">Tgl Bergabung</th>
                            <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-wider w-[280px]">Aksi Manajemen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($users as $user)
                        <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                            <td class="px-6 py-4 text-sm font-bold text-slate-500 whitespace-nowrap">#{{ $user->id }}</td>
                            <td class="px-6 py-4 text-sm whitespace-nowrap">
                                <div class="font-bold text-slate-800">{{ $user->name }}</div>
                                <div class="text-xs text-slate-400 mt-0.5">{{ $user->email }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm font-mono text-slate-600 whitespace-nowrap">
                                {{ $user->nomor_wa ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($user->is_active)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100">
                                        ✓ Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-bold rounded-full bg-rose-50 text-rose-700 border border-rose-100">
                                        ✗ Diblokir
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-400 whitespace-nowrap">
                                {{ $user->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex gap-1.5 justify-end">
                                    {{-- Edit Button (Triggers Alpine openEdit) --}}
                                    <button type="button" 
                                            @click="openEdit({ id: {{ $user->id }}, name: '{{ addslashes($user->name) }}', email: '{{ addslashes($user->email) }}', nomor_wa: '{{ addslashes($user->nomor_wa) }}' })" 
                                            class="inline-flex items-center gap-1 text-xs bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-200 font-semibold py-1.5 px-3 rounded-lg transition-all duration-300" 
                                            title="Edit Data Profil">
                                        ✏️ Edit
                                    </button>

                                    {{-- Reset Password Trigger --}}
                                    <form action="{{ route('admin.users.reset-password', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mereset password pelanggan {{ $user->name }} menjadi password acak sementara?')" class="inline-block">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1 text-xs bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 font-semibold py-1.5 px-3 rounded-lg transition-all duration-300" title="Reset Password Ke Acak">
                                            <i class="fas fa-key text-[10px]"></i> Reset
                                        </button>
                                    </form>

                                    {{-- Ban/Unban Trigger --}}
                                    <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('PATCH')
                                        @if($user->is_active)
                                            <button type="submit" class="inline-flex items-center gap-1 text-xs bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-semibold py-1.5 px-3 rounded-lg transition-all duration-300" onclick="return confirm('Yakin ingin menangguhkan/memblokir akun pelanggan {{ $user->name }}? Pengguna tidak akan bisa login!')" title="Blokir Akses">
                                                🚫 Ban
                                            </button>
                                        @else
                                            <button type="submit" class="inline-flex items-center gap-1 text-xs bg-emerald-50 hover:bg-emerald-150 text-emerald-700 border border-emerald-250 font-semibold py-1.5 px-3 rounded-lg transition-all duration-300" title="Aktifkan Kembali">
                                                <i class="fas fa-lock-open text-[10px]"></i> Unban
                                            </button>
                                        @endif
                                    </form>

                                    {{-- Delete Trigger --}}
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Tindakan ini permanen! Apakah Anda 100% yakin ingin menghapus akun pelanggan {{ $user->name }} beserta semua data belanjanya?')" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1 text-xs bg-slate-50 hover:bg-slate-800 hover:text-white text-slate-700 border border-slate-300 hover:border-slate-800 font-semibold py-1.5 px-3 rounded-lg transition-all duration-300" title="Hapus Permanen">
                                            <i class="fas fa-trash-alt text-[10px]"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Alpine.js Edit User Modal -->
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
                    <h3 class="text-lg font-bold font-display flex items-center gap-2">
                        ✏️ Edit Profil Pelanggan
                    </h3>
                    <button type="button" @click="isOpen = false" class="text-white/80 hover:text-white text-lg">✕</button>
                </div>
                
                <form :action="'/admin/users/' + user.id" method="POST">
                    @csrf
                    @method('PUT')
                    <!-- Body -->
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Lengkap</label>
                            <input type="text" name="name" x-model="user.name" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring focus:ring-amber-200 focus:ring-opacity-50 text-sm focus:outline-none">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Alamat Email</label>
                            <input type="email" name="email" x-model="user.email" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring focus:ring-amber-200 focus:ring-opacity-50 text-sm focus:outline-none">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nomor Whatsapp</label>
                            <input type="text" name="nomor_wa" x-model="user.nomor_wa" placeholder="Contoh: 081234567890" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring focus:ring-amber-200 focus:ring-opacity-50 text-sm focus:outline-none">
                        </div>
                    </div>
                    
                    <!-- Footer -->
                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" @click="isOpen = false" class="px-4 py-2 text-sm font-semibold text-slate-500 hover:text-slate-700 bg-white border border-slate-200 rounded-xl transition-all duration-300">Batal</button>
                        <button type="submit" class="px-5 py-2 text-sm font-bold text-white bg-amber-500 hover:bg-amber-600 rounded-xl transition-all duration-300 shadow-soft-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
