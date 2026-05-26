@extends('layouts.app')

@section('title', 'Home - DefaCraftStore | Dunia Blind Box & Figure Impianmu')

@section('content')
<!-- Hero Section Modern -->
<section class="relative bg-gradient-to-br from-slate-900 to-slate-800 overflow-hidden pt-20 pb-16 mb-16">
    <!-- Background Floating Elements -->
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
        @include('partials.hero-svg')
    </div>
    
    <div class="max-w-[1400px] mx-auto px-6 sm:px-8 lg:px-12 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 items-center gap-12">
            <div class="hero-content text-left">
                <h1 class="font-display font-extrabold text-white leading-tight mb-6 animate-slide-up text-4xl sm:text-5xl lg:text-6xl">
                    Dunia Blind Box<br>
                    <span class="text-brand">& Figure Impianmu</span> 
                </h1>
                <p class="text-slate-200 text-lg md:text-xl leading-relaxed mb-8 max-w-xl">
                    Temukan kejutan seru dari seri Bunny, Nanci, Hirono dan Action Figure karakter favoritmu untuk lengkapi ruang estetikmu.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('produk.index') }}" wire:navigate class="inline-flex items-center gap-2 bg-white hover:bg-slate-100 text-slate-900 font-bold px-6 py-3.5 rounded-full shadow-soft-lg hover:shadow-soft-xl hover:-translate-y-0.5 active:scale-95 transition-all duration-300 no-underline text-sm border-0 cursor-pointer">
                        <x-heroicon-o-shopping-bag class="w-5 h-5 text-slate-600" />
                        <span>Belanja Sekarang</span>
                    </a>
                    <a href="#featured" class="inline-flex items-center justify-center border-2 border-white/80 hover:border-white text-white hover:bg-white/10 font-bold px-6 py-3.5 rounded-full hover:-translate-y-0.5 active:scale-95 transition-all duration-300 no-underline text-sm cursor-pointer">
                        <span>Lihat Koleksi</span>
                    </a>
                </div>
            </div>
            <div class="hidden lg:flex justify-center items-center">
                <div class="w-full h-[400px] flex items-center justify-center text-white/20 text-5xl font-black rounded-3xl border-2 border-dashed border-white/10 bg-white/5 backdrop-blur-md">
                    <x-heroicon-o-gift class="w-24 h-24 text-white/15 animate-bounce-soft" />
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Counter -->
<div class="max-w-[1400px] mx-auto px-6 sm:px-8 lg:px-12 scroll-animate" data-animation="slide-up">
    <div class="stats-section bg-white rounded-2xl p-8 border border-gray-100 shadow-soft-xl relative z-20 -mt-16 mb-16">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 divide-y md:divide-y-0 md:divide-x divide-gray-100">
            <div class="stat-item text-center p-4">
                <div class="stat-number text-4xl sm:text-5xl font-extrabold bg-gradient-brand bg-clip-text text-transparent mb-2 leading-none font-display" data-count="{{ $stats['produk'] }}">0</div>
                <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Produk</div>
            </div>
            <div class="stat-item text-center p-4">
                <div class="stat-number text-4xl sm:text-5xl font-extrabold bg-gradient-brand bg-clip-text text-transparent mb-2 leading-none font-display" data-count="{{ $stats['pelanggan'] }}">0</div>
                <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Pelanggan</div>
            </div>
            <div class="stat-item text-center p-4">
                <div class="stat-number text-4xl sm:text-5xl font-extrabold bg-gradient-brand bg-clip-text text-transparent mb-2 leading-none font-display" data-count="{{ $stats['pesanan'] }}">0</div>
                <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Pesanan</div>
            </div>
            <div class="stat-item text-center p-4">
                <div class="stat-number text-4xl sm:text-5xl font-extrabold bg-gradient-brand bg-clip-text text-transparent mb-2 leading-none font-display" data-count="{{ $stats['kepuasan'] }}">0</div>
                <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Kepuasan</div>
            </div>
        </div>
    </div>
</div>

