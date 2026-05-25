@props(['icon', 'title', 'desc'])

<div class="text-center p-8 bg-white rounded-xl border border-gray-100/50 shadow-soft-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-soft-lg">
    <div class="w-20 h-20 mx-auto mb-6 bg-gradient-brand rounded-xl flex items-center justify-center text-4xl text-dark transition-all duration-300">
        @if(str_starts_with($icon, 'fa-') || str_starts_with($icon, 'fas '))
            <i class="{{ $icon }}"></i>
        @else
            {!! $icon !!}
        @endif
    </div>
    <h4 class="font-display font-bold text-lg text-dark mb-3">{{ $title }}</h4>
    <p class="text-slate-550 text-sm leading-relaxed">{{ $desc }}</p>
</div>