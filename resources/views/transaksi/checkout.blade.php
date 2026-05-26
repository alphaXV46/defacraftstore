@extends('layouts.app')

@section('title', 'Checkout - DefaCraftStore')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
    .custom-div-icon { font-size: 30px; display: flex; align-items: center; justify-content: center; background: none; border: none; }
    #map {
        height: 400px;
        width: 100%;
        border-radius: 12px;
        z-index: 1;
    }
    .destination-item {
        padding: 10px 12px;
        cursor: pointer;
        border-bottom: 1px solid #f1f5f9;
        font-size: .875rem;
        transition: background .15s;
    }
    .destination-item:hover {
        background: #fefbeb;
    }
    .destination-item:last-child {
        border-bottom: none;
    }
    .payment-card {
        transition: all .2s ease;
        border: 2px solid #e2e8f0;
        cursor: pointer;
    }
    .payment-card:hover {
        border-color: #eab308;
        background-color: #fffbeb;
    }
    .btn-check {
        position: absolute;
        clip: rect(0,0,0,0);
        pointer-events: none;
    }
    .btn-check:checked + .payment-card {
        background: linear-gradient(135deg, #eab308, #ca8a04);
        color: #fff;
        border-color: #eab308;
    }
    .btn-check:checked + .payment-card small {
        color: rgba(255, 255, 255, .85);
    }
    .kurir-card {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        cursor: pointer;
        transition: all .2s ease;
        background: #fff;
        height: 100%;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .kurir-card:hover {
        border-color: #eab308;
        background: #fffbeb;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(234, 179, 8, .15);
    }
    .kurir-card.selected {
        border-color: #eab308;
        background: linear-gradient(135deg, #eab308, #ca8a04);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(234, 179, 8, .3);
    }
    .kurir-card.selected .kurir-card__price {
        color: #fff;
    }
    .kurir-card.selected .kurir-card__etd {
        color: rgba(255, 255, 255, .85);
    }
    .kurir-card.selected .kurir-card__badge {
        background: rgba(255, 255, 255, .25);
        color: #fff;
    }
    .kurir-card__header {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .kurir-card__badge {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .5px;
        background: #fef3c7;
        color: #92400e;
    }
    .kurir-card__service {
        font-weight: 600;
        font-size: .85rem;
        color: #374151;
    }
    .kurir-card.selected .kurir-card__service {
        color: #fff;
    }
    .kurir-card__price {
        font-size: 1.1rem;
        font-weight: 800;
        color: #eab308;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .kurir-card__etd {
        font-size: .75rem;
        color: #6b7280;
    }
    #kurirExpandBtn {
        border-radius: 20px;
        padding: 6px 20px;
        font-size: .8rem;
        font-weight: 600;
        transition: all .2s ease;
    }
    #kurirExpandBtn:hover {
        background: #f3f4f6;
    }
    #kurirMore {
        animation: kurirSlideIn .3s ease;
    }
    @keyframes kurirSlideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush

@section('content')
<div class="min-h-[60vh] py-8 md:py-16 bg-slate-50/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-slate-800 flex items-center gap-3 mb-8 font-display relative pb-3 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-16 after:h-1 after:bg-gradient-to-r after:from-amber-200 after:via-amber-500 after:to-yellow-400 after:rounded-full">
            <x-heroicon-o-cube class="w-8 h-8 text-amber-500 animate-pulse" />
            Checkout
        </h1>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            {{-- KOLOM KIRI --}}
            <div class="lg:col-span-8 space-y-6">
                <form action="{{ route('transaksi.store') }}" method="POST" id="checkoutForm">
                    @csrf

                    {{-- Hidden fields --}}
                    <input type="hidden" name="destination_id" id="input_destination_id">
                    <input type="hidden" name="city_name" id="input_city_name">
                    <input type="hidden" name="kurir" id="input_kurir">
                    <input type="hidden" name="layanan_kurir" id="input_layanan_kurir">
                    <input type="hidden" name="estimasi" id="input_estimasi">
                    <input type="hidden" name="ongkir" id="input_ongkir" value="0">
                    <input type="hidden" name="latitude" id="input_latitude">
                    <input type="hidden" name="longitude" id="input_longitude">

                    {{-- DATA PEMBELI --}}
                    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm p-6 md:p-8 space-y-5 mb-6">
                        <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2 pb-3 border-b border-slate-100 font-display">
                            <x-heroicon-o-user class="w-5 h-5 text-amber-500" /> 
                            Data Pembeli
                        </h2>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input type="text" name="nama_pembeli"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all placeholder:text-slate-400 text-slate-700 bg-slate-50/30 @error('nama_pembeli') border-rose-500 focus:border-rose-500 focus:ring-rose-500 @enderror"
                                   value="{{ old('nama_pembeli', auth()->user()->name) }}" required>
                            @error('nama_pembeli')
                                <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nomor WhatsApp <span class="text-rose-500">*</span></label>
                            <input type="text" name="nomor_wa"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all placeholder:text-slate-400 text-slate-700 bg-slate-50/30 @error('nomor_wa') border-rose-500 focus:border-rose-500 focus:ring-rose-500 @enderror"
                                   value="{{ old('nomor_wa') }}"
                                   placeholder="08xxxxxxxxxx" required>
                            @error('nomor_wa')
                                <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Catatan (opsional)</label>
                            <textarea name="catatan" rows="2" 
                                      class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all placeholder:text-slate-400 text-slate-700 bg-slate-50/30"
                                      placeholder="Contoh: Tolong dibungkus rapi">{{ old('catatan') }}</textarea>
                        </div>
                    </div>

                    {{-- ALAMAT PENGIRIMAN --}}
                    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm p-6 md:p-8 space-y-5 mb-6">
                        <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2 pb-3 border-b border-slate-100 font-display">
                            <x-heroicon-o-map-pin class="w-5 h-5 text-amber-500" />
                            Alamat Pengiriman
                        </h2>

                        {{-- Tombol peta --}}
                        <button type="button" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border-2 border-amber-500 text-amber-500 hover:bg-gradient-to-r hover:from-amber-500 hover:to-yellow-500 hover:text-white hover:border-transparent font-semibold shadow-soft-sm transition-all duration-300"
                                data-bs-toggle="modal" data-bs-target="#mapModal">
                            <x-heroicon-o-map class="w-5 h-5" /> Pilih Lokasi dari Peta
                        </button>

                        {{-- Search kecamatan --}}
                        <div class="relative">
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Cari Kecamatan / Kelurahan <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <input type="text" id="destinationSearch"
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all placeholder:text-slate-400 text-slate-700 bg-slate-50/30"
                                       placeholder="Ketik nama kecamatan... (min 3 huruf)"
                                       autocomplete="off">
                                <div id="destinationDropdown"
                                     class="absolute left-0 right-0 bg-white border border-slate-200 rounded-xl shadow-lg mt-1 max-h-60 overflow-y-auto hidden"
                                     style="z-index:99999;">
                                </div>
                            </div>
                            <div id="destinationSelected" class="mt-3 p-3 bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-xl text-sm hidden">
                                <span class="flex items-center gap-2">
                                    <x-heroicon-o-check-circle class="w-5 h-5 text-emerald-600 flex-shrink-0" />
                                    <span><strong>Terpilih:</strong> <span id="destinationSelectedText"></span></span>
                                </span>
                            </div>
                        </div>

                        {{-- Alamat lengkap --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Lengkap <span class="text-rose-500">*</span></label>
                            <textarea name="alamat" id="input_alamat" rows="3"
                                      class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all placeholder:text-slate-400 text-slate-700 bg-slate-50/30 @error('alamat') border-rose-500 focus:border-rose-500 focus:ring-rose-500 @enderror"
                                      placeholder="Nama jalan, nomor rumah, RT/RW"
                                      required>{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Preview dari peta --}}
                        <div id="mapAddressPreview" class="p-3 bg-blue-50 border border-blue-100 text-blue-800 rounded-xl text-sm hidden">
                            <span class="flex items-start gap-2">
                                <x-heroicon-o-map-pin class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" />
                                <span id="mapAddressText"></span>
                            </span>
                        </div>
                    </div>

                    {{-- PILIH KURIR (Progressive Disclosure) --}}
                    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm p-6 md:p-8 space-y-5 hidden mb-6" id="kurirSection">
                        <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2 pb-3 border-b border-slate-100 font-display">
                            <x-heroicon-o-truck class="w-5 h-5 text-amber-500" />
                            Pilih Kurir & Ongkos Kirim
                        </h2>

                        <div id="ongkirLoading" class="hidden text-center py-6">
                            <div class="animate-spin inline-block w-8 h-8 border-4 border-amber-500 border-t-transparent rounded-full" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                            <p class="mt-2 text-slate-500 text-sm">Menghitung ongkir dari 3 kurir...</p>
                        </div>

                        {{-- Opsi termurah per kurir (selalu terlihat) --}}
                        <div id="kurirCheapest" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>

                        {{-- Tombol expand --}}
                        <div id="kurirExpandWrapper" class="text-center mt-4 hidden">
                            <button type="button" class="inline-flex items-center gap-2 px-4 py-2 border border-slate-200 rounded-full text-sm font-semibold text-slate-600 hover:bg-slate-50 transition" id="kurirExpandBtn" onclick="toggleMoreCouriers()">
                                <span id="expandIcon">▼</span> Lihat lebih banyak opsi
                            </button>
                        </div>

                        {{-- Opsi tambahan (hidden by default) --}}
                        <div id="kurirMore" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-4 hidden"></div>
                    </div>

                    {{-- METODE PEMBAYARAN --}}
                    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm p-6 md:p-8 space-y-5 mb-6">
                        <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2 pb-3 border-b border-slate-100 font-display">
                            <x-heroicon-o-credit-card class="w-5 h-5 text-amber-500" />
                            Metode Pembayaran
                        </h2>

                        @error('metode_pembayaran')
                            <div class="p-3 bg-rose-50 border border-rose-100 text-rose-800 rounded-xl text-sm mb-4">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="relative">
                                <input type="radio" class="btn-check" name="metode_pembayaran"
                                       id="pay_qris" value="QRIS"
                                       {{ old('metode_pembayaran', 'QRIS') == 'QRIS' ? 'checked' : '' }}>
                                <label class="payment-card flex flex-col justify-between p-4 rounded-xl w-full h-full min-h-[100px]" for="pay_qris">
                                    <span class="font-bold text-slate-700 flex items-center gap-2">
                                        <x-heroicon-o-phone class="w-5 h-5 text-amber-500" /> QRIS / E-Wallet
                                    </span>
                                    <small class="text-slate-500 mt-2">GoPay, OVO, ShopeePay, DANA</small>
                                </label>
                            </div>
                            
                            <div class="relative">
                                <input type="radio" class="btn-check" name="metode_pembayaran"
                                       id="pay_va" value="VA"
                                       {{ old('metode_pembayaran') == 'VA' ? 'checked' : '' }}>
                                <label class="payment-card flex flex-col justify-between p-4 rounded-xl w-full h-full min-h-[100px]" for="pay_va">
                                    <span class="font-bold text-slate-700 flex items-center gap-2">
                                        <x-heroicon-o-building-library class="w-5 h-5 text-amber-500" /> Virtual Account
                                    </span>
                                    <small class="text-slate-500 mt-2">BCA, BNI, BRI, Mandiri</small>
                                </label>
                            </div>
                            
                            <div class="relative">
                                <input type="radio" class="btn-check" name="metode_pembayaran"
                                       id="pay_cc" value="CC"
                                       {{ old('metode_pembayaran') == 'CC' ? 'checked' : '' }}>
                                <label class="payment-card flex flex-col justify-between p-4 rounded-xl w-full h-full min-h-[100px]" for="pay_cc">
                                    <span class="font-bold text-slate-700 flex items-center gap-2">
                                        <x-heroicon-o-credit-card class="w-5 h-5 text-amber-500" /> Kartu Kredit / Debit
                                    </span>
                                    <small class="text-slate-500 mt-2">Visa, Mastercard</small>
                                </label>
                            </div>
                            
                            <div class="relative">
                                <input type="radio" class="btn-check" name="metode_pembayaran"
                                       id="pay_cod" value="COD"
                                       {{ old('metode_pembayaran') == 'COD' ? 'checked' : '' }}>
                                <label class="payment-card flex flex-col justify-between p-4 rounded-xl w-full h-full min-h-[100px]" for="pay_cod">
                                    <span class="font-bold text-slate-700 flex items-center gap-2">
                                        <x-heroicon-o-banknotes class="w-5 h-5 text-amber-500" /> COD
                                    </span>
                                    <small class="text-slate-500 mt-2">Bayar tunai saat barang sampai</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- SUBMIT --}}
                    <div>
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 rounded-2xl bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600 text-white font-extrabold text-lg shadow-lg hover:shadow-brand transition-all duration-300">
                            <x-heroicon-o-paper-airplane class="w-5 h-5 transform rotate-45 -mt-0.5" /> Buat Pesanan Sekarang
                        </button>
                    </div>

                </form>
            </div>

            {{-- KOLOM KANAN: RINGKASAN --}}
            <div class="lg:col-span-4 lg:sticky lg:top-24">
                <div class="bg-white border border-slate-100 rounded-2xl shadow-sm p-6 md:p-8 space-y-6">
                    <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2 pb-3 border-b border-slate-100 font-display">
                        <x-heroicon-o-document-text class="w-5 h-5 text-amber-500" />
                        Ringkasan Pesanan
                    </h2>

                    <div class="space-y-4 max-h-[300px] overflow-y-auto pr-1">
                        @foreach($keranjang as $item)
                        <div class="flex justify-between items-start gap-4 text-sm">
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-slate-800 truncate" title="{{ $item->produk->nama }}">
                                    {{ $item->produk->nama }}
                                </p>
                                <p class="text-slate-500 text-xs mt-0.5">Jumlah: x{{ $item->jumlah }}</p>
                            </div>
                            <span class="font-semibold text-slate-800 whitespace-nowrap">
                                Rp {{ number_format($item->produk->harga * $item->jumlah, 0, ',', '.') }}
                            </span>
                        </div>
                        @endforeach
                    </div>

                    <div class="border-t border-slate-100 pt-4 space-y-3 text-sm">
                        <div class="flex justify-between text-slate-600">
                            <span>Subtotal</span>
                            <span class="font-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex justify-between text-slate-600 hidden" id="ongkirRow">
                            <span id="ongkirLabel">Ongkos Kirim</span>
                            <span id="summaryOngkir" class="font-semibold text-rose-500">-</span>
                        </div>

                        <div class="border-t border-slate-100 pt-4 flex justify-between items-center">
                            <span class="font-bold text-slate-800 text-base">Total Bayar</span>
                            <span class="font-extrabold text-xl text-amber-600" id="summaryTotal">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <div id="estimasiInfo" class="p-3 bg-blue-50 border border-blue-100 text-blue-800 rounded-xl text-xs hidden flex items-center gap-2 animate-slide-up">
                        <x-heroicon-o-truck class="w-5 h-5 text-blue-600 flex-shrink-0" />
                        <span id="estimasiText"></span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- MODAL PETA --}}
