@extends('layouts.app')

@section('title', 'Kontak Kami - DefaCraftStore')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<style>
    #contactMap { height: 300px; width: 100%; border-radius: 12px; margin-top: 20px; border: 1px solid #ddd; }
    .custom-div-icon { font-size: 30px; display: flex; align-items: center; justify-content: center; background: none; border: none; }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl shadow-soft-md border border-slate-100 overflow-hidden">
        <div class="p-6 md:p-10">
            <h2 class="text-3xl font-extrabold font-display text-[#4A3F5C] mb-2">Kontak Kami</h2>
            <p class="text-slate-500 mb-8">Ada pertanyaan? Kami siap membantu Anda kapan saja.</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Lokasi -->
                <div class="p-5 border border-slate-200 hover:border-amber-300 rounded-2xl text-center flex flex-col items-center justify-center transition-all duration-300 bg-white shadow-soft-sm">
                    <div class="text-3xl text-amber-500 mb-3"><i class="fas fa-map-marker-alt"></i></div>
                    <h6 class="font-bold text-slate-800 mb-2">Lokasi</h6>
                    <p class="text-slate-500 text-sm leading-relaxed">Bogor, Jawa Barat, Indonesia</p>
                </div>
                <!-- Email -->
                <div class="p-5 border border-slate-200 hover:border-amber-300 rounded-2xl text-center flex flex-col items-center justify-center transition-all duration-300 bg-white shadow-soft-sm">
                    <div class="text-3xl text-amber-500 mb-3"><i class="fas fa-envelope"></i></div>
                    <h6 class="font-bold text-slate-800 mb-2">Email</h6>
                    <a href="mailto:dendyfadhlullah46@gmail.com" class="text-slate-500 hover:text-amber-500 text-sm leading-relaxed break-all transition-colors duration-200">dendyfadhlullah46@gmail.com</a>
                </div>
                <!-- WhatsApp -->
                <div class="p-5 border border-slate-200 hover:border-amber-300 rounded-2xl text-center flex flex-col items-center justify-center transition-all duration-300 bg-white shadow-soft-sm">
                    <div class="text-3xl text-amber-500 mb-3"><i class="fas fa-mobile-alt"></i></div>
                    <h6 class="font-bold text-slate-800 mb-2">WhatsApp</h6>
                    <a href="https://wa.me/6285658080575" target="_blank" class="text-slate-500 hover:text-amber-500 text-sm leading-relaxed transition-colors duration-200">+62 856-5808-0575</a>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 flex items-center gap-3 mb-8">
                <span class="text-amber-500 text-lg">⏰</span>
                <div>
                    <span class="font-bold text-slate-800 text-sm block">Jam Operasional</span>
                    <span class="text-slate-500 text-xs">Senin – Sabtu, pukul 08.00 – 17.00 WIB</span>
                </div>
            </div>

            <div id="contactMap"></div>
            <div class="mt-3 mb-8 text-center">
                <small class="text-slate-400 flex items-center justify-center gap-1.5 text-xs"><i class="fas fa-map-marker-alt text-amber-500"></i> Bogor, Jawa Barat, Indonesia</small>
            </div>
            
            <div class="text-center">
                <a href="https://wa.me/6285658080575" target="_blank"
                   class="inline-flex items-center gap-2 px-6 py-3.5 bg-emerald-500 hover:bg-emerald-600 text-white font-bold rounded-full transition-all duration-300 shadow-soft-sm">
                    <i class="fab fa-whatsapp text-lg"></i> Chat via WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script data-navigate-once>
(function() {
    function initKontak() {
        const mapEl = document.getElementById('contactMap');
        if (!mapEl) return;
        const STORE_LATLNG = [-6.5971, 106.8060];
        const map = L.map('contactMap').setView(STORE_LATLNG, 19);
        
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

        const StoreIcon = L.divIcon({
            html: '<i class="fas fa-store"></i>',
            className: 'custom-div-icon',
            iconSize: [40, 40],
            iconAnchor: [20, 20]
        });

        L.marker(STORE_LATLNG, { icon: StoreIcon })
            .addTo(map)
            .bindPopup('<strong>DefaCraftStore Hub</strong><br>Bogor, Jawa Barat')
            .openPopup();

        // Fix Leaflet container recalculation bug
        setTimeout(() => {
            map.invalidateSize();
        }, 500);
    }

    initKontak();
    document.addEventListener('livewire:navigated', initKontak);
})();
</script>
@endpush
@endsection
