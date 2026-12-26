@extends('absensi.layouts.app')

@section('title', 'Presensi Hari Ini')

@section('content')
@php
    $daysInMonth = now(config('attendance.timezone'))->daysInMonth;
    $attendancePct = $daysInMonth > 0 ? min(100, round($presentDays / $daysInMonth * 100)) : 0;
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
                    <span>{{ $lokasi->nama_lokasi }} &middot; {{ config('attendance.shift_start') }}-{{ config('attendance.checkout_opens_at') }} / {{ config('attendance.night_shift_start') }}-{{ config('attendance.night_shift_checkout_opens_at') }} WITA</span>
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
                            Maks. {{ number_format($lokasi->radius_meters, 0, ',', '.') }} m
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
                                    {{ number_format((float) ($today->masuk_distance ?? 0), 0, ',', '.') }} m
                                @else
                                    {{ config('attendance.shift_start') }} WITA
                                @endif
                            </div>
                        </div>
                        <div class="font-mono text-lg font-extrabold text-teal sm:mt-2 tabular-nums">
                            @if ($today !== null && $today->isLeaveStatus())
                                {{ strtoupper($today->status) }}
                            @elseif ($today !== null && $today->masuk_at !== null)
                                {{ $today->masukLocal()->format('H:i:s') }} WITA
                            @else
                                --:-- WITA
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
                            <div class="text-[11px] text-muted mt-1">{{ $today?->pulang_at !== null ? number_format($today->pulang_distance, 0, ',', '.').' m' : 'Mulai '.config('attendance.checkout_opens_at').' WITA' }}</div>
                        </div>
                        <div class="font-mono text-lg font-extrabold text-teal sm:mt-2 tabular-nums">{{ $today?->pulang_at !== null ? $today->pulangLocal()->format('H:i:s').' WITA' : '--:-- WITA' }}</div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-3 border-t border-sage-border">
                    <a href="{{ route('karyawan.scan') }}" class="btn-cta-orange flex-1">
                        <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="6" height="6" rx="1"/><rect x="15" y="3" width="6" height="6" rx="1"/><rect x="3" y="15" width="6" height="6" rx="1"/><path d="M15 15h2v2h-2zM19 19h2v2h-2zM15 21h2M21 15v2"/></svg>
                        <span>Pindai QR</span>
                    </a>

                    <a href="{{ route('karyawan.izin') }}" class="btn-cta-secondary">
                        <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M12 18v-6M9 15h6"/></svg>
                        <span>Ajukan Izin</span>
                    </a>
                </div>
            </div>

        </section>

        <!-- Right (5 cols): satu kartu hijau simetris 2x2 (Kehadiran kiri atas, Persen kanan atas, Keterlambatan kiri bawah, Kuota Cuti kanan bawah) -->
        @php
            $ringRadius = 56;
            $ringCirc = round(2 * pi() * $ringRadius, 2);
            $ringOffset = round($ringCirc * (1 - ($attendancePct / 100)), 2);
        @endphp
        <div class="lg:col-span-5 teal-panel p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 sm:grid-rows-[1fr_auto_1fr] gap-4">

            <div class="sm:col-span-2 sage-subcard p-5 flex items-center justify-between gap-4">
                <div class="flex flex-col justify-between gap-3 min-w-0">
                    <span class="text-xs font-bold text-ink">Kehadiran</span>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-3xl font-extrabold font-mono text-teal tabular-nums leading-none">{{ $presentDays }}/{{ $daysInMonth }}</span>
                        <span class="text-xs font-semibold text-muted">hari</span>
                    </div>
                    <div class="text-xs font-semibold text-muted leading-snug">
                        {{ $leaveDaysThisMonth > 0 ? $leaveDaysThisMonth.' hari izin/cuti' : $monthName }}
                    </div>
                </div>

                <div class="relative w-[108px] h-[108px] sm:w-[120px] sm:h-[120px] shrink-0 flex items-center justify-center" aria-label="Rasio kehadiran {{ $attendancePct }} persen">
                    <svg viewBox="0 0 140 140" class="w-full h-full -rotate-90" aria-hidden="true">
                        <circle cx="70" cy="70" r="{{ $ringRadius }}" fill="none" stroke="rgba(15, 118, 110, 0.14)" stroke-width="11" />
                        <circle cx="70" cy="70" r="{{ $ringRadius }}" fill="none"
                                stroke="{{ $attendancePct === 0 ? '#F97316' : '#0F766E' }}"
                                stroke-width="11"
                                stroke-linecap="round"
                                stroke-dasharray="{{ $ringCirc }}"
                                stroke-dashoffset="{{ $ringOffset }}" />
                    </svg>
                    <span class="absolute font-mono text-xl sm:text-2xl font-extrabold text-teal tabular-nums">{{ $attendancePct }}%</span>
                </div>
            </div>

            <div class="sm:col-span-2 border-t border-white/20" aria-hidden="true"></div>

            <div class="sage-subcard p-5 flex flex-col justify-between gap-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-ink">Keterlambatan</span>
                    <span class="w-2.5 h-2.5 rounded-full shrink-0 {{ $lateRecords->isNotEmpty() ? 'bg-orange' : 'bg-teal' }}" aria-hidden="true"></span>
                </div>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-3xl font-extrabold font-mono tabular-nums leading-none {{ $lateRecords->isNotEmpty() ? 'text-orange-text' : 'text-teal' }}">{{ $lateRecords->count() }}</span>
                    <span class="text-xs font-semibold text-muted">sesi</span>
                </div>
                <div class="text-xs font-semibold leading-snug {{ $lateRecords->isNotEmpty() ? 'text-orange-text' : 'text-muted' }}">
                    @if ($lateRecords->isNotEmpty())
                        {{ $lateRecords->first()->attendance_date->locale('id')->translatedFormat('j M') }} &middot; {{ $lateRecords->first()->masukLocal()->format('H:i') }}
                    @else
                        Nihil
                    @endif
                </div>
            </div>

            <div class="sage-subcard p-5 flex flex-col justify-between gap-3">
                <span class="text-xs font-bold text-ink">Kuota Cuti</span>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-3xl font-extrabold font-mono text-teal tabular-nums leading-none">{{ $remainingAnnualLeave }}</span>
                    <span class="text-xs font-semibold text-muted">hari</span>
                </div>
                <div class="space-y-1.5">
                    <div class="grid grid-cols-12 gap-0.5" aria-hidden="true">
                        @for ($dayIdx = 1; $dayIdx <= $annualQuota; $dayIdx++)
                            <span class="h-1.5 rounded-full {{ $dayIdx <= $remainingAnnualLeave ? 'bg-teal' : 'bg-sage-track' }}"></span>
                        @endfor
                    </div>
                    <div class="text-xs font-semibold text-muted leading-snug">Terpakai {{ $usedAnnualDays }} / {{ $annualQuota }}</div>
                </div>
            </div>

        </div>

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