<!-- Featured Categories -->
<section class="max-w-[1400px] mx-auto px-6 sm:px-8 lg:px-12 mb-16 scroll-animate" data-animation="slide-up" id="featured">
    <div class="text-center mb-12">
        <h2 class="font-display font-extrabold text-4xl sm:text-5xl text-dark mb-3">Kategori Pilihan</h2>
        <p class="text-slate-505 text-base sm:text-lg">Jelajahi koleksi berdasarkan kategori favorit Anda</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <a href="{{ route('produk.index', ['kategori' => 'Blind Box']) }}" wire:navigate class="text-decoration-none group block">
                <div class="bg-white rounded-xl p-8 text-center border-2 border-transparent hover:border-brand shadow-soft-md hover:shadow-brand transition-all duration-300 hover:-translate-y-1.5 cursor-pointer flex flex-col items-center justify-center">
                    <div class="w-16 h-16 bg-gradient-brand rounded-xl flex items-center justify-center text-3xl mb-6 transition-transform duration-500 group-hover:rotate-[360deg] text-dark shadow-sm">
                        <x-heroicon-o-gift class="w-8 h-8" />
                    </div>
                    <h3 class="font-display font-bold text-xl text-gray-800 mb-2">Blind Box</h3>
                    <p class="text-sm text-slate-500">120+ Produk</p>
                </div>
            </a>
        </div>
        <div>
            <a href="{{ route('produk.index', ['kategori' => 'Action Figure']) }}" wire:navigate class="text-decoration-none group block">
                <div class="bg-white rounded-xl p-8 text-center border-2 border-transparent hover:border-brand shadow-soft-md hover:shadow-brand transition-all duration-300 hover:-translate-y-1.5 cursor-pointer flex flex-col items-center justify-center">
                    <div class="w-16 h-16 bg-gradient-brand rounded-xl flex items-center justify-center text-3xl mb-6 transition-transform duration-500 group-hover:rotate-[360deg] text-dark shadow-sm">
                        <x-heroicon-o-bolt class="w-8 h-8" />
                    </div>
                    <h3 class="font-display font-bold text-xl text-gray-800 mb-2">Action Figure</h3>
                    <p class="text-sm text-slate-500">80+ Produk</p>
                </div>
            </a>
        </div>
        <div>
            <a href="{{ route('produk.index', ['kategori' => 'Boneka']) }}" wire:navigate class="text-decoration-none group block">
                <div class="bg-white rounded-xl p-8 text-center border-2 border-transparent hover:border-brand shadow-soft-md hover:shadow-brand transition-all duration-300 hover:-translate-y-1.5 cursor-pointer flex flex-col items-center justify-center">
                    <div class="w-16 h-16 bg-gradient-brand rounded-xl flex items-center justify-center text-3xl mb-6 transition-transform duration-500 group-hover:rotate-[360deg] text-dark shadow-sm">
                        <x-heroicon-o-sparkles class="w-8 h-8" />
                    </div>
                    <h3 class="font-display font-bold text-xl text-gray-800 mb-2">Boneka</h3>
                    <p class="text-sm text-slate-500">95+ Produk</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Flash Sale Section -->
