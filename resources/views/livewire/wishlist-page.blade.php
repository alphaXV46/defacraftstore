<div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumbs / Title -->
    <div class="flex items-center gap-3 mb-8">
        <div class="w-12 h-12 bg-gradient-to-br from-indigo-600 to-violet-600 rounded-2xl flex items-center justify-center text-white shadow-indigo-500/20 shadow-md animate-pulse-soft">
            <x-heroicon-o-heart class="w-6 h-6" />
        </div>
        <div>
            <h1 class="font-display font-extrabold text-2xl md:text-3xl text-gray-800 tracking-tight">Wishlist Saya</h1>
            <p class="text-sm text-slate-450">Simpan produk-produk favorit yang kamu impikan di sini</p>
        </div>
    </div>

    @if($wishlist->isEmpty())
        <!-- Empty Wishlist Premium Card -->
        <div class="bg-white border border-gray-150/70 rounded-3xl shadow-soft-sm p-12 text-center max-w-xl mx-auto flex flex-col items-center justify-center">
            <div class="w-24 h-24 bg-red-50 rounded-full flex items-center justify-center text-red-500 mb-6 animate-bounce-soft">
                <x-heroicon-o-heart class="w-12 h-12" />
            </div>
            <h3 class="font-display font-extrabold text-xl text-gray-800 mb-2">Wishlist Anda Kosong</h3>
            <p class="text-slate-450 mb-8 max-w-md">Belum ada item impian yang disimpan. Cari produk lucu dan simpan di sini untuk dibeli nanti!</p>
            <a href="{{ route('produk.index') }}" wire:navigate class="inline-flex items-center justify-center bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-bold py-3.5 px-8 rounded-full shadow-soft-md hover:shadow-soft-lg hover:-translate-y-0.5 transition-all duration-300 no-underline text-sm">
                Jelajahi Produk
            </a>
        </div>
    @else
        <!-- Grid of Wishlist Items -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($wishlist as $item)
                <div class="bg-white border border-gray-150/75 hover:border-brand/40 rounded-3xl shadow-soft-sm hover:shadow-soft-md transition-all duration-300 flex flex-col overflow-hidden group relative">
                    
                    <!-- Love Sticker (Click to remove) -->
                    <button 
                        type="button" 
                        class="absolute top-4 right-4 z-10 w-9 h-9 bg-white hover:bg-red-50 text-red-500 rounded-full flex items-center justify-center shadow-soft border-0 cursor-pointer transition-all duration-300 hover:scale-110 active:scale-95"
                        wire:click="removeItem({{ $item->id }})"
                        wire:confirm="Hapus dari wishlist?"
                        title="Hapus dari Wishlist"
                    >
                        <x-heroicon-s-heart class="w-5 h-5 text-red-500" />
                    </button>

                    <!-- Product Image -->
                    <div class="w-full aspect-[4/3] bg-slate-50 relative overflow-hidden flex-shrink-0 border-b border-gray-50">
                        @php 
                            $pathBunglon = 'images/produk/' . $item->produk->gambar;
                            $pathOlif = 'uploads/produk/' . $item->produk->gambar;
                        @endphp

                        @if($item->produk->gambar && file_exists(public_path($pathBunglon)))
                            <img src="{{ asset($pathBunglon) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $item->produk->nama }}">
                        @elseif($item->produk->gambar && file_exists(public_path($pathOlif)))
                            <img src="{{ asset($pathOlif) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $item->produk->nama }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-400">
                                <x-heroicon-o-cube class="w-12 h-12" />
                            </div>
                        @endif
                        
                        <!-- Stock Status Tag -->
                        <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded-md text-[11px] font-bold shadow-soft border {{ $item->produk->stok > 0 ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-rose-50 text-rose-700 border-rose-100' }}">
                            {{ $item->produk->stok > 0 ? 'Stok: ' . $item->produk->stok : 'Stok Habis' }}
                        </span>
                    </div>
                    
                    <!-- Card Body -->
                    <div class="p-5 flex flex-col flex-grow">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-600 border border-indigo-100/50 mb-2 align-self-start">
                            {{ $item->produk->kategori->nama ?? $item->produk->kategori ?? 'Tanpa Kategori' }}
                        </span>
                        
                        <h3 class="font-display font-extrabold text-sm text-gray-800 hover:text-indigo-650 transition-colors duration-200 line-clamp-2 mb-2">
                            <a href="{{ route('produk.show', $item->produk_id) }}" wire:navigate class="no-underline text-inherit">{{ $item->produk->nama }}</a>
                        </h3>
                        
                        <p class="text-xs text-slate-450 line-clamp-2 mb-4 flex-grow">
                            {{ $item->produk->deskripsi }}
                        </p>
                        
                        <div class="font-display font-black text-base text-gray-800 mb-4">
                            Rp {{ number_format($item->produk->harga, 0, ',', '.') }}
                        </div>
                        
                        <!-- Actions Grid -->
                        <div class="flex flex-col gap-2">
                            @if($item->produk->stok > 0)
                                <button 
                                    type="button" 
                                    class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-bold py-2.5 rounded-full shadow-soft-sm hover:shadow-soft border-0 cursor-pointer transition-all duration-300 text-xs hover:-translate-y-0.5"
                                    wire:click="moveToCart({{ $item->id }})"
                                >
                                    <x-heroicon-o-shopping-cart class="w-4 h-4" />
                                    <span>Pindah ke Keranjang</span>
                                </button>
                            @else
                                <button class="w-full inline-flex items-center justify-center bg-slate-100 text-slate-400 font-bold py-2.5 rounded-full border-0 cursor-not-allowed text-xs" disabled>
                                    Stok Habis
                                </button>
                            @endif
                            
                            <a href="{{ route('produk.show', $item->produk_id) }}" wire:navigate class="w-full inline-flex items-center justify-center gap-2 border border-gray-300 hover:bg-slate-50 text-slate-600 font-semibold py-2.5 rounded-full transition-all duration-300 no-underline text-xs shadow-soft-sm">
                                <span>Lihat Detail</span>
                            </a>
                        </div>
                    </div>
                    
                    <div class="px-5 py-3.5 bg-slate-50/50 border-t border-gray-100 text-[11px] text-slate-400 flex items-center justify-between">
                        <span>Ditambahkan {{ $item->created_at->diffForHumans() }}</span>
                    </div>

                </div>
            @endforeach
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('produk.index') }}" wire:navigate class="inline-flex items-center gap-2 border border-gray-300 hover:bg-slate-50 text-slate-600 font-semibold py-3.5 px-8 rounded-full transition-all duration-300 no-underline text-sm shadow-soft-sm">
                <span>Cari Produk Lainnya</span>
            </a>
        </div>
    @endif
</div>
