@extends('layouts.auth')
@section('title', 'Verifikasi Email')

@section('content')
    <div class="bg-white/5 backdrop-blur-md rounded-2xl shadow-soft-xl border border-white/10 overflow-hidden relative before:content-[''] before:absolute before:top-0 before:left-0 before:right-0 before:h-1 before:bg-gradient-to-r before:from-indigo-500 before:to-cyan-400">
        <div class="pt-10 px-8 pb-6 text-center">
            <h2 class="font-display font-extrabold text-3xl text-white mb-2">Verifikasi Email</h2>
            <p class="text-slate-350 text-sm leading-relaxed">
                Terima kasih telah mendaftar! Sebelum mulai, silakan verifikasi alamat email Anda dengan mengeklik link yang baru saja kami kirimkan ke email Anda. Jika tidak menerima email, kami akan dengan senang hati mengirimkan kembali.
            </p>
        </div>
        <div class="px-8 pb-8">
            @if (session('status') == 'verification-link-sent')
                <x-alert type="success" class="mb-5">
                    Link verifikasi baru telah dikirim ke alamat email yang Anda berikan saat pendaftaran.
                </x-alert>
            @endif

            <div class="flex items-center justify-between gap-4">
                <form method="POST" action="{{ route('verification.send') }}" class="m-0">
                    @csrf
                    <button type="submit" class="py-2.5 px-4 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-bold rounded-xl shadow-indigo-500/20 shadow-lg hover:shadow-indigo-500/35 hover:-translate-y-0.5 transition-all duration-300 border-0 cursor-pointer text-sm">
                        Kirim Ulang Email Verifikasi
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="underline text-sm text-slate-300 hover:text-white border-0 bg-transparent cursor-pointer font-medium">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
