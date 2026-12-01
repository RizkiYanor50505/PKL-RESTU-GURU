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

    <!-- ROW 2: RIWAYAT TERBARU -->
    <section class="sage-card p-6 sm:p-7 space-y-4">
        <div class="flex items-center justify-between gap-3 pb-3.5 border-b border-sage-border">
            <div>
                <h2 id="recentHistoryHeading" class="text-lg font-extrabold text-teal tracking-tight">Riwayat Kehadiran Terbaru</h2>
                <p class="text-xs text-muted mt-0.5">5 catatan presensi terakhir bulan {{ $monthName }}.</p>
            </div>
            <a href="{{ route('karyawan.riwayat') }}" class="btn-cta-secondary !min-h-[36px] !py-1.5 !px-4 text-xs shrink-0">
                <span>Lihat Semua</span>
            </a>
        </div>

        <div tabindex="0" role="region" aria-labelledby="recentHistoryHeading" class="sage-table-wrap">
            <table class="sage-table responsive-cards">
                <caption class="sr-only">5 catatan presensi terakhir</caption>
                <thead>
                    <tr>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Masuk &amp; Pulang</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentRecords as $record)
                        @php
                            $isLeaveRow = $record->isLeaveStatus();
                            $isLate = $record->isLate();
                            $badgeClass = $isLeaveRow ? 'badge-emerald' : ($isLate ? 'badge-orange-solid' : 'badge-teal-solid');
                            $statusText = $isLeaveRow
                                ? ucfirst($record->status)
                                : ($isLate ? 'Telat '.$record->late_minutes.'m' : 'Tepat Waktu');
                            $masukStr = $record->masuk_at ? $record->masukLocal()->format('H:i').' WIB' : '-';
                            $pulangStr = $record->pulang_at ? $record->pulangLocal()->format('H:i').' WIB' : '-';
                        @endphp
                        <tr>
                            <th scope="row" class="font-normal font-bold text-ink">
                                {{ $record->attendance_date->locale('id')->translatedFormat('l, j M Y') }}
                            </th>
                            <td data-label="Masuk &amp; Pulang" class="font-mono text-xs text-ink tabular-nums">
                                {{ $isLeaveRow ? 'Seharian' : $masukStr.' · '.$pulangStr }}
                            </td>
                            <td data-label="Status">
                                <span class="badge-pill {{ $badgeClass }}">{{ $statusText }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-xs text-muted py-8">
                                Belum ada catatan presensi pada bulan {{ $monthName }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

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
