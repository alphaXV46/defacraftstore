<footer class="relative bg-gradient-to-br from-[#0f172a] via-[#1e293b] to-[#0f172a] text-white overflow-hidden py-0 mt-20 font-sans">
    <!-- Background Floating Shapes -->
    <div class="absolute inset-0 pointer-events-none z-1">
        <div class="absolute w-[200px] h-[200px] top-[20%] left-[10%] bg-gradient-to-tr from-indigo-500/10 to-transparent rounded-full blur-[40px] animate-bounce-soft"></div>
        <div class="absolute w-[150px] h-[150px] top-[60%] right-[15%] bg-gradient-to-tr from-cyan-500/10 to-transparent rounded-full blur-[40px] animate-bounce-soft [animation-delay:2s]"></div>
        <div class="absolute w-[100px] h-[100px] bottom-[20%] left-[20%] bg-gradient-to-tr from-amber-500/10 to-transparent rounded-full blur-[40px] animate-bounce-soft [animation-delay:4s]"></div>
    </div>
    
    <!-- Main Footer Content -->
    <div class="relative z-10 max-w-[1400px] mx-auto px-6 sm:px-8 lg:px-12 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 mb-16">
            <!-- Brand Section -->
            <div class="lg:col-span-4 flex flex-col justify-start">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-14 h-14 bg-gradient-to-br from-indigo-600 to-violet-600 rounded-full flex items-center justify-center text-xl font-extrabold shadow-indigo-500/30 shadow-lg">
                        <span class="font-display font-black text-2xl text-white">D</span>
                    </div>
                    <h2 class="font-display font-extrabold text-3xl bg-gradient-to-r from-violet-400 to-cyan-400 bg-clip-text text-transparent">
                        DefaCraft
                    </h2>
                </div>
                <p class="text-slate-300 leading-relaxed mb-6 text-sm">
                    Dunia Blind Box & Figure Impianmu. Temukan kejutan seru dari seri Bunny, Nanci, Hirono dan Action Figure karakter favoritmu untuk lengkapi ruang estetikmu.
                </p>
                <!-- Social Icons (Using FA brands as they are bundled) -->
                <div class="flex gap-3">
                    <a href="#" class="w-11 h-11 bg-white/10 hover:bg-gradient-to-r hover:from-indigo-600 hover:to-cyan-500 hover:scale-110 hover:-translate-y-1 transition-all duration-300 rounded-full flex items-center justify-center text-white border border-white/10 hover:border-transparent hover:shadow-indigo-500/30 hover:shadow-md" aria-label="Instagram">
                        <i class="fab fa-instagram text-lg"></i>
                    </a>
                    <a href="#" class="w-11 h-11 bg-white/10 hover:bg-gradient-to-r hover:from-indigo-600 hover:to-cyan-500 hover:scale-110 hover:-translate-y-1 transition-all duration-300 rounded-full flex items-center justify-center text-white border border-white/10 hover:border-transparent hover:shadow-indigo-500/30 hover:shadow-md" aria-label="Facebook">
                        <i class="fab fa-facebook text-lg"></i>
                    </a>
                    <a href="#" class="w-11 h-11 bg-white/10 hover:bg-gradient-to-r hover:from-indigo-600 hover:to-cyan-500 hover:scale-110 hover:-translate-y-1 transition-all duration-300 rounded-full flex items-center justify-center text-white border border-white/10 hover:border-transparent hover:shadow-indigo-500/30 hover:shadow-md" aria-label="TikTok">
                        <i class="fab fa-tiktok text-lg"></i>
                    </a>
                    <a href="#" class="w-11 h-11 bg-white/10 hover:bg-gradient-to-r hover:from-indigo-600 hover:to-cyan-500 hover:scale-110 hover:-translate-y-1 transition-all duration-300 rounded-full flex items-center justify-center text-white border border-white/10 hover:border-transparent hover:shadow-indigo-500/30 hover:shadow-md" aria-label="YouTube">
                        <i class="fab fa-youtube text-lg"></i>
                    </a>
                </div>
            </div>

            <!-- Support Section -->
            <div class="lg:col-span-2 flex flex-col justify-start">
                <h3 class="font-display font-bold text-lg text-slate-100 mb-6 relative inline-block after:content-[''] after:absolute after:-bottom-2 after:left-0 after:w-10 after:h-0.5 after:bg-gradient-to-r after:from-indigo-500 after:to-cyan-400 after:rounded">
                    Bantuan
                </h3>
                <ul class="flex flex-col gap-3 list-none p-0 m-0">
                    <li>
                        <a href="{{ route('bantuan.pengembalian') }}" wire:navigate class="group flex items-center gap-1.5 text-slate-300 hover:text-indigo-400 hover:translate-x-1.5 transition-all duration-300 text-sm no-underline">
                            <span class="opacity-0 group-hover:opacity-100 transition-all duration-350 text-indigo-455">→</span>
                            <span>Kebijakan Pengembalian</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('bantuan.cara-pesan') }}" wire:navigate class="group flex items-center gap-1.5 text-slate-300 hover:text-indigo-400 hover:translate-x-1.5 transition-all duration-300 text-sm no-underline">
                            <span class="opacity-0 group-hover:opacity-100 transition-all duration-350 text-indigo-455">→</span>
                            <span>Cara Pemesanan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('bantuan.pengiriman') }}" wire:navigate class="group flex items-center gap-1.5 text-slate-300 hover:text-indigo-400 hover:translate-x-1.5 transition-all duration-300 text-sm no-underline">
                            <span class="opacity-0 group-hover:opacity-100 transition-all duration-350 text-indigo-455">→</span>
                            <span>Pengiriman</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('bantuan.faq') }}" wire:navigate class="group flex items-center gap-1.5 text-slate-300 hover:text-indigo-400 hover:translate-x-1.5 transition-all duration-300 text-sm no-underline">
                            <span class="opacity-0 group-hover:opacity-100 transition-all duration-350 text-indigo-455">→</span>
                            <span>FAQ</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('bantuan.kontak') }}" wire:navigate class="group flex items-center gap-1.5 text-slate-300 hover:text-indigo-400 hover:translate-x-1.5 transition-all duration-300 text-sm no-underline">
                            <span class="opacity-0 group-hover:opacity-100 transition-all duration-350 text-indigo-455">→</span>
                            <span>Kontak Kami</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Legal Section -->
            <div class="lg:col-span-2 flex flex-col justify-start">
                <h3 class="font-display font-bold text-lg text-slate-100 mb-6 relative inline-block after:content-[''] after:absolute after:-bottom-2 after:left-0 after:w-10 after:h-0.5 after:bg-gradient-to-r after:from-indigo-500 after:to-cyan-400 after:rounded">
                    Legal
                </h3>
                <ul class="flex flex-col gap-3 list-none p-0 m-0">
                    <li>
                        <a href="{{ route('bantuan.syarat-ketentuan') }}" wire:navigate class="group flex items-center gap-1.5 text-slate-300 hover:text-indigo-400 hover:translate-x-1.5 transition-all duration-300 text-sm no-underline">
                            <span class="opacity-0 group-hover:opacity-100 transition-all duration-350 text-indigo-455">→</span>
                            <span>Syarat & Ketentuan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('kebijakan-privasi') }}" wire:navigate class="group flex items-center gap-1.5 text-slate-300 hover:text-indigo-400 hover:translate-x-1.5 transition-all duration-300 text-sm no-underline">
                            <span class="opacity-0 group-hover:opacity-100 transition-all duration-350 text-indigo-455">→</span>
                            <span>Kebijakan Privasi</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('bantuan.pengembalian') }}" wire:navigate class="group flex items-center gap-1.5 text-slate-300 hover:text-indigo-400 hover:translate-x-1.5 transition-all duration-300 text-sm no-underline">
                            <span class="opacity-0 group-hover:opacity-100 transition-all duration-350 text-indigo-455">→</span>
                            <span>Kebijakan Refund</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Section -->
            <div class="lg:col-span-4 flex flex-col justify-start">
                <h3 class="font-display font-bold text-lg text-slate-100 mb-6 relative inline-block after:content-[''] after:absolute after:-bottom-2 after:left-0 after:w-10 after:h-0.5 after:bg-gradient-to-r after:from-indigo-500 after:to-cyan-400 after:rounded">
                    Hubungi Kami
                </h3>
                <div class="flex flex-col gap-3 mb-6">
                    <div class="flex items-center gap-3 text-slate-300 text-sm">
                        <x-heroicon-o-map-pin class="w-5 h-5 text-indigo-400 flex-shrink-0" />
                        <span>Bogor, Jawa Barat, Indonesia</span>
                    </div>
                    <div class="flex items-center gap-3 text-slate-300 text-sm break-all">
                        <x-heroicon-o-envelope class="w-5 h-5 text-indigo-400 flex-shrink-0" />
                        <span>dendyfadhlullah46@gmail.com</span>
                    </div>
                    <div class="flex items-center gap-3 text-slate-300 text-sm">
                        <x-heroicon-o-phone class="w-5 h-5 text-indigo-400 flex-shrink-0" />
                        <span>+6285658080575</span>
                    </div>
                    <div class="flex items-center gap-3 text-slate-300 text-sm">
                        <x-heroicon-o-clock class="w-5 h-5 text-indigo-400 flex-shrink-0" />
                        <span>Senin-Sabtu: 09.00-18.00 WIB</span>
                    </div>
                </div>
                <div>
                    <a href="https://wa.me/6285658080575" target="_blank" 
                       class="inline-flex items-center gap-2.5 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-450 hover:to-teal-500 text-white px-6 py-3 rounded-full font-semibold shadow-emerald-500/25 shadow-md hover:shadow-emerald-500/35 hover:-translate-y-1 transition-all duration-300 no-underline text-sm"> 
                        <i class="fab fa-whatsapp text-lg"></i>
                        <span>Chat WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="border-t border-white/10 pt-8 mt-8 text-center flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="text-slate-400 text-sm">
                <p>Copyright &copy; 2025-2026 DefaCraft. All rights reserved.</p>
            </div>
            <div class="flex gap-4 flex-wrap justify-center text-xs">
                <a href="{{ route('bantuan.syarat-ketentuan') }}" wire:navigate class="text-slate-400 hover:text-slate-200 no-underline transition-all">Syarat &amp; Ketentuan</a>
                <span class="text-slate-600">·</span>
                <a href="{{ route('kebijakan-privasi') }}" wire:navigate class="text-slate-400 hover:text-slate-200 no-underline transition-all">Kebijakan Privasi</a>
                <span class="text-slate-600">·</span>
                <a href="{{ route('bantuan.pengembalian') }}" wire:navigate class="text-slate-400 hover:text-slate-200 no-underline transition-all">Kebijakan Refund</a>
            </div>
        </div>
    </div>
</footer>