<div class="modal fade" id="mapModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content !border-0 !rounded-2xl !shadow-soft-2xl">
            <div class="modal-header !border-b !border-slate-100 !px-6 !py-4 flex justify-between items-center">
                <h5 class="modal-title text-slate-800 font-bold text-lg flex items-center gap-2">
                    <x-heroicon-o-map class="w-5 h-5 text-amber-500 animate-pulse" />
                    Pilih Lokasi Pengiriman
                </h5>
                <button type="button" class="text-slate-400 hover:text-slate-600 transition" data-bs-dismiss="modal">
                    <x-heroicon-o-x-mark class="w-6 h-6" />
                </button>
            </div>
            <div class="modal-body !p-6">
                <div class="flex flex-col sm:flex-row gap-2 mb-4">
                    <input type="text" id="mapSearch" class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all placeholder:text-slate-400 text-slate-700 bg-slate-50/30 text-sm"
                           placeholder="Cari alamat...">
                    <div class="flex gap-2">
                        <button class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm transition shadow-soft-sm" type="button" onclick="searchMapAddress()">
                            <x-heroicon-o-magnifying-glass class="w-4 h-4" /> Cari
                        </button>
                        <button class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-600 font-semibold text-sm transition shadow-soft-sm" type="button" onclick="getMyLocation()">
                            <x-heroicon-o-map-pin class="w-4 h-4" /> Lokasi Saya
                        </button>
                    </div>
                </div>
                
                <div id="map"></div>
                
                {{-- Detail Alamat Terdeteksi (Gaya User) --}}
                <div class="mt-4 p-4 border border-slate-100 rounded-xl bg-slate-50/50" id="detailedAddressBox" style="display:none;">
                    <h6 class="font-bold text-slate-800 text-sm mb-3 flex items-center gap-1.5">
                        <x-heroicon-o-map-pin class="w-4 h-4 text-amber-500" /> Detail Lokasi Terdeteksi
                    </h6>
                    <div class="grid grid-cols-2 gap-3 mb-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">No. Rumah / Blok</label>
                            <input type="text" id="map_house_number" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none text-xs text-slate-700 bg-white" placeholder="-">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Jalan / Gang</label>
                            <input type="text" id="map_road" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none text-xs text-slate-700 bg-white" placeholder="-">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">Kelurahan / Desa</label>
                            <input type="text" id="map_village" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none text-xs text-slate-700 bg-white" placeholder="-">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 mb-1">RT / RW</label>
                            <input type="text" id="map_rtrw" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none text-xs text-slate-700 bg-white" placeholder="Isi manual">
                        </div>
                    </div>
                    <div class="mt-2">
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Alamat Lengkap Preview</label>
                        <textarea id="map_full_address_preview" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none text-xs text-slate-750 bg-slate-100/50" rows="2" readonly></textarea>
                        <span id="mapLoadingText" class="text-slate-400 text-[10px] mt-1 hidden items-center gap-1">
                            <span class="animate-spin inline-block w-3 h-3 border-2 border-slate-400 border-t-transparent rounded-full"></span>
                            Mencari detail alamat...
                        </span>
                    </div>
                </div>
            </div>
            <div class="modal-footer !border-t !border-slate-100 !px-6 !py-4 flex justify-end gap-3">
                <button type="button" class="px-4 py-2 border border-slate-200 rounded-xl text-sm font-semibold text-slate-655 hover:bg-slate-50 transition" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-amber-500 text-white font-semibold text-sm transition shadow-soft-sm" id="confirmLocationBtn"
                        onclick="confirmLocation()" disabled>
                    <x-heroicon-o-check-circle class="w-4 h-4" /> Gunakan Lokasi Ini
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script data-navigate-once>
document.addEventListener('livewire:navigated', function() {
    if (!document.getElementById('map')) return;
// ============================================
// KONSTANTA & CONFIG
// ============================================
const SUBTOTAL           = {{ $subtotal }};
const DEBOUNCE_SEARCH    = 800;
const DEBOUNCE_ONGKIR    = 500;
const MIN_SEARCH_CHARS   = 3;
const DEFAULT_WEIGHT     = 1000;

// LOKASI TOKO (Bogor)
const STORE_LATLNG       = [-6.5971, 106.8060];
const STORE_NAME         = "DefaCraftStore Main Hub";
// ============================================
// STATE GLOBAL
// ============================================
let selectedOngkir           = 0;
let map                      = null;
let marker                   = null;
let selectedLatLng           = null;
let selectedAddress          = null;
let searchTimeout            = null;
let isSelectingDestination   = false;
let lastSearchKeyword        = '';
let lastCalculatedId         = '';
let lastCalculatedWeight     = 0;
let lastDestinationId        = '';
let calculateFetchId         = 0;

// ============================================
// UTILITY: DEBOUNCE
// ============================================
function debounce(fn, delay) {
    let timer = null;
    return function(...args) {
        clearTimeout(timer);
        timer = setTimeout(() => fn.apply(this, args), delay);
    };
}

// ============================================
// ALAMAT TERSIMPAN
// ============================================
document.getElementById('simpanAlamat')?.addEventListener('change', function() {
    document.getElementById('labelAlamatBox').style.display = this.checked ? 'block' : 'none';
});

window.useSavedAddress = function(id, nama, wa, alamat, destinationId, cityName) {
    document.querySelectorAll('.saved-address-card').forEach(c => {
        c.classList.remove('border-amber-500', 'bg-amber-50/50');
    });
    event.currentTarget.classList.add('border-amber-500', 'bg-amber-50/50');

    document.querySelector('[name="nama_pembeli"]').value  = nama;
    document.querySelector('[name="nomor_wa"]').value      = wa;
    document.getElementById('input_alamat').value          = alamat;
    document.getElementById('input_destination_id').value  = destinationId;
    document.getElementById('input_city_name').value       = cityName;
    document.getElementById('destinationSearch').value     = cityName;
    document.getElementById('destinationSelectedText').textContent = cityName;
    document.getElementById('destinationSelected').style.display  = 'block';
    document.getElementById('mapAddressPreview').style.display    = 'none';

    if (destinationId && String(destinationId) !== lastDestinationId) {
        lastDestinationId = String(destinationId);
        debouncedCalculate(String(destinationId), DEFAULT_WEIGHT);
    }
}

// ============================================
// PETA (LEAFLET)
// ============================================
document.getElementById('mapModal')?.addEventListener('shown.bs.modal', function () {
    const centerLatLng = selectedLatLng || STORE_LATLNG;
    const zoomLevel = selectedLatLng ? 18 : 19;

    if (!map) {
        map = L.map('map').setView(centerLatLng, zoomLevel);
        
        // Define separate instances of Esri satellite tile layers to avoid shared layer instance conflicts
        const esriSatelliteBase = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 22,
            maxNativeZoom: 19,
            attribution: 'Tiles &copy; Esri'
        });

        const esriSatellitePure = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 22,
            maxNativeZoom: 19,
            attribution: 'Tiles &copy; Esri'
        });

        const cartoLabels = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_only_labels/{z}/{x}/{y}{r}.png', {
            maxZoom: 22,
            maxNativeZoom: 19,
            attribution: '&copy; OpenStreetMap'
        });

        const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 22,
            maxNativeZoom: 19,
            minZoom: 5,
            attribution: '© OpenStreetMap contributors'
        });

        // Add Hybrid (Esri Satellite + Labels) by default
        esriSatelliteBase.addTo(map);
        cartoLabels.addTo(map);

        // Control Layer
        const baseMaps = {
            "Satelit + Label (Hybrid)": L.layerGroup([esriSatelliteBase, cartoLabels]),
            "OpenStreetMap (Jalan)": osmLayer,
            "Satelit Murni": esriSatellitePure
        };
        L.control.layers(baseMaps).addTo(map);

        // Custom Icons
        const StoreIcon = L.divIcon({
            html: '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7 text-amber-600 bg-white rounded-full p-1 shadow-md border border-amber-500"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" /></svg>',
            className: 'custom-div-icon',
            iconSize: [30, 30],
            iconAnchor: [15, 15]
        });

        // Tambah marker Toko
        L.marker(STORE_LATLNG, { icon: StoreIcon })
            .addTo(map)
            .bindPopup(`<strong>${STORE_NAME}</strong><br>Lokasi Pengiriman Kami`);

        if (selectedLatLng) {
            placeMarker(selectedLatLng);
        }

        map.on('click', function(e) {
            placeMarker(e.latlng);
            reverseGeocode(e.latlng.lat, e.latlng.lng);
        });

        // Fix Leaflet container recalculation bug inside Bootstrap Modal
        setTimeout(() => {
            map.invalidateSize();
        }, 500);
    } else {
        map.setView(centerLatLng, zoomLevel);
        if (selectedLatLng && !map.hasLayer(marker)) {
            placeMarker(selectedLatLng);
        }
        setTimeout(() => map.invalidateSize(), 300);
    }
});

