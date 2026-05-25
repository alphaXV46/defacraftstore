<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'DefaCraftStore') }} - @yield('title', 'Login/Register')</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')

    @livewireStyles
</head>
<body class="bg-gradient-to-br from-[#0f172a] via-[#1e293b] to-[#0f172a] min-h-screen py-8 px-4 flex items-center justify-center relative overflow-x-hidden font-sans">
    <!-- Background Floating Elements -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute w-[300px] h-[300px] bg-gradient-to-tr from-indigo-500/20 to-transparent rounded-full blur-[60px] top-[20%] left-[10%] animate-bounce-soft"></div>
        <div class="absolute w-[250px] h-[250px] bg-gradient-to-tr from-cyan-500/20 to-transparent rounded-full blur-[60px] top-[60%] right-[15%] animate-bounce-soft [animation-delay:2s]"></div>
        <div class="absolute w-[200px] h-[200px] bg-gradient-to-tr from-amber-500/20 to-transparent rounded-full blur-[60px] bottom-[20%] left-[20%] animate-bounce-soft [animation-delay:4s]"></div>
    </div>
    
    <div class="w-full max-w-[500px] px-4 py-8 mx-auto relative z-10 animate-slide-up">
        
        <!-- Flash Messages -->
        @if(session('error'))
            <x-alert type="danger" :autoDismiss="5000" class="mb-5">
                {{ session('error') }}
            </x-alert>
        @endif

        @if(session('success'))
            <x-alert type="success" :autoDismiss="5000" class="mb-5">
                {{ session('success') }}
            </x-alert>
        @endif
        
        <!-- Content Slot -->
        @yield('content')
        
        <!-- Back to Home -->
        <div class="text-center mt-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-white font-semibold text-sm no-underline hover:-translate-x-1 transition-all duration-300">
                <x-heroicon-o-arrow-left class="w-4 h-4" />
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>