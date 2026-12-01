@extends('absensi.layouts.app')

@section('title', 'Presensi Hari Ini')

@section('content')
@php
    $attendancePct = $workingDays > 0 ? min(100, round($presentDays / $workingDays * 100)) : 0;
    $annualQuota = \App\Models\PengajuanIzin::ANNUAL_LEAVE_QUOTA;
    $quotaPct = $annualQuota > 0 ? min(100, round($remainingAnnualLeave / $annualQuota * 100)) : 0;
@endphp
<div class="space-y-6">

    <!-- =========================================================
         ROW 1: UNIFIED SOFT SAGE SHIFT CARD + 4 SOFT SAGE KPI CARDS
         ========================================================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

        <!-- Left (7 cols): Unified Soft Sage Shift & Attendance Card -->
        <section class="lg:col-span-7 sage-card p-6 sm:p-7 flex flex-col justify-between gap-6">

            <!-- Top Row: Shift Info & Status Badge -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="inline-flex items-center gap-2 text-xs font-semibold text-teal bg-sage-recessed px-3.5 py-1.5 rounded-full border border-sage-recessedBorder">
                    <span class="w-2 h-2 rounded-full bg-teal" aria-hidden="true"></span>
                    <span>{{ $lokasi->nama_lokasi }} · Shift Pagi 08:00 - 17:00 WIB</span>
                </div>
                @if ($today === null)
                    <span class="badge-pill badge-orange-solid">
                        <svg viewBox="0 0 24 24" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 2h14M5 22h14M7 2v4.5a5 5 0 0 0 5 5 5 5 0 0 0 5-5V2M7 22v-4.5a5 5 0 0 1 5-5 5 5 0 0 1 5 5V22"/></svg>
                        <span>Belum Presensi</span>
                    </span>
                @elseif ($today->isLeaveStatus())
                    <span class="badge-pill badge-emerald">
                        <svg viewBox="0 0 24 24" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                        <span>Status: {{ ucfirst($today->status) }} Resmi</span>
                    </span>
                @elseif ($today->isLate())
                    <span class="badge-pill badge-orange-solid">
                        <svg viewBox="0 0 24 24" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        <span>Terlambat {{ $today->late_minutes }} Menit</span>
                    </span>
                @else
                    <span class="badge-pill badge-teal-solid">
                        <svg viewBox="0 0 24 24" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                        <span>Hadir Tepat Waktu</span>
                    </span>
                @endif
            </div>

            <!-- Center Row: Teal Digital Clock & Recessed Sage Geofence Box -->
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-5 items-center py-1">
                <div class="sm:col-span-7 space-y-2.5 text-center sm:text-left">
                    <div class="text-xs font-semibold text-muted flex items-center justify-center sm:justify-start gap-1.5">
                        <svg viewBox="0 0 24 24" class="w-4 h-4 text-teal shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                        <span id="currentDate">Minggu, 1 November 2026</span>
                    </div>
                    <h1 id="liveClock" class="text-4xl sm:text-[2.85rem] font-extrabold font-mono leading-none tracking-tight text-teal tabular-nums">
                        08:14:25
                    </h1>
                    <p class="text-xs sm:text-[13px] text-muted leading-relaxed max-w-md mx-auto sm:mx-0">
                        @if ($today === null)
                            Belum ada presensi masuk hari ini. Buka pemindai QR di {{ $lokasi->nama_lokasi }} untuk memvalidasi kehadiran.
                        @elseif ($today->isLeaveStatus())
                            Hari ini Anda berstatus <strong class="text-teal">{{ ucfirst($today->status) }} Resmi</strong>{{ $today->keterangan ? ' ('.$today->keterangan.')' : '' }}.
                        @else
                            Presensi masuk tercatat pukul <strong class="text-ink font-mono tabular-nums">{{ $today->masukLocal()?->format('H:i') ?? '--:--' }} WIB</strong>@if ($today->isLate()) (terlambat {{ $today->late_minutes }} menit)@else (tepat waktu)@endif.
                        @endif
                        Sesi absen pulang dibuka pukul <strong class="text-ink font-mono tabular-nums">{{ config('attendance.checkout_opens_at') }} WIB</strong>.
                    </p>
                </div>

                <!-- Recessed Sage Geofence Distance Sub-Card -->
                <div class="sm:col-span-5 flex items-center justify-center">
                    <div class="w-full sm:max-w-[208px] sage-subcard px-5 pt-5 pb-5 text-center">
                        <div class="inline-flex items-center gap-1.5 text-[11px] font-bold text-muted">
                            <svg viewBox="0 0 24 24" class="w-3.5 h-3.5 text-teal shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/></svg>
                            <span>Jarak Kantor</span>
                        </div>
                        <div class="font-mono text-2xl font-extrabold text-teal tabular-nums mt-1.5">
                            {{ $today?->latestDistance() !== null ? number_format($today->latestDistance(), 0, ',', '.').' m' : '- m' }}
                        </div>
                        <div class="text-[11px] text-muted mt-1">
                            Maks. Radius <= {{ number_format($lokasi->radius_meters, 0, ',', '.') }}m
                        </div>
                        <div class="mt-3.5 pt-3 border-t border-sage-recessedBorder flex items-center justify-center">
                            @if ($today?->latestDistance() !== null && $today->latestDistance() <= $lokasi->radius_meters)
                                <span class="badge-pill badge-teal-solid">
                                    <svg viewBox="0 0 24 24" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                                    <span>Dalam Radius</span>
                                </span>
                            @else
                                <span class="badge-pill {{ $ipAllowed ? 'badge-teal-solid' : 'badge-orange-solid' }}">
                                    <svg viewBox="0 0 24 24" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
                                    <span>{{ $ipAllowed ? 'Wi-Fi Cabang OK' : 'Luar Wi-Fi Kantor' }}</span>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Check-in / Check-out Recessed Sage Sub-Cards + Action Buttons -->
            <div class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="sage-subcard p-4 flex sm:block items-center justify-between">
                        <div>
                            <div class="flex items-center gap-1.5 text-xs font-bold text-ink">
                                <span>Presensi Masuk</span>
                                @if ($today !== null && $today->masuk_at !== null)
                                    <svg viewBox="0 0 24 24" class="w-3.5 h-3.5 text-teal shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2 4-4"/></svg>
                                @elseif ($today !== null && $today->isLeaveStatus())
                                    <svg viewBox="0 0 24 24" class="w-3.5 h-3.5 text-teal shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2 4-4"/></svg>
                                @else
                                    <svg viewBox="0 0 24 24" class="w-3.5 h-3.5 text-orange shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 2h14M5 22h14M7 2v4.5a5 5 0 0 0 5 5 5 5 0 0 0 5-5V2M7 22v-4.5a5 5 0 0 1 5-5 5 5 0 0 1 5 5V22"/></svg>
                                @endif
                            </div>
                            <div class="text-[11px] text-muted mt-1">
                                @if ($today !== null && $today->isLeaveStatus())
                                    Status: {{ ucfirst($today->status) }}
                                @elseif ($today !== null && $today->masuk_at !== null)
                                    Tercatat · {{ number_format((float) ($today->masuk_distance ?? 0), 0, ',', '.') }} m dari kantor
                                @else
                                    Mulai {{ config('attendance.shift_start') }} WIB
                                @endif
                            </div>
                        </div>
                        <div class="font-mono text-lg font-extrabold text-teal sm:mt-2 tabular-nums">
                            @if ($today !== null && $today->isLeaveStatus())
                                {{ strtoupper($today->status) }}
                            @elseif ($today !== null && $today->masuk_at !== null)
                                {{ $today->masukLocal()->format('H:i:s') }} WIB
                            @else
                                --:-- WIB
                            @endif
                        </div>
                    </div>

                    <div class="sage-subcard p-4 flex sm:block items-center justify-between">
                        <div>
                            <div class="flex items-center gap-1.5 text-xs font-bold text-ink">
                                <span>Presensi Pulang</span>
                                @if ($today?->pulang_at !== null)
                                    <svg viewBox="0 0 24 24" class="w-3.5 h-3.5 text-teal shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2 4-4"/></svg>
                                @else
                                    <svg viewBox="0 0 24 24" class="w-3.5 h-3.5 text-orange shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 2h14M5 22h14M7 2v4.5a5 5 0 0 0 5 5 5 5 0 0 0 5-5V2M7 22v-4.5a5 5 0 0 1 5-5 5 5 0 0 1 5 5V22"/></svg>
                                @endif
                            </div>
                            <div class="text-[11px] text-muted mt-1">{{ $today?->pulang_at !== null ? 'Tercatat · '.number_format($today->pulang_distance, 0, ',', '.').' m dari kantor' : 'Aktif mulai '.config('attendance.checkout_opens_at').' WIB' }}</div>
                        </div>
                        <div class="font-mono text-lg font-extrabold text-teal sm:mt-2 tabular-nums">{{ $today?->pulang_at !== null ? $today->pulangLocal()->format('H:i:s').' WIB' : '--:-- WIB' }}</div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-3 border-t border-sage-border">
                    <a href="{{ route('karyawan.scan') }}" class="btn-cta-orange flex-1">
                        <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="6" height="6" rx="1"/><rect x="15" y="3" width="6" height="6" rx="1"/><rect x="3" y="15" width="6" height="6" rx="1"/><path d="M15 15h2v2h-2zM19 19h2v2h-2zM15 21h2M21 15v2"/></svg>
                        <span>Buka Pemindai QR Presensi</span>
                    </a>

                    <a href="{{ route('karyawan.izin') }}" class="btn-cta-secondary">
                        <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M12 18v-6M9 15h6"/></svg>
                        <span>Ajukan Izin / Cuti</span>
                    </a>
                </div>
            </div>

        </section>

        <!-- Right (5 cols): 4 Soft Sage KPI Cards with #0F766E Rounded Inline SVG Icon Boxes -->
        <div class="lg:col-span-5 grid grid-cols-2 gap-4">

            <!-- KPI Pod 1: Kehadiran Bulan Ini -->
            <div class="sage-card p-5 flex flex-col justify-between gap-3">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-xs font-bold text-ink leading-snug">Kehadiran Bulan Ini</span>
                    <span class="stat-icon-box" aria-hidden="true">
                        <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4"/></svg>
                    </span>
                </div>
                <div>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-2xl sm:text-3xl font-extrabold text-teal font-mono tabular-nums tracking-tight">{{ $presentDays }}</span>
                        <span class="text-xs font-semibold text-muted tabular-nums">/ {{ $workingDays }} hari</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-sage-track mt-3 overflow-hidden">
                        <div class="h-full bg-teal rounded-full transition-all duration-300" style="width: {{ $attendancePct }}%"></div>
                    </div>
                </div>
                <div class="text-[11px] font-bold text-teal tabular-nums">{{ number_format($workingDays > 0 ? $presentDays / $workingDays * 100 : 0, 1, ',', '.') }}% Rasio Hadir · {{ $monthShort }}</div>
            </div>

            <!-- KPI Pod 2: Keterlambatan -->
            <div class="sage-card p-5 flex flex-col justify-between gap-3">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-xs font-bold text-ink leading-snug">Keterlambatan</span>
                    <span class="stat-icon-box" aria-hidden="true">
                        <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    </span>
                </div>
                <div>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-2xl sm:text-3xl font-extrabold text-teal font-mono tabular-nums tracking-tight">{{ $lateRecords->count() }}</span>
                        <span class="text-xs font-semibold text-muted">sesi</span>
                    </div>
                    <div class="text-[11px] text-muted mt-1.5">Toleransi shift {{ config('attendance.late_tolerance') }} WIB</div>
                </div>
                <div class="text-[11px] font-bold {{ $lateRecords->isNotEmpty() ? 'text-orange-text' : 'text-teal' }}">
                    @if ($lateRecords->isNotEmpty())
                        {{ $lateRecords->first()->attendance_date->locale('id')->translatedFormat('j M') }} · Masuk {{ $lateRecords->first()->masukLocal()->format('H:i') }}
                    @else
                        Tidak ada keterlambatan
                    @endif
                </div>
            </div>

            <!-- KPI Pod 3: Kuota Cuti -->
            <div class="sage-card p-5 flex flex-col justify-between gap-3">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-xs font-bold text-ink leading-snug">Kuota Cuti</span>
                    <span class="stat-icon-box" aria-hidden="true">
                        <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 13h18"/></svg>
                    </span>
                </div>
                <div>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-2xl sm:text-3xl font-extrabold text-teal font-mono tabular-nums tracking-tight">{{ $remainingAnnualLeave }}</span>
                        <span class="text-xs font-semibold text-muted">hari sisa</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-sage-track mt-3 overflow-hidden">
                        <div class="h-full bg-teal rounded-full transition-all duration-300" style="width: {{ $quotaPct }}%"></div>
                    </div>
                </div>
                <div class="text-[11px] font-bold text-teal">{{ $usedAnnualDays > 0 ? 'Terpakai '.$usedAnnualDays.' / '.$annualQuota.' hari' : 'Alokasi '.$annualQuota.' hari / tahun' }}</div>
            </div>

            <!-- KPI Pod 4: Akurasi GPS -->
            <div class="sage-card p-5 flex flex-col justify-between gap-3">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-xs font-bold text-ink leading-snug">Akurasi GPS</span>
                    <span class="stat-icon-box" aria-hidden="true">
                        <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="2.2"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/></svg>
                    </span>
                </div>
                <div>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-2xl sm:text-3xl font-extrabold text-teal font-mono tabular-nums tracking-tight">{{ $latestRecord !== null ? '±'.number_format($latestRecord->pulang_accuracy ?? $latestRecord->masuk_accuracy, 1, ',', '.') : '-' }}</span>
                        <span class="text-xs font-semibold text-muted">meter</span>
                    </div>
                    <div class="text-[11px] text-muted mt-1.5">Batas presisi &lt;= {{ number_format($maxAccuracy, 0, ',', '.') }} m</div>
                </div>
                <div class="text-[11px] font-bold text-teal">{{ $latestRecord !== null ? 'Presisi GPS terverifikasi' : 'Belum ada data GPS' }}</div>
            </div>

        </div>

    </div>

    <!-- =========================================================
         ROW 2: 7-DAY ARRIVAL RHYTHM & 8-LAYER LEDGER + ACTIVITY RAIL
         ========================================================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left (8 cols): 7-Day Arrival Rhythm & 8-Layer Security Matrix -->
        <div class="lg:col-span-8 space-y-6">

            <!-- Arrival Rhythm Visual Chart -->
            <section class="sage-card p-6 sm:p-7 space-y-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <span class="eyebrow-tag">Analisis Kedisiplinan</span>
                        <h2 class="text-lg font-extrabold text-teal tracking-tight mt-2">
                            Rata-rata kedatangan pukul 07:54 WIB (7 Hari Kerja)
                        </h2>
                        <p class="text-xs text-muted mt-1">
                            Garis horizontal putus-putus menandai batas toleransi keterlambatan pukul 08:15 WIB.
                        </p>
                    </div>
                    <div class="flex items-center gap-4 text-xs font-semibold">
                        <span class="inline-flex items-center gap-1.5 text-ink">
                            <span class="w-2.5 h-2.5 rounded-full bg-teal" aria-hidden="true"></span>
                            <span>Tepat Waktu</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-orange-text">
                            <span class="w-2.5 h-2.5 rounded-full bg-orange" aria-hidden="true"></span>
                            <span>Lewat 08:15</span>
                        </span>
                    </div>
                </div>

                <div class="sage-subcard p-4 sm:p-5 overflow-x-auto no-scrollbar">
                    <div class="min-w-[520px]">
                        <svg viewBox="0 0 680 185" class="w-full h-44 overflow-visible" role="img" aria-label="Grafik jam masuk 7 hari terakhir">
                            <line x1="56" y1="24" x2="664" y2="24" stroke="rgba(15,118,110,0.16)" stroke-dasharray="3 3" stroke-width="1" />
                            <line x1="56" y1="68" x2="664" y2="68" stroke="#EA580C" stroke-dasharray="5 4" stroke-width="1.3" />
                            <line x1="56" y1="112" x2="664" y2="112" stroke="rgba(15,118,110,0.16)" stroke-dasharray="3 3" stroke-width="1" />
                            <line x1="56" y1="154" x2="664" y2="154" stroke="rgba(15,118,110,0.34)" stroke-width="1.2" />

                            <text x="0" y="28" fill="#3D5754" font-size="11.5" font-family="JetBrains Mono, monospace">08:30</text>
                            <text x="0" y="72" fill="#9A3412" font-size="11.5" font-weight="700" font-family="JetBrains Mono, monospace">08:15</text>
                            <text x="0" y="116" fill="#3D5754" font-size="11.5" font-family="JetBrains Mono, monospace">07:55</text>
                            <text x="0" y="158" fill="#3D5754" font-size="11.5" font-family="JetBrains Mono, monospace">07:35</text>

                            <!-- 23 Okt -->
                            <rect x="82" y="100" width="42" height="54" rx="6" fill="#0F766E" />
                            <text x="103" y="92" text-anchor="middle" fill="#0F2E2B" font-size="11.5" font-weight="600" font-family="JetBrains Mono, monospace">07:50</text>
                            <text x="103" y="174" text-anchor="middle" fill="#3D5754" font-size="11.5" font-weight="600">23 Okt</text>

                            <!-- 26 Okt -->
                            <rect x="168" y="103" width="42" height="51" rx="6" fill="#0F766E" />
                            <text x="189" y="95" text-anchor="middle" fill="#0F2E2B" font-size="11.5" font-weight="600" font-family="JetBrains Mono, monospace">07:49</text>
                            <text x="189" y="174" text-anchor="middle" fill="#3D5754" font-size="11.5" font-weight="600">26 Okt</text>

                            <!-- 27 Okt -->
                            <rect x="254" y="90" width="42" height="64" rx="6" fill="#0F766E" />
                            <text x="275" y="82" text-anchor="middle" fill="#0F2E2B" font-size="11.5" font-weight="600" font-family="JetBrains Mono, monospace">07:55</text>
                            <text x="275" y="174" text-anchor="middle" fill="#3D5754" font-size="11.5" font-weight="600">27 Okt</text>

                            <!-- 29 Okt -->
                            <rect x="340" y="98" width="42" height="56" rx="6" fill="#0F766E" />
                            <text x="361" y="90" text-anchor="middle" fill="#0F2E2B" font-size="11.5" font-weight="600" font-family="JetBrains Mono, monospace">07:51</text>
                            <text x="361" y="174" text-anchor="middle" fill="#3D5754" font-size="11.5" font-weight="600">29 Okt</text>

                            <!-- 30 Okt (Terlambat - Orange #F97316) -->
                            <rect x="426" y="40" width="42" height="114" rx="6" fill="#F97316" />
                            <text x="447" y="32" text-anchor="middle" fill="#9A3412" font-size="11.5" font-weight="700" font-family="JetBrains Mono, monospace">08:24</text>
                            <text x="447" y="174" text-anchor="middle" fill="#9A3412" font-size="11.5" font-weight="700">30 Okt</text>

                            <!-- 31 Okt -->
                            <rect x="512" y="106" width="42" height="48" rx="6" fill="#0F766E" />
                            <text x="533" y="98" text-anchor="middle" fill="#0F2E2B" font-size="11.5" font-weight="600" font-family="JetBrains Mono, monospace">07:48</text>
                            <text x="533" y="174" text-anchor="middle" fill="#3D5754" font-size="11.5" font-weight="600">31 Okt</text>

                            <!-- 1 Nov (Hari Ini) -->
                            <rect x="598" y="96" width="42" height="58" rx="6" fill="#115E59" />
                            <text x="619" y="88" text-anchor="middle" fill="#0F766E" font-size="11.5" font-weight="700" font-family="JetBrains Mono, monospace">07:52</text>
                            <text x="619" y="174" text-anchor="middle" fill="#0F766E" font-size="11.5" font-weight="800">Hari Ini</text>
                        </svg>
                    </div>
                </div>
            </section>

            <!-- 8-Layer Verification Ledger -->
            <section class="sage-card p-6 sm:p-7 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-sage-border">
                    <div>
                        <span class="eyebrow-tag">Audit Telemetri Server</span>
                        <h2 class="text-lg font-extrabold text-teal tracking-tight mt-2">
                            Bukti Pemeriksaan Keamanan Cabang
                        </h2>
                    </div>
                    <span class="font-mono text-xs font-bold text-teal bg-sage-recessed border border-sage-recessedBorder px-3 py-1.5 rounded-full tabular-nums">
                        LOG #ATT-20261101-081
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="sage-subcard p-4 flex items-center justify-between gap-2">
                        <div>
                            <div class="text-xs font-bold text-ink">1. Cabang &amp; Kode QR</div>
                            <div class="font-mono text-xs text-muted mt-0.5">{{ $lokasi->nama_lokasi }} ({{ $lokasi->kode_cabang ?? 'CBG' }})</div>
                        </div>
                        <span class="badge-pill badge-teal-solid">Terkunci</span>
                    </div>

                    <div class="sage-subcard p-4 flex items-center justify-between gap-2">
                        <div>
                            <div class="text-xs font-bold text-ink">2. Sesi &amp; Identitas Akun</div>
                            <div class="font-mono text-xs text-muted mt-0.5">{{ $user?->nik ?? session('auth_user.nik') }}</div>
                        </div>
                        <span class="badge-pill badge-teal-solid">Sah</span>
                    </div>

                    <div class="sage-subcard p-4 flex items-center justify-between gap-2">
                        <div>
                            <div class="text-xs font-bold text-ink">3. IP Publik Wi-Fi Cabang</div>
                            <div class="font-mono text-xs text-muted mt-0.5 tabular-nums">{{ $clientIp }}</div>
                        </div>
                        <span class="badge-pill {{ $ipAllowed ? 'badge-teal-solid' : 'badge-orange-solid' }}">{{ $ipAllowed ? 'Wi-Fi Sah' : 'Bukan Wi-Fi' }}</span>
                    </div>

                    <div class="sage-subcard p-4 flex items-center justify-between gap-2">
                        <div>
                            <div class="text-xs font-bold text-ink">4. Batas Radius Geofence</div>
                            <div class="font-mono text-xs text-muted mt-0.5 tabular-nums"><= {{ number_format($lokasi->radius_meters, 0, ',', '.') }} meter</div>
                        </div>
                        <span class="badge-pill badge-teal-solid">Aktif</span>
                    </div>
                </div>
            </section>

        </div>

        <!-- Right (4 cols): Recent Activity & Bound Hardware Card -->
        <aside class="lg:col-span-4 space-y-6">

            <!-- Activity Feed -->
            <section class="sage-card p-6 space-y-5">
                <div class="flex items-center justify-between pb-3.5 border-b border-sage-border">
                    <div>
                        <span class="eyebrow-tag">Jurnal Presensi</span>
                        <h2 class="text-base font-extrabold text-teal tracking-tight mt-1.5">Aktivitas Terakhir</h2>
                    </div>
                    <span class="font-mono text-xs font-bold text-teal bg-sage-recessed border border-sage-recessedBorder px-2.5 py-1 rounded-full">4 Log</span>
                </div>

                <div class="space-y-3">
                    <div class="sage-subcard p-3.5 flex items-center justify-between gap-2">
                        <div>
                            <div class="text-xs font-bold text-ink">Absen Masuk (Hari Ini)</div>
                            <div class="font-mono text-[11px] text-muted mt-0.5 tabular-nums">1 Nov · 07:52 WIB · 18 m</div>
                        </div>
                        <span class="badge-pill badge-teal-solid">Valid</span>
                    </div>

                    <div class="sage-subcard p-3.5 flex items-center justify-between gap-2">
                        <div>
                            <div class="text-xs font-bold text-ink">Absen Pulang</div>
                            <div class="font-mono text-[11px] text-muted mt-0.5 tabular-nums">31 Okt · 17:04 WIB · 9j 16m</div>
                        </div>
                        <span class="badge-pill badge-neutral">Selesai</span>
                    </div>

                    <div class="sage-subcard p-3.5 flex items-center justify-between gap-2">
                        <div>
                            <div class="text-xs font-bold text-ink">Absen Masuk (Telat)</div>
                            <div class="font-mono text-[11px] text-muted mt-0.5 tabular-nums">30 Okt · 08:24 WIB · +24m</div>
                        </div>
                        <span class="badge-pill badge-orange-solid">Telat</span>
                    </div>

                    <div class="sage-subcard p-3.5 flex items-center justify-between gap-2">
                        <div>
                            <div class="text-xs font-bold text-ink">Cuti Tahunan</div>
                            <div class="font-mono text-[11px] text-muted mt-0.5 tabular-nums">28 Okt · 1 Hari · HRD</div>
                        </div>
                        <span class="badge-pill badge-teal-solid">Disetujui</span>
                    </div>
                </div>

                <a href="{{ route('karyawan.riwayat') }}" class="btn-cta-secondary w-full text-xs">
                    <span>Lihat Seluruh Riwayat (22)</span>
                    <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </a>
            </section>

        </aside>

    </div>

</div>
@endsection

@push('scripts')
<script>
    function updateLiveClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        const clockEl = document.getElementById('liveClock');
        if (clockEl) {
            clockEl.textContent = `${hours}:${minutes}:${seconds}`;
        }
        const dateEl = document.getElementById('currentDate');
        if (dateEl) {
            dateEl.textContent = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        }
    }
    setInterval(updateLiveClock, 1000);
    updateLiveClock();
</script>
@endpush
