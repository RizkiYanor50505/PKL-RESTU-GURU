@extends('absensi.layouts.app')

@section('title', 'Rekap Bulanan · '.$lokasi->nama_lokasi)

@section('content')
@php
    $summary = $recap['summary'];
    $exportUrl = route('admin.rekap.export', ['lokasi_id' => $lokasi->id, 'month' => $recap['month']]);
@endphp
<div class="space-y-6">

    @component('absensi.admin.partials.branch-bar', [
        'lokasi' => $lokasi,
        'branches' => $branches,
        'isSuperAdmin' => $isSuperAdmin,
        'routeName' => 'admin.rekap',
        'extraParams' => ['month' => $recap['month']],
    ])
        <search>
            <form method="GET" action="{{ route('admin.rekap') }}" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="lokasi_id" value="{{ $lokasi->id }}">
                <label for="recapMonthSelect" class="text-xs font-bold text-ink">Periode:</label>
                <select id="recapMonthSelect" name="month" class="haptic-input h-9 w-auto py-0 pr-8 text-xs font-semibold">
                    @foreach($availableMonths as $m)
                        <option value="{{ $m['value'] }}" @selected($recap['month'] === $m['value'])>{{ $m['label'] }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-cta-teal !min-h-[36px] !py-1.5 !px-3.5 text-xs">
                    <span>Terapkan</span>
                </button>
            </form>
        </search>
    @endcomponent

    <section class="sage-card p-6 sm:p-7 space-y-5">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-sage-border">
            <div>
                <h1 id="monthlyRecapHeading" class="text-xl font-extrabold text-teal tracking-tight">
                    Rekap Keterlambatan ({{ $recap['month_label'] }})
                </h1>
                <p class="text-xs text-muted mt-1">
                    Cabang {{ $lokasi->nama_lokasi }} · Batas {{ $recap['threshold_minutes'] }} menit/bulan · Aman {{ $summary['hijau'] }}, Terlambat Berizin {{ $summary['kuning'] }}, Warning {{ $summary['merah'] }}.
                </p>
            </div>

            <a href="{{ $exportUrl }}" class="btn-cta-orange !min-h-[38px] !py-1.5 !px-4 text-xs shrink-0 self-start lg:self-auto">
                <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                <span>Export Excel ({{ $lokasi->kode_cabang ?? 'Cabang' }})</span>
            </a>
        </div>

        <div tabindex="0" role="region" aria-labelledby="monthlyRecapHeading" class="sage-table-wrap">
            <table class="sage-table responsive-cards">
                <caption class="sr-only">Rekapitulasi keterlambatan bulanan karyawan {{ $lokasi->nama_lokasi }} periode {{ $recap['month_label'] }}</caption>
                <thead>
                    <tr>
                        <th scope="col">Karyawan</th>
                        <th scope="col">Hadir</th>
                        <th scope="col">Total Telat</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-right">Aksi</th>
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
                                <div class="text-xs text-muted mt-0.5">{{ $row['division'] }}</div>
                            </th>
                            <td data-label="Hadir" class="font-mono text-xs font-semibold text-ink tabular-nums">
                                {{ $row['present_days'] }} hari
                            </td>
                            <td data-label="Total Telat" class="font-mono text-sm font-extrabold tabular-nums {{ $row['total_late_minutes'] >= 200 ? 'text-[#8A1C24]' : ($row['total_late_minutes'] > 0 ? 'text-[#784B00]' : 'text-teal') }}">
                                {{ $row['total_late_minutes'] }} menit
                            </td>
                            <td data-label="Status">
                                <span class="badge-pill {{ $badgeClass }}">{{ $row['indicator_label'] }}</span>
                            </td>
                            <td data-label="Aksi" class="text-right">
                                <a href="{{ route('admin.karyawan.show', ['user' => $row['user_id'], 'month' => $recap['month']]) }}"
                                   class="btn-cta-secondary !min-h-[34px] !py-1 !px-3.5 text-xs">
                                    <span>Detail</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-xs text-muted py-8">
                                Belum ada karyawan terdaftar pada {{ $lokasi->nama_lokasi }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
