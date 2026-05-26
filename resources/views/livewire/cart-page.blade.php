<div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumbs / Title -->
    <div class="flex items-center gap-3 mb-8">
        <div class="w-12 h-12 bg-gradient-to-br from-indigo-600 to-violet-600 rounded-2xl flex items-center justify-center text-white shadow-indigo-500/20 shadow-md">
            <x-heroicon-o-shopping-cart class="w-6 h-6" />
        </div>
        <div>
            <h1 class="font-display font-extrabold text-2xl md:text-3xl text-gray-800 tracking-tight">Keranjang Belanja</h1>
            <p class="text-sm text-slate-450">Kelola item pilihanmu sebelum checkout</p>
        </div>
    </div>

    @if($keranjang->isEmpty())
        <!-- Empty Cart Premium Card -->
        <div class="bg-white border border-gray-150/70 rounded-3xl shadow-soft-sm p-12 text-center max-w-xl mx-auto flex flex-col items-center justify-center">
            <div class="w-24 h-24 bg-indigo-50 rounded-full flex items-center justify-center text-indigo-500 mb-6 animate-pulse-soft">
                <x-heroicon-o-shopping-cart class="w-12 h-12" />
            </div>
            <h3 class="font-display font-extrabold text-xl text-gray-800 mb-2">Keranjang Belanjamu Kosong</h3>
            <p class="text-slate-450 mb-8 max-w-md">Belum ada item unik yang kamu pilih. Yuk, telusuri koleksi terbaik kami dan temukan kejutan serumu!</p>
            <a href="{{ route('produk.index') }}" wire:navigate class="inline-flex items-center justify-center bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-bold py-3.5 px-8 rounded-full shadow-soft-md hover:shadow-soft-lg hover:-translate-y-0.5 transition-all duration-300 no-underline text-sm">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Cart Items List -->
            <div class="lg:col-span-8 flex flex-col gap-6">
                <div class="bg-white border border-gray-150/70 rounded-3xl shadow-soft-sm overflow-hidden">
                    <!-- Select All & Summary Header -->
                    <div class="px-6 py-5 border-b border-gray-100 bg-slate-50/50 flex items-center justify-between">
                        <label class="flex items-center gap-3 cursor-pointer select-none">
                            <input 
                                type="checkbox" 
                                class="w-5 h-5 rounded-md border-gray-300 text-indigo-600 focus:ring-indigo-500/20 cursor-pointer"
                                wire:click="selectAll({{ $allChecked ? 'false' : 'true' }})"
                                {{ $allChecked ? 'checked' : '' }}
                            >
                            <span class="font-display font-bold text-sm text-gray-700">Pilih Semua ({{ $keranjang->count() }} Produk)</span>
                        </label>
                    </div>

                    <!-- Items Loop -->
                    <div class="divide-y divide-gray-100">
                        @foreach($keranjang as $item)
                            <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-6 transition-all duration-200 {{ $item->checked ? 'bg-indigo-50/5' : 'bg-white opacity-85' }}" id="item-{{ $item->id }}">
                                
                                <div class="flex items-center gap-4 flex-grow">
                                    <!-- Checkbox -->
                                    <div class="flex-shrink-0">
                                        <input 
                                            type="checkbox" 
                                            class="w-5 h-5 rounded-md border-gray-300 text-indigo-600 focus:ring-indigo-500/20 cursor-pointer"
                                            wire:click="toggleCheck({{ $item->id }})"
                                            {{ $item->checked ? 'checked' : '' }}
                                        >
                                    </div>

                                    <!-- Image -->
                                    <div class="w-20 h-20 sm:w-24 sm:h-24 bg-slate-100 rounded-2xl overflow-hidden border border-gray-100 flex-shrink-0 relative">
                                        @php 
                                            $pathBunglon = 'images/produk/' . $item->produk->gambar;
                                            $pathOlif = 'uploads/produk/' . $item->produk->gambar; 
                                        @endphp
                                        
                                        @if($item->produk->gambar && file_exists(public_path($pathBunglon)))
                                            <img src="{{ asset($pathBunglon) }}" class="w-full h-full object-cover" alt="{{ $item->produk->nama }}">
                                        @elseif($item->produk->gambar && file_exists(public_path($pathOlif)))
                                            <img src="{{ asset($pathOlif) }}" class="w-full h-full object-cover" alt="{{ $item->produk->nama }}">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-slate-400">
                                                <x-heroicon-o-cube class="w-8 h-8" />
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Details -->
                                    <div class="flex-grow min-w-0">
                                        <h3 class="font-display font-bold text-base text-gray-800 hover:text-indigo-600 transition-colors duration-250 truncate">
                                            <a href="{{ route('produk.show', $item->produk_id) }}" wire:navigate class="no-underline text-inherit">{{ $item->produk->nama }}</a>
                                        </h3>
                                        <div class="flex flex-wrap items-center gap-2 mt-1">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-650 border border-slate-200/50">
                                                {{ $item->produk->kategori->nama ?? $item->produk->kategori ?? 'Tanpa Kategori' }}
                                            </span>
                                            <span class="text-xs text-slate-450">Stok: {{ $item->produk->stok }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Price, Qty & Delete Controls -->
                                <div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-start gap-4">
                                    <!-- Price / Discount -->
                                    <div class="text-left sm:text-right">
                                        @if($item->produk->harga_diskon)
                                            <div class="font-display font-extrabold text-sm text-red-500">
                                                Rp {{ number_format($item->produk->harga_diskon, 0, ',', '.') }}
                                            </div>
                                            <div class="text-xs text-slate-400 line-through">
                                                Rp {{ number_format($item->produk->harga, 0, ',', '.') }}
                                            </div>
                                        @else
                                            <div class="font-display font-extrabold text-sm text-indigo-600">
                                                Rp {{ number_format($item->produk->harga, 0, ',', '.') }}
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Quantity Input -->
                                    <div class="flex items-center border border-gray-200 rounded-full bg-white px-2 py-1 select-none w-32 justify-between">
                                        <button 
                                            type="button" 
                                            class="w-8 h-8 rounded-full flex items-center justify-center text-slate-500 hover:bg-slate-50 border-0 bg-transparent cursor-pointer disabled:opacity-50"
                                            wire:click="decrementQuantity({{ $item->id }}, {{ $item->jumlah }})"
                                            {{ $item->jumlah <= 1 ? 'disabled' : '' }}
                                        >-</button>
                                        <input 
                                            type="number" 
                                            class="w-10 text-center border-0 p-0 focus:ring-0 text-sm font-semibold text-gray-800 bg-transparent [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none" 
                                            value="{{ $item->jumlah }}" 
                                            wire:change="updateQuantityInput({{ $item->id }}, $event.target.value)"
                                            min="1" 
                                            max="{{ $item->produk->stok }}"
                                        >
                                        <button 
                                            type="button" 
                                            class="w-8 h-8 rounded-full flex items-center justify-center text-slate-500 hover:bg-slate-50 border-0 bg-transparent cursor-pointer disabled:opacity-50"
                                            wire:click="incrementQuantity({{ $item->id }}, {{ $item->jumlah }}, {{ $item->produk->stok }})"
                                            {{ $item->jumlah >= $item->produk->stok ? 'disabled' : '' }}
                                        >+</button>
                                    </div>

                                    <!-- Subtotal & Trash -->
                                    <div class="flex items-center gap-3">
                                        @php 
                                            $hargaAktif = $item->produk->harga_diskon ?: $item->produk->harga;
                                        @endphp
                                        <span class="font-display font-extrabold text-sm text-gray-800 hidden sm:inline">
                                            Sub: Rp {{ number_format($hargaAktif * $item->jumlah, 0, ',', '.') }}
                                        </span>
                                        <button 
                                            type="button" 
                                            class="text-red-500 hover:bg-red-50 p-2 rounded-xl transition-all duration-200 border-0 bg-transparent cursor-pointer"
                                            wire:click="removeItem({{ $item->id }})"
                                            wire:confirm="Hapus produk ini dari keranjang?"
                                            title="Hapus"
                                        >
                                            <x-heroicon-o-trash class="w-5 h-5" />
                                        </button>
                                    </div>
                                </div>

                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Navigation Action Buttons -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <a href="{{ route('produk.index') }}" wire:navigate class="inline-flex items-center gap-2 border border-gray-300 hover:bg-slate-50 text-slate-600 font-semibold py-3 px-6 rounded-full transition-all duration-250 no-underline text-sm shadow-soft-sm">
                        <x-heroicon-o-arrow-left class="w-4 h-4" />
                        <span>Lanjut Belanja</span>
                    </a>
                    <a href="{{ route('wishlist.index') }}" wire:navigate class="inline-flex items-center gap-2 border border-indigo-200 bg-indigo-50/50 hover:bg-indigo-50 text-indigo-600 font-semibold py-3 px-6 rounded-full transition-all duration-250 no-underline text-sm shadow-soft-sm">
                        <x-heroicon-o-heart class="w-4 h-4 text-indigo-500" />
                        <span>Lihat Wishlist</span>
                    </a>
                </div>
            </div>

            <!-- Shopping Summary sticky Card -->
            <div class="lg:col-span-4">
                <div class="bg-white border border-gray-150/70 rounded-3xl shadow-soft-sm p-6 sticky top-24">
                    <h2 class="font-display font-extrabold text-lg text-gray-800 mb-6">Ringkasan Belanja</h2>
                    
                    <div class="flex flex-col gap-4 text-sm mb-6">
                        <div class="flex items-center justify-between text-slate-500">
                            <span>Total Produk ({{ $checkedCount }} terpilih)</span>
                            <span class="font-semibold text-gray-800">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-6 mb-6">
                        <div class="flex items-center justify-between">
                            <span class="font-display font-extrabold text-base text-gray-800">Total Harga</span>
                            <span class="font-display font-black text-xl text-indigo-600">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <div class="w-full">
                        @if($checkedCount > 0)
                            <a href="{{ route('transaksi.checkout') }}" wire:navigate class="w-full inline-flex items-center justify-center bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-bold py-4 rounded-full shadow-soft-md hover:shadow-soft-lg hover:-translate-y-0.5 transition-all duration-300 no-underline text-sm">
                                Checkout ({{ $checkedCount }} Produk)
                            </a>
                        @else
                            <button class="w-full flex items-center justify-center bg-slate-100 text-slate-400 font-bold py-4 rounded-full border-0 cursor-not-allowed text-sm" disabled>
                                Pilih Produk Dahulu
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