<div class="max-w-[1400px] mx-auto px-6 sm:px-8 lg:px-12 mb-16 scroll-animate" data-animation="slide-up">
    <div class="relative bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl p-8 sm:p-12 overflow-hidden before:content-['⚡'] before:absolute before:text-[18rem] before:opacity-[0.08] before:right-[-3rem] before:top-[-3rem] before:pointer-events-none before:font-sans">
        <div class="text-center text-white relative z-10">
            <div class="inline-flex items-center gap-1.5 bg-white text-danger px-5 py-2 rounded-full font-extrabold text-xs mb-4 shadow-sm animate-bounce">
                <x-heroicon-o-bolt class="w-4 h-4 text-danger" />
                <span>FLASH SALE</span>
            </div>
            <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-white mb-2">Diskon Hingga 50%!</h2>
            <p class="text-base sm:text-lg text-white/95 mb-6">Yuk Buruan, penawaran terbatas!</p>
            
            <!-- Countdown Timer -->
            <div x-data="{
                hours: '00',
                minutes: '00',
                seconds: '00',
                flashEndTime: null,
                interval: null,
                init() {
                    this.flashEndTime = localStorage.getItem('flashSaleEnd');
                    if (!this.flashEndTime) {
                        this.flashEndTime = new Date().getTime() + 24 * 60 * 60 * 1000;
                        localStorage.setItem('flashSaleEnd', this.flashEndTime);
                    }
                    this.update();
                    this.interval = setInterval(() => this.update(), 1000);
                },
                update() {
                    const now = new Date().getTime();
                    let distance = this.flashEndTime - now;
                    if (distance < 0) {
                        this.flashEndTime = now + 24 * 60 * 60 * 1000;
                        localStorage.setItem('flashSaleEnd', this.flashEndTime);
                        distance = this.flashEndTime - now;
                    }
                    const h = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const s = Math.floor((distance % (1000 * 60)) / 1000);
                    this.hours = h.toString().padStart(2, '0');
                    this.minutes = m.toString().padStart(2, '0');
                    this.seconds = s.toString().padStart(2, '0');
                },
                destroy() {
                    clearInterval(this.interval);
                }
            }" class="flex gap-4 justify-center">
                <div class="bg-white/20 backdrop-blur-md px-5 py-3.5 rounded-xl text-center min-w-[90px] shadow-sm">
                    <div class="text-2xl sm:text-3xl font-black text-white leading-none font-display" x-text="hours">00</div>
                    <div class="text-[10px] text-white/90 uppercase font-bold tracking-wider mt-1">Jam</div>
                </div>
                <div class="bg-white/20 backdrop-blur-md px-5 py-3.5 rounded-xl text-center min-w-[90px] shadow-sm">
                    <div class="text-2xl sm:text-3xl font-black text-white leading-none font-display" x-text="minutes">00</div>
                    <div class="text-[10px] text-white/90 uppercase font-bold tracking-wider mt-1">Menit</div>
                </div>
                <div class="bg-white/20 backdrop-blur-md px-5 py-3.5 rounded-xl text-center min-w-[90px] shadow-sm">
                    <div class="text-2xl sm:text-3xl font-black text-white leading-none font-display" x-text="seconds">00</div>
                    <div class="text-[10px] text-white/90 uppercase font-bold tracking-wider mt-1">Detik</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Product Grid Enhanced -->
<section x-data="{ activeFilter: 'all' }" class="max-w-[1400px] mx-auto px-6 sm:px-8 lg:px-12 mb-16 scroll-animate" data-animation="slide-up">
    <div class="text-center mb-12">
        <h2 class="font-display font-extrabold text-4xl sm:text-5xl text-dark mb-3">Produk Terbaru</h2>
        <p class="text-slate-500 text-base sm:text-lg mb-6">Koleksi terbaru pilihan terbaik untuk Anda</p>
        <!-- Filter Tags -->
        <div class="flex flex-wrap gap-2.5 justify-center mb-8">
            <button 
                @click="activeFilter = 'all'" 
                :class="activeFilter === 'all' ? 'bg-gradient-brand text-dark border-transparent shadow-brand-sm' : 'bg-white text-slate-700 border-gray-200 hover:bg-slate-50'"
                class="px-5 py-2.5 rounded-full border font-semibold cursor-pointer transition-all duration-300 text-sm hover:-translate-y-0.5 border-solid"
            >Semua</button>
            <button 
                @click="activeFilter = 'new'" 
                :class="activeFilter === 'new' ? 'bg-gradient-brand text-dark border-transparent shadow-brand-sm' : 'bg-white text-slate-700 border-gray-200 hover:bg-slate-50'"
                class="px-5 py-2.5 rounded-full border font-semibold cursor-pointer transition-all duration-300 text-sm hover:-translate-y-0.5 border-solid"
            >Terbaru</button>
            <button 
                @click="activeFilter = 'sale'" 
                :class="activeFilter === 'sale' ? 'bg-gradient-brand text-dark border-transparent shadow-brand-sm' : 'bg-white text-slate-700 border-gray-200 hover:bg-slate-50'"
                class="px-5 py-2.5 rounded-full border font-semibold cursor-pointer transition-all duration-300 text-sm hover:-translate-y-0.5 border-solid"
            >Diskon</button>
            <button 
                @click="activeFilter = 'popular'" 
                :class="activeFilter === 'popular' ? 'bg-gradient-brand text-dark border-transparent shadow-brand-sm' : 'bg-white text-slate-700 border-gray-200 hover:bg-slate-50'"
                class="px-5 py-2.5 rounded-full border font-semibold cursor-pointer transition-all duration-300 text-sm hover:-translate-y-0.5 border-solid"
            >Populer</button>
        </div>
    </div>
    
    @if($produk->isEmpty())
        <div class="max-w-md mx-auto text-center p-8 bg-blue-50/50 rounded-xl border border-blue-100 text-blue-800 font-medium">
            Belum ada produk tersedia.
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6" id="productGrid">
            @foreach($produk as $index => $item)
                @php
                    $itemCat = $index % 3 == 0 ? 'new' : ($index % 2 == 0 ? 'sale' : 'popular');
                @endphp
                <div 
                    x-show="activeFilter === 'all' || activeFilter === '{{ $itemCat }}'"
                    x-transition:enter="transition ease-out duration-300 transform"
                    x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-200 transform"
                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                    class="product-item scroll-animate" 
                    data-animation="slide-up"
                >
                    @include('partials.product-card', ['item' => $item, 'index' => $index])
                </div>
            @endforeach
        </div>
        <div class="text-center mt-12 scroll-animate" data-animation="slide-up">
            <a href="{{ route('produk.index') }}" wire:navigate class="inline-flex items-center gap-2 border-2 border-brand text-brand hover:bg-brand hover:text-dark font-bold px-6 py-3 rounded-full hover:-translate-y-0.5 transition-all duration-300 no-underline text-sm border-solid cursor-pointer">
                <span>Lihat Semua Produk</span>
                <span class="text-lg">→</span>
            </a>
        </div>
    @endif
