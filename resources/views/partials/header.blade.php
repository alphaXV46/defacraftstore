<nav 
    x-data="{ scrolled: false, mobileMenuOpen: false }"
    x-init="window.addEventListener('scroll', () => { scrolled = window.pageYOffset > 50 })"
    :class="{ 'shadow-soft-lg bg-white/98 border-gray-200/50 py-3': scrolled, 'shadow-soft-sm bg-white/95 border-gray-100 py-4': !scrolled }"
    class="sticky top-0 z-sticky backdrop-blur-md border-b transition-all duration-300 w-full"
>
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 md:gap-8">
        <!-- Logo -->
        <div class="flex-shrink-0">
            <a href="{{ route('home') }}" class="flex items-center gap-2 group no-underline text-dark">
                <div class="text-2xl md:text-3xl animate-bounce-soft">🎁</div>
                <span class="font-display font-extrabold text-2xl md:text-3xl tracking-tight bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-indigo-600 hover:to-brand bg-clip-text text-transparent transition-all duration-300">
                    DefaCraft
                </span>
            </a>
        </div>
        
        <!-- Search Bar (Desktop) -->
        <form x-data="{ searchQuery: '{{ request('search') }}' }" action="{{ route('produk.index') }}" method="GET" class="flex-grow max-w-[500px] mx-2 md:mx-6 relative md:flex hidden items-center">
            <div class="relative w-full flex items-center">
                <input 
                    x-model="searchQuery"
                    class="w-full px-5 py-2.5 pr-24 rounded-full border border-gray-200/85 bg-gray-50/50 text-dark placeholder-gray-400 focus:outline-none focus:border-brand focus:ring-4 focus:ring-brand/10 transition-all duration-300 text-sm" 
                    type="search" 
                    name="search" 
                    placeholder="Cari produk lucu dan unik..."
                >
                <!-- Tombol Clear -->
                <button 
                    x-show="searchQuery.trim() !== ''"
                    x-on:click="searchQuery = ''; $el.closest('form').submit();"
                    type="button" 
                    class="absolute right-20 text-gray-400 hover:text-brand hover:bg-brand/10 p-1 rounded-full transition-all duration-200 flex items-center justify-center border-0 bg-transparent cursor-pointer" 
                    aria-label="Bersihkan pencarian"
                >
                    <x-heroicon-o-x-mark class="w-4 h-4" />
                </button>
                <button class="absolute right-1.5 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white border-0 rounded-full p-2 md:px-4 md:py-2 cursor-pointer transition-all duration-300 flex items-center gap-2 hover:-translate-y-0.5 hover:shadow-soft-md" type="submit" aria-label="Cari Produk">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                    <span class="hidden md:inline text-xs font-semibold">Cari</span>
                </button>
            </div>
        </form>

        <!-- Navigation Menu (Desktop) -->
        <div class="hidden md:flex items-center gap-1">
            <ul class="flex items-center gap-1.5 list-none m-0 p-0">
                <li class="relative">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 text-gray-650 hover:text-indigo-605 hover:bg-indigo-50/50 px-3.5 py-2.5 rounded-xl transition-all duration-300 font-display font-semibold text-sm no-underline {{ request()->routeIs('home') ? 'text-indigo-600 bg-indigo-50/50' : '' }}">
                        <x-heroicon-o-home class="w-5 h-5 text-gray-400 group-hover:text-indigo-600" />
                        <span>Home</span>
                    </a>
                </li>
                <li class="relative">
                    <a href="{{ route('produk.index') }}" class="flex items-center gap-2 text-gray-650 hover:text-indigo-605 hover:bg-indigo-50/50 px-3.5 py-2.5 rounded-xl transition-all duration-300 font-display font-semibold text-sm no-underline {{ request()->routeIs('produk.index') ? 'text-indigo-600 bg-indigo-50/50' : '' }}">
                        <x-heroicon-o-cube class="w-5 h-5 text-gray-400 group-hover:text-indigo-600" />
                        <span>Produk</span>
                    </a>
                </li>
                
                @auth
                    <!-- Cart with Badge -->
                    <li class="relative">
                        <a href="{{ route('keranjang.index') }}" class="flex items-center justify-center text-gray-655 hover:text-indigo-605 hover:bg-indigo-50/50 p-2.5 rounded-xl transition-all duration-300 {{ request()->routeIs('keranjang.index') ? 'text-indigo-600 bg-indigo-50/50' : '' }}" aria-label="Keranjang Belanja">
                            <div class="relative flex items-center">
                                <x-heroicon-o-shopping-cart class="w-5 h-5" />
                                @if(($cartCount ?? 0) > 0)
                                    <span class="absolute -top-3.5 -right-3 bg-gradient-to-r from-red-500 to-danger text-white text-[10px] font-bold w-5 h-5 rounded-full flex items-center justify-center shadow-soft-sm border-2 border-white">{{ $cartCount }}</span>
                                @endif
                            </div>
                        </a>
                    </li>
                    
                    <!-- User Dropdown (Alpine.js) -->
                    <li x-data="{ open: false }" @click.away="open = false" class="relative z-dropdown">
                        <button @click="open = !open" class="flex items-center gap-2 hover:bg-indigo-50/50 p-2.5 rounded-xl transition-all duration-300 cursor-pointer border-0 bg-transparent text-gray-655 hover:text-indigo-605">
                            <span class="font-display font-semibold text-sm hidden lg:inline">{{ auth()->user()->name }}</span>
                            <x-heroicon-o-user class="w-5 h-5" />
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div 
                            x-show="open" 
                            x-transition:enter="transition ease-out duration-200 transform" 
                            x-transition:enter-start="opacity-0 translate-y-2 scale-95" 
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100" 
                            x-transition:leave="transition ease-in duration-150 transform" 
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100" 
                            x-transition:leave-end="opacity-0 translate-y-2 scale-95" 
                            class="absolute right-0 top-full mt-2 bg-white rounded-xl shadow-soft-xl py-2 w-56 border border-gray-100/80"
                            style="display: none;"
                        >
                            @if(auth()->user()->role === 'superadmin')
                                <a href="{{ route('superadmin.manage') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-header hover:bg-brand/10 hover:text-brand-900 transition-all duration-300 no-underline">
                                    <x-heroicon-o-shield-check class="w-4 h-4 text-brand-dark" />
                                    <span>Kelola Admin</span>
                                </a>
                                <a href="{{ route('superadmin.logs') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-header hover:bg-brand/10 hover:text-brand-900 transition-all duration-300 no-underline">
                                    <x-heroicon-o-document-text class="w-4 h-4 text-brand-dark" />
                                    <span>Log Aktivitas</span>
                                </a>
                                <hr class="border-gray-100 my-1">
                            @endif

                            <a href="{{ route('produk.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-indigo-50/50 hover:text-indigo-600 transition-all duration-300 no-underline">
                                <x-heroicon-o-cube class="w-4 h-4 text-gray-400" />
                                <span>Produk</span>
                            </a>
                            
                            <a href="{{ route('wishlist.index') }}" class="flex items-center justify-between px-4 py-2.5 text-sm text-gray-700 hover:bg-indigo-50/50 hover:text-indigo-600 transition-all duration-300 no-underline">
                                <span class="flex items-center gap-3">
                                    @if(($wishlistCount ?? 0) > 0)
                                        <x-heroicon-s-heart class="w-4 h-4 text-danger" />
                                    @else
                                        <x-heroicon-o-heart class="w-4 h-4 text-gray-400" />
                                    @endif
                                    <span>Wishlist</span>
                                </span>
                                @if(($wishlistCount ?? 0) > 0)
                                    <span class="bg-danger text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $wishlistCount }}</span>
                                @endif
                            </a>
                            
                            <a href="{{ route('transaksi.riwayat') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-indigo-50/50 hover:text-indigo-600 transition-all duration-300 no-underline">
                                <x-heroicon-o-clock class="w-4 h-4 text-gray-400" />
                                <span>Pesanan Saya</span>
                            </a>
                            
                            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'superadmin')
                                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-header hover:bg-brand/10 hover:text-brand-900 transition-all duration-300 no-underline">
                                    <x-heroicon-o-users class="w-4 h-4 text-brand-dark" />
                                    <span>Kelola Pelanggan</span>
                                </a>
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-header hover:bg-brand/10 hover:text-brand-900 transition-all duration-300 no-underline">
                                    <x-heroicon-o-chart-bar class="w-4 h-4 text-brand-dark" />
                                    <span>Dashboard Admin</span>
                                </a>
                                <hr class="border-gray-100 my-1">
                            @endif

                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-indigo-50/50 hover:text-indigo-600 transition-all duration-300 no-underline">
                                <x-heroicon-o-user class="w-4 h-4 text-gray-400" />
                                <span>Profil</span>
                            </a>
                            
                            <hr class="border-gray-100 my-1">
                            
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-left text-red-650 hover:bg-red-50 hover:text-red-700 transition-all duration-300 border-0 bg-transparent cursor-pointer font-semibold">
                                    <x-heroicon-o-arrow-right-on-rectangle class="w-4 h-4" />
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </li>
                @else
                    <li class="relative">
                        <a href="{{ route('login') }}" class="flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-bold px-5 py-2.5 rounded-full shadow-soft-sm hover:shadow-soft-md transition-all duration-300 no-underline text-sm hover:-translate-y-0.5">
                            <x-heroicon-o-arrow-right-on-rectangle class="w-4 h-4" />
                            <span>Login</span>
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
        
        <!-- Mobile Menu Toggle Button -->
        <button 
            @click="mobileMenuOpen = !mobileMenuOpen" 
            class="md:hidden flex items-center justify-center p-2 rounded-lg text-gray-500 hover:bg-gray-100 focus:outline-none transition-all duration-200 border-0 bg-transparent cursor-pointer"
            aria-label="Toggle menu"
        >
            <div class="relative w-6 h-5 flex flex-col justify-between">
                <span :class="{ 'transform rotate-45 translate-y-2': mobileMenuOpen }" class="w-full h-0.5 bg-gray-600 rounded transition-all duration-300"></span>
                <span :class="{ 'opacity-0 scale-x-0': mobileMenuOpen }" class="w-full h-0.5 bg-gray-600 rounded transition-all duration-300"></span>
                <span :class="{ 'transform -rotate-45 -translate-y-2.5': mobileMenuOpen }" class="w-full h-0.5 bg-gray-600 rounded transition-all duration-300"></span>
            </div>
        </button>
    </div>
    
    <!-- Mobile Menu Drawer -->
    <div 
        x-show="mobileMenuOpen" 
        x-transition:enter="transition ease-out duration-200" 
        x-transition:enter-start="opacity-0 -translate-y-4" 
        x-transition:enter-end="opacity-100 translate-y-0" 
        x-transition:leave="transition ease-in duration-150" 
        x-transition:leave-start="opacity-100 translate-y-0" 
        x-transition:leave-end="opacity-0 -translate-y-4"
        class="absolute top-full left-0 right-0 bg-white border-b border-gray-200 shadow-soft-xl py-4 px-6 md:hidden flex flex-col gap-4 z-fixed"
        style="display: none;"
    >
        <!-- Search inside mobile -->
        <form x-data="{ mobileSearchQuery: '{{ request('search') }}' }" action="{{ route('produk.index') }}" method="GET" class="m-0 border-b border-gray-100 pb-3">
            <div class="relative flex gap-2 w-full">
                <input 
                    x-model="mobileSearchQuery"
                    type="search" 
                    name="search" 
                    class="w-full px-4 py-2 border border-gray-200 rounded-full outline-none focus:border-brand transition-all text-sm"
                    placeholder="Cari produk..." 
                >
                <button type="submit" class="bg-gradient-to-r from-indigo-600 to-violet-600 text-white rounded-full px-4 py-2 border-0 cursor-pointer flex items-center justify-center">
                    <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                </button>
            </div>
        </form>

        <ul class="flex flex-col gap-1 list-none p-0 m-0">
            <li>
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-indigo-50/50 hover:text-indigo-600 rounded-xl transition-all duration-200 font-semibold no-underline text-sm {{ request()->routeIs('home') ? 'bg-indigo-50/50 text-indigo-600' : '' }}">
                    <x-heroicon-o-home class="w-5 h-5 text-gray-400" />
                    <span>Home</span>
                </a>
            </li>
            <li>
                <a href="{{ route('produk.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-indigo-50/50 hover:text-indigo-600 rounded-xl transition-all duration-200 font-semibold no-underline text-sm {{ request()->routeIs('produk.index') ? 'bg-indigo-50/50 text-indigo-600' : '' }}">
                    <x-heroicon-o-cube class="w-5 h-5 text-gray-400" />
                    <span>Produk</span>
                </a>
            </li>
            
            @auth
                @if(auth()->user()->role === 'superadmin')
                    <li>
                        <a href="{{ route('superadmin.manage') }}" class="flex items-center gap-3 px-4 py-3 bg-brand/5 text-header hover:bg-brand/10 rounded-xl transition-all duration-200 font-semibold no-underline text-sm">
                            <x-heroicon-o-shield-check class="w-5 h-5 text-brand-dark" />
                            <span>👥 Kelola Admin</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('superadmin.logs') }}" class="flex items-center gap-3 px-4 py-3 bg-brand/5 text-header hover:bg-brand/10 rounded-xl transition-all duration-200 font-semibold no-underline text-sm">
                            <x-heroicon-o-document-text class="w-5 h-5 text-brand-dark" />
                            <span>📜 Log Aktivitas</span>
                        </a>
                    </li>
                @endif

                <li>
                    <a href="{{ route('keranjang.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-indigo-50/50 hover:text-indigo-600 rounded-xl transition-all duration-200 font-semibold no-underline text-sm {{ request()->routeIs('keranjang.index') ? 'bg-indigo-50/50 text-indigo-600' : '' }}">
                        <x-heroicon-o-shopping-cart class="w-5 h-5 text-gray-400" />
                        <span>Keranjang</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('wishlist.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-indigo-50/50 hover:text-indigo-600 rounded-xl transition-all duration-200 font-semibold no-underline text-sm {{ request()->routeIs('wishlist.index') ? 'bg-indigo-50/50 text-indigo-600' : '' }}">
                        <x-heroicon-o-heart class="w-5 h-5 text-gray-400" />
                        <span>Wishlist</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('transaksi.riwayat') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-indigo-50/50 hover:text-indigo-600 rounded-xl transition-all duration-200 font-semibold no-underline text-sm {{ request()->routeIs('transaksi.riwayat') ? 'bg-indigo-50/50 text-indigo-600' : '' }}">
                        <x-heroicon-o-clock class="w-5 h-5 text-gray-400" />
                        <span>Pesanan Saya</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-indigo-50/50 hover:text-indigo-600 rounded-xl transition-all duration-200 font-semibold no-underline text-sm {{ request()->routeIs('profile.edit') ? 'bg-indigo-50/50 text-indigo-600' : '' }}">
                        <x-heroicon-o-user class="w-5 h-5 text-gray-400" />
                        <span>Profil</span>
                    </a>
                </li>
                
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'superadmin')
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-3 bg-brand/5 text-header hover:bg-brand/10 rounded-xl transition-all duration-200 font-semibold no-underline text-sm">
                            <x-heroicon-o-users class="w-5 h-5 text-brand-dark" />
                            <span>👥 Kelola Pelanggan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 bg-brand/5 text-header hover:bg-brand/10 rounded-xl transition-all duration-200 font-semibold no-underline text-sm">
                            <x-heroicon-o-chart-bar class="w-5 h-5 text-brand-dark" />
                            <span>🛠️ Dashboard Admin</span>
                        </a>
                    </li>
                @endif
                
                <li class="border-t border-gray-150 mt-2 pt-2">
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-left text-red-650 hover:bg-red-50 hover:text-red-700 rounded-xl transition-all duration-200 font-semibold border-0 bg-transparent cursor-pointer text-sm">
                            <x-heroicon-o-arrow-right-on-rectangle class="w-5 h-5" />
                            <span>🚪 Logout</span>
                        </button>
                    </form>
                </li>
            @else
                <li>
                    <a href="{{ route('login') }}" class="flex items-center gap-3 px-4 py-3 text-indigo-600 hover:bg-indigo-50/50 rounded-xl transition-all duration-200 font-semibold no-underline text-sm">
                        <x-heroicon-o-arrow-right-on-rectangle class="w-5 h-5" />
                        <span>Login</span>
                    </a>
                </li>
            @endauth
        </ul>
    </div>
</nav>