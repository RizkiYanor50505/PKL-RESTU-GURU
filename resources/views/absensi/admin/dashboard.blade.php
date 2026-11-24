@extends('absensi.layouts.app')

@section('title', 'Command Center HRD')

@section('content')
<div class="space-y-6">

    <!-- =========================================================
         ROW 1: UNIFIED SOFT SAGE EXECUTIVE HEADER + 4 KPI CARDS
         ========================================================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

        <!-- Left (7 cols): Unified Soft Sage Executive HRD Command Card -->
        <section class="lg:col-span-7 sage-card p-6 sm:p-7 flex flex-col justify-between gap-6">
            <div class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="inline-flex items-center gap-2 text-xs font-semibold text-teal bg-sage-recessed px-3.5 py-1.5 rounded-full border border-sage-recessedBorder">
                        <span class="w-2 h-2 rounded-full bg-teal" aria-hidden="true"></span>
                        <span id="bannerOfficeLabel">Executive HRD · {{ $lokasi->nama_lokasi }} ({{ $lokasi->radius_meters }}m)</span>
                    </div>
                    <span id="adminCurrentDate" class="font-mono text-xs font-semibold text-teal bg-sage-recessed px-3 py-1.5 rounded-full border border-sage-recessedBorder tabular-nums">
                        {{ now(config('attendance.timezone'))->locale('id')->translatedFormat('l, j M Y') }}
                    </span>
                </div>

                <div class="space-y-2">
                    <h1 class="text-xl sm:text-2xl font-extrabold text-teal tracking-tight">
                        Ringkasan Kehadiran &amp; Wilayah Kerja
                    </h1>
                    <p class="text-xs sm:text-sm text-muted leading-relaxed max-w-xl">
                        Presensi hari ini mencatat <span class="font-bold text-ink">38 dari 48 karyawan hadir</span>. Sistem memvalidasi koordinat GPS dalam radius {{ $lokasi->radius_meters }}m dan memverifikasi perizinan kerja.
                    </p>
                </div>

                <!-- Recessed Sage Operational Indicators -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                    <div class="sage-subcard p-3.5 flex items-center gap-3 text-xs">
                        <span class="w-9 h-9 rounded-xl bg-orange text-white flex items-center justify-center shrink-0">
                            <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 4v5c0 5-3.5 8-7 9-3.5-1-7-4-7-9V7l7-4z"/><path d="M12 9v4M12 16h.01"/></svg>
                        </span>
                        <div class="min-w-0">
                            <div class="font-bold text-ink">2 Percobaan Ditolak</div>
                            <div class="text-[11px] text-muted truncate mt-0.5">Presensi dari luar radius kantor</div>
                        </div>
                    </div>

                    <div class="sage-subcard p-3.5 flex items-center gap-3 text-xs">
                        <span class="stat-icon-box" aria-hidden="true">
                            <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8"/></svg>
                        </span>
                        <div class="min-w-0">
                            <div id="heroPendingLeave" class="font-bold text-ink">{{ $pendingLeaves->isEmpty() ? '0 Berkas Izin Menunggu' : $pendingLeaves->count().' Berkas Izin Menunggu' }}</div>
                            <div class="text-[11px] text-muted truncate mt-0.5">Perlu keputusan persetujuan manajer</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Operational Action Bar -->
            <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2.5 pt-4 border-t border-sage-border">
                <button type="button" onclick="document.getElementById('geofenceMapCard').scrollIntoView({behavior: 'smooth'})"
                        class="btn-cta-orange text-xs sm:text-sm">
                    <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/></svg>
                    <span>Atur Titik Peta &amp; Geofence</span>
                </button>

                <button type="button" onclick="openQrModal()"
                        class="btn-cta-secondary text-xs sm:text-sm">
                    <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="6" height="6" rx="1"/><rect x="15" y="3" width="6" height="6" rx="1"/><rect x="3" y="15" width="6" height="6" rx="1"/><path d="M15 15h2v2h-2zM19 19h2v2h-2z"/></svg>
                    <span>Kelola QR Statis</span>
                </button>

                <button type="button" onclick="showToast('Ekspor Laporan CSV', 'Berkas rekap_kehadiran_bulanan.csv berhasil diunduh.', true)"
                        class="btn-cta-secondary text-xs sm:text-sm">
                    <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    <span>Ekspor CSV</span>
                </button>
            </div>
        </section>

        <!-- Right (5 cols): 4 Soft Sage KPI Cards with #0F766E Inline SVG Icon Boxes -->
        <div class="lg:col-span-5 grid grid-cols-2 gap-4">

            <div class="sage-card p-5 flex flex-col justify-between gap-2.5">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-xs font-bold text-ink leading-snug">Tepat Waktu</span>
                    <span class="stat-icon-box" aria-hidden="true">
                        <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2 4-4"/></svg>
                    </span>
                </div>
                <div>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-2xl sm:text-3xl font-extrabold font-mono text-teal tabular-nums">38</span>
                        <span class="text-xs font-semibold text-muted tabular-nums">/ 48</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-sage-track mt-2.5 overflow-hidden">
                        <div class="h-full bg-teal rounded-full" style="width: 79%"></div>
                    </div>
                </div>
                <div class="text-[11px] font-bold text-teal tabular-nums">79,1% Hadir &lt; 08:15</div>
            </div>

            <div class="sage-card p-5 flex flex-col justify-between gap-2.5">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-xs font-bold text-ink leading-snug">Terlambat</span>
                    <span class="stat-icon-box" aria-hidden="true">
                        <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    </span>
                </div>
                <div>
                    <span class="text-2xl sm:text-3xl font-extrabold font-mono text-teal tabular-nums">4</span>
                    <span class="text-xs font-semibold text-muted ml-1">orang</span>
                </div>
                <div class="text-[11px] font-bold text-orange-text">Lewat Toleransi 15m</div>
            </div>

            <div class="sage-card p-5 flex flex-col justify-between gap-2.5">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-xs font-bold text-ink leading-snug">Izin &amp; Cuti</span>
                    <span class="stat-icon-box" aria-hidden="true">
                        <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8"/></svg>
                    </span>
                </div>
                <div>
                    <span id="kpiLeaveCount" class="text-2xl sm:text-3xl font-extrabold font-mono text-teal tabular-nums">{{ $onLeaveTodayCount }}</span>
                    <span class="text-xs font-semibold text-muted ml-1">orang</span>
                </div>
                <div id="kpiLeaveSub" class="text-[11px] font-bold {{ $pendingLeaves->isEmpty() ? 'text-teal' : 'text-orange-text' }}">{{ $pendingLeaves->count() }} Menunggu Keputusan</div>
            </div>

            <div class="sage-card p-5 flex flex-col justify-between gap-2.5">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-xs font-bold text-ink leading-snug">Ditolak Geofence</span>
                    <span class="stat-icon-box" aria-hidden="true">
                        <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 4v5c0 5-3.5 8-7 9-3.5-1-7-4-7-9V7l7-4z"/><path d="M12 9v4M12 16h.01"/></svg>
                    </span>
                </div>
                <div>
                    <span class="text-2xl sm:text-3xl font-extrabold font-mono text-teal tabular-nums">2</span>
                    <span class="text-xs font-semibold text-muted ml-1">blokir</span>
                </div>
                <div class="text-[11px] font-bold text-orange-text">Luar Radius &amp; IP Asing</div>
            </div>

        </div>

    </div>

    <!-- =========================================================
         ROW 1.5: INTERACTIVE GEOFENCE MAP & OFFICE PIN CONFIGURATOR
         ========================================================= -->
    <section id="geofenceMapCard" class="sage-card p-6 sm:p-7 space-y-6">

        <!-- Header Strip -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b border-sage-border">
            <div>
                <span class="eyebrow-tag">Geofence &amp; Titik Koordinat Kantor</span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-teal tracking-tight mt-2">
                    Peta Interaktif Penentu Lokasi &amp; Radius Presensi
                </h2>
                <p class="text-xs sm:text-[13px] text-muted mt-1">
                    Cari alamat gedung, geser pin secara langsung, atau klik titik mana saja di peta untuk menetapkan pusat radius Haversine.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span id="liveCoordPill" class="badge-pill badge-teal-solid font-mono tabular-nums">
                    <span id="liveCoordBadgeText">{{ number_format($lokasi->latitude, 6, '.', '') }}, {{ number_format($lokasi->longitude, 6, '.', '') }}</span>
                </span>
                <span id="liveRadiusPill" class="badge-pill badge-neutral font-mono tabular-nums">
                    Radius: {{ $lokasi->radius_meters }} m
                </span>
            </div>
        </div>

        <!-- 12-Col Layout: Left Interactive Map (7 cols) + Right Controls Form (5 cols) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Left (7 cols): Interactive Leaflet Map & Search Bar -->
            <div class="lg:col-span-7 space-y-3.5">

                <!-- Search Bar & Map Layer Switcher -->
                <div class="relative z-20 flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                    <div class="relative flex-1">
                        <input type="search" id="mapSearchInput"
                               placeholder="Cari gedung, jalan, atau kota (misal: Monas, Gedung Sate, Surabaya)..."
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

                        <!-- Dropdown Search Results -->
                        <div id="mapSearchResults" class="hidden absolute left-0 right-0 top-full mt-1.5 bg-sage rounded-2xl border border-sage-border shadow-xs max-h-60 overflow-y-auto divide-y divide-sage-border z-30"></div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" id="btnUseMyGps"
                                class="inline-flex items-center justify-center gap-1.5 h-10 px-3.5 rounded-xl bg-teal hover:bg-teal-deep text-white text-xs font-bold transition-colors duration-200"
                                title="Gunakan titik GPS perangkat Anda saat ini">
                            <span>GPS Saya</span>
                        </button>

                        <button type="button" id="btnToggleMapLayer"
                                class="inline-flex items-center justify-center gap-1.5 h-10 px-3.5 rounded-xl bg-sage-soft hover:bg-sage-recessed text-teal border border-teal text-xs font-bold transition-colors duration-200"
                                title="Ganti tampilan Peta Jalan / Satelit">
                            <span id="mapLayerLabel">Satelit</span>
                        </button>
                    </div>
                </div>

                <!-- Map Canvas Enclosure -->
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

                    <!-- Bottom Address Bar -->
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

            <!-- Right (5 cols): Coordinate & Geofence Parameter Form -->
            <div class="lg:col-span-5">
                <form id="formUpdateLokasi" onsubmit="saveLokasiConfig(event)" class="sage-subcard p-5 space-y-4">

                    <div class="space-y-1.5">
                        <label for="lokasiNamaInput" class="block text-xs font-bold text-ink">
                            Nama Kantor / Titik Presensi
                        </label>
                        <input type="text" id="lokasiNamaInput" name="nama_lokasi" required
                               value="{{ $lokasi->nama_lokasi }}"
                               placeholder="Contoh: Kantor Pusat Jakarta"
                               class="haptic-input h-10 text-xs font-bold">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <label for="lokasiLatInput" class="block text-xs font-bold text-ink">
                                Latitude
                            </label>
                            <input type="number" step="any" id="lokasiLatInput" name="latitude" required
                                   value="{{ $lokasi->latitude }}"
                                   class="haptic-input h-10 text-xs font-mono tabular-nums">
                        </div>

                        <div class="space-y-1.5">
                            <label for="lokasiLngInput" class="block text-xs font-bold text-ink">
                                Longitude
                            </label>
                            <input type="number" step="any" id="lokasiLngInput" name="longitude" required
                                   value="{{ $lokasi->longitude }}"
                                   class="haptic-input h-10 text-xs font-mono tabular-nums">
                        </div>
                    </div>

                    <div class="space-y-2.5 p-4 rounded-xl bg-sage border border-sage-border">
                        <div class="flex items-center justify-between">
                            <label for="lokasiRadiusInput" class="text-xs font-bold text-ink">
                                Radius Geofence Haversine
                            </label>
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

                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label for="lokasiQrTokenInput" class="block text-xs font-bold text-ink">
                                Token QR Statis Kantor
                            </label>
                            <button type="button" onclick="generateNewQrTokenField()" class="text-[11px] font-bold text-teal hover:underline">
                                + Acak Token Baru
                            </button>
                        </div>
                        <input type="text" id="lokasiQrTokenInput" name="qr_token" required
                               value="{{ $lokasi->qr_token }}"
                               class="haptic-input h-10 text-xs font-mono font-bold">
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label for="lokasiAllowedIpsInput" class="block text-xs font-bold text-ink">
                                Daftar IP Wi-Fi Kantor (Pisahkan Koma)
                            </label>
                            <button type="button" onclick="appendCurrentClientIp(@json(request()->ip()))" class="text-[11px] font-bold text-teal hover:underline">
                                + IP Saya ({{ request()->ip() }})
                            </button>
                        </div>
                        <input type="text" id="lokasiAllowedIpsInput" name="allowed_ips"
                               value="{{ implode(', ', $lokasi->allowed_ips ?? []) }}"
                               placeholder="103.14.88.19, 127.0.0.1"
                               class="haptic-input h-10 text-xs font-mono">
                    </div>

                    <div class="pt-1">
                        <button type="submit" id="btnSaveLokasi" class="btn-cta-orange w-full">
                            <span id="btnSaveLokasiLabel">Simpan Titik Lokasi &amp; Geofence</span>
                        </button>
                    </div>

                </form>
            </div>

        </div>

    </section>

    <!-- =========================================================
         ROW 2: MODERN LIVE ATTENDANCE AUDIT TABLE + APPROVAL & DEVICE RAIL
         ========================================================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left (8 cols): Live Verification Feed Table -->
        <div class="lg:col-span-8 space-y-6">

            <section class="sage-card p-6 sm:p-7 space-y-5">

                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-sage-border">
                    <div>
                        <span class="eyebrow-tag">Audit Kehadiran Real-Time</span>
                        <h2 class="text-xl font-extrabold text-teal tracking-tight mt-2">Log Verifikasi 8 Lapisan Hari Ini</h2>
                    </div>
                    <span id="adminRowCount" class="font-mono text-xs font-bold text-teal bg-sage-recessed border border-sage-recessedBorder px-3 py-1.5 rounded-full tabular-nums">
                        5 dari 45 catatan
                    </span>
                </div>

                <!-- Filter Pill Strip & Search -->
                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
                    <div class="w-full xl:w-auto overflow-x-auto no-scrollbar scroll-smooth -mx-1 px-1 py-0.5" style="-webkit-overflow-scrolling: touch; touch-action: pan-x;">
                        <div class="filter-pill-group inline-flex items-center gap-1 min-w-max whitespace-nowrap">
                            <button type="button" onclick="filterAdminLogs('semua', this)" class="filter-pill-status admin-tab-btn island-link active shrink-0 cursor-pointer" aria-pressed="true">
                                Semua (5)
                            </button>
                            <button type="button" onclick="filterAdminLogs('hadir', this)" class="filter-pill-status admin-tab-btn island-link shrink-0 cursor-pointer" aria-pressed="false">
                                Hadir (2)
                            </button>
                            <button type="button" onclick="filterAdminLogs('terlambat', this)" class="filter-pill-status admin-tab-btn island-link shrink-0 cursor-pointer" aria-pressed="false">
                                Telat (1)
                            </button>
                            <button type="button" onclick="filterAdminLogs('izin', this)" class="filter-pill-status admin-tab-btn island-link shrink-0 cursor-pointer" aria-pressed="false">
                                Izin (1)
                            </button>
                            <button type="button" onclick="filterAdminLogs('ditolak', this)" class="filter-pill-status admin-tab-btn island-link shrink-0 cursor-pointer" aria-pressed="false">
                                Ditolak (1)
                            </button>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <div class="relative flex-1 sm:w-52">
                            <input type="search" id="searchEmployeeInput" oninput="searchAdminLogs(this.value)"
                                   placeholder="Cari nama atau NIK..."
                                   aria-label="Cari karyawan"
                                   class="haptic-input h-10 pl-9 text-xs">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-muted pointer-events-none">
                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                            </span>
                        </div>

                        <select id="divisionFilterSelect" onchange="filterAdminDivision(this.value)" aria-label="Filter divisi" class="haptic-input h-10 w-full sm:w-auto py-0 pr-7 text-xs font-semibold">
                            <option value="semua">Semua Divisi</option>
                            <option value="IT Development">IT Development</option>
                            <option value="Desain Produk">Desain Produk</option>
                            <option value="Keuangan">Keuangan</option>
                            <option value="Marketing">Marketing</option>
                        </select>
                    </div>
                </div>

                <!-- Modern Spacious Soft Sage Table -->
                <div class="sage-table-wrap overflow-x-auto">
                    <table class="sage-table min-w-[660px]">
                        <caption class="sr-only">Log verifikasi kehadiran karyawan hari ini</caption>
                        <thead>
                            <tr>
                                <th scope="col">Karyawan &amp; Perangkat</th>
                                <th scope="col">Status</th>
                                <th scope="col">Waktu &amp; Telemetri</th>
                                <th scope="col" class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="adminAttendanceTable">

                            <!-- Row 1: Ahmad Fauzi -->
                            <tr class="admin-log-row"
                                data-status="hadir" data-division="IT Development" data-search="ahmad fauzi pkl-2026-081">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-teal text-white font-bold text-xs flex items-center justify-center shrink-0">
                                            AF
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-ink">Ahmad Fauzi</div>
                                            <div class="text-xs text-muted mt-0.5">
                                                IT Development · <span class="font-mono">PKL-2026-081</span> · Samsung A54
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-pill badge-teal-solid">Tepat Waktu</span>
                                </td>
                                <td>
                                    <div class="font-mono text-xs font-bold text-teal tabular-nums">07:52 WIB · 18 m</div>
                                    <div class="font-mono text-[11px] text-muted tabular-nums mt-0.5">IP 103.14.88.19</div>
                                </td>
                                <td class="text-right">
                                    <button type="button" onclick="showToast('Audit Log #ATT-081', 'Seluruh 8 lapisan validasi Ahmad Fauzi lolos pemeriksaan.', true)"
                                            class="btn-cta-secondary !min-h-[36px] !py-1.5 !px-3.5 text-xs">
                                        <span>Audit</span>
                                    </button>
                                </td>
                            </tr>

                            <!-- Row 2: Nadya Putri -->
                            <tr class="admin-log-row"
                                data-status="hadir" data-division="IT Development" data-search="nadya putri pkl-2026-085">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-teal text-white font-bold text-xs flex items-center justify-center shrink-0">
                                            NP
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-ink">Nadya Putri</div>
                                            <div class="text-xs text-muted mt-0.5">
                                                IT Development · <span class="font-mono">PKL-2026-085</span> · iPhone 13
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-pill badge-teal-solid">Tepat Waktu</span>
                                </td>
                                <td>
                                    <div class="font-mono text-xs font-bold text-teal tabular-nums">07:49 WIB · 14 m</div>
                                    <div class="font-mono text-[11px] text-muted tabular-nums mt-0.5">IP 103.14.88.19</div>
                                </td>
                                <td class="text-right">
                                    <button type="button" onclick="showToast('Audit Log #ATT-085', 'Seluruh 8 lapisan validasi Nadya Putri lolos pemeriksaan.', true)"
                                            class="btn-cta-secondary !min-h-[36px] !py-1.5 !px-3.5 text-xs">
                                        <span>Audit</span>
                                    </button>
                                </td>
                            </tr>

                            <!-- Row 3: Rian Pratama (Terlambat) -->
                            <tr class="admin-log-row"
                                data-status="terlambat" data-division="Desain Produk" data-search="rian pratama pkl-2026-092">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-orange text-white font-bold text-xs flex items-center justify-center shrink-0">
                                            RP
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-ink">Rian Pratama</div>
                                            <div class="text-xs text-muted mt-0.5">
                                                Desain Produk · <span class="font-mono">PKL-2026-092</span> · Redmi Note 12
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-pill badge-orange-solid">Telat 22m</span>
                                </td>
                                <td>
                                    <div class="font-mono text-xs font-bold text-orange-text tabular-nums">08:22 WIB · 34 m</div>
                                    <div class="font-mono text-[11px] text-muted tabular-nums mt-0.5">IP 103.14.88.19</div>
                                </td>
                                <td class="text-right">
                                    <button type="button" onclick="showToast('Catatan Keterlambatan', 'Rian Pratama masuk pukul 08:22 WIB (melewati toleransi 08:15).', false)"
                                            class="btn-cta-secondary !min-h-[36px] !py-1.5 !px-3.5 text-xs">
                                        <span>Audit</span>
                                    </button>
                                </td>
                            </tr>

                            <!-- Row 4: Siti Nurhaliza (Izin) -->
                            <tr class="admin-log-row"
                                data-status="izin" data-division="Keuangan" data-search="siti nurhaliza pkl-2026-044">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-sage-recessed border border-sage-recessedBorder text-teal font-bold text-xs flex items-center justify-center shrink-0">
                                            SN
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-ink">Siti Nurhaliza</div>
                                            <div class="text-xs text-muted mt-0.5">
                                                Keuangan · <span class="font-mono">PKL-2026-044</span> · Surat Dokter (2 Hari)
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span id="rowSitiStatusPill" class="badge-pill badge-orange-solid">Menunggu HRD</span>
                                </td>
                                <td>
                                    <div class="font-mono text-xs font-bold text-ink tabular-nums">07:40 WIB</div>
                                    <div class="text-[11px] text-muted mt-0.5">1-2 Nov 2026</div>
                                </td>
                                <td class="text-right">
                                    <button type="button" onclick="document.getElementById('leaveApprovalCard').scrollIntoView({behavior: 'smooth'})"
                                            class="btn-cta-secondary !min-h-[36px] !py-1.5 !px-3.5 text-xs">
                                        <span>Tinjau</span>
                                    </button>
                                </td>
                            </tr>

                            <!-- Row 5: Dimas Aditya (Ditolak Server) -->
                            <tr class="admin-log-row"
                                data-status="ditolak" data-division="Marketing" data-search="dimas aditya pkl-2026-054">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-orange text-white font-bold text-xs flex items-center justify-center shrink-0">
                                            DA
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-ink">Dimas Aditya</div>
                                            <div class="text-xs text-orange-strong mt-0.5">
                                                Marketing · <span class="font-mono">PKL-2026-054</span> · Luar Radius &amp; IP Seluler
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-pill badge-orange-solid">Ditolak Server</span>
                                </td>
                                <td>
                                    <div class="font-mono text-xs font-bold text-orange-strong tabular-nums">07:59 WIB · 420 m</div>
                                    <div class="font-mono text-[11px] text-orange-text tabular-nums mt-0.5">IP 180.244.12.91</div>
                                </td>
                                <td class="text-right">
                                    <button type="button" onclick="showToast('Anomali Lapisan 4 & 6', 'Ditolak otomatis: Jarak 420 m (>100 m) dan bukan IP Wi-Fi kantor.', false)"
                                            class="btn-cta-secondary !min-h-[36px] !py-1.5 !px-3.5 text-xs">
                                        <span>Blokir</span>
                                    </button>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                <div id="adminEmptyState" class="hidden sage-subcard py-10 px-4 text-center space-y-1">
                    <p class="text-sm font-bold text-ink">Tidak ada catatan kehadiran yang cocok dengan filter ini.</p>
                    <p class="text-xs text-muted">Ubah kata kunci pencarian atau pilih tab Semua.</p>
                </div>

            </section>

        </div>

        <!-- Right (4 cols): Approval Action Queue & Hardware Reset -->
        <aside class="lg:col-span-4 space-y-6">

            <!-- Leave Approval Card -->
            <section id="leaveApprovalCard" class="sage-card p-6 space-y-5">
                <div class="flex items-center justify-between gap-2 pb-3.5 border-b border-sage-border">
                    <div>
                        <span class="eyebrow-tag">Keputusan Manajer</span>
                        <h2 class="text-base font-extrabold text-teal mt-1.5">Antrean Persetujuan Izin</h2>
                    </div>
                    <span id="approvalQueueBadge" class="badge-pill {{ $pendingLeaves->isEmpty() ? 'badge-teal-solid' : 'badge-orange-solid' }}">
                        {{ $pendingLeaves->isEmpty() ? 'Semua Selesai' : $pendingLeaves->count().' Menunggu' }}
                    </span>
                </div>

                <div id="approvalList" class="space-y-3.5">
                    @forelse($pendingLeaves as $leave)
                        <div id="leaveCard-{{ $leave->id }}" class="approval-item sage-subcard p-4 space-y-3.5">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="text-sm font-bold text-ink">{{ $leave->user->name }}</div>
                                    <div class="text-xs text-muted mt-0.5">{{ $leave->user->division }} · {{ $leave->jenis }} ({{ $leave->durationDays() }} Hari)</div>
                                </div>
                                <span class="font-mono text-[11px] text-muted tabular-nums shrink-0">{{ $leave->created_at->timezone(config('attendance.timezone'))->format('d M H:i') }} WIB</span>
                            </div>

                            <div class="font-mono text-[11px] text-muted tabular-nums">{{ $leave->tgl_mulai->translatedFormat('j M Y') }} - {{ $leave->tgl_selesai->translatedFormat('j M Y') }}</div>

                            <p class="text-xs text-ink bg-sage p-3 rounded-xl border border-sage-border leading-relaxed">"{{ $leave->alasan }}"</p>

                            @if($leave->foto_bukti)
                                <a href="{{ route('admin.izin.bukti', $leave) }}" target="_blank" rel="noopener" title="{{ basename($leave->foto_bukti) }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-sage-soft border border-teal flex items-center justify-between gap-3 text-xs hover:bg-sage transition-colors duration-200 min-w-0">
                                    <span class="min-w-0 flex-1 font-bold text-teal truncate">{{ basename($leave->foto_bukti) }}</span>
                                    <span class="font-mono text-teal shrink-0">Buka</span>
                                </a>
                            @endif

                            <div class="leave-actions grid grid-cols-2 gap-2.5 pt-1">
                                <button type="button" onclick="decideLeave({{ $leave->id }}, true)" class="btn-cta-teal w-full !min-h-[38px] !py-1.5 text-xs">
                                    <span>Setujui</span>
                                </button>
                                <button type="button" onclick="decideLeave({{ $leave->id }}, false)" class="btn-cta-orange w-full !min-h-[38px] !py-1.5 text-xs">
                                    <span>Tolak</span>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div id="approvalEmpty" class="sage-subcard p-4 text-xs font-semibold text-teal text-center">Tidak ada pengajuan izin yang menunggu keputusan.</div>
                    @endforelse
                </div>
            </section>

            <!-- Reset Device Binding Card -->
            <section class="sage-card p-6 space-y-4">
                <div class="pb-3.5 border-b border-sage-border">
                    <span class="eyebrow-tag">Otoritas Perangkat</span>
                    <h2 class="text-base font-extrabold text-teal mt-1.5">Reset Device Binding</h2>
                    <p class="text-xs text-muted mt-0.5">Buka kunci hardware jika karyawan mengganti ponsel baru.</p>
                </div>

                <form onsubmit="handleDeviceReset(event)" class="space-y-4">
                    <div class="space-y-1.5">
                        <label for="resetDeviceNik" class="block text-xs font-bold text-ink">NIK / Nama Karyawan</label>
                        <input type="text" id="resetDeviceNik" required placeholder="Contoh: PKL-2026-081" class="haptic-input h-10 text-xs">
                    </div>

                    <div class="space-y-1.5">
                        <label for="resetDeviceReason" class="block text-xs font-bold text-ink">Alasan Otorisasi</label>
                        <select id="resetDeviceReason" class="haptic-input h-10 text-xs py-0">
                            <option value="Pergantian perangkat baru">Pergantian perangkat baru</option>
                            <option value="Reset browser / sistem operasi">Reset browser / sistem operasi</option>
                            <option value="Kehilangan perangkat lama">Kehilangan perangkat lama</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-cta-secondary w-full text-xs">
                        <span>Reset Kunci Perangkat</span>
                    </button>
                </form>
            </section>

        </aside>

    </div>

    <!-- Modal Kelola QR Statis -->
    <div id="modalQr" role="dialog" aria-modal="true" aria-labelledby="modalQrTitle" class="fixed inset-0 z-50 hidden bg-ink/60 backdrop-blur-sm items-end sm:items-center justify-center p-3 sm:p-4">
        <div class="sage-card w-full max-w-md max-h-[90dvh] overflow-y-auto p-6 sm:p-7 space-y-5" id="modalQrBox">
            <div class="flex items-center justify-between pb-3.5 border-b border-sage-border">
                <div>
                    <span class="eyebrow-tag">Kriptografi Lokasi</span>
                    <h2 id="modalQrTitle" class="text-lg font-extrabold text-teal mt-1.5">QR Statis Kantor Pusat</h2>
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
                    <p class="text-[11px] text-muted mt-1">Pindai kode QR matriks di atas menggunakan pemindai kamera karyawan.</p>
                </div>
                <span class="badge-pill badge-teal-solid">Aktif &amp; Terenkripsi</span>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button type="button" onclick="printQrSheet()" class="btn-cta-secondary w-full text-xs">
                    <span>Cetak / PDF</span>
                </button>
                <button type="button" onclick="rotateQrToken()" class="btn-cta-orange w-full text-xs">
                    <span>Rotasi Token</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Immediate Fast-Path Script for Modal Ergonomics -->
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
        updateLokasiUrl: @json(route('admin.lokasi.update')),
        leaveDecideUrl: @json(route('admin.izin.decide', ['izin' => '__ID__'])),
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
