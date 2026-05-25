@extends('layouts.admin')

@section('title', 'Detail Transaksi #' . $transaksi->id . ' - Admin')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <style>
        #adminMap { height: 250px; width: 100%; border-radius: 12px; margin-top: 15px; }
        .custom-div-icon { display: flex; align-items: center; justify-content: center; background: none; border: none; }
    </style>
@endpush

@section('content')
<div class="min-h-screen py-8 bg-slate-50/50 font-sans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-slate-800 font-display">
                    Detail Transaksi #{{ $transaksi->id }}
                </h1>
                <p class="text-xs text-slate-400 mt-1">
                    {{ $transaksi->created_at->format('d M Y H:i') }}
                </p>
            </div>
            <a href="{{ route('admin.transaksi.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold text-sm transition shadow-soft-sm no-underline">
                <x-heroicon-o-arrow-left class="w-4 h-4" /> Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left Column: Order Information & Details -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Status & Action -->
                <div class="bg-white border border-slate-100 rounded-2xl shadow-soft-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                        <h5 class="font-display font-extrabold text-sm text-slate-800 flex items-center gap-2">
                            <x-heroicon-o-cog class="w-5 h-5 text-amber-500" />
                            Status & Aksi
                        </h5>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-slate-100">
                            <div>
                                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Status Saat Ini</span>
                                <span class="inline-flex">
                                    {!! $transaksi->getStatusBadge() !!}
                                </span>
                            </div>
                            <div>
                                <button type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm shadow-soft-sm hover:shadow-brand-sm transition cursor-pointer border-0" onclick="document.getElementById('updateStatusModal').classList.remove('hidden'); document.getElementById('updateStatusModal').classList.add('flex')">
                                    <x-heroicon-o-arrow-path class="w-4.5 h-4.5" /> Update Status
                                </button>
                            </div>
                        </div>

                        <!-- Timeline Status -->
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-4">Timeline Status</span>
                            
                            <div class="relative pl-6 border-l-2 border-slate-200 ml-3 space-y-6">
                                @php
                                    $statusSequence = [
                                        'pending' => ['pending', 'paid', 'processing', 'shipped', 'completed'],
                                        'paid' => ['paid', 'processing', 'shipped', 'completed'],
                                        'processing' => ['processing', 'shipped', 'completed'],
                                        'shipped' => ['shipped', 'completed'],
                                        'completed' => ['completed']
                                    ];
                                @endphp

                                <!-- Step 1: Menunggu Pembayaran -->
                                @php $step1Active = in_array($transaksi->status, $statusSequence['pending']); @endphp
                                <div class="relative">
                                    <span class="absolute -left-[31px] top-1.5 flex h-4 w-4 items-center justify-center rounded-full border-4 border-white {{ $step1Active ? 'bg-amber-500 ring-2 ring-amber-500' : 'bg-slate-200 ring-2 ring-slate-200' }}"></span>
                                    <strong class="text-sm {{ $step1Active ? 'text-slate-850 font-semibold' : 'text-slate-400 font-normal' }}">Menunggu Pembayaran</strong>
                                    <div class="text-xs text-slate-400 mt-0.5">Order dibuat</div>
                                </div>

                                <!-- Step 2: Dibayar -->
                                @php $step2Active = in_array($transaksi->status, $statusSequence['paid']); @endphp
                                <div class="relative">
                                    <span class="absolute -left-[31px] top-1.5 flex h-4 w-4 items-center justify-center rounded-full border-4 border-white {{ $step2Active ? 'bg-amber-500 ring-2 ring-amber-500' : 'bg-slate-200 ring-2 ring-slate-200' }}"></span>
                                    <strong class="text-sm {{ $step2Active ? 'text-slate-850 font-semibold' : 'text-slate-400 font-normal' }}">Dibayar</strong>
                                    <div class="text-xs text-slate-400 mt-0.5">Pembayaran diterima</div>
                                </div>

                                <!-- Step 3: Diproses -->
                                @php $step3Active = in_array($transaksi->status, $statusSequence['processing']); @endphp
                                <div class="relative">
                                    <span class="absolute -left-[31px] top-1.5 flex h-4 w-4 items-center justify-center rounded-full border-4 border-white {{ $step3Active ? 'bg-amber-500 ring-2 ring-amber-500' : 'bg-slate-200 ring-2 ring-slate-200' }}"></span>
                                    <strong class="text-sm {{ $step3Active ? 'text-slate-850 font-semibold' : 'text-slate-400 font-normal' }}">Diproses</strong>
                                    <div class="text-xs text-slate-400 mt-0.5">Pesanan sedang dikemas</div>
                                </div>

                                <!-- Step 4: Dikirim -->
                                @php $step4Active = in_array($transaksi->status, $statusSequence['shipped']); @endphp
                                <div class="relative">
                                    <span class="absolute -left-[31px] top-1.5 flex h-4 w-4 items-center justify-center rounded-full border-4 border-white {{ $step4Active ? 'bg-amber-500 ring-2 ring-amber-500' : 'bg-slate-200 ring-2 ring-slate-200' }}"></span>
                                    <strong class="text-sm {{ $step4Active ? 'text-slate-850 font-semibold' : 'text-slate-400 font-normal' }}">Dikirim</strong>
                                    <div class="text-xs text-slate-400 mt-0.5">
                                        @if($transaksi->resi)
                                            Resi: <code class="bg-slate-100 text-slate-850 px-1.5 py-0.5 rounded font-mono text-xs">{{ $transaksi->resi }}</code>
                                        @else
                                            Menunggu pengiriman
                                        @endif
                                    </div>
                                </div>

                                <!-- Step 5: Selesai -->
                                @php $step5Active = ($transaksi->status == 'completed'); @endphp
                                <div class="relative">
                                    <span class="absolute -left-[31px] top-1.5 flex h-4 w-4 items-center justify-center rounded-full border-4 border-white {{ $step5Active ? 'bg-emerald-500 ring-2 ring-emerald-500' : 'bg-slate-200 ring-2 ring-slate-200' }}"></span>
                                    <strong class="text-sm {{ $step5Active ? 'text-slate-850 font-semibold' : 'text-slate-400 font-normal' }}">Selesai</strong>
                                    <div class="text-xs text-slate-400 mt-0.5">Pesanan selesai</div>
                                </div>
                            </div>
                        </div>

                        @if($transaksi->notes)
                            <div class="p-4 bg-sky-50 border border-sky-100 text-sky-850 rounded-xl text-xs space-y-1">
                                <strong class="font-bold flex items-center gap-1"><x-heroicon-o-information-circle class="w-4 h-4 text-sky-600" /> Catatan:</strong>
                                <p class="leading-relaxed">{{ $transaksi->notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Detail Produk -->
                <div class="bg-white border border-slate-100 rounded-2xl shadow-soft-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h5 class="font-display font-extrabold text-sm text-slate-800 flex items-center gap-2">
                            <x-heroicon-o-cube class="w-5 h-5 text-amber-500" />
                            Produk yang Dibeli
                        </h5>
                    </div>
                    <div class="p-6">
                        <div class="overflow-x-auto rounded-xl">
                            <table class="w-full text-sm text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-slate-100 bg-slate-50/50">
                                        <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Produk</th>
                                        <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400">Harga</th>
                                        <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400 text-center">Jumlah</th>
                                        <th class="p-3 text-xs font-bold uppercase tracking-wider text-slate-400 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transaksi->details as $detail)
                                        <tr class="border-b border-slate-50 hover:bg-slate-50/30 transition">
                                            <td class="p-3">
                                                <div class="flex items-center gap-3">
                                                    @if($detail->produk && $detail->produk->gambar && file_exists(public_path('images/produk/' . $detail->produk->gambar)))
                                                        <img src="{{ asset('images/produk/' . $detail->produk->gambar) }}" 
                                                             class="w-12 h-12 rounded-xl object-cover border border-slate-100 flex-shrink-0" alt="">
                                                    @else
                                                        <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-405 border border-slate-150 flex items-center justify-center text-lg flex-shrink-0">
                                                            <x-heroicon-o-cube class="w-6 h-6 text-slate-400" />
                                                        </div>
                                                    @endif
                                                    <div class="min-w-0">
                                                        <strong class="font-semibold text-sm text-slate-800 block truncate max-w-[200px] md:max-w-xs" title="{{ $detail->nama_produk }}">{{ $detail->nama_produk }}</strong>
                                                        <span class="text-xs text-slate-400 block mt-0.5">SKU: {{ $detail->produk_id }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="p-3 font-medium text-slate-700">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                            <td class="p-3 text-center text-slate-600 font-semibold">{{ $detail->jumlah }}x</td>
                                            <td class="p-3 text-right font-extrabold text-amber-600">
                                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-slate-50/50">
                                    <tr class="border-t border-slate-100">
                                        <td colspan="3" class="p-3 text-right text-xs font-bold uppercase tracking-wider text-slate-400">Total:</td>
                                        <td class="p-3 text-right font-black text-lg text-amber-650">
                                            Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Bukti Pembayaran -->
                @if($transaksi->bukti_bayar)
                <div class="bg-white border border-slate-100 rounded-2xl shadow-soft-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h5 class="font-display font-extrabold text-sm text-slate-800 flex items-center gap-2">
                            <x-heroicon-o-credit-card class="w-5 h-5 text-amber-500" />
                            Bukti Pembayaran
                        </h5>
                    </div>
                    <div class="p-6 flex flex-col items-center justify-center gap-4 bg-slate-50/30">
                        <img src="{{ asset('images/bukti_bayar/' . $transaksi->bukti_bayar) }}" 
                             class="max-h-[480px] w-auto rounded-xl shadow-soft-md border border-slate-100" 
                             alt="Bukti Bayar">
                        <a href="{{ asset('images/bukti_bayar/' . $transaksi->bukti_bayar) }}" 
                           target="_blank" 
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-sm transition shadow-soft-sm no-underline">
                            <x-heroicon-o-magnifying-glass class="w-4.5 h-4.5 text-slate-500" /> Lihat Full Size
                        </a>
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Column: Customer Info & Payment Details -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Info Customer -->
                <div class="bg-white border border-slate-100 rounded-2xl shadow-soft-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h5 class="font-display font-extrabold text-sm text-slate-800 flex items-center gap-2">
                            <x-heroicon-o-user class="w-5 h-5 text-amber-500" />
                            Informasi Customer
                        </h5>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Nama</span>
                            <span class="text-sm font-semibold text-slate-800">{{ $transaksi->nama_pembeli }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Email</span>
                            <span class="text-sm font-semibold text-slate-800">{{ $transaksi->user->email }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">WhatsApp</span>
                            <a href="https://wa.me/{{ $transaksi->nomor_wa }}" target="_blank" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-xs transition shadow-soft-sm no-underline border-0">
                                <x-heroicon-o-phone class="w-4 h-4" /> {{ $transaksi->nomor_wa }}
                            </a>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Alamat Pengiriman</span>
                            <span class="text-sm text-slate-600 leading-relaxed block">{{ $transaksi->alamat }}</span>
                        </div>
                        
                        @if($transaksi->latitude && $transaksi->longitude)
                            <div class="pt-2">
                                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Lokasi Peta</span>
                                <div id="adminMap" class="border border-slate-200"></div>
                                <div class="mt-3 text-center">
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ $transaksi->latitude }},{{ $transaksi->longitude }}" 
                                       target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-bold text-xs transition shadow-soft-sm no-underline w-full justify-center">
                                        <x-heroicon-o-map-pin class="w-4 h-4 text-slate-450" /> Buka di Google Maps
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Info Pembayaran -->
                <div class="bg-white border border-slate-100 rounded-2xl shadow-soft-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                        <h5 class="font-display font-extrabold text-sm text-slate-800 flex items-center gap-2">
                            <x-heroicon-o-banknotes class="w-5 h-5 text-amber-500" />
                            Informasi Pembayaran
                        </h5>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Metode Pembayaran</span>
                            @if($transaksi->metode_pembayaran == 'QRIS')
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                    <x-heroicon-o-credit-card class="w-3.5 h-3.5" /> QRIS
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-250">
                                    <x-heroicon-o-banknotes class="w-3.5 h-3.5" /> COD
                                </span>
                            @endif
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Total Pembayaran</span>
                            <span class="text-xl font-black text-amber-650 font-display">
                                Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                            </span>
                        </div>
                        @if($transaksi->resi)
                            <div>
                                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Nomor Resi</span>
                                <code class="bg-slate-50 text-slate-850 px-2 py-1 rounded border border-slate-200 font-mono text-sm block w-fit">{{ $transaksi->resi }}</code>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Update Status -->
<div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-modal hidden items-center justify-center p-4 animate-fade-in" id="updateStatusModal">
    <div class="bg-white rounded-2xl w-full max-w-lg shadow-soft-2xl border-0 overflow-hidden transform transition-all animate-slide-up">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h5 class="font-display font-extrabold text-slate-800 text-base flex items-center gap-1.5">
                <x-heroicon-o-arrow-path class="w-5 h-5 text-amber-500" />
                Update Status Transaksi
            </h5>
            <button class="text-slate-400 hover:text-slate-655 transition text-lg font-bold border-0 bg-transparent cursor-pointer font-sans" onclick="document.getElementById('updateStatusModal').classList.add('hidden'); document.getElementById('updateStatusModal').classList.remove('flex')">✕</button>
        </div>
        <form action="{{ route('admin.transaksi.update.status', $transaksi->id) }}" method="POST">
            @csrf
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Status <span class="text-rose-500">*</span></label>
                    <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all text-slate-700 bg-slate-50/30" required>
                        <option value="pending" {{ $transaksi->status == 'pending' ? 'selected' : '' }}>
                            Menunggu Pembayaran
                        </option>
                        <option value="paid" {{ $transaksi->status == 'paid' ? 'selected' : '' }}>
                            Dibayar
                        </option>
                        <option value="processing" {{ $transaksi->status == 'processing' ? 'selected' : '' }}>
                            Diproses
                        </option>
                        <option value="shipped" {{ $transaksi->status == 'shipped' ? 'selected' : '' }}>
                            Dikirim
                        </option>
                        <option value="completed" {{ $transaksi->status == 'completed' ? 'selected' : '' }}>
                            Selesai
                        </option>
                        <option value="cancelled" {{ $transaksi->status == 'cancelled' ? 'selected' : '' }}>
                            Dibatalkan
                        </option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Nomor Resi (Opsional)</label>
                    <input type="text" name="resi" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all placeholder:text-slate-400 text-slate-700 bg-slate-50/30" 
                           value="{{ old('resi', $transaksi->resi) }}"
                           placeholder="Contoh: JNE1234567890">
                    <small class="text-[10px] text-slate-400 mt-1 block">Isi saat status "Dikirim"</small>
                </div>
                
                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Catatan (Opsional)</label>
                    <textarea name="notes" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 focus:outline-none transition-all placeholder:text-slate-400 text-slate-700 bg-slate-50/30" rows="3" 
                              placeholder="Catatan untuk customer...">{{ old('notes', $transaksi->notes) }}</textarea>
                </div>
                
                <div class="p-4 bg-amber-50 border border-amber-100 text-amber-800 rounded-xl text-xs space-y-1">
                    <strong class="font-bold flex items-center gap-1"><x-heroicon-o-exclamation-triangle class="w-4 h-4 text-amber-600" /> Perhatian:</strong>
                    <ul class="list-disc pl-4 space-y-0.5">
                        <li>Jika status diubah ke "Dibatalkan", stok produk akan dikembalikan</li>
                        <li>Pastikan cek bukti pembayaran sebelum approve</li>
                    </ul>
                </div>
            </div>
            <div class="flex gap-2 justify-end px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                <button type="button" class="px-4 py-2 border border-slate-200 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer bg-white" onclick="document.getElementById('updateStatusModal').classList.add('hidden'); document.getElementById('updateStatusModal').classList.remove('flex')">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm transition shadow-soft-sm hover:shadow-brand-sm cursor-pointer border-0">
                    Update Status
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if($transaksi->latitude && $transaksi->longitude)
            const lat = {{ $transaksi->latitude }};
            const lng = {{ $transaksi->longitude }};
            
            const map = L.map('adminMap').setView([lat, lng], 19);
            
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

            L.control.layers({
                "Satelit + Label (Hybrid)": L.layerGroup([esriSatelliteBase, cartoLabels]),
                "OpenStreetMap (Jalan)": osmLayer,
                "Satelit Murni": esriSatellitePure
            }).addTo(map);

            // Use custom L.divIcon to prevent 404 broken image marker issues from standard Leaflet CDN assets
            const DeliveryIcon = L.divIcon({
                html: '<svg class="w-8 h-8 text-amber-550 drop-shadow-md" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>',
                className: 'custom-div-icon',
                iconSize: [32, 32],
                iconAnchor: [16, 32]
            });

            const marker = L.marker([lat, lng], { icon: DeliveryIcon }).addTo(map);
            marker.bindPopup("<strong>Lokasi Pengiriman</strong><br>{{ $transaksi->nama_pembeli }}").openPopup();
            
            // Fix Leaflet tile loading issue in hidden container/tab
            setTimeout(() => {
                map.invalidateSize();
            }, 500);
        @endif
    });

    document.getElementById('updateStatusModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.add('hidden');
            this.classList.remove('flex');
        }
    });
</script>
@endpush