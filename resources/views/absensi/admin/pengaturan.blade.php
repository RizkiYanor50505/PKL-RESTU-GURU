@extends('absensi.layouts.app')

@section('title', 'Pengaturan Cabang · '.$lokasi->nama_lokasi)

@section('content')
@php
    $locationHistory = is_array($lokasi->location_history) ? $lokasi->location_history : [];
@endphp
<div class="space-y-6">

    @component('absensi.admin.partials.branch-bar', [
        'lokasi' => $lokasi,
        'branches' => $branches,
        'isSuperAdmin' => $isSuperAdmin,
        'routeName' => 'admin.pengaturan',
    ])
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.qr.display', $lokasi) }}" target="_blank" rel="noopener" class="btn-cta-teal !min-h-[38px] !py-1.5 !px-4 text-xs">
                <span>Layar Monitor QR</span>
            </a>
            <button type="button" onclick="openQrModal()" class="btn-cta-secondary !min-h-[38px] !py-1.5 !px-4 text-xs">
                <span>Kelola QR Cabang</span>
            </button>
        </div>
    @endcomponent

    <section id="geofenceMapCard" class="sage-card p-6 sm:p-7 space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b border-sage-border">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-teal tracking-tight">
                    Konfigurasi Titik Cabang, Radius &amp; Wi-Fi ({{ $lokasi->nama_lokasi }})
                </h1>
                <p class="text-xs sm:text-[13px] text-muted mt-1">
                    Cari alamat gedung, geser pin pada peta, atau perbarui IP Wi-Fi kantor untuk mengunci validasi scan QR cabang ini.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span id="liveCoordPill" class="font-mono text-xs font-bold text-teal bg-sage-recessed border border-sage-recessedBorder px-3 py-1 rounded-full tabular-nums">
                    <span id="liveCoordBadgeText">{{ number_format($lokasi->latitude, 6, '.', '') }}, {{ number_format($lokasi->longitude, 6, '.', '') }}</span>
                </span>
                <span id="liveRadiusPill" class="font-mono text-xs font-bold text-ink bg-sage-recessed border border-sage-recessedBorder px-3 py-1 rounded-full tabular-nums">
                    Radius: {{ $lokasi->radius_meters }} m
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-7 space-y-3.5">
                <div class="relative z-20 flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                    <div class="relative flex-1">
                        <input type="search" id="mapSearchInput"
                               placeholder="Cari gedung atau jalan (misal: Banjarmasin, Martapura, Banjarbaru)..."
                               autocomplete="off"
                               aria-label="Cari lokasi pada peta"
                               class="haptic-input h-10 pl-9 pr-20 text-xs">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-muted pointer-events-none">
                            <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                        </span>
                        <button type="button" id="btnSearchPlace"
                                class="absolute inset-y-1 right-1 px-3 rounded-lg bg-teal text-white text-[11px] font-bold hover:bg-teal-deep transition-colors duration-200">
                            Cari
                        </button>
                        <div id="mapSearchResults" class="hidden absolute left-0 right-0 top-full mt-1.5 bg-sage rounded-2xl border border-sage-border shadow-xs max-h-60 overflow-y-auto divide-y divide-sage-border z-30"></div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" id="btnUseMyGps"
                                class="inline-flex items-center justify-center gap-1.5 h-10 px-3.5 rounded-xl bg-teal hover:bg-teal-deep text-white text-xs font-bold transition-colors duration-200"
                                title="Ambil titik GPS perangkat Anda saat ini">
                            <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="2.2"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/></svg>
                            <span>Lokasi Saat Ini</span>
                        </button>

                        <button type="button" id="btnToggleMapLayer"
                                class="inline-flex items-center justify-center gap-1.5 h-10 px-3.5 rounded-xl bg-sage-soft hover:bg-sage-recessed text-teal border border-teal text-xs font-bold transition-colors duration-200">
                            <span id="mapLayerLabel">Satelit</span>
                        </button>
                    </div>
                </div>

                <div class="sage-subcard p-2.5 space-y-2.5 relative">
                    <div class="relative w-full h-[360px] sm:h-[410px] rounded-xl overflow-hidden border border-sage-recessedBorder z-10 bg-canvas">
                        <div id="adminGeofenceMap" class="w-full h-full"></div>
                        <div id="mapStatusIndicator" class="absolute inset-0 flex items-center justify-center bg-canvas/90 transition-opacity duration-300 pointer-events-none z-20">
                            <div class="text-xs text-muted font-mono flex items-center gap-2">
                                <span class="w-3.5 h-3.5 border-2 border-teal border-t-transparent rounded-full animate-spin"></span>
                                <span>Memuat peta interaktif...</span>
                            </div>
                        </div>
                    </div>

                    <div class="px-4 py-3 rounded-xl bg-sage border border-sage-border flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-start gap-2.5 min-w-0">
                            <span class="stat-icon-box !w-8 !h-8 !rounded-lg mt-0.5" aria-hidden="true">
                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/></svg>
                            </span>
                            <div class="min-w-0">
                                <div class="text-[11px] font-bold text-muted">Titik Pin Peta Aktif</div>
                                <div id="reverseGeocodeText" class="text-xs font-bold text-ink truncate mt-0.5">
                                    Geser pin peta atau klik pada peta untuk memuat alamat jalan...
                                </div>
                            </div>
                        </div>
                        <button type="button" id="btnCenterPin"
                                class="text-xs font-bold text-teal hover:underline shrink-0 self-end sm:self-center">
                            Pusatkan Pin
                        </button>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5">
                <form id="formUpdateLokasi" onsubmit="saveLokasiConfig(event)" class="sage-subcard p-5 space-y-4">
                    <input type="hidden" id="lokasiIdInput" name="lokasi_id" value="{{ $lokasi->id }}">

                    <div class="space-y-1.5">
                        <label for="lokasiNamaInput" class="block text-xs font-bold text-ink">
                            Nama Cabang / Titik Presensi
                        </label>
                        <input type="text" id="lokasiNamaInput" name="nama_lokasi" required
                               value="{{ $lokasi->nama_lokasi }}"
                               class="haptic-input h-10 text-xs font-bold">
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-ink">Koordinat GPS Cabang</span>
                            <button type="button" id="btnUseMyGpsForm" onclick="useCurrentLocation(this)"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-sage-soft border border-teal text-[11px] font-bold text-teal hover:bg-sage transition-colors duration-200">
                                <svg viewBox="0 0 24 24" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="2.2"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/></svg>
                                <span>Gunakan Lokasi Saat Ini</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-1.5">
                                <label for="lokasiLatInput" class="block text-xs font-bold text-ink">Latitude</label>
                                <input type="number" step="any" id="lokasiLatInput" name="latitude" required
                                       value="{{ $lokasi->latitude }}"
                                       class="haptic-input h-10 text-xs font-mono tabular-nums">
                            </div>

                            <div class="space-y-1.5">
                                <label for="lokasiLngInput" class="block text-xs font-bold text-ink">Longitude</label>
                                <input type="number" step="any" id="lokasiLngInput" name="longitude" required
                                       value="{{ $lokasi->longitude }}"
                                       class="haptic-input h-10 text-xs font-mono tabular-nums">
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2.5 p-4 rounded-xl bg-sage border border-sage-border">
                        <div class="flex items-center justify-between">
                            <label for="lokasiRadiusInput" class="text-xs font-bold text-ink">Radius Geofence Haversine</label>
                            <div class="flex items-center gap-1.5">
                                <input type="number" id="lokasiRadiusInput" name="radius_meters" min="10" max="5000" required
                                       value="{{ $lokasi->radius_meters }}"
                                       class="w-20 h-8 px-2 rounded-lg border border-sage-border bg-sage-recessed font-mono text-xs font-extrabold text-teal text-right tabular-nums">
                                <span class="text-xs font-bold text-muted">m</span>
                            </div>
                        </div>
                        <input type="range" id="lokasiRadiusSlider" min="10" max="1000" step="5"
                               value="{{ min(1000, max(10, $lokasi->radius_meters)) }}"
                               aria-label="Slider radius geofence"
                               class="w-full cursor-pointer">
                        <div class="flex justify-between text-[11px] font-mono text-muted">
                            <span>10m (Ketat)</span>
                            <span>100m (Ideal)</span>
                            <span>500m+ (Kawasan)</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between">
                                <label for="lokasiQrTokenInput" class="block text-xs font-bold text-ink">Token QR Cabang</label>
                                <button type="button" onclick="generateNewQrTokenField()" class="text-[11px] font-bold text-teal hover:underline">
                                    + Acak
                                </button>
                            </div>
                            <input type="text" id="lokasiQrTokenInput" name="qr_token" required
                                   value="{{ $lokasi->qr_token }}"
                                   class="haptic-input h-10 text-xs font-mono font-bold">
                        </div>

                        <div class="space-y-1.5">
                            <label for="lokasiRotateIntervalInput" class="block text-xs font-bold text-ink">Rotasi Otomatis</label>
                            <select id="lokasiRotateIntervalInput" name="qr_auto_rotate_minutes" class="haptic-input h-10 text-xs font-semibold py-0">
                                <option value="0" @selected(($lokasi->qr_auto_rotate_minutes ?? 0) === 0)>Manual</option>
                                <option value="1" @selected(($lokasi->qr_auto_rotate_minutes ?? 0) === 1)>Setiap 1 Menit</option>
                                <option value="5" @selected(($lokasi->qr_auto_rotate_minutes ?? 0) === 5)>Setiap 5 Menit</option>
                                <option value="15" @selected(($lokasi->qr_auto_rotate_minutes ?? 0) === 15)>Setiap 15 Menit</option>
                                <option value="30" @selected(($lokasi->qr_auto_rotate_minutes ?? 0) === 30)>Setiap 30 Menit</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <label for="lokasiAllowedIpsInput" class="block text-xs font-bold text-ink">
                                Daftar IP Wi-Fi Cabang (Pisahkan Koma)
                            </label>
                            <button type="button" onclick="appendCurrentClientIp(@json(request()->ip()))" class="text-[11px] font-bold text-teal hover:underline shrink-0">
                                + IP Saya
                            </button>
                        </div>
                        <input type="text" id="lokasiAllowedIpsInput" name="allowed_ips"
                               value="{{ implode(', ', $lokasi->allowed_ips ?? []) }}"
                               placeholder="103.14.88.19, 192.168.1.*, 127.0.0.1"
                               class="haptic-input h-10 text-xs font-mono">
                    </div>

                    <div class="pt-1">
                        <button type="submit" id="btnSaveLokasi" class="btn-cta-orange w-full">
                            <span id="btnSaveLokasiLabel">Simpan Konfigurasi Cabang</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div id="locationHistorySection" class="pt-5 border-t border-sage-border space-y-3.5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-extrabold text-teal tracking-tight">Riwayat Lokasi yang Digunakan ({{ $lokasi->nama_lokasi }})</h2>
                    <p class="text-xs text-muted mt-0.5">Setiap koordinat cabang yang disimpan tercatat di sini agar bisa dipakai ulang kapan saja.</p>
                </div>
                <span id="locationHistoryCount" class="font-mono text-xs font-bold text-teal tabular-nums">
                    {{ count($locationHistory) }} riwayat
                </span>
            </div>

            <div id="locationHistoryList" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @forelse($locationHistory as $item)
                    @php
                        $itemLat = (float) ($item['latitude'] ?? 0);
                        $itemLng = (float) ($item['longitude'] ?? 0);
                        $itemRad = (int) ($item['radius_meters'] ?? 100);
                        $itemName = (string) ($item['nama_lokasi'] ?? $lokasi->nama_lokasi);
                    @endphp
                    <div class="sage-subcard p-4 flex flex-col justify-between gap-3">
                        <div class="space-y-1.5 min-w-0">
                            <div class="flex items-start justify-between gap-2">
                                <span class="text-xs font-bold text-ink truncate">{{ $itemName }}</span>
                                <span class="font-mono text-[11px] font-bold text-muted shrink-0">{{ $itemRad }}m</span>
                            </div>
                            <div class="font-mono text-xs font-semibold text-teal tabular-nums">
                                {{ number_format($itemLat, 6, '.', '') }}, {{ number_format($itemLng, 6, '.', '') }}
                            </div>
                            @if(!empty($item['address']))
                                <p class="text-[11px] text-muted truncate" title="{{ $item['address'] }}">{{ $item['address'] }}</p>
                            @endif
                        </div>

                        <div class="flex items-center justify-between gap-2 pt-2.5 border-t border-sage-recessedBorder">
                            <span class="font-mono text-[11px] text-muted truncate">
                                {{ $item['saved_at'] ?? '-' }}@if(!empty($item['updated_by'])) · {{ $item['updated_by'] }}@endif
                            </span>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button"
                                        onclick="applyHistoryLocation({{ $itemLat }}, {{ $itemLng }}, {{ $itemRad }}, @json($itemName))"
                                        class="btn-cta-secondary !min-h-[32px] !py-1 !px-3 text-[11px] shrink-0">
                                    <span>Gunakan Lagi</span>
                                </button>
                                <button type="button"
                                        onclick="deleteHistoryLocation({{ $loop->index }}, this)"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-[#F7D8D8] text-[#8A1C24] border border-[#DF9EA3] hover:bg-[#F2C5C5] transition-colors duration-200 shrink-0 cursor-pointer"
                                        title="Hapus riwayat lokasi"
                                        aria-label="Hapus riwayat lokasi">
                                    <svg viewBox="0 0 24 24" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="md:col-span-2 lg:col-span-3 sage-subcard p-4 text-xs text-muted text-center">
                        Belum ada riwayat perubahan koordinat untuk cabang ini. Riwayat tersimpan otomatis saat Anda menekan Simpan Konfigurasi Cabang.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Modal Kelola QR Cabang -->
    <div id="modalQr" role="dialog" aria-modal="true" aria-labelledby="modalQrTitle" class="fixed inset-0 z-50 hidden bg-ink/60 backdrop-blur-sm items-end sm:items-center justify-center p-3 sm:p-4">
        <div class="sage-card w-full max-w-md max-h-[90dvh] overflow-y-auto p-6 sm:p-7 space-y-5" id="modalQrBox">
            <div class="flex items-center justify-between pb-3.5 border-b border-sage-border">
                <div>
                    <h2 id="modalQrTitle" class="text-lg font-extrabold text-teal">QR {{ $lokasi->nama_lokasi }}</h2>
                    <p class="font-mono text-xs text-muted mt-0.5">Kode Cabang: {{ $lokasi->kode_cabang ?? 'CBG' }}</p>
                </div>
                <button type="button" onclick="closeQrModal()" class="w-8 h-8 rounded-full bg-sage-recessed border border-sage-recessedBorder hover:bg-sage-soft flex items-center justify-center text-ink transition-colors duration-200" aria-label="Tutup">
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="sage-subcard p-6 text-center space-y-4">
                <div class="w-52 h-52 bg-sage-soft border border-sage-border rounded-2xl mx-auto flex flex-col items-center justify-center p-3">
                    <div id="modalQrCodeContainer" class="flex items-center justify-center [&_img]:mx-auto [&_canvas]:mx-auto"></div>
                </div>
                <div>
                    <div id="modalQrOfficeName" class="text-sm font-extrabold text-ink">{{ $lokasi->nama_lokasi }}</div>
                    <div id="activeQrTokenText" class="font-mono text-xs text-teal mt-0.5 font-bold">Token: {{ $lokasi->qr_token }}</div>
                    <p class="text-[11px] text-muted mt-1">Scan hanya berlaku jika karyawan berada di radius {{ $lokasi->radius_meters }}m dan terhubung Wi-Fi cabang ini.</p>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                <button type="button" onclick="downloadQrImage()" class="btn-cta-secondary w-full !px-2 text-xs">
                    <span>Unduh PNG</span>
                </button>
                <button type="button" onclick="printQrSheet()" class="btn-cta-secondary w-full !px-2 text-xs">
                    <span>Cetak</span>
                </button>
                <a href="{{ route('admin.qr.display', $lokasi) }}" target="_blank" rel="noopener" class="btn-cta-teal w-full !px-2 text-xs">
                    <span>Monitor</span>
                </a>
                <button type="button" onclick="rotateQrToken()" class="btn-cta-orange w-full !px-2 text-xs">
                    <span>Rotasi</span>
                </button>
            </div>
        </div>
    </div>

    <script>
        function openQrModal() {
            const m = document.getElementById('modalQr');
            if (m) {
                m.classList.remove('hidden');
                m.style.display = 'flex';
            }
            if (typeof window.renderModalQr === 'function') {
                const tokenInput = document.getElementById('lokasiQrTokenInput');
                window.renderModalQr(tokenInput ? tokenInput.value : @json($lokasi->qr_token));
            }
        }
        function closeQrModal() {
            const m = document.getElementById('modalQr');
            if (m) {
                m.classList.add('hidden');
                m.style.display = 'none';
            }
        }
    </script>

</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}" />
<style>
    #modalQr:not(.hidden) {
        display: flex !important;
    }
    #modalQr.hidden {
        display: none !important;
    }
    .gojek-pin-marker {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .gojek-pin-core {
        width: 36px;
        height: 36px;
        border-radius: 9999px 9999px 9999px 4px;
        transform: rotate(-45deg);
        background: #0F766E;
        border: 3px solid #F97316;
        box-shadow: 0 8px 18px rgba(15, 118, 110, 0.34);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .gojek-pin-dot {
        width: 11px;
        height: 11px;
        border-radius: 9999px;
        background: #F97316;
    }
</style>
@endpush

@push('scripts')
<script>
    window.HADIR_ADMIN_CONFIG = {
        lokasiId: {{ (int) $lokasi->id }},
        kodeCabang: @json($lokasi->kode_cabang ?? 'CBG'),
        updateLokasiUrl: @json(route('admin.lokasi.update')),
        deleteLokasiHistoryUrl: @json(route('admin.lokasi.history.delete', ['lokasi' => $lokasi, 'index' => '__INDEX__'])),
        rotateQrUrl: @json(route('admin.lokasi.rotate-qr', $lokasi)),
        csrfToken: @json(csrf_token()),
        qrToken: @json($lokasi->qr_token),
        officeName: @json($lokasi->nama_lokasi),
        latitude: {{ (float) $lokasi->latitude }},
        longitude: {{ (float) $lokasi->longitude }},
        radiusMeters: {{ (int) $lokasi->radius_meters }}
    };
</script>
<script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
<script src="{{ asset('vendor/qrcode/qrcode.min.js') }}"></script>
<script src="{{ asset('js/admin-dashboard.js') }}?v={{ time() }}"></script>
@endpush
