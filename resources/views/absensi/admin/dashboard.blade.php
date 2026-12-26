@extends('absensi.layouts.app')

@section('title', 'Ringkasan Kehadiran · '.$lokasi->nama_lokasi)

@section('content')
@php
    $attendancePct = $totalEmployees > 0 ? min(100, round(($presentTodayCount / $totalEmployees) * 100)) : 0;
@endphp
<div class="space-y-6">

    @component('absensi.admin.partials.branch-bar', [
        'lokasi' => $lokasi,
        'branches' => $branches,
        'isSuperAdmin' => $isSuperAdmin,
        'routeName' => 'admin.dashboard',
    ])
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.scan') }}" class="btn-cta-orange !min-h-[38px] !py-1.5 !px-4 text-xs">
                <span>Scan Absen</span>
            </a>
            <a href="{{ route('admin.riwayat') }}" class="btn-cta-secondary !min-h-[38px] !py-1.5 !px-4 text-xs">
                <span>Riwayat Saya</span>
            </a>
            <a href="{{ route('admin.qr.display', $lokasi) }}" target="_blank" rel="noopener" class="btn-cta-teal !min-h-[38px] !py-1.5 !px-4 text-xs">
                <span>Monitor QR</span>
            </a>
            <a href="{{ route('admin.pengaturan', ['lokasi_id' => $lokasi->id]) }}" class="btn-cta-secondary !min-h-[38px] !py-1.5 !px-4 text-xs">
                <span>Pengaturan</span>
            </a>
        </div>
    @endcomponent

    <!-- 4 KPI Hari Ini -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="sage-card p-5 flex flex-col justify-between gap-2">
            <span class="text-xs font-bold text-muted">Hadir Hari Ini</span>
            <div class="flex items-baseline gap-1.5">
                <span class="text-2xl sm:text-3xl font-extrabold font-mono text-teal tabular-nums">{{ $presentTodayCount }}</span>
                <span class="text-xs font-semibold text-muted tabular-nums">/ {{ $totalEmployees }}</span>
            </div>
            <div class="w-full h-1.5 rounded-full bg-sage-track overflow-hidden">
                <div class="h-full bg-teal rounded-full" style="width: {{ $attendancePct }}%"></div>
            </div>
        </div>

        <div class="sage-card p-5 flex flex-col justify-between gap-2">
            <span class="text-xs font-bold text-muted">Tepat Waktu</span>
            <div class="flex items-baseline gap-1.5">
                <span class="text-2xl sm:text-3xl font-extrabold font-mono text-teal tabular-nums">{{ $onTimeTodayCount }}</span>
                <span class="text-xs font-semibold text-muted">orang</span>
            </div>
            <div class="text-[11px] font-semibold text-muted">Batas {{ config('attendance.late_tolerance') }} WITA</div>
        </div>

        <div class="sage-card p-5 flex flex-col justify-between gap-2">
            <span class="text-xs font-bold text-muted">Terlambat</span>
            <div class="flex items-baseline gap-1.5">
                <span class="text-2xl sm:text-3xl font-extrabold font-mono text-orange-text tabular-nums">{{ $lateTodayCount }}</span>
                <span class="text-xs font-semibold text-muted">orang</span>
            </div>
            <div class="text-[11px] font-semibold text-muted">
                <a href="{{ route('admin.rekap', ['lokasi_id' => $lokasi->id]) }}" class="text-teal hover:underline">Lihat rekap bulanan</a>
            </div>
        </div>

        <div class="sage-card p-5 flex flex-col justify-between gap-2">
            <span class="text-xs font-bold text-muted">Izin &amp; Cuti</span>
            <div class="flex items-baseline gap-1.5">
                <span class="text-2xl sm:text-3xl font-extrabold font-mono text-teal tabular-nums">{{ $onLeaveTodayCount }}</span>
                <span class="text-xs font-semibold text-muted">hari ini</span>
            </div>
            <div class="text-[11px] font-bold">
                <a href="{{ route('admin.izin', ['lokasi_id' => $lokasi->id]) }}" class="{{ $pendingLeaveCount > 0 ? 'text-orange-text' : 'text-teal' }} hover:underline">
                    {{ $pendingLeaveCount }} menunggu keputusan
                </a>
            </div>
        </div>
    </div>

    <!-- Tabel Log Kehadiran Hari Ini -->
    <section class="sage-card p-6 sm:p-7 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-sage-border">
            <div>
                <h1 id="todayAuditHeading" class="text-xl font-extrabold text-teal tracking-tight">Kehadiran Hari Ini</h1>
                <p class="text-xs text-muted mt-1">{{ now(config('attendance.timezone'))->locale('id')->translatedFormat('l, j F Y') }} · Radius {{ $lokasi->radius_meters }}m</p>
            </div>
            <span id="adminRowCount" class="font-mono text-xs font-bold text-teal tabular-nums">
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

        <div tabindex="0" role="region" aria-labelledby="todayAuditHeading" class="sage-table-wrap">
            <table class="sage-table responsive-cards">
                <caption class="sr-only">Log kehadiran karyawan {{ $lokasi->nama_lokasi }} hari ini</caption>
                <thead>
                    <tr>
                        <th scope="col">Karyawan</th>
                        <th scope="col">Masuk</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="adminAttendanceTable">
                    @forelse($todayLogs as $log)
                        @php
                            $empName = $log->user?->name ?? $log->nik;
                            $empDiv = $log->user?->division ?? '-';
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
                            $timeStr = $log->masuk_at ? $log->masukLocal()->format('H:i').' WITA' : 'Seharian';
                        @endphp
                        <tr class="admin-log-row"
                            data-status="{{ $filterKey }}"
                            data-division="{{ $empDiv }}"
                            data-search="{{ strtolower($empName.' '.$log->nik.' '.$empDiv.' '.$statusText) }}">
                            <th scope="row" class="font-normal">
                                <div class="text-sm font-bold text-ink">{{ $empName }}</div>
                                <div class="text-xs text-muted mt-0.5">{{ $empDiv }}</div>
                            </th>
                            <td data-label="Masuk" class="font-mono text-xs font-semibold text-ink tabular-nums">
                                <div>{{ $timeStr }}</div>
                                @if($log->masuk_at && $log->shift)
                                    <div class="font-sans text-[11px] font-semibold text-muted mt-0.5">{{ $log->shift->nama_shift === 'Shift Malam' ? 'Shift Malam' : 'Shift Siang' }}</div>
                                @endif
                            </td>
                            <td data-label="Status">
                                <span class="badge-pill {{ $badgeClass }}">{{ $statusText }}</span>
                            </td>
                            <td data-label="Aksi" class="text-right">
                                @if($log->user_id)
                                    <a href="{{ route('admin.karyawan.show', $log->user_id) }}" class="btn-cta-secondary !min-h-[34px] !py-1 !px-3.5 text-xs">
                                        <span>Detail</span>
                                    </a>
                                @else
                                    <span class="text-xs text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr id="noTodayLogRow">
                            <td colspan="4" class="text-center text-xs text-muted py-8">
                                Belum ada catatan presensi atau cuti pada {{ $lokasi->nama_lokasi }} hari ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="adminEmptyState" class="hidden sage-subcard py-10 px-4 text-center">
            <p class="text-sm font-bold text-ink">Tidak ada data yang cocok.</p>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
    window.HADIR_ADMIN_CONFIG = {
        lokasiId: {{ (int) $lokasi->id }},
        csrfToken: @json(csrf_token())
    };
</script>
<script src="{{ asset('js/admin-dashboard.js') }}?v={{ time() }}"></script>
@endpush
