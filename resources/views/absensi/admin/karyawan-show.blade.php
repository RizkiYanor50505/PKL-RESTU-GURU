@extends('absensi.layouts.app')

@section('title', 'Detail Karyawan · '.$employee->name)

@section('content')
@php
    $indicator = $employeeRecap['indicator'] ?? 'hijau';
    $indicatorClass = match ($indicator) {
        'merah' => 'badge-recap-merah',
        'kuning' => 'badge-recap-kuning',
        default => 'badge-recap-hijau',
    };
@endphp
<div class="space-y-6">

    <!-- Header Karyawan & Filter Periode -->
    <section class="sage-card p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="space-y-2">
            <div class="flex flex-wrap items-center gap-3 text-xs font-bold">
                <a href="{{ route('admin.rekap', ['lokasi_id' => $lokasi->id, 'month' => $recap['month']]) }}" class="text-teal hover:underline">
                    &larr; Kembali ke Rekap
                </a>
                <span class="text-muted">·</span>
                <a href="{{ route('admin.dashboard', ['lokasi_id' => $lokasi->id]) }}" class="text-muted hover:text-teal hover:underline">
                    Ringkasan Hari Ini
                </a>
            </div>
            <h1 class="text-2xl font-extrabold text-teal tracking-tight">{{ $employee->name }}</h1>
            <p class="text-xs sm:text-sm text-muted">
                <span class="font-mono font-semibold text-ink">{{ $employee->nik }}</span>
                · {{ $employee->division ?? '-' }}
                · {{ $lokasi->nama_lokasi }}
                @if($employee->shift)
                    · {{ $employee->shift->nama_shift }} ({{ substr((string) $employee->shift->jam_masuk, 0, 5) }} - {{ substr((string) $employee->shift->jam_pulang, 0, 5) }})
                @endif
            </p>
        </div>

        <search>
            <form method="GET" action="{{ route('admin.karyawan.show', $employee) }}" class="flex flex-wrap items-center gap-2">
                <label for="detailMonthSelect" class="text-xs font-bold text-ink">Periode:</label>
                <select id="detailMonthSelect" name="month" class="haptic-input h-10 w-auto py-0 pr-8 text-xs font-semibold">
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

    <!-- 4 Kartu Ringkasan Bulan Ini -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="sage-card p-5 space-y-1.5">
            <span class="text-xs font-bold text-muted">Total Hadir</span>
            <div class="text-2xl font-extrabold font-mono text-teal tabular-nums">{{ $employeeRecap['present_days'] ?? 0 }} hari</div>
            <div class="text-[11px] text-muted">{{ $employeeRecap['leave_days'] ?? 0 }} hari cuti/izin</div>
        </div>

        <div class="sage-card p-5 space-y-1.5">
            <span class="text-xs font-bold text-muted">Frekuensi Telat</span>
            <div class="text-2xl font-extrabold font-mono text-teal tabular-nums">{{ $employeeRecap['late_days'] ?? 0 }} hari</div>
            <div class="text-[11px] text-muted">{{ $employeeRecap['approved_late_excuses'] ?? 0 }} izin telat disetujui</div>
        </div>

        <div class="sage-card p-5 space-y-1.5">
            <span class="text-xs font-bold text-muted">Akumulasi Telat</span>
            <div class="text-2xl font-extrabold font-mono tabular-nums {{ ($employeeRecap['total_late_minutes'] ?? 0) >= 200 ? 'text-[#8A1C24]' : (($employeeRecap['total_late_minutes'] ?? 0) > 0 ? 'text-[#784B00]' : 'text-teal') }}">
                {{ $employeeRecap['total_late_minutes'] ?? 0 }} menit
            </div>
            <div class="text-[11px] text-muted">Batas {{ $recap['threshold_minutes'] }} menit/bulan</div>
        </div>

        <div class="sage-card p-5 space-y-2">
            <span class="text-xs font-bold text-muted block">Status Bulanan</span>
            <div>
                <span class="badge-pill {{ $indicatorClass }}">{{ $employeeRecap['indicator_label'] ?? 'Aman' }}</span>
            </div>
            <div class="text-[11px] text-muted">{{ $employeeRecap['indicator_note'] ?? '' }}</div>
        </div>
    </div>

    <!-- Detail Log Presensi Harian -->
    <section class="sage-card p-6 sm:p-7 space-y-4">
        <div class="flex items-center justify-between gap-2 pb-3.5 border-b border-sage-border">
            <h2 id="employeeLogsHeading" class="text-lg font-extrabold text-teal tracking-tight">
                Log Presensi Harian ({{ $recap['month_label'] }})
            </h2>
            <span class="font-mono text-xs font-bold text-muted tabular-nums">{{ $presensis->count() }} catatan</span>
        </div>

        <div tabindex="0" role="region" aria-labelledby="employeeLogsHeading" class="sage-table-wrap">
            <table class="sage-table responsive-cards">
                <caption class="sr-only">Detail log presensi harian {{ $employee->name }} periode {{ $recap['month_label'] }}</caption>
                <thead>
                    <tr>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Masuk &amp; Pulang</th>
                        <th scope="col">Jarak &amp; IP</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($presensis as $log)
                        @php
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
                            $masukStr = $log->masuk_at ? $log->masukLocal()->format('H:i').' WITA' : '-';
                            $pulangStr = $log->pulang_at ? $log->pulangLocal()->format('H:i').' WITA' : '-';
                            $distStr = $log->latestDistance() !== null ? number_format($log->latestDistance(), 0, ',', '.').' m' : 'Input Manajemen';
                        @endphp
                        <tr>
                            <th scope="row" class="font-normal">
                                <div class="font-bold text-ink">{{ $log->attendance_date->locale('id')->translatedFormat('l, j M Y') }}</div>
                            </th>
                            <td data-label="Masuk &amp; Pulang" class="font-mono text-xs text-ink tabular-nums">
                                {{ $log->isLeaveStatus() ? 'Seharian' : $masukStr.' · '.$pulangStr }}
                            </td>
                            <td data-label="Jarak &amp; IP" class="font-mono text-xs text-muted tabular-nums">
                                {{ $distStr }}@if($log->masuk_ip) · {{ $log->masuk_ip }}@endif
                            </td>
                            <td data-label="Status">
                                <span class="badge-pill {{ $badgeClass }}">{{ $statusText }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-xs text-muted py-8">
                                Belum ada catatan presensi pada bulan {{ $recap['month_label'] }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Riwayat Izin & Cuti Karyawan -->
    <section class="sage-card p-6 sm:p-7 space-y-4">
        <div class="flex items-center justify-between gap-2 pb-3.5 border-b border-sage-border">
            <h2 id="employeeLeavesHeading" class="text-lg font-extrabold text-teal tracking-tight">
                Riwayat Izin &amp; Cuti ({{ $recap['month_label'] }})
            </h2>
            <span class="font-mono text-xs font-bold text-muted tabular-nums">{{ $leaves->count() }} pengajuan</span>
        </div>

        <div tabindex="0" role="region" aria-labelledby="employeeLeavesHeading" class="sage-table-wrap">
            <table class="sage-table responsive-cards">
                <caption class="sr-only">Riwayat pengajuan izin dan cuti {{ $employee->name }}</caption>
                <thead>
                    <tr>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Jenis</th>
                        <th scope="col">Alasan</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaves as $leave)
                        @php
                            $leaveBadge = match ($leave->status_izin) {
                                \App\Models\PengajuanIzin::STATUS_APPROVED => 'badge-recap-hijau',
                                \App\Models\PengajuanIzin::STATUS_REJECTED => 'badge-recap-merah',
                                default => 'badge-recap-kuning',
                            };
                        @endphp
                        <tr>
                            <th scope="row" class="font-normal font-mono text-xs text-ink tabular-nums">
                                {{ $leave->tgl_mulai->translatedFormat('j M Y') }} - {{ $leave->tgl_selesai->translatedFormat('j M Y') }}
                            </th>
                            <td data-label="Jenis" class="text-xs font-bold text-ink">
                                {{ $leave->jenis }} ({{ $leave->durationDays() }} hari)
                            </td>
                            <td data-label="Alasan" class="text-xs text-muted">
                                <span>{{ $leave->alasan }}</span>
                                @if($leave->foto_bukti)
                                    <a href="{{ route('admin.izin.bukti', $leave) }}" target="_blank" rel="noopener" class="ml-2 font-bold text-teal hover:underline">Lihat Bukti</a>
                                @endif
                            </td>
                            <td data-label="Status">
                                <span class="badge-pill {{ $leaveBadge }}">{{ $leave->status_izin }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-xs text-muted py-8">
                                Tidak ada pengajuan izin atau cuti pada bulan {{ $recap['month_label'] }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