</section>

<!-- Features Grid -->
<section class="max-w-[1400px] mx-auto px-6 sm:px-8 lg:px-12 mb-16 scroll-animate" data-animation="slide-up">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-feature-item icon="fas fa-shipping-fast" title="Pengiriman Cepat" desc="Dikirim via JNE, J&T, SiCepat dan kurir terpercaya lainnya" />
        <x-feature-item icon="fas fa-gem" title="Kualitas Terbaik" desc="100% original dari seri desainer art toys pilihan" />
        <x-feature-item icon="fas fa-lock" title="Pembayaran Aman" desc="Sistem pembayaran terpercaya dan terenkripsi" />
        <x-feature-item icon="fas fa-star" title="Kepuasan Terjamin" desc="Garansi 100% uang kembali jika tidak puas" />
    </div>
</section>

<!-- Testimonials -->
<section class="bg-gradient-to-br from-[#0f172a] via-[#1e293b] to-[#0f172a] text-white py-16 mb-16 relative overflow-hidden scroll-animate" data-animation="slide-up">
    <div class="absolute inset-0 pointer-events-none z-1 opacity-20">
        <div class="absolute w-[200px] h-[200px] top-[20%] left-[10%] bg-gradient-to-tr from-indigo-500/20 to-transparent rounded-full blur-[40px] animate-bounce-soft"></div>
        <div class="absolute w-[150px] h-[150px] top-[60%] right-[15%] bg-gradient-to-tr from-cyan-500/20 to-transparent rounded-full blur-[40px] animate-bounce-soft [animation-delay:2s]"></div>
    </div>
    
    <div class="max-w-[1400px] mx-auto px-6 sm:px-8 lg:px-12 relative z-10">
        <div class="text-center mb-12">
            <h2 class="font-display font-extrabold text-4xl sm:text-5xl text-white mb-3">Kata Pelanggan Kami</h2>
            <p class="text-slate-300 text-base sm:text-lg">Apa kata mereka yang sudah belanja di DefaCraftStore</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <x-testimonial-card 
                    text="Blind box Hirono-nya super lucu dan kualitasnya original banget! Pengiriman cepat dan packingnya rapi dengan bubble wrap tebal. Pasti bakal order lagi!" 
                    initials="SA" 
                    name="Siti Aminah" 
                    location="Jakarta" 
                />
            </div>
            <div>
                <x-testimonial-card 
                    text="Action figure Luffy Gear 5 sangat detail dan harganya terjangkau. Cocok banget buat pajangan di meja belajar! Adminnya juga responsif dan ramah." 
                    initials="BP" 
                    name="Budi Prasetyo" 
                    location="Bandung" 
                />
            </div>
            <div>
                <x-testimonial-card 
                    text="Meja kamarku jadi makin aesthetic sejak dipajang seri Bunny rajutan & blind box dari sini. Produknya sangat detail dan dikirim dengan aman!" 
                    initials="DL" 
                    name="Dewi Lestari" 
                    location="Surabaya" 
                />
            </div>
        </div>
    </div>
