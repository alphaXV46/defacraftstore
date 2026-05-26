<div class="max-w-[1400px] mx-auto px-6 sm:px-8 lg:px-12 py-12">
    @section('title', 'Semua Produk - DefaCraftStore')
    <div class="flex items-center gap-3 mb-8">
        <h1 class="font-display font-extrabold text-4xl text-gray-800 flex items-center gap-3">
            <span>Semua Produk</span>
            <x-heroicon-o-shopping-bag class="w-8 h-8 text-indigo-650" />
        </h1>
    </div>
    
    <!-- Filter & Search Section -->
    <div class="mb-10 bg-slate-50/55 p-6 rounded-2xl border border-gray-100/80">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 m-0">
            <!-- Search Input -->
            <div class="md:col-span-6">
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search" 
                    class="w-full px-5 py-3 border border-gray-200/80 rounded-xl outline-none focus:border-brand focus:ring-4 focus:ring-brand/10 transition-all duration-300 text-sm bg-white text-dark" 
                    placeholder="Cari produk lucu dan unik..." 
                >
            </div>
            
            <!-- Category Select -->
            <div class="md:col-span-4">
                <select wire:model.live="kategori" class="w-full px-5 py-3 border border-gray-200/80 rounded-xl outline-none focus:border-brand focus:ring-4 focus:ring-brand/10 transition-all duration-300 text-sm bg-white text-gray-700 cursor-pointer">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id }}">
                            {{ $kat->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Reset Button -->
            <div class="md:col-span-2">
                @if($search != '' || $kategori != '')
                    <button 
                        type="button" 
                        wire:click="$set('search', ''); $set('kategori', '');"
                        class="w-full py-3.5 rounded-xl text-sm font-bold bg-indigo-50 hover:bg-indigo-100 text-indigo-650 border border-indigo-100 transition-all duration-250 cursor-pointer"
                    >
                        Reset Filter
                    </button>
                @else
                    <button 
                        type="button" 
                        disabled 
                        class="w-full py-3.5 rounded-xl text-sm font-bold bg-gray-50 text-gray-400 cursor-not-allowed border border-gray-100"
                    >
                        Filter
                    </button>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Daftar Produk -->
    @if($produk->isEmpty())
        <div class="max-w-md mx-auto text-center p-8 bg-amber-50/50 rounded-xl border border-amber-100 text-amber-800 font-medium">
            Tidak ada produk yang ditemukan.
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($produk as $index => $item)
                <div>
                    @include('partials.product-card', ['item' => $item, 'index' => $index])
                </div>
            @endforeach
        </div>
    @endif
</div>
