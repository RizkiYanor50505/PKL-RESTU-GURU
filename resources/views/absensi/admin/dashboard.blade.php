@extends('absensi.layouts.app')

@section('title', 'Portal Manajemen · '.$lokasi->nama_lokasi)

@section('content')
@php
    $totalEmployees = $branchEmployees->count();
    $attendancePct = $totalEmployees > 0 ? min(100, round(($presentTodayCount / $totalEmployees) * 100)) : 0;
    $summary = $recap['summary'];
    $exportUrl = route('admin.rekap.export', ['lokasi_id' => $lokasi->id, 'month' => $recap['month']]);
@endphp
<div class="space-y-6">

    <!-- Branch Switcher & Month Filter Strip -->
    <section class="sage-card p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="space-y-2">
            <div class="flex flex-wrap items-center gap-2">
                <span class="eyebrow-tag">Kontrol Cabang</span>
                <span class="badge-pill badge-teal-solid font-mono">{{ $lokasi->kode_cabang ?? 'CBG' }}</span>
                <span class="text-xs font-semibold text-muted">
                    {{ $isSuperAdmin ? 'Mode Super Admin (4 Cabang Aktif)' : 'Manajemen Cabang · Akses Cabang Penugasan' }}
                </span>
            </div>

            @if($isSuperAdmin && $branches->count() > 1)
                <div class="flex flex-wrap items-center gap-1.5 filter-pill-group w-fit" role="navigation" aria-label="Pilih cabang">
                    @foreach($branches as $branch)
                        <a href="{{ route('admin.dashboard', ['lokasi_id' => $branch->id, 'month' => $recap['month']]) }}"
                           class="island-link {{ $branch->id === $lokasi->id ? 'active' : '' }}"
                           @if($branch->id === $lokasi->id) aria-current="page" @endif>
                            <span>{{ $branch->nama_lokasi }}</span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-sm font-extrabold text-teal">{{ $lokasi->nama_lokasi }}</div>
            @endif
        </div>

        <search>
            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="lokasi_id" value="{{ $lokasi->id }}">
                <label for="recapMonthSelect" class="text-xs font-bold text-ink">Periode Rekap:</label>
                <select id="recapMonthSelect" name="month" class="haptic-input h-10 w-auto py-0 pr-8 text-xs font-semibold">
                    @foreach($availableMonths as $m)
                        <option value="{{ $m['value'] }}" @selected($recap['month'] === $m['value'])>{{ $m['label'] }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-cta-teal !min-h-[40px] !py-2 !px-4 text-xs">
                    <span>Terapkan</span>
                </button>
            </form>
        </search>
    </section>

    <!-- ROW 1: EXECUTIVE HEADER + 4 REAL KPI CARDS -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

        <section class="lg:col-span-7 sage-card p-6 sm:p-7 flex flex-col justify-between gap-6">
            <div class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="inline-flex items-center gap-2 text-xs font-semibold text-teal bg-sage-recessed px-3.5 py-1.5 rounded-full border border-sage-recessedBorder">
                        <span class="w-2 h-2 rounded-full bg-teal" aria-hidden="true"></span>
                        <span id="bannerOfficeLabel">Manajemen · {{ $lokasi->nama_lokasi }} ({{ $lokasi->radius_meters }}m)</span>
                    </div>
                    <span id="adminCurrentDate" class="font-mono text-xs font-semibold text-teal bg-sage-recessed px-3 py-1.5 rounded-full border border-sage-recessedBorder tabular-nums">
                        {{ now(config('attendance.timezone'))->locale('id')->translatedFormat('l, j M Y') }}
                    </span>
                </div>

                <div class="space-y-2">
                    <h1 class="text-xl sm:text-2xl font-extrabold text-teal tracking-tight">
                        Ringkasan Kehadiran &amp; Keamanan {{ $lokasi->nama_lokasi }}
                    </h1>
                    <p class="text-xs sm:text-sm text-muted leading-relaxed max-w-xl">
                        Hari ini tercatat <span class="font-bold text-ink">{{ $presentTodayCount }} dari {{ $totalEmployees }} karyawan hadir</span> di cabang ini. Setiap scan QR dikunci ke koordinat GPS radius {{ $lokasi->radius_meters }}m dan Wi-Fi resmi cabang.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                    <div class="sage-subcard p-3.5 flex items-center gap-3 text-xs">
                        <span class="w-9 h-9 rounded-xl bg-orange text-white flex items-center justify-center shrink-0">
                            <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 4v5c0 5-3.5 8-7 9-3.5-1-7-4-7-9V7l7-4z"/><path d="M12 9v4M12 16h.01"/></svg>
                        </span>
                        <div class="min-w-0">
                            <div class="font-bold text-ink">{{ $summary['merah'] }} Warning >= 200 Menit</div>
                            <div class="text-[11px] text-muted truncate mt-0.5">{{ $summary['kuning'] }} karyawan terlambat berizin bulan {{ $recap['month_label'] }}</div>
                        </div>
                    </div>

                    <div class="sage-subcard p-3.5 flex items-center gap-3 text-xs">
                        <span class="stat-icon-box" aria-hidden="true">
                            <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8"/></svg>
                        </span>
                        <div class="min-w-0">
                            <div id="heroPendingLeave" class="font-bold text-ink">{{ $pendingLeaves->count() }} Berkas Izin Menunggu</div>
                            <div class="text-[11px] text-muted truncate mt-0.5">Menunggu keputusan persetujuan Manajemen</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2.5 pt-4 border-t border-sage-border">
                <a href="{{ $exportUrl }}" class="btn-cta-orange text-xs sm:text-sm">
                    <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    <span>Export Excel ({{ $lokasi->kode_cabang ?? 'Cabang' }})</span>
                </a>

                <a href="{{ route('admin.qr.display', $lokasi) }}" target="_blank" rel="noopener" class="btn-cta-teal text-xs sm:text-sm">
                    <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                    <span>Layar Monitor QR</span>
                </a>

                <button type="button" onclick="openQrModal()" class="btn-cta-secondary text-xs sm:text-sm">
                    <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="6" height="6" rx="1"/><rect x="15" y="3" width="6" height="6" rx="1"/><rect x="3" y="15" width="6" height="6" rx="1"/><path d="M15 15h2v2h-2zM19 19h2v2h-2z"/></svg>
                    <span>Kelola QR Cabang</span>
                </button>
            </div>
        </section>

        <div class="lg:col-span-5 grid grid-cols-2 gap-4">
            <div class="sage-card p-5 flex flex-col justify-between gap-2.5">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-xs font-bold text-ink leading-snug">Hadir Hari Ini</span>
                    <span class="stat-icon-box" aria-hidden="true">
                        <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2 4-4"/></svg>
                    </span>
                </div>
                <div>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-2xl sm:text-3xl font-extrabold font-mono text-teal tabular-nums">{{ $presentTodayCount }}</span>
                        <span class="text-xs font-semibold text-muted tabular-nums">/ {{ $totalEmployees }}</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-sage-track mt-2.5 overflow-hidden">
                        <div class="h-full bg-teal rounded-full" style="width: {{ $attendancePct }}%"></div>
                    </div>
                </div>
                <div class="text-[11px] font-bold text-teal tabular-nums">{{ $onTimeTodayCount }} Tepat Waktu</div>
            </div>

            <div class="sage-card p-5 flex flex-col justify-between gap-2.5">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-xs font-bold text-ink leading-snug">Terlambat Hari Ini</span>
                    <span class="stat-icon-box" aria-hidden="true">
                        <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    </span>
                </div>
                <div>
                    <span class="text-2xl sm:text-3xl font-extrabold font-mono text-teal tabular-nums">{{ $lateTodayCount }}</span>
                    <span class="text-xs font-semibold text-muted ml-1">orang</span>
                </div>
                <div class="text-[11px] font-bold text-orange-text">Lewat Toleransi {{ config('attendance.late_tolerance') }}</div>
            </div>

            <div class="sage-card p-5 flex flex-col justify-between gap-2.5">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-xs font-bold text-ink leading-snug">Cuti &amp; Izin Hari Ini</span>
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
                    <span class="text-xs font-bold text-ink leading-snug">Warning Keterlambatan</span>
                    <span class="stat-icon-box" aria-hidden="true">
                        <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 4v5c0 5-3.5 8-7 9-3.5-1-7-4-7-9V7l7-4z"/><path d="M12 9v4M12 16h.01"/></svg>
                    </span>
                </div>
                <div>
                    <span class="text-2xl sm:text-3xl font-extrabold font-mono text-teal tabular-nums">{{ $summary['merah'] }}</span>
                    <span class="text-xs font-semibold text-muted ml-1">karyawan</span>
                </div>
                <div class="text-[11px] font-bold text-orange-text">Batas >= {{ $recap['threshold_minutes'] }} mnt/bln</div>
            </div>
        </div>

    </div>

    <!-- ROW 1.2: REKAP KETERLAMBATAN BULANAN & INDIKATOR OTOMATIS PER CABANG -->
    <section id="monthlyRecapCard" class="sage-card scroll-mt-24 p-6 sm:p-7 space-y-5">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-sage-border">
            <div>
                <span class="eyebrow-tag">Batas 200 Menit / Bulan · {{ $lokasi->nama_lokasi }}</span>
                <h2 id="monthlyRecapHeading" class="text-xl font-extrabold text-teal tracking-tight mt-2">
                    Rekap Keterlambatan Bulanan ({{ $recap['month_label'] }})
                </h2>
                <p class="text-xs text-muted mt-1">
                    Data terpisah khusus cabang {{ $lokasi->nama_lokasi }}. Indikator warna ditentukan otomatis oleh sistem.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="badge-pill badge-recap-hijau">Hijau: Aman ({{ $summary['hijau'] }})</span>
                <span class="badge-pill badge-recap-kuning">Kuning: Terlambat Berizin ({{ $summary['kuning'] }})</span>
                <span class="badge-pill badge-recap-merah">Merah: Warning >= 200m ({{ $summary['merah'] }})</span>

                <a href="{{ $exportUrl }}" class="btn-cta-orange !min-h-[38px] !py-1.5 !px-4 text-xs">
                    <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    <span>Export Excel Cabang Ini</span>
                </a>
            </div>
        </div>

        <div tabindex="0" role="region" aria-labelledby="monthlyRecapHeading" class="sage-table-wrap overflow-x-auto">
            <table class="sage-table min-w-[780px]">
                <caption class="sr-only">Rekapitulasi keterlambatan bulanan karyawan {{ $lokasi->nama_lokasi }} periode {{ $recap['month_label'] }}</caption>
                <thead>
                    <tr>
                        <th scope="col">Karyawan &amp; Divisi</th>
                        <th scope="col">Hadir / Cuti</th>
                        <th scope="col">Frekuensi Telat</th>
                        <th scope="col">Total Telat (Menit)</th>
                        <th scope="col">Izin Telat ACC</th>
                        <th scope="col">Indikator Otomatis</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recap['rows'] as $row)
                        @php
                            $badgeClass = match ($row['indicator']) {
                                'merah' => 'badge-recap-merah',
                                'kuning' => 'badge-recap-kuning',
                                default => 'badge-recap-hijau',
                            };
                        @endphp
                        <tr>
                            <th scope="row" class="font-normal">
                                <div class="font-bold text-ink">{{ $row['name'] }}</div>
                                <div class="text-xs text-muted mt-0.5">
                                    {{ $row['division'] }} · <span class="font-mono">{{ $row['nik'] }}</span>
                                </div>
                            </th>
                            <td class="font-mono text-xs tabular-nums">
                                <span class="font-bold text-teal">{{ $row['present_days'] }} hadir</span>
                                <span class="text-muted"> · {{ $row['leave_days'] }} cuti/izin</span>
                            </td>
                            <td class="font-mono text-xs font-semibold tabular-nums">
                                {{ $row['late_days'] }} hari
                            </td>
                            <td class="font-mono text-sm font-extrabold tabular-nums {{ $row['total_late_minutes'] >= 200 ? 'text-[#8A1C24]' : ($row['total_late_minutes'] > 0 ? 'text-[#784B00]' : 'text-teal') }}">
                                {{ $row['total_late_minutes'] }} menit
                            </td>
                            <td class="font-mono text-xs font-semibold tabular-nums">
                                {{ $row['approved_late_excuses'] }} berkas
                            </td>
                            <td>
                                <span class="badge-pill {{ $badgeClass }}">{{ $row['indicator_label'] }}</span>
                                <div class="text-[11px] text-muted mt-1">{{ $row['indicator_note'] }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-xs text-muted py-8">
                                Belum ada karyawan terdaftar pada {{ $lokasi->nama_lokasi }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- ROW 1.5: INTERACTIVE GEOFENCE MAP & OFFICE WI-FI CONFIGURATOR -->
    <section id="geofenceMapCard" class="sage-card scroll-mt-24 p-6 sm:p-7 space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b border-sage-border">
            <div>
                <span class="eyebrow-tag">Geofence GPS &amp; Wi-Fi · {{ $lokasi->nama_lokasi }}</span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-teal tracking-tight mt-2">
                    Konfigurasi Titik Cabang, Radius &amp; Jaringan Wi-Fi
                </h2>
                <p class="text-xs sm:text-[13px] text-muted mt-1">
                    Cari alamat gedung, geser pin pada peta, atau perbarui IP Wi-Fi kantor untuk mengunci validasi scan QR cabang ini.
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
                        <div class="flex items-center justify-between">
                            <label for="lokasiAllowedIpsInput" class="block text-xs font-bold text-ink">
                                Daftar IP Wi-Fi Cabang (Pisahkan Koma)
                            </label>
                            <button type="button" onclick="appendCurrentClientIp(@json(request()->ip()))" class="text-[11px] font-bold text-teal hover:underline">
                                + IP Saya ({{ request()->ip() }})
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

        @php
            $locationHistory = is_array($lokasi->location_history) ? $lokasi->location_history : [];
        @endphp
        <div id="locationHistorySection" class="pt-5 border-t border-sage-border space-y-3.5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm font-extrabold text-teal tracking-tight">Riwayat Lokasi yang Digunakan ({{ $lokasi->nama_lokasi }})</h3>
                    <p class="text-xs text-muted mt-0.5">Setiap koordinat cabang yang disimpan tercatat di sini agar bisa dipakai ulang kapan saja.</p>
                </div>
                <span id="locationHistoryCount" class="font-mono text-xs font-bold text-teal bg-sage-recessed border border-sage-recessedBorder px-3 py-1 rounded-full tabular-nums">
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
                                <span class="badge-pill badge-neutral font-mono !text-[11px] shrink-0">{{ $itemRad }}m</span>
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

    <!-- ROW 2: TODAY'S ATTENDANCE AUDIT + APPROVAL QUEUE -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <div class="lg:col-span-7">
            <section class="sage-card p-6 sm:p-7 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-sage-border">
                    <div>
                        <span class="eyebrow-tag">Audit Kehadiran Hari Ini · {{ $lokasi->nama_lokasi }}</span>
                        <h2 id="todayAuditHeading" class="text-xl font-extrabold text-teal tracking-tight mt-2">Log Verifikasi Cabang Hari Ini</h2>
                    </div>
                    <span id="adminRowCount" class="font-mono text-xs font-bold text-teal bg-sage-recessed border border-sage-recessedBorder px-3 py-1.5 rounded-full tabular-nums">
                        {{ $todayLogs->count() }} dari {{ $todayLogs->count() }} catatan
                    </span>
                </div>

                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
                    <div class="w-full xl:w-auto overflow-x-auto no-scrollbar scroll-smooth -mx-1 px-1 py-0.5">
                        <div class="filter-pill-group inline-flex items-center gap-1 min-w-max whitespace-nowrap">
                            <button type="button" onclick="filterAdminLogs('semua', this)" class="filter-pill-status admin-tab-btn island-link active shrink-0 cursor-pointer" aria-pressed="true">
                                Semua ({{ $todayLogs->count() }})
                            </button>
                            <button type="button" onclick="filterAdminLogs('hadir', this)" class="filter-pill-status admin-tab-btn island-link shrink-0 cursor-pointer" aria-pressed="false">
                                Tepat Waktu ({{ $onTimeTodayCount }})
                            </button>
                            <button type="button" onclick="filterAdminLogs('terlambat', this)" class="filter-pill-status admin-tab-btn island-link shrink-0 cursor-pointer" aria-pressed="false">
                                Telat ({{ $lateTodayCount }})
                            </button>
                            <button type="button" onclick="filterAdminLogs('izin', this)" class="filter-pill-status admin-tab-btn island-link shrink-0 cursor-pointer" aria-pressed="false">
                                Cuti / Izin ({{ $todayLogs->filter(fn ($l) => $l->isLeaveStatus())->count() }})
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
                            @foreach($divisions as $division)
                                <option value="{{ $division }}">{{ $division }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div tabindex="0" role="region" aria-labelledby="todayAuditHeading" class="sage-table-wrap overflow-x-auto">
                    <table class="sage-table min-w-[660px]">
                        <caption class="sr-only">Log verifikasi kehadiran karyawan {{ $lokasi->nama_lokasi }} hari ini</caption>
                        <thead>
                            <tr>
                                <th scope="col">Karyawan &amp; Divisi</th>
                                <th scope="col">Status</th>
                                <th scope="col">Waktu &amp; Telemetri</th>
                                <th scope="col" class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="adminAttendanceTable">
                            @forelse($todayLogs as $log)
                                @php
                                    $empName = $log->user?->name ?? $log->nik;
                                    $empDiv = $log->user?->division ?? '-';
                                    $initials = collect(explode(' ', $empName))->filter()->map(fn ($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
                                    $filterKey = $log->isLeaveStatus() ? 'izin' : ($log->isLate() ? 'terlambat' : 'hadir');
                                    $badgeClass = match ($log->status) {
                                        \App\Models\Presensi::STATUS_LATE => 'badge-orange-solid',
                                        \App\Models\Presensi::STATUS_LEAVE => 'badge-emerald',
                                        \App\Models\Presensi::STATUS_SICK, \App\Models\Presensi::STATUS_EXCUSED => 'badge-amber',
                                        default => 'badge-teal-solid',
                                    };
                                    $statusText = match ($log->status) {
                                        \App\Models\Presensi::STATUS_LATE => 'Telat '.$log->late_minutes.'m',
                                        \App\Models\Presensi::STATUS_LEAVE => 'Cuti',
                                        \App\Models\Presensi::STATUS_SICK => 'Sakit',
                                        \App\Models\Presensi::STATUS_EXCUSED => 'Izin',
                                        default => 'Tepat Waktu',
                                    };
                                    $timeStr = $log->masuk_at ? $log->masukLocal()->format('H:i').' WIB' : 'Seharian';
                                    $distStr = $log->latestDistance() !== null ? number_format($log->latestDistance(), 0, ',', '.').' m' : 'Input Manajemen';
                                @endphp
                                <tr class="admin-log-row"
                                    data-status="{{ $filterKey }}"
                                    data-division="{{ $empDiv }}"
                                    data-search="{{ strtolower($empName.' '.$log->nik.' '.$empDiv.' '.$statusText) }}">
                                    <th scope="row" class="font-normal">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl {{ $log->isLate() ? 'bg-orange text-white' : 'bg-teal text-white' }} font-bold text-xs flex items-center justify-center shrink-0">
                                                {{ $initials ?: 'KR' }}
                                            </div>
                                            <div>
                                                <div class="text-sm font-bold text-ink">{{ $empName }}</div>
                                                <div class="text-xs text-muted mt-0.5">
                                                    {{ $empDiv }} · <span class="font-mono">{{ $log->nik }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </th>
                                    <td>
                                        <span class="badge-pill {{ $badgeClass }}">{{ $statusText }}</span>
                                    </td>
                                    <td>
                                        <div class="font-mono text-xs font-bold {{ $log->isLate() ? 'text-orange-text' : 'text-teal' }} tabular-nums">
                                            {{ $timeStr }} · {{ $distStr }}
                                        </div>
                                        <div class="font-mono text-[11px] text-muted tabular-nums mt-0.5">
                                            {{ $log->masuk_ip ? 'IP '.$log->masuk_ip : ($log->keterangan ?: 'Status resmi aktif') }}
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        <button type="button" onclick="showToast(@json('Log '.$empName), @json($statusText.' · '.$timeStr.' ('.$distStr.')'), {{ $log->isLate() ? 'false' : 'true' }})"
                                                class="btn-cta-secondary !min-h-[36px] !py-1.5 !px-3.5 text-xs">
                                            <span>Audit</span>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr id="noTodayLogRow">
                                    <td colspan="4" class="text-center text-xs text-muted py-8">
                                        Belum ada log presensi atau cuti pada {{ $lokasi->nama_lokasi }} hari ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div id="adminEmptyState" class="hidden sage-subcard py-10 px-4 text-center space-y-1">
                    <p class="text-sm font-bold text-ink">Tidak ada catatan kehadiran yang cocok dengan filter ini.</p>
                    <p class="text-xs text-muted">Ubah kata kunci pencarian atau pilih tab Semua.</p>
                </div>
            </section>
        </div>

        <!-- Right (5 cols): Leave Approval Queue -->
        <aside class="lg:col-span-5">

            <!-- Leave Approval Card -->
            <section id="leaveApprovalCard" class="sage-card scroll-mt-24 p-6 space-y-5">
                <div class="flex items-center justify-between gap-2 pb-3.5 border-b border-sage-border">
                    <div>
                        <span class="eyebrow-tag">Keputusan Manajemen</span>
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
                                    <span>Setujui (ACC)</span>
                                </button>
                                <button type="button" onclick="decideLeave({{ $leave->id }}, false)" class="btn-cta-orange w-full !min-h-[38px] !py-1.5 text-xs">
                                    <span>Tolak</span>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div id="approvalEmpty" class="sage-subcard p-4 text-xs font-semibold text-teal text-center">Tidak ada pengajuan izin yang menunggu keputusan di cabang ini.</div>
                    @endforelse
                </div>
            </section>

        </aside>

    </div>

    <!-- ROW 3: MANAGEMENT DIRECT LEAVE INPUT -->
    <section id="managementLeaveCard" class="sage-card scroll-mt-24 p-6 sm:p-7 space-y-5">
        <div class="pb-4 border-b border-sage-border">
            <span class="eyebrow-tag">Input Cuti Langsung</span>
            <h2 id="managementLeaveTitle" class="text-lg sm:text-xl font-extrabold text-teal mt-1.5">Input Cuti Karyawan ({{ $lokasi->nama_lokasi }})</h2>
            <p class="text-xs text-muted mt-0.5">Otomatis menandai presensi karyawan berstatus Cuti selama rentang tanggal.</p>
        </div>

        <form id="formInputCuti" method="POST" action="{{ route('admin.cuti.store') }}" enctype="multipart/form-data" aria-labelledby="managementLeaveTitle" class="grid grid-cols-1 lg:grid-cols-2 gap-5 items-start">
            @csrf
            <div class="space-y-4">
                <div class="space-y-1">
                    <label for="cutiUserId" class="block text-xs font-bold text-ink">Pilih Karyawan <span aria-hidden="true">*</span></label>
                    <select id="cutiUserId" name="user_id" required data-error="cutiUserError" class="haptic-input h-10 text-xs font-semibold py-0">
                        <option value="">-- Pilih Karyawan {{ $lokasi->nama_lokasi }} --</option>
                        @foreach($branchEmployees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->nik }})</option>
                        @endforeach
                    </select>
                    <p id="cutiUserError" class="hidden text-[11px] font-semibold text-orange-strong">Error: Pilih karyawan terlebih dahulu.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1">
                        <label for="cutiTglMulai" class="block text-xs font-bold text-ink">Tanggal Mulai <span aria-hidden="true">*</span></label>
                        <input type="date" id="cutiTglMulai" name="tgl_mulai" required value="{{ now(config('attendance.timezone'))->toDateString() }}" class="haptic-input h-10 text-xs">
                    </div>
                    <div class="space-y-1">
                        <label for="cutiTglSelesai" class="block text-xs font-bold text-ink">Tanggal Selesai <span aria-hidden="true">*</span></label>
                        <input type="date" id="cutiTglSelesai" name="tgl_selesai" required value="{{ now(config('attendance.timezone'))->toDateString() }}" class="haptic-input h-10 text-xs">
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="space-y-1">
                    <label for="cutiAlasan" class="block text-xs font-bold text-ink">Keterangan / Alasan Cuti <span aria-hidden="true">*</span></label>
                    <textarea id="cutiAlasan" name="alasan" rows="2" required data-error="cutiAlasanError"
                              placeholder="Misal: Cuti tahunan disetujui sesuai surat permohonan."
                              class="haptic-textarea text-xs"></textarea>
                    <p id="cutiAlasanError" class="hidden text-[11px] font-semibold text-orange-strong">Error: Masukkan keterangan cuti.</p>
                </div>

                <div class="space-y-1">
                    <label for="cutiFotoBukti" class="block text-xs font-bold text-ink">Foto / Dokumen Surat Cuti (JPG, PNG, PDF)</label>
                    <input type="file" id="cutiFotoBukti" name="foto_bukti" accept=".jpg,.jpeg,.png,.pdf"
                           class="w-full text-xs text-muted file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border file:border-teal file:bg-sage-soft file:text-xs file:font-bold file:text-teal hover:file:bg-sage cursor-pointer">
                </div>

                <button type="submit" id="btnSubmitCuti" class="btn-cta-orange w-full text-xs sm:text-sm">
                    <span id="btnSubmitCutiLabel">Simpan Cuti &amp; Tandai Presensi</span>
                </button>
            </div>
        </form>
    </section>

    <!-- Modal Kelola QR Cabang -->
    <div id="modalQr" role="dialog" aria-modal="true" aria-labelledby="modalQrTitle" class="fixed inset-0 z-50 hidden bg-ink/60 backdrop-blur-sm items-end sm:items-center justify-center p-3 sm:p-4">
        <div class="sage-card w-full max-w-md max-h-[90dvh] overflow-y-auto p-6 sm:p-7 space-y-5" id="modalQrBox">
            <div class="flex items-center justify-between pb-3.5 border-b border-sage-border">
                <div>
                    <span class="eyebrow-tag">Kriptografi Cabang · {{ $lokasi->kode_cabang ?? 'CBG' }}</span>
                    <h2 id="modalQrTitle" class="text-lg font-extrabold text-teal mt-1.5">QR {{ $lokasi->nama_lokasi }}</h2>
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
                <span class="badge-pill badge-teal-solid">Terkunci GPS + Wi-Fi</span>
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
        managementLeaveUrl: @json(route('admin.cuti.store')),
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
