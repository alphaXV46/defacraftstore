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
    @vite(['resources/css/app.css', 'resources/css/layouts-auth.css', 'resources/js/app.js'])
    
    @stack('styles')

    @livewireStyles
</head>
<body>
    <!-- Background Elements -->
    <div class="background-elements">
        <div class="bg-element bg-element-1"></div>
        <div class="bg-element bg-element-2"></div>
        <div class="bg-element bg-element-3"></div>
    </div>
    
    <div class="auth-container">
        
        
        <!-- Flash Messages -->
        @if(session('error'))
            <x-alert type="danger" :autoDismiss="5000" class="mb-4">
                {{ session('error') }}
            </x-alert>
        @endif

        @if(session('success'))
            <x-alert type="success" :autoDismiss="5000" class="mb-4">
                {{ session('success') }}
            </x-alert>
        @endif
        
        <!-- Content Slot -->
        @yield('content')
        
        <!-- Back to Home -->
        <div class="back-home">
            <a href="{{ route('home') }}">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Beranda
            </a>
        </div>
    </div>


    
    @livewireScripts
    @stack('scripts')
</body>
</html>