function placeMarker(latlng) {
    if (marker) map.removeLayer(marker);
    const HomeIcon = L.divIcon({
        html: '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-rose-500 drop-shadow-md"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>',
        className: 'custom-div-icon',
        iconSize: [30, 30],
        iconAnchor: [15, 30]
    });

    marker = L.marker(latlng, { draggable: true, icon: HomeIcon }).addTo(map);
    selectedLatLng = latlng;

    marker.on('dragend', function(e) {
        const pos = e.target.getLatLng();
        reverseGeocode(pos.lat, pos.lng);
    });
}

async function reverseGeocode(lat, lng) {
    const loadingText = document.getElementById('mapLoadingText');
    if (loadingText) {
        loadingText.classList.remove('hidden');
        loadingText.classList.add('flex');
    }

    try {
        // Tambahkan &zoom=18 dan &accept-language=id agar data sedetail mungkin dan dalam Bahasa Indonesia
        const res  = await fetch(
            `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}&addressdetails=1&zoom=18&accept-language=id`,
            { headers: { 'User-Agent': 'DefaCraftStore-App' } }
        );
        const data = await res.json();

        if (loadingText) {
            loadingText.classList.remove('flex');
            loadingText.classList.add('hidden');
        }

        if (data?.address) {
            selectedAddress = data;
            const addr = data.address;

            // Isi field detail (Sesuai Request User - Diperluas Maksimal)
            // Mengecek berbagai kemungkinan field 'Blok' atau 'Nomor' di data OSM
            document.getElementById('map_house_number').value = 
                addr.house_number || addr.house_name || addr.residential || addr.block || addr.block_number || addr['addr:block_number'] || '-';
            
            document.getElementById('map_road').value = 
                addr.road || addr.path || addr.pedestrian || addr.cycleway || addr.suburb || '-';
            
            document.getElementById('map_village').value = 
                addr.village || addr.hamlet || addr.neighbourhood || addr.subdistrict || addr.allotments || '-';
            
            // RT/RW seringkali ada di field 'quarter' atau 'neighbourhood' pada beberapa data OSM di Indonesia
            document.getElementById('map_rtrw').value         = addr.quarter || '';

            // Update Preview Alamat Lengkap menggunakan helper agar rapi & Bahasa Indonesia
            document.getElementById('map_full_address_preview').value = buildStandardAddress(
                addr,
                document.getElementById('map_house_number').value,
                document.getElementById('map_road').value,
                document.getElementById('map_village').value,
                document.getElementById('map_rtrw').value
            );

            document.getElementById('detailedAddressBox').style.display = 'block';
            document.getElementById('confirmLocationBtn').disabled       = false;
            
            const popupContent = `<b>Lokasi Terdeteksi:</b><br>${addr.road || 'Jalan Terdeteksi'}<br>No/Blok: ${addr.house_number || addr.residential || '-'}`;
            marker.bindPopup(popupContent).openPopup();
        }
    } catch(e) {
        if (loadingText) {
            loadingText.classList.remove('flex');
            loadingText.classList.add('hidden');
        }
        console.warn('Reverse geocode error:', e.message);
    }
}

