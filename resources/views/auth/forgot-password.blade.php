@extends('layouts.auth')
@section('title', 'Lupa Password')

@section('content')
    <div class="bg-white/5 backdrop-blur-md rounded-2xl shadow-soft-xl border border-white/10 overflow-hidden relative before:content-[''] before:absolute before:top-0 before:left-0 before:right-0 before:h-1 before:bg-gradient-to-r before:from-indigo-500 before:to-cyan-400">
        <div class="pt-10 px-8 pb-6 text-center">
            <h2 class="font-display font-extrabold text-3xl text-white mb-2">Lupa Password?</h2>
            <p class="text-slate-350 text-sm leading-relaxed">
                Masukkan email Anda dan kami akan mengirimkan link reset password untuk membuat password baru.
            </p>
        </div>
        <div class="px-8 pb-8">
            <!-- Session Status -->
            @if (session('status'))
                <x-alert type="success" class="mb-5">
                    {{ session('status') }}
                </x-alert>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="m-0">
                @csrf

                <!-- Email Address -->
                <div class="mb-6">
                    <label for="email" class="block font-semibold text-white/90 text-sm mb-2">Email</label>
                    <div class="relative flex items-center">
                        <x-heroicon-o-envelope class="w-5 h-5 absolute left-4 text-slate-400 pointer-events-none" />
                        <input 
                            id="email" 
                            type="email" 
                            name="email" 
                            class="w-full pl-12 pr-4 py-3 rounded-xl border border-white/20 bg-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 transition-all duration-300 text-sm" 
                            value="{{ old('email') }}" 
                            required 
                            autofocus 
                            placeholder="nama@example.com"
                        >
                    </div>
                    @error('email')
                        <p class="mt-1 text-sm text-red-400 font-sans">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-bold rounded-xl shadow-indigo-500/20 shadow-lg hover:shadow-indigo-500/35 hover:-translate-y-0.5 transition-all duration-300 border-0 cursor-pointer text-sm">
                    Kirim Link Reset Password
                </button>
            </form>
        </div>
        <div class="py-6 bg-white/5 text-center border-t border-white/10 rounded-b-2xl">
            <p class="text-slate-350 text-sm m-0">
                Kembali ke <a href="{{ route('login') }}" class="text-indigo-400 hover:text-indigo-300 font-bold transition-all no-underline">Login</a>
            </p>
        </div>
    </div>
@endsection
