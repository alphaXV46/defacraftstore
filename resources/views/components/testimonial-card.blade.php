@props(['text', 'initials', 'name', 'location'])

<div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-xl p-8 text-white h-full flex flex-col justify-between">
    <div class="text-lg leading-relaxed mb-6 italic text-slate-100">
        "{{ $text }}"
    </div>
    <div class="flex items-center gap-4">
        <div class="w-14 h-14 rounded-full bg-gradient-brand flex items-center justify-center font-display font-black text-xl text-dark shadow-sm">
            {{ $initials }}
        </div>
        <div>
            <h5 class="text-white font-bold mb-0.5 text-base">{{ $name }}</h5>
            <p class="text-white/70 text-sm mb-0">{{ $location }}</p>
        </div>
    </div>
</div>