</section>

<!-- Newsletter -->
<div class="max-w-[1400px] mx-auto px-6 sm:px-8 lg:px-12 mb-16 scroll-animate" data-animation="slide-up">
    <div class="bg-gradient-brand rounded-2xl p-8 sm:p-12 max-w-[900px] mx-auto text-center relative overflow-hidden before:content-['✉️'] before:absolute before:text-[12rem] before:opacity-[0.06] before:right-[-2rem] before:bottom-[-2rem] before:pointer-events-none before:font-sans">
        <h2 class="font-display font-black text-3xl sm:text-4xl text-dark mb-3">Dapatkan Penawaran Spesial!</h2>
        <p class="text-dark/80 text-sm sm:text-base mb-6 max-w-lg mx-auto">
            Subscribe newsletter kami dan dapatkan diskon 10% untuk pembelian pertama Anda
        </p>
        <form class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto m-0" onsubmit="event.preventDefault(); alert('Terima kasih! Kamu akan mendapat email konfirmasi.');">
            <input type="email" placeholder="Masukkan email kamu..." required class="flex-1 px-5 py-3 rounded-xl border-0 focus:ring-4 focus:ring-brand/20 outline-none text-sm shadow-sm bg-white text-dark">
            <button type="submit" class="px-6 py-3 bg-dark hover:bg-slate-900 text-white font-bold rounded-xl transition-all duration-300 cursor-pointer shadow-sm text-sm border-0">Subscribe</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script data-navigate-once>
(function() {
    // Counter Animation
    function animateCounter(element) {
        if (!element) return;
        const target = parseInt(element.getAttribute('data-count'));
        if (isNaN(target)) return;
        
        const duration = 2000;
        let startTimestamp = null;
        
        const labelEl = element.parentElement ? element.parentElement.querySelector('.text-slate-550, .text-slate-505, .text-slate-500') : null;
        const label = labelEl ? labelEl.textContent.trim() : '';
        const suffix = label.includes('Kepuasan') ? '%' : '+';

        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const current = Math.floor(progress * target);
            
            element.textContent = current + suffix;
            
            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                element.textContent = target + suffix;
            }
        };
        
        window.requestAnimationFrame(step);
    }
    
    let counterObserver = null;
    let scrollObserver = null;

    function initHome() {
        if (counterObserver) counterObserver.disconnect();
        if (scrollObserver) scrollObserver.disconnect();

        const statsSection = document.querySelector('.stats-section');
        if (statsSection) {
            counterObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const counters = entry.target.querySelectorAll('.stat-number');
                        counters.forEach(counter => animateCounter(counter));
                        counterObserver.unobserve(entry.target);
                    }
                });
            });
            counterObserver.observe(statsSection);
        }
        
        // Scroll-triggered animations
        const observerOptions = {
            threshold: 0.1, 
            rootMargin: '0px 0px -50px 0px' 
        };
        scrollObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && entry.target) {
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    entry.target.classList.remove('opacity-0', 'translate-y-[50px]');
                }
            });
        }, observerOptions);
        
        document.querySelectorAll('.scroll-animate').forEach(el => {
            el.classList.add('opacity-0', 'translate-y-[50px]', 'transition-all', 'duration-700', 'ease-out');
            scrollObserver.observe(el);
        });
    }

    // Run immediately
    initHome();
    
    // Register listener for subsequent navigations
    document.addEventListener('livewire:navigated', initHome);
})();
</script>
@endpush