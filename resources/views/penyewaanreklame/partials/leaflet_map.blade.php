@php
    $mapsUrl = $titik->google_maps_url
        ?? ($titik->latitude && $titik->longitude
            ? "https://maps.google.com/?q={$titik->latitude},{$titik->longitude}"
            : null);
    $mapId = 'leaflet-map-' . $titik->id;
@endphp

<div class="grid gap-5 lg:grid-cols-2">
    {{-- Kiri: Foto Fisik Papan Reklame --}}
    <div class="sage-card overflow-hidden">
        <div class="border-b border-sage-border px-4 py-3 text-xs font-semibold uppercase tracking-wide text-muted">
            Foto Fisik Papan Reklame
        </div>
        <div class="aspect-video bg-sage-recessed">
            @if ($titik->foto_papan)
                <img src="{{ asset('storage/' . $titik->foto_papan) }}" alt="{{ $titik->kode_titik }}"
                     class="h-full w-full object-cover">
            @else
                <div class="flex h-full w-full flex-col items-center justify-center p-6 text-center text-muted">
                    <svg class="h-10 w-10 text-teal/60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                        <rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 15l-5-5L5 20"/>
                    </svg>
                    <span class="mt-2 text-xs">Foto fisik papan reklame belum diunggah</span>
                </div>
            @endif
        </div>
    </div>

    {{-- Kanan: Peta Lokasi & Tautan Google Maps --}}
    <div class="sage-card flex flex-col overflow-hidden">
        <div class="flex items-center justify-between border-b border-sage-border px-4 py-3">
            <span class="text-xs font-semibold uppercase tracking-wide text-muted">
                Peta Lokasi &amp; Koordinat Maps
            </span>
            @if ($mapsUrl)
                <a href="{{ $mapsUrl }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1 text-xs font-semibold text-teal hover:text-teal-deep">
                    <i class="ph ph-arrow-square-out text-sm"></i>
                    Buka di Google Maps
                </a>
            @endif
        </div>

        <div class="relative z-0 isolate flex-1 bg-sage-recessed" style="min-height: 240px;">
            @if ($titik->latitude && $titik->longitude)
                <div id="{{ $mapId }}" class="relative z-0 h-full w-full" style="min-height: 240px;"></div>
            @elseif ($mapsUrl)
                <div class="flex h-full flex-col items-center justify-center p-6 text-center">
                    <span class="stat-icon-box stat-icon-box-orange">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.33-6-10a6 6 0 1112 0c0 4.67-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/>
                        </svg>
                    </span>
                    <p class="mt-3 text-sm font-semibold text-ink">Tautan Google Maps Tersedia</p>
                    <p class="mt-1 text-xs text-muted">Koordinat lintang/bujur belum dipecah, gunakan tombol berikut untuk membuka peta langsung.</p>
                    <a href="{{ $mapsUrl }}" target="_blank" rel="noopener"
                       class="btn-cta mt-4 gap-1.5 px-5 text-xs">
                        <i class="ph ph-map-trifold text-base"></i>
                        Buka Google Maps
                    </a>
                </div>
            @else
                <div class="flex h-full flex-col items-center justify-center p-6 text-center text-muted">
                    <svg class="h-10 w-10 text-teal/60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.33-6-10a6 6 0 1112 0c0 4.67-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/>
                    </svg>
                    <p class="mt-2 text-xs">Koordinat Google Maps belum dilengkapi (baru tersedia alamat teks &amp; patokan lokasi).</p>
                </div>
            @endif
        </div>
    </div>
</div>

@if ($titik->latitude && $titik->longitude)
    @push('styles')
        <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
    @endpush

    @push('scripts')
        <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const lat = {{ $titik->latitude }};
                const lng = {{ $titik->longitude }};
                const map = L.map(@json($mapId)).setView([lat, lng], 16);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);

                const pinIcon = L.divIcon({
                    className: 'custom-reklame-pin',
                    html: '<div style="width:28px;height:28px;border-radius:9999px;background:#0F766E;border:3px solid #F5F9F8;box-shadow:0 4px 10px rgba(15,46,43,0.28);"></div>',
                    iconSize: [28, 28],
                    iconAnchor: [14, 14]
                });

                L.marker([lat, lng], { icon: pinIcon })
                    .addTo(map)
                    .bindPopup(@json($titik->kode_titik . ' — ' . $titik->wilayah))
                    .openPopup();
            });
        </script>
    @endpush
@endif

