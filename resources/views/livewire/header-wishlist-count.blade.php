<a href="{{ route('wishlist.index') }}" class="flex items-center justify-between px-4 py-2.5 text-sm text-gray-700 hover:bg-indigo-50/50 hover:text-indigo-600 transition-all duration-300 no-underline" wire:navigate>
    <span class="flex items-center gap-3">
        @if($wishlistCount > 0)
            <x-heroicon-s-heart class="w-4 h-4 text-danger" />
        @else
            <x-heroicon-o-heart class="w-4 h-4 text-gray-400" />
        @endif
        <span>Wishlist</span>
    </span>
    @if($wishlistCount > 0)
        <span class="bg-danger text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $wishlistCount }}</span>
    @endif
</a>
