@extends('absensi.layouts.app')

@section('title', 'Riwayat Kehadiran')

@section('content')
@php
    $totalEntries = $records->count() + $leaveRecords->count();
    $presentOnlyRecords = $records->filter(fn ($r) => $r->isPresentStatus());
    $leavePresensiCount = $records->filter(fn ($r) => $r->isLeaveStatus())->count();
    $onTimeCount = $records->where('status', \App\Models\Presensi::STATUS_ON_TIME)->count();
@endphp
<div class="space-y-6">

    <!-- Top 4-Card Summary Strip (Soft Sage + #0F766E Inline SVG Icon Boxes) -->
    <section aria-label="Ringkasan Kehadiran Periode Berjalan" class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="sage-card p-5 flex flex-col justify-between gap-2">
            <div class="flex items-start justify-between gap-2">
                <span class="text-xs font-bold text-ink leading-snug">Total Hari Hadir</span>
                <span class="stat-icon-box" aria-hidden="true">
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M9 16l2 2 4-4"/></svg>
                </span>
            </div>
            <div class="mt-1 flex items-baseline gap-1.5">
                <span class="text-3xl font-extrabold font-mono text-teal tabular-nums">{{ $presentOnlyRecords->count() }}</span>
                <span class="text-xs font-semibold text-muted">hari</span>
            </div>
            <div class="text-[11px] font-bold text-teal">{{ $onTimeCount }} Hari Tepat Waktu</div>
        </div>

        <div class="sage-card p-5 flex flex-col justify-between gap-2">
            <div class="flex items-start justify-between gap-2">
                <span class="text-xs font-bold text-ink leading-snug">Akumulasi Durasi</span>
                <span class="stat-icon-box" aria-hidden="true">
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="13" r="8"/><path d="M12 9v4l2.5 1.5M9 2h6"/></svg>
                </span>
            </div>
            <div class="mt-1 flex items-baseline gap-1.5">
                <span class="text-3xl font-extrabold font-mono text-teal tabular-nums">{{ number_format($totalMinutes / 60, 1, ',', '.') }}</span>
                <span class="text-xs font-semibold text-muted">jam kerja</span>
            </div>
            <div class="text-[11px] font-bold text-teal tabular-nums">Rata-rata {{ intdiv($averageMinutes, 60) }}j {{ str_pad($averageMinutes % 60, 2, '0', STR_PAD_LEFT) }}m / hari</div>
        </div>

        <div class="sage-card p-5 flex flex-col justify-between gap-2">
            <div class="flex items-start justify-between gap-2">
                <span class="text-xs font-bold text-ink leading-snug">Frekuensi Telat</span>
                <span class="stat-icon-box" aria-hidden="true">
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                </span>
            </div>
            <div class="mt-1 flex items-baseline gap-1.5">
                <span class="text-3xl font-extrabold font-mono text-teal tabular-nums">{{ $lateRecords->count() }}</span>
                <span class="text-xs font-semibold text-muted">sesi</span>
            </div>
            <div class="text-[11px] font-bold {{ $lateRecords->isNotEmpty() ? 'text-orange-text' : 'text-teal' }}">
                @if ($lateRecords->isNotEmpty())
                    {{ $lateRecords->first()->attendance_date->locale('id')->translatedFormat('j M Y') }} (+{{ $lateRecords->first()->late_minutes }}m)
                @else
                    Tidak ada keterlambatan
                @endif
            </div>
        </div>

        <div class="sage-card p-5 flex flex-col justify-between gap-2">
            <div class="flex items-start justify-between gap-2">
                <span class="text-xs font-bold text-ink leading-snug">Cuti &amp; Izin Resmi</span>
                <span class="stat-icon-box" aria-hidden="true">
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg>
                </span>
            </div>
            <div class="mt-1 flex items-baseline gap-1.5">
                <span class="text-3xl font-extrabold font-mono text-teal tabular-nums">{{ $totalLeaveDays }}</span>
                <span class="text-xs font-semibold text-muted">hari</span>
            </div>
            <div class="text-[11px] font-bold text-teal">
                @if ($approvedLeaves->isNotEmpty())
                    {{ $approvedLeaves->count() }} disetujui · {{ $leaveRecords->count() }} total pengajuan
                @elseif ($leaveRecords->isNotEmpty())
                    {{ $leaveRecords->count() }} pengajuan ({{ $leaveRecords->first()->status_izin }})
                @else
                    Belum ada pengajuan tercatat
                @endif
            </div>
        </div>
    </section>

    <!-- Main Log Ledger Soft Sage Card -->
    <section class="sage-card p-6 sm:p-7 space-y-6">

        <!-- Header & Actions -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pb-5 border-b border-sage-border">
            <div>
                <span class="eyebrow-tag">Buku Besar Presensi</span>
                <h1 class="text-2xl font-extrabold text-teal tracking-tight mt-2">Riwayat Kehadiran &amp; Audit Log</h1>
                <p class="text-xs sm:text-[13px] text-muted mt-1 leading-relaxed">
                    Rekaman lengkap waktu server, durasi kerja, jarak Haversine GPS, serta riwayat perizinan kerja.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <select id="monthPeriodSelect"
                        aria-label="Periode riwayat"
                        class="haptic-input h-10 w-auto py-0 pr-8 text-xs font-semibold">
                    <option value="semua">Seluruh Riwayat</option>
                </select>

                <button type="button" onclick="showToast('Unduh Rekap PDF', 'Berkas rekap_kehadiran_ahmad_fauzi.pdf siap diunduh.', true)" class="btn-cta-secondary !min-h-[40px] !py-2 !px-4 text-xs">
                    <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    <span>Unduh Rekap PDF</span>
                </button>
            </div>
        </div>

        <!-- Filter Pills & Search Toolbar -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 w-full min-w-0">
            <div id="historyFilterScroll" class="w-full min-w-0 overflow-x-auto no-scrollbar scroll-smooth py-0.5"
                 style="-webkit-overflow-scrolling: touch; touch-action: pan-x;">
                <div class="filter-pill-group inline-flex items-center gap-1 whitespace-nowrap"
                     style="width: max-content; min-width: max-content; touch-action: pan-x;">
                    <button type="button" onclick="filterHistory('semua', this)"
                            class="history-filter-chip island-link active shrink-0 cursor-pointer"
                            style="touch-action: pan-x;">
                        Semua ({{ $totalEntries }})
                    </button>
                    <button type="button" onclick="filterHistory('hadir', this)"
                            class="history-filter-chip island-link shrink-0 cursor-pointer"
                            style="touch-action: pan-x;">
                        Tepat Waktu ({{ $onTimeCount }})
                    </button>
                    <button type="button" onclick="filterHistory('telat', this)"
                            class="history-filter-chip island-link shrink-0 cursor-pointer"
                            style="touch-action: pan-x;">
                        Terlambat ({{ $lateRecords->count() }})
                    </button>
                    <button type="button" onclick="filterHistory('izin', this)"
                            class="history-filter-chip island-link shrink-0 cursor-pointer"
                            style="touch-action: pan-x;">
                        Izin &amp; Cuti ({{ $leaveRecords->count() + $leavePresensiCount }})
                    </button>
                </div>
            </div>

            <div class="relative w-full md:w-72 shrink-0">
                <input type="search" id="historySearchInput" oninput="searchHistoryRows(this.value)"
                       placeholder="Cari tanggal atau keterangan..."
                       aria-label="Cari riwayat kehadiran"
                       class="haptic-input h-10 pl-10 text-xs">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-muted pointer-events-none">
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                </span>
            </div>
        </div>

        <!-- Spacious Soft Sage & Recessed Sage Responsive Data Table -->
        <div class="sage-table-wrap overflow-x-auto" id="historyTableWrap">
            <table class="sage-table min-w-[740px]">
                <caption class="sr-only">Daftar riwayat kehadiran dan pengajuan izin karyawan</caption>
                <thead>
                    <tr>
                        <th scope="col">Tanggal &amp; Keterangan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Masuk / Kategori</th>
                        <th scope="col">Pulang / Durasi</th>
                        <th scope="col">Jarak GPS</th>
                        <th scope="col" class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="historyListContainer">

                    @foreach ($records as $record)
                        @php
                            $isLeaveRow = $record->isLeaveStatus();
                            $isLate = $record->isLate();
                            $dateLabel = $record->attendance_date->locale('id')->translatedFormat('l, j F Y');
                            $dateShort = $record->attendance_date->locale('id')->translatedFormat('l, j M Y');
                            $masukLabel = $record->masukLocal() !== null ? $record->masukLocal()->format('H:i').' WIB' : ucfirst($record->status);
                            $pulangLabel = $record->pulang_at !== null ? $record->pulangLocal()->format('H:i').' WIB' : ($isLeaveRow ? '-' : 'Belum tercatat');
                            $statusLabel = $isLeaveRow
                                ? ucfirst($record->status).' Resmi'
                                : ($isLate ? 'Terlambat '.$record->late_minutes.' Menit' : 'Hadir Tepat Waktu');
                            $distanceLabel = $record->latestDistance() !== null
                                ? number_format($record->latestDistance(), 0, ',', '.').' meter (<= '.number_format($lokasi->radius_meters, 0, ',', '.').' m)'
                                : 'Status '.$record->status.' (Manajemen)';
                            $duration = $record->workDurationLabel();
                            $rowStatusFilter = $isLeaveRow ? 'izin' : ($isLate ? 'telat' : 'hadir');
                        @endphp
                        <tr class="history-card"
                            data-status="{{ $rowStatusFilter }}"
                            data-search="{{ strtolower($dateShort.' '.$statusLabel.' '.($record->masuk_ip ?? '').' '.($record->keterangan ?? '')) }}">
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 rounded-xl {{ $isLate ? 'bg-orange text-white' : 'bg-teal text-white' }} flex items-center justify-center shrink-0">
                                        @if ($isLate)
                                            <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                        @else
                                            <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                                        @endif
                                    </span>
                                    <div class="min-w-0">
                                        <div class="font-bold text-ink leading-snug">{{ $dateLabel }}</div>
                                        <div class="text-xs text-muted mt-0.5 tabular-nums">
                                            @if ($isLeaveRow)
                                                {{ $record->keterangan ?? 'Cuti / Izin resmi tercatat oleh Manajemen' }}
                                            @else
                                                Shift Pagi · @if ($duration !== null)Durasi {{ $duration }} · @endif IP {{ $record->masuk_ip ?? '-' }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($isLeaveRow)
                                    <span class="badge-pill badge-emerald">
                                        <span>{{ ucfirst($record->status) }}</span>
                                    </span>
                                @else
                                    <span class="badge-pill {{ $isLate ? 'badge-orange-solid' : 'badge-teal-solid' }}">
                                        <span>{{ $isLate ? 'Telat '.$record->late_minutes.'m' : 'Tepat Waktu' }}</span>
                                    </span>
                                @endif
                            </td>
                            <td class="font-mono font-bold tabular-nums {{ $isLate ? 'text-orange-text' : 'text-teal' }}">
                                {{ $masukLabel }}
                            </td>
                            <td class="font-mono tabular-nums {{ $record->pulang_at !== null ? 'font-bold text-ink' : 'text-muted' }}">
                                {{ $record->pulang_at !== null ? $pulangLabel : '--:--' }}
                            </td>
                            <td class="font-mono font-bold text-teal tabular-nums">
                                {{ $record->latestDistance() !== null ? number_format($record->latestDistance(), 0, ',', '.').' m' : '-' }}
                            </td>
                            <td class="text-right">
                                <button type="button" onclick="openDetailModal(@json($dateShort, 15), @json($masukLabel, 15), @json($pulangLabel, 15), @json($statusLabel, 15), @json($distanceLabel, 15), @json($record->masuk_ip ?? '-', 15))"
                                        class="btn-cta-secondary !min-h-[36px] !py-1.5 !px-3.5 text-xs">
                                    <span>Audit</span>
                                </button>
                            </td>
                        </tr>
                    @endforeach

                    @foreach ($leaveRecords as $leave)
                        @php
                            $isSingleDay = $leave->tgl_mulai->isSameDay($leave->tgl_selesai);
                            $leaveDateLabel = $isSingleDay
                                ? $leave->tgl_mulai->locale('id')->translatedFormat('l, j F Y')
                                : $leave->tgl_mulai->locale('id')->translatedFormat('j M Y').' - '.$leave->tgl_selesai->locale('id')->translatedFormat('j M Y');
                            $leaveDateShort = $isSingleDay
                                ? $leave->tgl_mulai->locale('id')->translatedFormat('l, j M Y')
                                : $leave->tgl_mulai->locale('id')->translatedFormat('j M Y').' - '.$leave->tgl_selesai->locale('id')->translatedFormat('j M Y');
                            $statusBadgeClass = match($leave->status_izin) {
                                'disetujui' => 'badge-teal-solid',
                                'ditolak' => 'badge-orange-solid',
                                default => 'badge-orange-solid',
                            };
                            $statusText = match($leave->status_izin) {
                                'disetujui' => 'Disetujui',
                                'ditolak' => 'Ditolak',
                                default => 'Menunggu',
                            };
                            $iconBoxClass = $leave->status_izin === 'disetujui' ? 'bg-teal text-white' : 'bg-orange text-white';
                        @endphp
                        <tr class="history-card"
                            data-status="izin"
                            data-search="{{ strtolower($leaveDateShort.' '.$leave->jenis.' '.$statusText.' '.$leave->alasan) }}">
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 rounded-xl {{ $iconBoxClass }} flex items-center justify-center shrink-0">
                                        <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8"/></svg>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="font-bold text-ink leading-snug">{{ $leaveDateLabel }}</div>
                                        <div class="text-xs text-muted mt-0.5 truncate max-w-xs">
                                            &ldquo;{{ \Illuminate\Support\Str::limit($leave->alasan, 55) }}&rdquo;
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge-pill {{ $statusBadgeClass }}">
                                    <span>{{ $statusText }}</span>
                                </span>
                            </td>
                            <td class="font-semibold text-ink">
                                {{ $leave->jenis }}
                            </td>
                            <td class="font-mono font-bold text-teal tabular-nums">
                                {{ $leave->durationDays() }} Hari
                            </td>
                            <td class="text-xs text-muted">
                                -
                            </td>
                            <td class="text-right">
                                @if ($leave->foto_bukti)
                                    <a href="{{ route('karyawan.izin.bukti', $leave) }}" target="_blank" rel="noopener"
                                       class="btn-cta-secondary !min-h-[36px] !py-1.5 !px-3.5 text-xs">
                                        <span>Bukti</span>
                                    </a>
                                @else
                                    <a href="{{ route('karyawan.izin') }}"
                                       class="btn-cta-secondary !min-h-[36px] !py-1.5 !px-3.5 text-xs">
                                        <span>Detail</span>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>

        <!-- Empty State -->
        <div id="historyEmptyState" class="{{ ($records->isEmpty() && $leaveRecords->isEmpty()) ? '' : 'hidden' }} sage-subcard py-12 px-4 text-center space-y-1.5">
            <p class="text-sm font-bold text-ink">{{ ($records->isEmpty() && $leaveRecords->isEmpty()) ? 'Belum ada catatan presensi atau perizinan.' : 'Tidak ditemukan catatan pada filter ini.' }}</p>
            <p class="text-xs text-muted">{{ ($records->isEmpty() && $leaveRecords->isEmpty()) ? 'Pindai QR kantor untuk presensi pertama Anda.' : 'Pilih tab Semua atau hapus kata kunci pencarian.' }}</p>
        </div>

        <!-- Clean Pagination Bar -->
        <div id="historyPaginationBar" class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2 border-t border-sage-border text-xs">
            <p id="historyPageSummary" class="text-muted font-medium tabular-nums">
                Menampilkan {{ $totalEntries }} catatan
            </p>
            <div class="inline-flex items-center gap-1.5" role="navigation" aria-label="Paginasi riwayat">
                <button type="button" id="historyPrevBtn" onclick="changeHistoryPage(-1)"
                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-sage-soft border border-teal text-teal font-semibold hover:bg-sage-recessed disabled:opacity-45 disabled:cursor-not-allowed transition-colors duration-200">
                    <span>Sebelumnya</span>
                </button>
                <span id="historyPageIndicator" class="px-3 py-1.5 rounded-lg bg-teal text-white font-mono font-bold tabular-nums">1 / 1</span>
                <button type="button" id="historyNextBtn" onclick="changeHistoryPage(1)"
                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-sage-soft border border-teal text-teal font-semibold hover:bg-sage-recessed disabled:opacity-45 disabled:cursor-not-allowed transition-colors duration-200">
                    <span>Berikutnya</span>
                </button>
            </div>
        </div>

    </section>

    <!-- Modal Detail Verifikasi Server -->
    <div id="detailModal" role="dialog" aria-modal="true" aria-labelledby="detailModalTitle" class="fixed inset-0 z-50 hidden bg-ink/60 backdrop-blur-sm flex items-end sm:items-center justify-center p-3 sm:p-4">
        <div class="sage-card w-full max-w-md max-h-[90dvh] overflow-y-auto p-6 sm:p-7 space-y-5" id="detailModalBox">
            <div class="flex items-center justify-between pb-3.5 border-b border-sage-border">
                <div>
                    <span class="eyebrow-tag">Audit Telemetri</span>
                    <h2 id="detailModalTitle" class="text-lg font-extrabold text-teal mt-1.5">Bukti Verifikasi Server</h2>
                </div>
                <button type="button" onclick="closeDetailModal()" class="w-8 h-8 rounded-full bg-sage-recessed border border-sage-recessedBorder hover:bg-sage-soft flex items-center justify-center text-ink transition-colors duration-200" aria-label="Tutup">
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <dl class="sage-subcard p-4 space-y-2.5 text-xs">
                <div class="flex justify-between py-1.5 border-b border-sage-recessedBorder">
                    <dt class="text-muted">Tanggal Presensi</dt>
                    <dd id="modalTgl" class="font-bold text-ink">-</dd>
                </div>
                <div class="flex justify-between py-1.5 border-b border-sage-recessedBorder">
                    <dt class="text-muted">Masuk / Pulang</dt>
                    <dd id="modalJam" class="font-mono font-bold text-teal tabular-nums">-</dd>
                </div>
                <div class="flex justify-between py-1.5 border-b border-sage-recessedBorder">
                    <dt class="text-muted">Status Validasi</dt>
                    <dd id="modalStatus" class="font-bold text-teal">-</dd>
                </div>
                <div class="flex justify-between py-1.5 border-b border-sage-recessedBorder">
                    <dt class="text-muted">Jarak Haversine</dt>
                    <dd id="modalJarak" class="font-mono font-semibold text-ink tabular-nums">-</dd>
                </div>
                <div class="flex justify-between py-1.5">
                    <dt class="text-muted">IP Publik Klien</dt>
                    <dd id="modalIp" class="font-mono text-ink tabular-nums">-</dd>
                </div>
            </dl>

            <button type="button" onclick="closeDetailModal()" class="btn-cta-teal w-full">
                <span>Tutup Rincian Log</span>
            </button>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    let activeHistoryStatus = 'semua';
    let activeHistoryQuery = '';
    let historyPage = 1;
    const HISTORY_PER_PAGE = 8;

    function updateHistoryRows() {
        const rows = Array.from(document.querySelectorAll('.history-card'));
        const matched = rows.filter(row => {
            const status = row.getAttribute('data-status');
            const text = row.getAttribute('data-search') || '';
            const statusMatch = activeHistoryStatus === 'semua' || status === activeHistoryStatus;
            const searchMatch = !activeHistoryQuery || text.includes(activeHistoryQuery.toLowerCase());
            return statusMatch && searchMatch;
        });

        const total = matched.length;
        const totalPages = Math.max(1, Math.ceil(total / HISTORY_PER_PAGE));
        if (historyPage > totalPages) historyPage = totalPages;
        const startIdx = (historyPage - 1) * HISTORY_PER_PAGE;
        const endIdx = startIdx + HISTORY_PER_PAGE;

        rows.forEach(row => row.classList.add('hidden'));
        matched.slice(startIdx, endIdx).forEach(row => row.classList.remove('hidden'));

        const tableWrap = document.getElementById('historyTableWrap');
        const emptyEl = document.getElementById('historyEmptyState');
        const paginationBar = document.getElementById('historyPaginationBar');
        const summaryEl = document.getElementById('historyPageSummary');
        const indicatorEl = document.getElementById('historyPageIndicator');
        const prevBtn = document.getElementById('historyPrevBtn');
        const nextBtn = document.getElementById('historyNextBtn');

        if (tableWrap) tableWrap.classList.toggle('hidden', total === 0);
        if (emptyEl) emptyEl.classList.toggle('hidden', total > 0);
        if (paginationBar) paginationBar.classList.toggle('hidden', total === 0);

        if (summaryEl && total > 0) {
            const shownEnd = Math.min(endIdx, total);
            summaryEl.textContent = `Menampilkan ${startIdx + 1}-${shownEnd} dari ${total} catatan`;
        }
        if (indicatorEl) indicatorEl.textContent = `${historyPage} / ${totalPages}`;
        if (prevBtn) prevBtn.disabled = historyPage <= 1;
        if (nextBtn) nextBtn.disabled = historyPage >= totalPages;
    }

    function changeHistoryPage(delta) {
        historyPage = Math.max(1, historyPage + delta);
        updateHistoryRows();
    }

    function filterHistory(status, btnElement) {
        activeHistoryStatus = status;
        historyPage = 1;
        document.querySelectorAll('.history-filter-chip').forEach(el => {
            el.classList.remove('active');
        });
        btnElement.classList.add('active');
        if (btnElement && typeof btnElement.scrollIntoView === 'function') {
            btnElement.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }
        updateHistoryRows();
    }

    const filterScroll = document.getElementById('historyFilterScroll');
    if (filterScroll) {
        let isDown = false;
        let startX = 0;
        let scrollLeft = 0;

        filterScroll.addEventListener('pointerdown', (e) => {
            isDown = true;
            startX = e.pageX - filterScroll.offsetLeft;
            scrollLeft = filterScroll.scrollLeft;
        });
        window.addEventListener('pointerup', () => { isDown = false; });
        filterScroll.addEventListener('pointermove', (e) => {
            if (!isDown) return;
            const x = e.pageX - filterScroll.offsetLeft;
            const walk = (x - startX) * 1.5;
            filterScroll.scrollLeft = scrollLeft - walk;
        });
    }

    function searchHistoryRows(query) {
        activeHistoryQuery = query.trim();
        historyPage = 1;
        updateHistoryRows();
    }

    function openDetailModal(tgl, masuk, pulang, status, jarak, ip) {
        document.getElementById('modalTgl').textContent = tgl;
        document.getElementById('modalJam').textContent = `${masuk} / ${pulang}`;
        document.getElementById('modalStatus').textContent = status;
        document.getElementById('modalJarak').textContent = jarak;
        document.getElementById('modalIp').textContent = ip;

        document.getElementById('detailModal').classList.remove('hidden');
    }

    function closeDetailModal() {
        document.getElementById('detailModal').classList.add('hidden');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeDetailModal();
        }
    });

    document.addEventListener('DOMContentLoaded', updateHistoryRows);
</script>
@endpush