window.searchMapAddress = async function() {
    const query = document.getElementById('mapSearch')?.value.trim();
    if (!query) return;

    try {
        // Tambahkan viewbox & bounded untuk memprioritaskan area Bogor / Jawa Barat
        // Koordinat bounding box kasar area Jabodetabek/Bogor (106.4, -7.0) to (107.2, -6.1)
        const bboxParams = '&viewbox=106.4,-7.0,107.2,-6.1&bounded=1';
        const res     = await fetch(
            `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&countrycodes=id&limit=3&addressdetails=1${bboxParams}`,
            { headers: { 'Accept-Language': 'id' } }
        );
        const results = await res.json();

        // Pengecekan: filter agar tidak nyasar ke Garut dsb
        const validResult = results.find(r => r.display_name.toLowerCase().includes('bogor') || r.display_name.toLowerCase().includes('jawa barat')) || results[0];

        if (validResult) {
            const latlng = L.latLng(parseFloat(validResult.lat), parseFloat(validResult.lon));
            map.setView(latlng, 16);
            placeMarker(latlng);
            reverseGeocode(validResult.lat, validResult.lon);
        } else {
            Swal.fire({ icon: 'warning', title: 'Tidak Ditemukan', text: 'Alamat tidak ditemukan di sekitar area tujuan.', confirmButtonColor: '#EAB308' });
        }
    } catch(e) {
        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal mencari alamat. Periksa koneksi.', confirmButtonColor: '#EAB308' });
        console.warn('Search map error:', e.message);
    }
}

