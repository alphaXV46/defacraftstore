@extends('layouts.app')

@section('title', 'Profil Saya - DefaCraftStore')

@section('content')
<div class="min-h-[60vh] py-8 md:py-16 bg-slate-50/50 font-sans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Title --}}
        <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-slate-800 flex items-center gap-3 mb-8 font-display relative pb-3 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-16 after:h-1 after:bg-gradient-to-r after:from-amber-200 after:via-amber-500 after:to-yellow-400 after:rounded-full">
            My Profile
        </h1>

        {{-- Alerts --}}
        @if(session('status') === 'profile-updated')
            <x-alert type="success" :autoDismiss="5000" class="mb-6">
                <strong>✓ Berhasil!</strong> Profil berhasil diperbarui!
            </x-alert>
        @endif
        @if(session('status') === 'password-updated')
            <x-alert type="success" :autoDismiss="5000" class="mb-6">
                <strong>✓ Berhasil!</strong> Password berhasil diubah!
            </x-alert>
        @endif
        @if(session('error'))
            <x-alert type="danger" :autoDismiss="5000" class="mb-6">
                <strong>✗ Error!</strong> {{ session('error') }}
            </x-alert>
        @endif

        {{-- Profile Hero Card --}}
        <div class="bg-white border border-slate-100 rounded-3xl shadow-soft-sm overflow-hidden mb-8">
            <div class="h-32 md:h-40 bg-gradient-to-r from-amber-50 via-yellow-100/50 to-pink-50/30 relative overflow-hidden">
                <!-- Wave SVG decoration -->
                <svg class="absolute bottom-[-1px] left-0 w-full h-5 text-white fill-current" viewBox="0 0 1200 20" preserveAspectRatio="none">
                    <path d="M0,12 C300,20 600,4 900,12 C1050,16 1150,8 1200,12 L1200,20 L0,20 Z" />
                </svg>
            </div>
            <div class="flex flex-col md:flex-row items-center md:items-end gap-5 px-6 pb-6 md:px-8 md:pb-8 -mt-12 md:-mt-16 relative z-10">
                <div class="relative flex-shrink-0">
                    <div class="w-24 h-24 md:w-32 md:h-32 rounded-full bg-white flex items-center justify-center overflow-hidden text-2xl md:text-4xl font-extrabold text-amber-500 font-display shadow-soft-md border-4 border-white">
                        @if($user->foto_profil ?? false)
                            <img src="{{ asset('images/profil/' . $user->foto_profil) }}" alt="Foto" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        @endif
                    </div>
                    <div class="absolute bottom-1 right-1 w-8 h-8 rounded-full bg-gradient-to-r from-amber-500 to-yellow-600 text-white flex items-center justify-center border-2 border-white shadow-md hover:scale-110 transition cursor-pointer">
                        <x-heroicon-o-camera class="w-4.5 h-4.5" />
                    </div>
                </div>
                <div class="text-center md:text-left flex-1 min-w-0 pb-1">
                    <div class="font-display font-extrabold text-xl md:text-2xl text-slate-800 leading-tight">{{ $user->name }}</div>
                    <div class="text-sm text-slate-400 mt-1">{{ $user->email }}</div>
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-3 mt-3">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold {{ ($user->role === 'admin' || $user->role === 'superadmin') ? 'bg-indigo-50 text-indigo-705 border border-indigo-100' : 'bg-amber-50 text-amber-800 border border-amber-100/50' }}">
                            @if($user->role === 'superadmin')
                                <x-heroicon-o-shield-check class="w-3.5 h-3.5" /> Super Admin
                            @elseif($user->role === 'admin')
                                <x-heroicon-o-key class="w-3.5 h-3.5" /> Admin
                            @else
                                <x-heroicon-o-shopping-bag class="w-3.5 h-3.5" /> Member
                            @endif
                        </span>
                        <span class="text-xs text-slate-400 flex items-center gap-1">
                            <x-heroicon-o-calendar class="w-4 h-4 text-slate-400" />
                            Bergabung {{ $user->created_at->format('M Y') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
            <a href="{{ route('transaksi.riwayat') }}" wire:navigate class="flex flex-col items-center justify-center p-4 bg-white rounded-2xl border border-slate-100 shadow-soft-sm hover:border-amber-200 hover:shadow-md hover:-translate-y-0.5 transition duration-300 text-slate-700 hover:text-slate-800 group">
                <span class="text-2xl mb-1 text-slate-400 group-hover:text-amber-500 transition duration-300">
                    <x-heroicon-o-cube class="w-7 h-7" />
                </span>
                <span class="text-xs font-bold text-slate-600 mt-1">Pesanan</span>
            </a>
            <a href="{{ route('wishlist.index') }}" wire:navigate class="flex flex-col items-center justify-center p-4 bg-white rounded-2xl border border-slate-100 shadow-soft-sm hover:border-amber-200 hover:shadow-md hover:-translate-y-0.5 transition duration-300 text-slate-700 hover:text-slate-800 group">
                <span class="text-2xl mb-1 text-slate-400 group-hover:text-amber-500 transition duration-300">
                    <x-heroicon-o-heart class="w-7 h-7" />
                </span>
                <span class="text-xs font-bold text-slate-600 mt-1">Wishlist</span>
            </a>
            <a href="{{ route('keranjang.index') }}" wire:navigate class="flex flex-col items-center justify-center p-4 bg-white rounded-2xl border border-slate-100 shadow-soft-sm hover:border-amber-200 hover:shadow-md hover:-translate-y-0.5 transition duration-300 text-slate-700 hover:text-slate-800 group">
                <span class="text-2xl mb-1 text-slate-400 group-hover:text-amber-500 transition duration-300">
                    <x-heroicon-o-shopping-cart class="w-7 h-7" />
                </span>
                <span class="text-xs font-bold text-slate-600 mt-1">Keranjang</span>
            </a>
            <a href="{{ route('produk.index') }}" wire:navigate class="flex flex-col items-center justify-center p-4 bg-white rounded-2xl border border-slate-100 shadow-soft-sm hover:border-amber-200 hover:shadow-md hover:-translate-y-0.5 transition duration-300 text-slate-700 hover:text-slate-800 group">
                <span class="text-2xl mb-1 text-slate-400 group-hover:text-amber-500 transition duration-300">
                    <x-heroicon-o-shopping-bag class="w-7 h-7" />
                </span>
                <span class="text-xs font-bold text-slate-600 mt-1">Belanja</span>
            </a>
        </div>

        {{-- Stats Row --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-2xl p-5 text-center border border-slate-100 shadow-soft-sm relative overflow-hidden hover:shadow-soft-md transition duration-300 after:content-[''] after:absolute after:top-0 after:left-0 after:right-0 after:h-1 after:bg-gradient-to-r after:from-amber-400 after:to-yellow-500">
                <div class="font-display font-extrabold text-xl md:text-2xl text-amber-600">{{ $totalPesanan }}</div>
                <div class="text-[10px] font-bold text-slate-450 uppercase tracking-wider mt-1 block">Pesanan</div>
            </div>
            <div class="bg-white rounded-2xl p-5 text-center border border-slate-100 shadow-soft-sm relative overflow-hidden hover:shadow-soft-md transition duration-300 after:content-[''] after:absolute after:top-0 after:left-0 after:right-0 after:h-1 after:bg-gradient-to-r after:from-emerald-400 after:to-teal-500">
                <div class="font-display font-extrabold text-xl md:text-2xl text-emerald-600">{{ $totalSelesai }}</div>
                <div class="text-[10px] font-bold text-slate-450 uppercase tracking-wider mt-1 block">Selesai</div>
            </div>
            <div class="bg-white rounded-2xl p-5 text-center border border-slate-100 shadow-soft-sm relative overflow-hidden hover:shadow-soft-md transition duration-300 after:content-[''] after:absolute after:top-0 after:left-0 after:right-0 after:h-1 after:bg-gradient-to-r after:from-rose-400 after:to-pink-500">
                <div class="font-display font-extrabold text-xl md:text-2xl text-rose-600">{{ $totalWishlist }}</div>
                <div class="text-[10px] font-bold text-slate-450 uppercase tracking-wider mt-1 block">Wishlist</div>
            </div>
            <div class="bg-white rounded-2xl p-5 text-center border border-slate-100 shadow-soft-sm relative overflow-hidden hover:shadow-soft-md transition duration-300 after:content-[''] after:absolute after:top-0 after:left-0 after:right-0 after:h-1 after:bg-gradient-to-r after:from-blue-400 after:to-indigo-500">
                <div class="font-display font-extrabold text-lg md:text-xl text-blue-600 truncate" style="font-size:{{ $totalBelanja >= 1000000 ? '0.95rem' : '1.15rem' }};">
                    {{ $totalBelanja >= 1000000 ? 'Rp'.number_format($totalBelanja/1000000,1).'jt' : 'Rp'.number_format($totalBelanja/1000,0).'rb' }}
                </div>
                <div class="text-[10px] font-bold text-slate-450 uppercase tracking-wider mt-1 block">Total Belanja</div>
            </div>
        </div>

        {{-- Body: Sidebar + Form --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-start">
            <div class="md:col-span-1 md:sticky md:top-24">
                <div class="bg-white rounded-2xl p-2 border border-slate-100 shadow-soft-sm flex flex-row md:flex-col gap-1 overflow-x-auto md:overflow-visible scrollbar-none">
                    <button class="pf-tab active flex items-center justify-center md:justify-start gap-2.5 px-4 py-3 rounded-xl text-sm font-semibold text-slate-400 hover:text-amber-500 hover:bg-amber-50/30 transition cursor-pointer border-0 bg-transparent w-full text-left" onclick="pfGo('info', this)">
                        <x-heroicon-o-user class="w-5 h-5 flex-shrink-0" /> <span>Info</span>
                    </button>
                    <button class="pf-tab flex items-center justify-center md:justify-start gap-2.5 px-4 py-3 rounded-xl text-sm font-semibold text-slate-400 hover:text-amber-500 hover:bg-amber-50/30 transition cursor-pointer border-0 bg-transparent w-full text-left" onclick="pfGo('password', this)">
                        <x-heroicon-o-lock-closed class="w-5 h-5 flex-shrink-0" /> <span>Password</span>
                    </button>
                    @if(auth()->user()->role !== 'admin' && auth()->user()->role !== 'superadmin')
                    <button class="pf-tab flex items-center justify-center md:justify-start gap-2.5 px-4 py-3 rounded-xl text-sm font-semibold text-slate-400 hover:text-amber-500 hover:bg-amber-50/30 transition cursor-pointer border-0 bg-transparent w-full text-left" onclick="pfGo('danger', this)">
                        <x-heroicon-o-exclamation-triangle class="w-5 h-5 flex-shrink-0" /> <span>Akun</span>
                    </button>
                    @endif
                </div>
            </div>

            <div class="md:col-span-3 space-y-6">
                {{-- INFO --}}
                <div class="pf-form-card active bg-white rounded-2xl p-6 md:p-8 border border-slate-100 shadow-soft-sm" id="pf-info">
                    <div class="font-display font-extrabold text-lg text-slate-800">Edit Informasi Profil</div>
                    <div class="text-xs text-slate-400 mt-1 mb-6">Perbarui data pribadi akun kamu di sini.</div>
                    
                    <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                        @csrf @method('PATCH')
                        
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                            <input type="text" name="name" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all placeholder:text-slate-400 text-slate-700 bg-slate-50/30 @error('name') border-rose-500 focus:border-rose-500 @enderror" value="{{ old('name', $user->name) }}" required>
                            @error('name')<span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>@enderror
                        </div>
                        
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Email</label>
                            <input type="email" name="email" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all placeholder:text-slate-400 text-slate-700 bg-slate-50/30 @error('email') border-rose-500 focus:border-rose-500 @enderror" value="{{ old('email', $user->email) }}" required>
                            @error('email')<span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>@enderror
                            @if($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                                <div class="mt-2 p-3 bg-amber-50/70 border border-amber-100/50 text-amber-800 rounded-xl text-xs flex items-center gap-2">
                                    <x-heroicon-o-exclamation-triangle class="w-4.5 h-4.5 text-amber-600 flex-shrink-0" />
                                    <span>Email belum diverifikasi. <a href="{{ route('verification.send') }}" class="font-bold text-amber-600 hover:underline">Kirim ulang</a></span>
                                </div>
                            @endif
                        </div>
                        
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Nomor WhatsApp</label>
                            <input type="text" name="nomor_wa" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all placeholder:text-slate-400 text-slate-700 bg-slate-50/30 @error('nomor_wa') border-rose-500 focus:border-rose-500 @enderror" value="{{ old('nomor_wa', $user->nomor_wa ?? '') }}" placeholder="08xxxxxxxxxx">
                            @error('nomor_wa')<span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>@enderror
                            <div class="text-[10px] text-slate-400 mt-1">Digunakan untuk notifikasi pesanan via WhatsApp.</div>
                        </div>
                        
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Bergabung Sejak</label>
                            <input type="text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none text-slate-400 bg-slate-100/50 cursor-not-allowed" value="{{ $user->created_at->format('d F Y') }}" disabled>
                        </div>
                        
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600 text-white font-bold text-sm shadow-soft-sm hover:shadow-brand transition-all duration-300 mt-2">
                            <x-heroicon-o-check-circle class="w-4.5 h-4.5" /> Simpan Perubahan
                        </button>
                    </form>
                </div>

                {{-- PASSWORD --}}
                <div class="pf-form-card bg-white rounded-2xl p-6 md:p-8 border border-slate-100 shadow-soft-sm" id="pf-password">
                    <div class="font-display font-extrabold text-lg text-slate-800">Ganti Password</div>
                    <div class="text-xs text-slate-400 mt-1 mb-6">Pastikan password baru kuat dan berbeda dari sebelumnya.</div>
                    
                    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                        @csrf @method('PUT')
                        
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Password Saat Ini</label>
                            <input type="password" name="current_password" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all placeholder:text-slate-400 text-slate-700 bg-slate-50/30 @error('current_password', 'updatePassword') border-rose-500 focus:border-rose-500 @enderror" autocomplete="current-password" placeholder="Masukkan password lama">
                            @error('current_password', 'updatePassword')<span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>@enderror
                        </div>
                        
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Password Baru</label>
                            <input type="password" name="password" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all placeholder:text-slate-400 text-slate-700 bg-slate-50/30 @error('password', 'updatePassword') border-rose-500 focus:border-rose-500 @enderror" autocomplete="new-password" placeholder="Minimal 8 karakter">
                            @error('password', 'updatePassword')<span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>@enderror
                        </div>
                        
                        <div>
                            <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all placeholder:text-slate-400 text-slate-700 bg-slate-50/30" autocomplete="new-password" placeholder="Ulangi password baru">
                        </div>
                        
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600 text-white font-bold text-sm shadow-soft-sm hover:shadow-brand transition-all duration-300 mt-2">
                            <x-heroicon-o-lock-closed class="w-4.5 h-4.5" /> Ubah Password
                        </button>
                    </form>
                </div>

                @if(auth()->user()->role !== 'admin' && auth()->user()->role !== 'superadmin')
                {{-- DANGER --}}
                <div class="pf-form-card bg-white rounded-2xl p-6 md:p-8 border border-slate-100 shadow-soft-sm" id="pf-danger">
                    <div class="font-display font-extrabold text-lg text-rose-600 flex items-center gap-2">
                        <x-heroicon-o-exclamation-triangle class="w-6 h-6 text-rose-500" />
                        Zona Berbahaya
                    </div>
                    <div class="text-xs text-slate-400 mt-1 mb-6">Tindakan di sini tidak bisa dibatalkan.</div>
                    
                    <div class="bg-rose-50/40 border border-rose-100/60 rounded-2xl p-4 mt-2 space-y-3">
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Menghapus akun akan menghilangkan seluruh data secara permanen — termasuk riwayat pesanan, wishlist, dan informasi profil kamu.
                        </p>
                        <button type="button" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-rose-500 text-rose-500 hover:bg-rose-500 hover:text-white font-bold text-sm transition duration-300" onclick="document.getElementById('pfDelModal').classList.remove('hidden'); document.getElementById('pfDelModal').classList.add('flex')">
                            <x-heroicon-o-trash class="w-4.5 h-4.5" /> Hapus Akun Saya
                        </button>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Recent Orders Preview --}}
        <div class="mt-12">
            <div class="font-display font-extrabold text-base text-slate-800 flex items-center justify-between mb-4">
                <span>Pesanan Terakhir</span>
                <a href="{{ route('transaksi.riwayat') }}" wire:navigate class="text-slate-400 hover:text-amber-500 hover:text-amber-600 transition text-xs font-semibold">Lihat Semua →</a>
            </div>
            
            @if($recentOrders->isEmpty())
                <div class="text-center py-12 text-slate-400">
                    <span class="text-3xl block mb-2"><x-heroicon-o-cube class="w-12 h-12 text-slate-300 mx-auto" /></span>
                    <p class="text-sm">Belum ada pesanan</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($recentOrders as $order)
                    @php
                        $firstDetail = $order->details->first();
                        $bgClass = '';
                        switch($order->status) {
                            case 'pending':
                            case 'paid': $bgClass = 'bg-amber-50 text-amber-700 border border-amber-100/50'; break;
                            case 'processing':
                            case 'shipped': $bgClass = 'bg-indigo-50 text-indigo-700 border border-indigo-100'; break;
                            case 'completed': $bgClass = 'bg-emerald-50 text-emerald-700 border border-emerald-100'; break;
                            case 'cancelled':
                            case 'expired': $bgClass = 'bg-rose-50 text-rose-700 border border-rose-100'; break;
                        }
                    @endphp
                    <a href="{{ route('transaksi.show', $order->id) }}" wire:navigate class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 bg-white border border-slate-100 rounded-2xl shadow-soft-sm hover:shadow-soft-md hover:border-amber-200 transition duration-300 group">
                        <div class="flex items-center gap-3">
                            @if($firstDetail && $firstDetail->produk && $firstDetail->produk->gambar && file_exists(public_path('images/produk/' . $firstDetail->produk->gambar)))
                                <img src="{{ asset('images/produk/' . $firstDetail->produk->gambar) }}" class="w-12 h-12 rounded-xl object-cover border border-slate-100 flex-shrink-0" alt="">
                            @else
                                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-550 border border-slate-100 flex items-center justify-center text-lg flex-shrink-0">
                                    <x-heroicon-o-cube class="w-6 h-6 text-amber-500" />
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <div class="font-semibold text-sm text-slate-800 group-hover:text-amber-600 transition truncate">{{ $firstDetail->nama_produk ?? 'Produk' }}{{ $order->details->count() > 1 ? ' +' . ($order->details->count() - 1) : '' }}</div>
                                <div class="text-xs text-slate-400 mt-1">#{{ $order->id }} · {{ $order->created_at->format('d M Y') }}</div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between sm:justify-end gap-4">
                            <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full inline-block {{ $bgClass }}">{{ ucfirst($order->status) }}</span>
                            <span class="font-display font-extrabold text-slate-800 text-sm">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                        </div>
                    </a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Tips Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8">
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-soft-sm text-center hover:shadow-soft-md transition duration-300">
                <span class="text-2xl mb-2 text-amber-500 inline-block">
                    <x-heroicon-o-lock-closed class="w-7 h-7 text-amber-500 mx-auto" />
                </span>
                <div class="font-bold text-slate-800 text-sm mb-1">Keamanan Akun</div>
                <div class="text-xs text-slate-400 leading-relaxed">Gunakan password yang kuat dan jangan bagikan ke siapapun.</div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-soft-sm text-center hover:shadow-soft-md transition duration-300">
                <span class="text-2xl mb-2 text-amber-500 inline-block">
                    <x-heroicon-o-chat-bubble-left-right class="w-7 h-7 text-amber-500 mx-auto" />
                </span>
                <div class="font-bold text-slate-800 text-sm mb-1">Notifikasi WA</div>
                <div class="text-xs text-slate-400 leading-relaxed">Tambahkan nomor WhatsApp untuk update pesanan real-time.</div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-soft-sm text-center hover:shadow-soft-md transition duration-300">
                <span class="text-2xl mb-2 text-amber-500 inline-block">
                    <x-heroicon-o-star class="w-7 h-7 text-amber-500 mx-auto" />
                </span>
                <div class="font-bold text-slate-800 text-sm mb-1">Review Produk</div>
                <div class="text-xs text-slate-400 leading-relaxed">Bantu pembeli lain dengan review produk yang sudah kamu beli.</div>
            </div>
        </div>

    </div>
</div>

{{-- Delete Modal --}}
<div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-modal hidden items-center justify-center p-4" id="pfDelModal">
    <div class="bg-white rounded-2xl w-full max-w-md shadow-soft-2xl border-0 overflow-hidden transform transition-all animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h5 class="font-display font-extrabold text-rose-600 text-base flex items-center gap-1.5">
                <x-heroicon-o-exclamation-triangle class="w-5 h-5 text-rose-500" />
                Konfirmasi Hapus
            </h5>
            <button class="text-slate-400 hover:text-slate-600 transition text-lg font-bold border-0 bg-transparent cursor-pointer" onclick="document.getElementById('pfDelModal').classList.add('hidden'); document.getElementById('pfDelModal').classList.remove('flex')">✕</button>
        </div>
        <div class="p-6">
            <p class="text-sm text-slate-500 leading-relaxed mb-4">Ketik password untuk melanjutkan penghapusan akun.</p>
            <form method="POST" action="{{ route('profile.destroy') }}" id="pfDelForm">
                @csrf @method('DELETE')
                <div class="space-y-1.5">
                    <input type="password" name="password" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all placeholder:text-slate-400 text-slate-700 bg-slate-50/30 @error('password', 'userDeletion') border-rose-500 @enderror" placeholder="Password kamu" required>
                    @error('password', 'userDeletion')<span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span>@enderror
                </div>
            </form>
        </div>
        <div class="flex gap-2 justify-end px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            <button class="px-4 py-2 border border-slate-200 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 transition" onclick="document.getElementById('pfDelModal').classList.add('hidden'); document.getElementById('pfDelModal').classList.remove('flex')">Batal</button>
            <button type="submit" form="pfDelForm" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm transition">Hapus Akun</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script data-navigate-once>
function pfGo(tab, btn) {
    document.querySelectorAll('.pf-form-card').forEach(c => {
        c.classList.add('hidden');
        c.classList.remove('block');
    });
    document.querySelectorAll('.pf-tab').forEach(b => {
        b.classList.remove('active', '!text-white', 'bg-gradient-to-r', 'from-amber-500', 'to-yellow-500', 'shadow-brand-sm');
    });
    
    const targetCard = document.getElementById('pf-' + tab);
    if (targetCard) {
        targetCard.classList.remove('hidden');
        targetCard.classList.add('block');
    }
    
    btn.classList.add('active', '!text-white', 'bg-gradient-to-r', 'from-amber-500', 'to-yellow-500', 'shadow-brand-sm');
}

document.getElementById('pfDelModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        this.classList.add('hidden');
        this.classList.remove('flex');
    }
});

@if($errors->updatePassword->any())
document.addEventListener('livewire:navigated', function() { 
    const tabs = document.querySelectorAll('.pf-tab');
    if (tabs.length > 1) {
        pfGo('password', tabs[1]); 
    }
});
@endif

@if($errors->userDeletion->any())
document.addEventListener('livewire:navigated', function() {
    const tabs = document.querySelectorAll('.pf-tab');
    if (tabs.length > 2) {
        pfGo('danger', tabs[2]);
    }
    const modal = document.getElementById('pfDelModal');
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
});
@endif
</script>
@endpush