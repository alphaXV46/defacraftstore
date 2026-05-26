<!-- resources/views/layouts/admin.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - DefaCraftStore')</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Preconnect to external domains -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>

    <!-- Google Fonts Optimized (Non-blocking) -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" media="print" onload="this.media='all'">

    <!-- Preload WOFF2 Fonts from Vite Manifest -->
    @php
        $manifestPath = public_path('build/manifest.json');
        if (file_exists($manifestPath)) {
            $manifest = json_decode(file_get_contents($manifestPath), true);
            foreach ($manifest as $key => $asset) {
                if (isset($asset['file']) && str_ends_with($asset['file'], '.woff2')) {
                    echo '<link rel="preload" href="/build/' . $asset['file'] . '" as="font" type="font/woff2" crossorigin>' . "\n    ";
                }
            }
        }
    @endphp

    <!-- Vite Assets (Tailwind CSS + Alpine.js + Livewire) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])



    <!-- Stack untuk CSS khusus per halaman -->
    @stack('styles')

    @livewireStyles
</head>
<body>

    @include('partials.header')

    <!-- Flash Messages Modern -->
    @if(session('success'))
        <div class="container max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-3">
            <x-alert type="success" :autoDismiss="5000">
                <strong>✓ Berhasil!</strong> {{ session('success') }}
            </x-alert>
        </div>
    @endif

    @if(session('error'))
        <div class="container max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-3">
            <x-alert type="danger" :autoDismiss="5000">
                <strong>✗ Error!</strong> {{ session('error') }}
            </x-alert>
        </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <!-- Global Toasts -->
    <x-toast />



    <!-- Global Scripts -->
    <script data-navigate-once>
        // Toast Notification Bridge to Alpine.js
        function showToast(message, type = 'success') {
            window.dispatchEvent(new CustomEvent('toast', {
                detail: {
                    type: type === 'danger' ? 'danger' : type,
                    message: message
                }
            }));
        }
    </script>

    @livewireScripts
    @stack('scripts')
</body>
</html>