window.getMyLocation = function() {
    // Jalankan pengecekan HTTPS / secure origin untuk memberikan feedback yang akurat ke user
    if (window.location.protocol !== 'https:' && window.location.hostname !== 'localhost' && window.location.hostname !== '127.0.0.1') {
        Swal.fire({
            icon: 'warning',
            title: 'Koneksi Tidak Aman (HTTP)',
            text: 'Fitur "Lokasi Saya" diblokir oleh browser karena situs tidak menggunakan koneksi aman HTTPS. Silakan gunakan kolom pencarian alamat atau akses situs via HTTPS/localhost.',
            confirmButtonColor: '#EAB308'
        });
        return;
    }

    if (!navigator.geolocation) {
        Swal.fire({ 
            icon: 'warning', 
            title: 'Tidak Didukung', 
            text: 'Browser Anda tidak mendukung fitur pendeteksi lokasi (Geolocation).', 
            confirmButtonColor: '#EAB308' 
        });
        return;
    }

    // Tampilkan loading spinner premium agar user tahu sistem sedang mencari lokasi mereka
    Swal.fire({
        title: 'Mencari Lokasi Anda...',
        text: 'Mohon tunggu sebentar, sistem sedang melacak koordinat Anda.',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    navigator.geolocation.getCurrentPosition(
        pos => {
            Swal.close();
            const latlng = L.latLng(pos.coords.latitude, pos.coords.longitude);
            if (map) {
                map.setView(latlng, 19);
                placeMarker(latlng);
                reverseGeocode(pos.coords.latitude, pos.coords.longitude);
            }
        },
        err => {
            Swal.close();
            let errMsg = 'Tidak dapat mengakses lokasi Anda. Pastikan izin lokasi telah diberikan.';
            if (err.code === 1) { // PERMISSION_DENIED
                errMsg = 'Izin akses lokasi ditolak. Silakan aktifkan izin lokasi untuk situs ini pada pengaturan browser Anda.';
            } else if (err.code === 3) { // TIMEOUT
                errMsg = 'Waktu pencarian lokasi habis (Timeout). Silakan coba lagi atau gunakan fitur pencarian alamat.';
            } else if (err.code === 2) { // POSITION_UNAVAILABLE
                errMsg = 'Informasi lokasi tidak tersedia di perangkat Anda saat ini.';
            }
            
            Swal.fire({ 
                icon: 'error', 
                title: 'Pelacakan Gagal', 
                text: errMsg, 
                confirmButtonColor: '#EAB308' 
            });
        },
        {
            enableHighAccuracy: false, // Set false agar respon instan via Wi-Fi/IP dan tidak memicu timeout GPS di desktop/laptop
            timeout: 12000,           // Sedikit diperpanjang untuk toleransi koneksi lambat
            maximumAge: 10000         // Izinkan menggunakan cache lokasi 10 detik terakhir untuk respons cepat
        }
    );
}

document.getElementById('mapSearch')?.addEventListener('keypress', e => {
    if (e.key === 'Enter') {
        e.preventDefault();
        searchMapAddress();
    }
});

// Helper: Membangun alamat standar Indonesia (Spesifik -> Umum)
function buildStandardAddress(addr, hNo, road, village, rtrw) {
    const cleanStr = (str) => {
        if (!str || str === '-' || str === 'undefined' || str === 'null') return '';
        return str.replace(/[|]/g, '').trim();
    };

    // Mapping Provinsi (Inggris -> Indonesia) sebagai proteksi tambahan
    const provinceMap = {
        'West Java': 'Jawa Barat', 'Central Java': 'Jawa Tengah', 'East Java': 'Jawa Timur',
        'Special Region of Yogyakarta': 'DI Yogyakarta', 'Jakarta': 'DKI Jakarta',
        'Banten': 'Banten', 'Bali': 'Bali', 'North Sumatra': 'Sumatera Utara',
        'West Sumatra': 'Sumatera Barat', 'South Sumatra': 'Sumatera Selatan'
    };

    let state = addr.state || '';
    if (provinceMap[state]) state = provinceMap[state];

    const cityName = addr.city || addr.regency || addr.county || addr.town || '';
    const cleanRoad = cleanStr(road);
    const cleanHNo  = cleanStr(hNo);
    const cleanVillage = cleanStr(village);

    let parts = [];
    if (cleanRoad) {
        const roadWithJl = cleanRoad.toLowerCase().startsWith('jl') ? cleanRoad : "Jl. " + cleanRoad;
        parts.push(roadWithJl);
    }
    
    if (cleanHNo) parts.push("No. " + cleanHNo);
    
    if (rtrw && rtrw !== '-' && rtrw !== 'undefined') {
        const formattedRtrw = rtrw.toLowerCase().includes('rt') ? rtrw : "RT/RW: " + rtrw;
        parts.push(formattedRtrw);
    }

    if (cleanVillage) parts.push(cleanVillage);
    if (cityName)     parts.push(cityName);
    if (state)        parts.push(state);
    if (addr.postcode) parts.push(addr.postcode);

    return parts.join(', ');
}

window.confirmLocation = async function() {
    if (!selectedAddress || !selectedLatLng) {
        Swal.fire({
            icon: 'warning',
            title: 'Lokasi Belum Terpilih',
            text: 'Silakan pilih lokasi pada peta terlebih dahulu.',
            confirmButtonColor: '#EAB308'
        });
        return;
    }

    const fullAddress = buildStandardAddress(
        selectedAddress.address || {},
        document.getElementById('map_house_number').value,
        document.getElementById('map_road').value,
        document.getElementById('map_village').value,
        document.getElementById('map_rtrw').value
    );

    const addr        = selectedAddress.address || {};
    const cityName    = addr.city || addr.regency || addr.county || addr.town || '';
    const subdistrict = addr.suburb || addr.village || addr.quarter || '';

    // Defensive check untuk latitude & longitude
    const inputLat = document.getElementById('input_latitude');
    const inputLng = document.getElementById('input_longitude');
    if (inputLat) inputLat.value = selectedLatLng.lat || '';
    if (inputLng) inputLng.value = selectedLatLng.lng || '';


    const inputAlamat = document.getElementById('input_alamat');
    if (inputAlamat) {
        inputAlamat.value = fullAddress;
    }

    const mapAddressText = document.getElementById('mapAddressText');
    if (mapAddressText) {
        mapAddressText.textContent = fullAddress;
    }

    const mapAddressPreview = document.getElementById('mapAddressPreview');
    if (mapAddressPreview) {
        mapAddressPreview.classList.remove('hidden');
    }

    // Reset highlight saved address
    document.querySelectorAll('.saved-address-card').forEach(c => {
        c.classList.remove('border-amber-500', 'bg-amber-50/50');
    });

    // Pindahkan fokus KELUAR dari modal SEBELUM modal ditutup untuk mencegah bug aria-hidden
    if (inputAlamat) {
        inputAlamat.focus();
    } else {
        document.querySelector('[data-bs-target="#mapModal"]')?.focus();
    }

    // Menutup modal
    const modalEl = document.getElementById('mapModal');
    if (modalEl) {
        let bs = window.bootstrap;
        if (!bs && typeof bootstrap !== 'undefined') {
            bs = bootstrap;
        }

        // Daftarkan event listener yang dipicu setelah modal benar-benar selesai menutup (bersih dari animasi)
        const onModalHidden = async () => {
            modalEl.removeEventListener('hidden.bs.modal', onModalHidden);
            
            // Hapus sisa-sisa kelas dan backdrop secara fisik untuk keamanan ganda
            document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';

            if (subdistrict || cityName) {
                Swal.fire({
                    title: 'Mensinkronkan...',
                    text: 'Mencari kecamatan terdekat di sistem ongkir',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                const searchTerm = subdistrict ? `${subdistrict} ${cityName}`.trim() : cityName;
                const destInput = document.getElementById('destinationSearch');
                if (destInput) {
                    destInput.value = searchTerm;
                    await autoSearchDestination(searchTerm, cityName);
                }
            }
        };

        modalEl.addEventListener('hidden.bs.modal', onModalHidden);

        if (bs && bs.Modal) {
            const bsModal = bs.Modal.getInstance(modalEl);
            if (bsModal) {
                bsModal.hide();
            } else {
                // Fallback manual jika instance tidak ditemukan
                modalEl.classList.remove('show');
                modalEl.style.display = 'none';
                onModalHidden();
            }
        } else {
            // Fallback manual jika bootstrap tidak terdeteksi
            modalEl.classList.remove('show');
            modalEl.style.display = 'none';
            onModalHidden();
        }
    } else {
        // Fallback jika elemen modal tidak ada sama sekali
        if (subdistrict || cityName) {
            const searchTerm = subdistrict ? `${subdistrict} ${cityName}`.trim() : cityName;
            autoSearchDestination(searchTerm, cityName);
        }
    }
}

// ============================================
// SEARCH DESTINATION
// ============================================
const debouncedSearch = debounce(async function(keyword) {
    if (keyword.length < MIN_SEARCH_CHARS) return;
    if (keyword === lastSearchKeyword) return;

    lastSearchKeyword = keyword;
    await doSearchDestination(keyword);
}, DEBOUNCE_SEARCH);

document.getElementById('destinationSearch')?.addEventListener('input', function() {
    const keyword  = this.value.trim();
    const dropdown = document.getElementById('destinationDropdown');

    if (keyword.length < MIN_SEARCH_CHARS) {
        dropdown.classList.add('hidden');
        lastSearchKeyword = '';
        return;
    }

    dropdown.innerHTML     = '<div class="destination-item text-slate-450">⏳ Mengetik...</div>';
    dropdown.classList.remove('hidden');
    debouncedSearch(keyword);
});

document.getElementById('destinationSearch')?.addEventListener('blur', function() {
    if (!isSelectingDestination) {
        setTimeout(() => {
            document.getElementById('destinationDropdown').classList.add('hidden');
        }, 150);
    }
});

async function doSearchDestination(keyword) {
    const dropdown = document.getElementById('destinationDropdown');
    if (!dropdown || keyword.length < MIN_SEARCH_CHARS) return;

    dropdown.innerHTML     = '<div class="destination-item text-slate-450 flex items-center gap-1.5"><span class="animate-spin inline-block w-3.5 h-3.5 border-2 border-amber-500 border-t-transparent rounded-full"></span> Mencari...</div>';
    dropdown.classList.remove('hidden');

    try {
        const res  = await fetch(`{{ route('ongkir.search') }}?search=${encodeURIComponent(keyword)}`);
        const data = await res.json();

        const currentKeyword = document.getElementById('destinationSearch')?.value.trim();
        if (currentKeyword !== keyword) return; // sudah berubah, abaikan

        dropdown.innerHTML = '';

        if (data.error || !Array.isArray(data) || data.length === 0) {
            dropdown.innerHTML = '<div class="destination-item text-slate-450">Tidak ditemukan</div>';
            return;
        }

        data.forEach(item => {
            const div       = document.createElement('div');
            div.className   = 'destination-item';
            div.textContent = item.label;

            div.addEventListener('mousedown', function(e) {
                e.preventDefault();
                isSelectingDestination = true;
                selectDestination(item);
                dropdown.classList.add('hidden');
                setTimeout(() => isSelectingDestination = false, 200);
            });
            dropdown.appendChild(div);
        });

    } catch(e) {
        console.warn('Search error:', e.message);
        dropdown.innerHTML = '<div class="destination-item text-slate-455">Gagal memuat. Coba lagi.</div>';
    }
}

async function autoSearchDestination(keyword, fallbackKeyword = null) {
    try {
        const res  = await fetch(`{{ route('ongkir.search') }}?search=${encodeURIComponent(keyword)}`);
        const data = await res.json();

        // Helper untuk melepaskan scroll body secara paksa demi menghindari bug stuck scroll
        const forceUnlockScroll = () => {
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        };

        if (data && data.length > 0) {
            // 1. Coba cari kecocokan eksak
            const exactMatch = data.find(d => d.label.toLowerCase().includes(keyword.toLowerCase()));
            if (exactMatch) {
                selectDestination(exactMatch);
                Swal.fire({
                    icon: 'success',
                    title: 'Sinkronisasi Berhasil',
                    text: `Kecamatan ${exactMatch.label} otomatis dipilih dari peta.`,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    forceUnlockScroll();
                });
            } else {
                // 2. Jika tidak persis, pilih opsi pertama tapi beri peringatan
                selectDestination(data[0]);
                Swal.fire({
                    icon: 'info',
                    title: 'Periksa Kembali',
                    text: `Sistem memilih "${data[0].label}" berdasarkan peta. Pastikan ini sesuai. Jika tidak, silakan cari manual di kolom pencarian.`,
                    confirmButtonColor: '#EAB308'
                }).then(() => {
                    forceUnlockScroll();
                });
            }
        } else if (fallbackKeyword && fallbackKeyword.toLowerCase() !== keyword.toLowerCase()) {
            // 3. Fallback: cari dengan nama kota jika kecamatan tidak ketemu
            await autoSearchDestination(fallbackKeyword, null);
        } else {
            // 4. Gagal menemukan sama sekali
            Swal.fire({
                icon: 'warning',
                title: 'Tidak Ditemukan',
                text: `Kecamatan "${keyword}" dari peta tidak ditemukan di database pengiriman. Silakan ketik dan cari manual di form.`,
                confirmButtonColor: '#EAB308'
            }).then(() => {
                document.getElementById('destinationSearch').focus();
                doSearchDestination(keyword);
                forceUnlockScroll();
            });
        }
    } catch(e) {
        Swal.close();
        console.warn('Auto search error:', e.message);
    }
}

function selectDestination(item) {
    // Isi hidden inputs untuk ongkir
    document.getElementById('input_destination_id').value  = item.id;
    document.getElementById('input_city_name').value       = item.city_name || '';

    // Isi search box dengan label kecamatan
    document.getElementById('destinationSearch').value     = item.label;
    document.getElementById('destinationDropdown').classList.add('hidden');

    // Tampilkan badge kecamatan terpilih
    const elSelText = document.getElementById('destinationSelectedText');
    const elSelBox  = document.getElementById('destinationSelected');
    if (elSelText) elSelText.textContent  = item.label;
    if (elSelBox)  elSelBox.classList.remove('hidden');

    // <i class="fas fa-exclamation-triangle"></i> Kecamatan TIDAK boleh mengisi textarea alamat_lengkap — user isi manual
    // (Textarea #input_alamat TIDAK disentuh di sini)

    document.querySelectorAll('.saved-address-card').forEach(c => {
        c.classList.remove('border-amber-500', 'bg-amber-50/50');
    });

    debouncedCalculate(String(item.id), DEFAULT_WEIGHT);
}

document.addEventListener('click', function(e) {
    const search   = document.getElementById('destinationSearch');
    const dropdown = document.getElementById('destinationDropdown');
    if (search && dropdown && !e.target.closest('#destinationSearch') && !e.target.closest('#destinationDropdown')) {
        dropdown.classList.add('hidden');
    }
});

// ============================================
// CALCULATE ONGKIR
// ============================================
const debouncedCalculate = debounce(async function(destinationId, weight) {
    if (!destinationId || !/^\d+$/.test(destinationId)) return;
    weight = Math.min(weight, 1000);
    if (weight < 100) return;

    if (destinationId === lastCalculatedId && weight === lastCalculatedWeight) return;

    lastCalculatedId     = destinationId;
    lastCalculatedWeight = weight;
    await calculateOngkir(destinationId, weight);
}, DEBOUNCE_ONGKIR);

// State untuk Progressive Disclosure
let moreExpanded = false;

window.toggleMoreCouriers = function() {
    const moreSection = document.getElementById('kurirMore');
    const icon        = document.getElementById('expandIcon');
    const btn         = document.getElementById('kurirExpandBtn');
    if (!moreSection) return;

    moreExpanded = !moreExpanded;
    if (moreExpanded) {
        moreSection.classList.remove('hidden');
        moreSection.classList.add('grid');
    } else {
        moreSection.classList.remove('grid');
        moreSection.classList.add('hidden');
    }
    if (icon) icon.textContent = moreExpanded ? '▲' : '▼';
    if (btn) btn.innerHTML = `<span id="expandIcon">${moreExpanded ? '▲' : '▼'}</span> ${moreExpanded ? 'Sembunyikan' : 'Lihat lebih banyak opsi'}`;
}

function buildKurirCard(item) {
    const col     = document.createElement('div');
    col.innerHTML = `
        <div class="kurir-card"
             data-courier="${item.courier}"
             data-service="${item.service}"
             data-cost="${item.cost}"
             data-etd="${item.etd}">
            <div class="kurir-card__header">
                <span class="kurir-card__badge">${item.courier}</span>
                <span class="kurir-card__service">${item.service}</span>
            </div>
            <div class="kurir-card__price">Rp ${Number(item.cost).toLocaleString('id-ID')}</div>
            <div class="kurir-card__etd flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3.5 h-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg> Estimasi ${item.etd}</div>
        </div>
    `;
    col.querySelector('.kurir-card').addEventListener('click', function() {
        selectKurir(this, item.courier, item.service, item.cost, item.etd);
    });
    return col.firstElementChild;
}

async function calculateOngkir(destinationId, weight = DEFAULT_WEIGHT) {
    if (!destinationId || !/^\d+$/.test(String(destinationId))) {
        console.warn('calculateOngkir: invalid destinationId');
        return;
    }

    const currentFetchId = ++calculateFetchId;

    const kurirSection      = document.getElementById('kurirSection');
    const cheapestContainer = document.getElementById('kurirCheapest');
    const moreContainer     = document.getElementById('kurirMore');
    const expandWrapper     = document.getElementById('kurirExpandWrapper');
    const loading           = document.getElementById('ongkirLoading');

    // Reset UI — tampilkan section & spinner, sembunyikan error
    if (kurirSection)      kurirSection.classList.remove('hidden');
    if (loading)           loading.classList.remove('hidden');
    if (cheapestContainer) cheapestContainer.innerHTML = '';
    if (moreContainer)     { moreContainer.innerHTML = ''; moreContainer.classList.add('hidden'); }
    if (expandWrapper)     expandWrapper.classList.add('hidden');
    moreExpanded = false;

    selectedOngkir = 0;
    if (document.getElementById('input_kurir'))  document.getElementById('input_kurir').value  = '';
    if (document.getElementById('input_ongkir')) document.getElementById('input_ongkir').value = '0';
    updateTotal();

    try {
        const res = await fetch('{{ route("ongkir.calculate") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            },
            body: JSON.stringify({ destination_id: destinationId, weight: Math.min(weight, 1000) }),
        });

        // Abort jika ada request baru yang berjalan
        if (currentFetchId !== calculateFetchId) return;

        // Selalu sembunyikan spinner setelah response diterima
        if (loading) loading.classList.add('hidden');

        if (res.status === 429) {
            Swal.fire({
                icon: 'warning',
                title: 'Terlalu Banyak Permintaan',
                text: 'Sistem sedang memproses. Tunggu sebentar lalu coba lagi.',
                confirmButtonColor: '#EAB308'
            });
            return;
        }

        const data = await res.json();

        // Deteksi kuota API habis
        if (data.status === 'limit') {
            Swal.fire({
                icon: 'warning',
                title: 'Kuota Habis',
                text: 'Maaf, kuota harian perhitungan ongkir telah habis. Silakan hubungi admin atau isi alamat manual.',
                confirmButtonColor: '#EAB308',
                confirmButtonText: 'Mengerti'
            });
            return;
        }

        // Cek error dari server (hanya jika respons memang error)
        if (!res.ok || data.error) {
            Swal.fire({
                icon: 'error',
                title: 'Ongkir Gagal',
                text: data.error || 'Ongkir tidak tersedia untuk tujuan ini.',
                confirmButtonColor: '#EAB308'
            });
            return;
        }

        const grouped      = data.grouped || {};
        const courierNames = Object.keys(grouped);

        // Hanya tampilkan error jika memang tidak ada kurir sama sekali
        if (courierNames.length === 0) {
            Swal.fire({
                icon: 'error',
                title: 'Tidak Ada Kurir',
                text: 'Tidak ada layanan kurir tersedia untuk tujuan ini. Coba pilih kecamatan yang lain.',
                confirmButtonColor: '#EAB308'
            });
            return;
        }

        // === PROGRESSIVE DISCLOSURE ===
        // 1) Tampilkan 1 opsi termurah per kurir (primary view)
        let hasMoreOptions = false;

        courierNames.forEach(courierKey => {
            const options = grouped[courierKey];
            if (!options || options.length === 0) return;

            // Opsi termurah → tampil di area utama
            cheapestContainer.appendChild(buildKurirCard(options[0]));

            // Opsi ke-2 & ke-3 → masuk ke area "lebih banyak"
            if (options.length > 1) {
                hasMoreOptions = true;
                for (let i = 1; i < options.length; i++) {
                    moreContainer.appendChild(buildKurirCard(options[i]));
                }
            }
        });

        // 2) Tampilkan tombol expand jika ada opsi tambahan
        if (hasMoreOptions && expandWrapper) {
            expandWrapper.classList.remove('hidden');
        }

    } catch(e) {
        if (currentFetchId !== calculateFetchId) return;
        
        if (loading) loading.classList.add('hidden');
        Swal.fire({
            icon: 'error',
            title: 'Kesalahan Jaringan',
            text: 'Gagal menghitung ongkir. Periksa koneksi internet Anda.',
            confirmButtonColor: '#EAB308'
        });
        console.warn('calculateOngkir error:', e.message);
    }
}

function selectKurir(el, courier, service, cost, etd) {
    document.querySelectorAll('.kurir-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');

    selectedOngkir = Number(cost);

    if (document.getElementById('input_kurir'))         document.getElementById('input_kurir').value         = courier;
    if (document.getElementById('input_layanan_kurir')) document.getElementById('input_layanan_kurir').value = service;
    if (document.getElementById('input_estimasi'))      document.getElementById('input_estimasi').value      = etd;
    if (document.getElementById('input_ongkir'))        document.getElementById('input_ongkir').value        = cost;

    updateTotal();

    const estimasiText = document.getElementById('estimasiText');
    const estimasiInfo = document.getElementById('estimasiInfo');
    if (estimasiText) estimasiText.textContent   = `${courier} ${service} - Estimasi ${etd}`;
    if (estimasiInfo) estimasiInfo.classList.remove('hidden');
}

function updateTotal() {
    const total         = SUBTOTAL + selectedOngkir;
    const ongkirRow     = document.getElementById('ongkirRow');
    const summaryOngkir = document.getElementById('summaryOngkir');
    const summaryTotal  = document.getElementById('summaryTotal');

    if (selectedOngkir > 0) {
        if (ongkirRow)     ongkirRow.classList.remove('hidden');
        if (summaryOngkir) summaryOngkir.textContent = 'Rp ' + Number(selectedOngkir).toLocaleString('id-ID');
    } else {
        if (ongkirRow) ongkirRow.classList.add('hidden');
    }
    if (summaryTotal) summaryTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
}

// ============================================
// VALIDASI SUBMIT FORM (SweetAlert2)
// ============================================
document.getElementById('checkoutForm')?.addEventListener('submit', function(e) {
    const destId = document.getElementById('input_destination_id')?.value;
    const kurir  = document.getElementById('input_kurir')?.value;
    const metode = document.querySelector('input[name="metode_pembayaran"]:checked');

    if (!destId) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Tujuan Belum Dipilih',
            text: 'Pilih kecamatan/kelurahan tujuan pengiriman terlebih dahulu.',
            confirmButtonColor: '#EAB308'
        }).then(() => document.getElementById('destinationSearch')?.focus());
        return;
    }
    if (!kurir) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Kurir Belum Dipilih',
            text: 'Pilih kurir pengiriman terlebih dahulu.',
            confirmButtonColor: '#EAB308'
        }).then(() => document.getElementById('kurirSection')?.scrollIntoView({ behavior: 'smooth' }));
        return;
    }
    if (!metode) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Metode Pembayaran',
            text: 'Pilih metode pembayaran terlebih dahulu.',
            confirmButtonColor: '#EAB308'
        });
        return;
    }

    // Validasi label alamat jika simpan dicentang
    const simpanAlamat = document.getElementById('simpanAlamat');
    const labelAlamat  = document.querySelector('[name="label_alamat"]');
    if (simpanAlamat?.checked && labelAlamat && !labelAlamat.value.trim()) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Label Alamat Kosong',
            text: 'Isi label alamat (contoh: Rumah, Kantor) untuk menyimpan alamat.',
            confirmButtonColor: '#EAB308'
        }).then(() => labelAlamat.focus());
        return;
    }

    // Semua validasi lolos — form submit normal ke halaman pembayaran
});

}); // End of DOMContentLoaded
</script>
@endpush
