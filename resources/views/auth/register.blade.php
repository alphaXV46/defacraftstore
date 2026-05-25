@extends('layouts.auth')
@section('title', 'Register')

@section('content')
    <!-- Auth Card -->
    <div class="bg-white/5 backdrop-blur-md rounded-2xl shadow-soft-xl border border-white/10 overflow-hidden relative before:content-[''] before:absolute before:top-0 before:left-0 before:right-0 before:h-1 before:bg-gradient-to-r before:from-indigo-500 before:to-cyan-400">
        <!-- Header -->
        <div class="pt-10 px-8 pb-6 text-center">
            <h1 class="font-display font-extrabold text-3xl text-white mb-2">Buat Akun Baru</h1>
            <p class="text-slate-350 text-sm">Bergabung dengan DefaCraftStore sekarang!</p>
        </div>
        
        <!-- Body -->
        <div class="px-8 pb-8">
            <form method="POST" action="{{ route('register') }}" id="registerForm" class="m-0">
                @csrf
                
                <!-- Name -->
                <div class="mb-5">
                    <label for="name" class="block font-semibold text-white/90 text-sm mb-2">Nama Lengkap</label>
                    <div class="relative flex items-center">
                        <x-heroicon-o-user class="w-5 h-5 absolute left-4 text-slate-400 pointer-events-none" />
                        <input 
                            id="name" 
                            type="text" 
                            name="name" 
                            class="w-full pl-12 pr-4 py-3 rounded-xl border border-white/20 bg-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 transition-all duration-300 text-sm" 
                            value="{{ old('name') }}" 
                            placeholder="Nama lengkap Anda"
                            required 
                            autofocus
                        >
                    </div>
                    @error('name')
                        <p class="mt-1 text-sm text-red-400 font-sans">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Email -->
                <div class="mb-5">
                    <label for="email" class="block font-semibold text-white/90 text-sm mb-2">Email</label>
                    <div class="relative flex items-center">
                        <x-heroicon-o-envelope class="w-5 h-5 absolute left-4 text-slate-400 pointer-events-none" />
                        <input 
                            id="email" 
                            type="email" 
                            name="email" 
                            class="w-full pl-12 pr-4 py-3 rounded-xl border border-white/20 bg-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 transition-all duration-300 text-sm" 
                            value="{{ old('email') }}" 
                            placeholder="nama@example.com"
                            required
                        >
                    </div>
                    @error('email')
                        <p class="mt-1 text-sm text-red-400 font-sans">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Password -->
                <div class="mb-5">
                    <label for="password" class="block font-semibold text-white/90 text-sm mb-2">Password</label>
                    <div class="relative flex items-center">
                        <x-heroicon-o-lock-closed class="w-5 h-5 absolute left-4 text-slate-400 pointer-events-none" />
                        <input 
                            id="password" 
                            type="password" 
                            name="password" 
                            class="w-full pl-12 pr-4 py-3 rounded-xl border border-white/20 bg-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 transition-all duration-300 text-sm" 
                            placeholder="Minimal 8 karakter"
                            required
                        >
                    </div>
                    @error('password')
                        <p class="mt-1 text-sm text-red-400 font-sans">{{ $message }}</p>
                    @enderror
                    <p class="mt-1.5 text-xs text-slate-400 font-sans">Minimal 8 karakter, kombinasi huruf dan angka</p>
                </div>
                
                <!-- Confirm Password -->
                <div class="mb-6">
                    <label for="password_confirmation" class="block font-semibold text-white/90 text-sm mb-2">Konfirmasi Password</label>
                    <div class="relative flex items-center">
                        <x-heroicon-o-lock-closed class="w-5 h-5 absolute left-4 text-slate-400 pointer-events-none" />
                        <input 
                            id="password_confirmation" 
                            type="password" 
                            name="password_confirmation" 
                            class="w-full pl-12 pr-4 py-3 rounded-xl border border-white/20 bg-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 transition-all duration-300 text-sm" 
                            placeholder="Ulangi password Anda"
                            required
                        >
                    </div>
                </div>
                
                <!-- Terms -->
                <div class="mb-6">
                    <label class="flex items-center gap-2 cursor-pointer m-0">
                        <input 
                            type="checkbox" 
                            id="terms" 
                            name="terms"
                            required
                            class="w-4 h-4 rounded border-white/25 bg-white/10 text-indigo-600 focus:ring-indigo-500 focus:ring-offset-slate-900 focus:ring-offset-2 cursor-pointer"
                        >
                        <span class="text-slate-350 text-sm font-medium">Saya setuju dengan <a href="{{ route('bantuan.syarat-ketentuan') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold no-underline">Syarat & Ketentuan</a></span>
                    </label>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-bold rounded-xl shadow-indigo-500/20 shadow-lg hover:shadow-indigo-500/35 hover:-translate-y-0.5 transition-all duration-300 border-0 cursor-pointer text-sm">
                    Daftar Sekarang
                </button>
            </form>
            
            <!-- Divider -->
            <div class="flex items-center text-center my-6 before:content-[''] before:flex-1 before:border-b before:border-white/15 after:content-[''] after:flex-1 after:border-b after:border-white/15">
                <span class="px-4 text-slate-450 text-xs font-bold uppercase tracking-wider">atau</span>
            </div>
            
            <!-- Social Login -->
            <a href="{{ url('/auth/google') }}" class="w-full py-3.5 bg-white/10 hover:bg-white/15 border border-white/20 text-white rounded-xl font-bold flex items-center justify-center gap-3 transition-all duration-300 hover:-translate-y-0.5 no-underline text-sm shadow-sm cursor-pointer">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                    <path d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844c-.209 1.125-.843 2.078-1.796 2.717v2.258h2.908c1.702-1.567 2.684-3.874 2.684-6.615z" fill="#4285F4"/>
                    <path d="M9.003 18c2.43 0 4.467-.806 5.956-2.183l-2.909-2.259c-.806.54-1.836.86-3.047.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332C2.438 15.983 5.482 18 9.003 18z" fill="#34A853"/>
                    <path d="M3.964 10.712c-.18-.54-.282-1.117-.282-1.71 0-.593.102-1.17.282-1.71V4.96H.957C.347 6.175 0 7.55 0 9.002c0 1.452.348 2.827.957 4.042l3.007-2.332z" fill="#FBBC05"/>
                    <path d="M9.003 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.464.891 11.428 0 9.002 0 5.48 0 2.438 2.017.957 4.958L3.964 7.29c.708-2.127 2.692-3.71 5.036-3.71z" fill="#EA4335"/>
                </svg>
                <span>Daftar dengan Google</span>
            </a>
        </div>
        
        <!-- Footer -->
        <div class="py-6 bg-white/5 text-center border-t border-white/10 rounded-b-2xl">
            <p class="text-slate-350 text-sm m-0">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-400 hover:text-indigo-300 font-bold transition-all no-underline">Login di sini</a>
            </p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Form submit loading state
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const btn = this.querySelector('button[type="submit"]');
        btn.innerHTML = '<span class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin mr-2"></span>Loading...';
        btn.disabled = true;
    });
    
    // Password match validation
    const password = document.getElementById('password');
    const passwordConfirm = document.getElementById('password_confirmation');
    
    passwordConfirm.addEventListener('input', function() {
        if (this.value !== password.value) {
            this.setCustomValidity('Password tidak cocok');
        } else {
            this.setCustomValidity('');
        }
    });
</script>
@endpush