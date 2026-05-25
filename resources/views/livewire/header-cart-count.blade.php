<a href="{{ route('keranjang.index') }}" class="flex items-center justify-center text-gray-655 hover:text-indigo-605 hover:bg-indigo-50/50 p-2.5 rounded-xl transition-all duration-300 {{ request()->routeIs('keranjang.index') ? 'text-indigo-600 bg-indigo-50/50' : '' }}" aria-label="Keranjang Belanja" wire:navigate>
    <div class="relative flex items-center">
        <x-heroicon-o-shopping-cart class="w-5 h-5" />
        @if($cartCount > 0)
            <span class="absolute -top-3.5 -right-3 bg-gradient-to-r from-red-500 to-danger text-white text-[10px] font-bold w-5 h-5 rounded-full flex items-center justify-center shadow-soft-sm border-2 border-white">{{ $cartCount }}</span>
        @endif
    </div>
</a>
