<div class="group relative bg-white rounded-xl overflow-hidden border border-gray-100 shadow-soft-md hover:shadow-soft-xl hover:-translate-y-1.5 transition-all duration-300 h-full flex flex-col justify-between">
    <!-- Badge -->
    @if($item->harga_diskon && $item->harga_diskon < $item->harga)
        @php
            $persenDiskon = round((($item->harga - $item->harga_diskon) / $item->harga) * 100);
        @endphp
        <span class="absolute top-3 left-3 bg-danger text-white text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full z-10 shadow-sm">Hemat {{ $persenDiskon }}%</span>
    @elseif($index % 3 == 0)
        <span class="absolute top-3 left-3 bg-brand text-dark text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full z-10 shadow-sm border border-brand-dark/10">NEW</span>
    @endif

    <!-- Wishlist Sticker Button -->
    <button type="button" 
            onclick="toggleWishlist({{ $item->id }}, this)"
            class="absolute top-3 right-3 bg-white/80 backdrop-blur-sm hover:bg-white text-gray-500 hover:text-red-500 w-8 h-8 rounded-full flex items-center justify-center transition-all duration-300 z-10 shadow-sm border-0 cursor-pointer"
            data-produk-id="{{ $item->id }}">
        @if(auth()->check() && auth()->user()->hasWishlist($item->id))
            <span class="text-red-500 font-sans" title="Hapus dari Wishlist">❤️</span>
        @else
            <span class="text-slate-400 hover:text-red-500 font-sans" title="Tambah ke Wishlist">🤍</span>
        @endif
    </button>
    
    <!-- Image Wrapper -->
    <div class="relative overflow-hidden h-[260px] bg-slate-50/50 flex items-center justify-center">
        @php 
            $pathBunglon = 'images/produk/' . rawurlencode($item->gambar);
            $pathOlif = 'uploads/produk/' . rawurlencode($item->gambar);
        @endphp
        
        @if($item->gambar && file_exists(public_path('images/produk/' . $item->gambar)))
            <img src="{{ asset($pathBunglon) }}"
                 srcset="{{ asset($pathBunglon) }} 480w, 
                         {{ asset($pathBunglon) }} 800w"
                 sizes="(max-width: 576px) 100vw, (max-width: 768px) 50vw, 300px"
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                 alt="{{ $item->nama }}"
                 width="300" height="300"
                 loading="lazy" decoding="async">
        @elseif($item->gambar && file_exists(public_path('uploads/produk/' . $item->gambar)))
            <img src="{{ asset($pathOlif) }}"
                 srcset="{{ asset($pathOlif) }} 480w, 
                         {{ asset($pathOlif) }} 800w"
                 sizes="(max-width: 576px) 100vw, (max-width: 768px) 50vw, 300px"
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                 alt="{{ $item->nama }}"
                 width="300" height="300"
                 loading="lazy" decoding="async">
        @else
            <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-400">
                <x-heroicon-o-cube class="w-14 h-14" />
            </div>
        @endif
        
        <!-- Hover Overlay Buttons -->
        <div class="absolute inset-0 bg-indigo-950/80 flex items-center justify-center gap-3 opacity-0 group-hover:opacity-100 transition-all duration-300 z-10">
            <a href="{{ route('produk.show', $item->id) }}" class="w-11 h-11 bg-white hover:bg-brand hover:text-dark text-indigo-600 rounded-full flex items-center justify-center transition-all duration-300 hover:scale-115 hover:rotate-[360deg] shadow-md no-underline" title="Lihat Detail">
                <x-heroicon-o-eye class="w-5 h-5" />
            </a>
            @auth
                <form action="{{ route('keranjang.store') }}" method="POST" class="m-0 flex">
                    @csrf
                    <input type="hidden" name="produk_id" value="{{ $item->id }}">
                    <input type="hidden" name="jumlah" value="1">
                    <button type="submit" class="w-11 h-11 bg-white hover:bg-brand hover:text-dark text-indigo-600 rounded-full flex items-center justify-center transition-all duration-300 hover:scale-115 hover:rotate-[360deg] shadow-md border-0 cursor-pointer" title="Tambah ke Keranjang">
                        <x-heroicon-o-shopping-cart class="w-5 h-5" />
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="w-11 h-11 bg-white hover:bg-brand hover:text-dark text-indigo-600 rounded-full flex items-center justify-center transition-all duration-300 hover:scale-115 hover:rotate-[360deg] shadow-md no-underline" title="Login untuk Beli">
                    <x-heroicon-o-shopping-cart class="w-5 h-5" />
                </a>
            @endauth
        </div>
    </div>
    
    <!-- Info -->
    <div class="p-5 flex-grow flex flex-col justify-between">
        <div>
            <div class="text-xs text-brand-dark font-extrabold uppercase tracking-wider mb-2 flex items-center gap-1.5">
                @php
                    $catName = $item->kategori->nama ?? $item->kategori ?? 'Tanpa Kategori';
                @endphp
                @if($catName === 'Blind Box')
                    <x-heroicon-o-gift class="w-3.5 h-3.5 text-brand-dark" />
                @elseif($catName === 'Action Figure')
                    <x-heroicon-o-bolt class="w-3.5 h-3.5 text-brand-dark" />
                @else
                    <x-heroicon-o-sparkles class="w-3.5 h-3.5 text-brand-dark" />
                @endif
                <span>{{ $catName }}</span>
            </div>
            
            <a href="{{ route('produk.show', $item->id) }}" class="no-underline block group-hover:text-brand-dark transition-colors duration-200">
                <h3 class="font-display font-bold text-base text-gray-800 line-clamp-2 leading-tight mb-2 min-h-[40px]">{{ $item->nama }}</h3>
            </a>
            
            <!-- Rating -->
            <div class="flex items-center gap-1 mb-3">
                <div class="flex text-amber-500">
                    @for($i = 0; $i < 5; $i++)
                        <x-heroicon-s-star class="w-3.5 h-3.5" />
                    @endfor
                </div>
                <span class="text-slate-400 text-xs font-semibold">({{ rand(10, 100) }})</span>
            </div>
        </div>
        
        <div>
            <!-- Price Row -->
            <div class="flex items-center justify-between mb-4">
                <div>
                    @if($item->harga_diskon && $item->harga_diskon > 0)
                        <span class="text-lg font-black text-danger">Rp {{ number_format($item->harga_diskon, 0, ',', '.') }}</span>
                        <span class="text-xs text-slate-400 line-through ml-1.5 font-medium">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                    @else
                        <span class="text-lg font-black text-brand-dark">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                    @endif
                </div>
            </div>
            
            <!-- Add to Cart / Buy Button -->
            @auth
                <div class="flex gap-2 w-full mt-auto">
                    <form action="{{ route('keranjang.store') }}" method="POST" class="m-0 flex-1 flex">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $item->id }}">
                        <input type="hidden" name="jumlah" value="1">
                        <button type="submit" class="w-full flex items-center justify-center gap-1.5 bg-gradient-brand text-dark hover:bg-brand-dark font-bold text-xs py-2.5 px-2 rounded-xl transition-all duration-300 shadow-brand-sm hover:shadow-brand border-0 cursor-pointer">
                            <x-heroicon-o-shopping-cart class="w-4 h-4" />
                            <span>Cart</span>
                        </button>
                    </form>
                    <form action="{{ route('beli-langsung') }}" method="POST" class="m-0 flex-1 flex">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $item->id }}">
                        <input type="hidden" name="jumlah" value="1">
                        <button type="submit" class="w-full flex items-center justify-center gap-1.5 bg-gradient-to-r from-emerald-500 to-teal-655 hover:from-emerald-450 hover:to-teal-500 text-white font-bold text-xs py-2.5 px-2 rounded-xl transition-all duration-300 shadow-emerald-500/15 shadow-md border-0 cursor-pointer">
                            <x-heroicon-o-bolt class="w-4 h-4" />
                            <span>Beli</span>
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="w-full text-center py-2.5 bg-gradient-brand text-dark hover:bg-brand-dark font-bold text-xs rounded-xl shadow-brand-sm hover:shadow-brand transition-all duration-300 no-underline block hover:-translate-y-0.5">
                    Login untuk Beli
                </a>
            @endauth
        </div>
    </div>
</div>