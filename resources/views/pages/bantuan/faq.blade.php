@extends('layouts.app')

@section('title', 'FAQ - DefaCraftStore')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl shadow-soft-md border border-slate-100 overflow-hidden">
        <div class="p-6 md:p-10">
            <h2 class="text-3xl font-extrabold font-display text-[#4A3F5C] mb-8">Frequently Asked Questions (FAQ)</h2>
            
            <div x-data="{ active: null }" class="space-y-4">
                <div class="border border-slate-100 rounded-xl overflow-hidden shadow-soft-sm bg-white">
                    <h2>
                        <button @click="active = (active === 1 ? null : 1)" 
                                type="button" 
                                class="w-full flex justify-between items-center text-left font-bold text-slate-800 p-5 hover:bg-slate-50 transition-all duration-300"
                                :class="active === 1 ? 'bg-slate-50/50' : ''">
                            <span>Apakah produk yang dijual 100% original?</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-500 transition-transform duration-300" :class="active === 1 ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </h2>
                    <div x-show="active === 1" 
                         x-collapse 
                         x-cloak
                         class="border-t border-slate-100 p-5 text-slate-500 leading-relaxed bg-white text-sm">
                        Ya, seluruh produk Blind Box, Figure, dan Art Toys di DefaCraftStore dijamin 100% original dan bersumber dari distributor/desainer terpercaya untuk melengkapi koleksi estetik Anda.
                    </div>
                </div>

                <div class="border border-slate-100 rounded-xl overflow-hidden shadow-soft-sm bg-white">
                    <h2>
                        <button @click="active = (active === 2 ? null : 2)" 
                                type="button" 
                                class="w-full flex justify-between items-center text-left font-bold text-slate-800 p-5 hover:bg-slate-50 transition-all duration-300"
                                :class="active === 2 ? 'bg-slate-50/50' : ''">
                            <span>Bagaimana jika saya terlambat membayar pesanan?</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-500 transition-transform duration-300" :class="active === 2 ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </h2>
                    <div x-show="active === 2" 
                         x-collapse 
                         x-cloak
                         class="border-t border-slate-100 p-5 text-slate-500 leading-relaxed bg-white text-sm">
                        Setiap invoice Midtrans memiliki batas kedaluwarsa 24 jam. Jika Anda melewati batas tersebut, sistem akan otomatis membatalkan pesanan (Expired). Anda dipersilakan melakukan proses checkout ulang jika masih ingin membeli.
                    </div>
                </div>

                <div class="border border-slate-100 rounded-xl overflow-hidden shadow-soft-sm bg-white">
                    <h2>
                        <button @click="active = (active === 3 ? null : 3)" 
                                type="button" 
                                class="w-full flex justify-between items-center text-left font-bold text-slate-800 p-5 hover:bg-slate-50 transition-all duration-300"
                                :class="active === 3 ? 'bg-slate-50/50' : ''">
                            <span>Apakah saya bisa melakukan Pre-Order untuk seri langka?</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-500 transition-transform duration-300" :class="active === 3 ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </h2>
                    <div x-show="active === 3" 
                         x-collapse 
                         x-cloak
                         class="border-t border-slate-100 p-5 text-slate-500 leading-relaxed bg-white text-sm">
                        Tentu saja! Jika ada seri Blind Box atau Action Figure langka/tertentu yang tidak ada di katalog, Anda bisa langsung menghubungi kami melalui WhatsApp atau email yang tertera di halaman Kontak Kami untuk request pencarian unit/pre-order khusus.
                    </div>
                </div>

                <div class="border border-slate-100 rounded-xl overflow-hidden shadow-soft-sm bg-white">
                    <h2>
                        <button @click="active = (active === 4 ? null : 4)" 
                                type="button" 
                                class="w-full flex justify-between items-center text-left font-bold text-slate-800 p-5 hover:bg-slate-50 transition-all duration-300"
                                :class="active === 4 ? 'bg-slate-50/50' : ''">
                            <span>Apakah melayani pengiriman ke luar Indonesia?</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-500 transition-transform duration-300" :class="active === 4 ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </h2>
                    <div x-show="active === 4" 
                         x-collapse 
                         x-cloak
                         class="border-t border-slate-100 p-5 text-slate-500 leading-relaxed bg-white text-sm">
                        Saat ini, kami hanya melayani pengiriman domestik (seluruh Indonesia) karena kami menggunakan integrasi logistik lokal (RajaOngkir).
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
