<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DefaCraftStore - Dunia Blind Box & Figure Impianmu. Temukan kejutan seru dari seri Bunny, Nanci, Hirono dan Action Figure karakter favoritmu untuk lengkapi ruang estetikmu.">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DefaCraftStore - Dunia Blind Box & Figure Impianmu')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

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

    <!-- Vite Assets (Core/Critical) includes Bootstrap & FontAwesome -->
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

    <!-- AI Customer Service Chatbot -->
    @include('partials.chatbot')

    <!-- Global Scripts -->
    <script>
        // Toggle Wishlist (Global Function) - DIPERBARUI
        function toggleWishlist(produkId, buttonElement) {
            // Cek apakah user guest
            @auth
                // Ambil token CSRF dari meta tag
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                // Tampilkan loading sementara
                const span = buttonElement.querySelector('span');
                const originalHtml = span.innerHTML; // Simpan HTML asli
                span.innerHTML = '⏳'; // Ikon loading

                // Kirim permintaan POST ke rute yang benar
                fetch('{{ route('wishlist.toggle') }}', { // Gunakan route helper
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest', // Opsional
                        'X-CSRF-TOKEN': csrfToken // Gunakan token dari meta tag
                    },
                    body: JSON.stringify({
                        produk_id: produkId // Kirim ID produk dalam body JSON
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        // Tangani error HTTP (4xx, 5xx)
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    // Kembalikan ikon loading ke status baru setelah respons
                    if (data.status === 'added') {
                        span.innerHTML = '❤️'; // Ikon sudah ada di wishlist
                        showToast(data.message || 'Ditambahkan ke Wishlist!', 'success');
                    } else if (data.status === 'removed') {
                        span.innerHTML = '🤍'; // Ikon belum ada di wishlist
                        showToast(data.message || 'Dihapus dari Wishlist!', 'info');
                    } else {
                        // Jika status tidak dikenal
                        span.innerHTML = originalHtml; // Kembalikan ke sebelumnya
                        showToast(data.message || 'Status tak terduga.', 'warning');
                    }
                })
                .catch(error => {
                    console.error('Error toggling wishlist:', error);
                    // Kembalikan ikon ke sebelumnya jika error
                    span.innerHTML = originalHtml;
                    showToast('Gagal memperbarui wishlist. Silakan coba lagi.', 'danger');
                });
            @else
                // Jika user guest, redirect ke login
                alert('Silakan login terlebih dahulu untuk menambahkan ke wishlist.');
                window.location.href = "{{ route('login') }}";
            @endauth
        }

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