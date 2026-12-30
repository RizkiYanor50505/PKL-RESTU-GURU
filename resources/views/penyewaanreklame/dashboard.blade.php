@extends('penyewaanreklame.layouts.app')

@section('title', 'Dashboard')

@section('content')
    @include('penyewaanreklame.partials.flash')

    @php
        $okupansiPct = $summary['total'] > 0 ? round(($summary['tersewa'] / $summary['total']) * 100) : 0;
        $tersediaPct = $summary['total'] > 0 ? round(($summary['tersedia'] / $summary['total']) * 100) : 0;
        $canManageReklame = \App\Support\PenyewaanReklame\ReklameAccess::canManage(request());
        $canViewTitikReklame = \App\Support\PenyewaanReklame\ReklameAccess::canViewTitik(request());
        $canViewLaporanReklame = \App\Support\PenyewaanReklame\ReklameAccess::canViewLaporan(request());
        $readOnlySummary = \App\Support\PenyewaanReklame\ReklameAccess::readOnlySummary(request());
    @endphp

    <div class="space-y-6">
        {{-- Pencarian Global Lintas Wilayah & Klien --}}
        <form method="GET" action="{{ route('penyewaanreklame.dashboard') }}"
              class="sage-card flex flex-col gap-2.5 p-4 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-teal">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                    </svg>
                </span>
                <input type="text" name="q" value="{{ $searchQuery }}"
                       placeholder="Pencarian cepat lintas wilayah: ketik nama klien (mis. Ciputra), kode titik, jalan, atau materi..."
                       class="sipr-input w-full pl-10 pr-4">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-cta flex-1 gap-1.5 px-5 text-xs sm:flex-none">
                    <span>Cari Global</span>
                </button>
                @if ($searchQuery !== '')
                    <a href="{{ route('penyewaanreklame.dashboard') }}" class="btn-secondary px-4 text-xs">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        @if ($searchQuery !== '')
            <section class="sage-card p-5">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-sage-border pb-3">
                    <div>
                        <h2 class="text-sm font-bold text-ink">
                            Hasil Pencarian Global: &ldquo;{{ $searchQuery }}&rdquo;
                        </h2>
                        <p class="text-xs text-muted">
                            Ditemukan {{ $searchResults->count() }} titik reklame di seluruh wilayah yang cocok dengan kata kunci.
                        </p>
                    </div>
                    <span class="rounded-full bg-teal px-3 py-1 font-mono text-xs font-bold text-white tabular-nums">
                        {{ $searchResults->count() }} titik
                    </span>
                </div>

                @if ($searchResults->isNotEmpty())
                    <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($searchResults as $item)
                            @php
                                $kontrak = $item->kontrakAktif ?? $item->kontrakSewas->first();
                                $rev = $kontrak?->revisualTerbaru ?? $kontrak?->revisuals?->first();
                                $tayangMulai = $rev?->tgl_tayang_mulai ?? $kontrak?->tgl_tayang_mulai ?? $kontrak?->tgl_mulai;
                                $tayangBerakhir = $rev?->tgl_tayang_berakhir ?? $kontrak?->tgl_tayang_berakhir ?? $kontrak?->tgl_berakhir;
                                $itemBadge = match ($item->status_titik) {
                                    'Tersedia' => 'bg-teal text-white',
                                    'Tersewa' => 'bg-orange text-white',
                                    default => 'bg-sage-recessed text-ink border border-sage-border',
                                };
                            @endphp
                            <div class="sage-subcard flex flex-col justify-between p-4 text-xs">
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-mono font-bold text-ink tabular-nums">{{ $item->kode_titik }}</span>
                                        <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $itemBadge }}">
                                            {{ $item->status_titik }}
                                        </span>
                                    </div>
                                    <div class="mt-1 font-semibold text-ink">{{ $item->wilayah }}</div>
                                    <div class="mt-0.5 line-clamp-2 text-muted">{{ $item->alamat_lokasi }}</div>

                                    @if ($kontrak)
                                        <div class="mt-2.5 rounded-xl border border-sage-border bg-sage p-2.5">
                                            <div class="font-bold text-ink">
                                                {{ $kontrak->klien->nama_klien ?? '-' }}
                                                <span class="font-normal text-muted">({{ ucfirst($kontrak->status_kontrak) }})</span>
                                            </div>
                                            <div class="mt-0.5 text-muted">
                                                Materi: {{ $rev?->materi_iklan ?? ($kontrak->materi_iklan ?? '-') }}
                                            </div>
                                            <div class="mt-0.5 font-mono text-[11px] font-semibold text-teal tabular-nums">
                                                Tayang: {{ optional($tayangMulai)->format('d M Y') ?? '-' }}
                                                &ndash; {{ optional($tayangBerakhir)->format('d M Y') ?? '-' }}
                                            </div>
                                            @if ($rev)
                                                <div class="mt-0.5 text-[11px] font-semibold text-teal-deep">
                                                    Revisual #{{ $rev->urutan }} tercatat
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <div class="mt-3 flex gap-2">
                                    <a href="{{ $canViewTitikReklame ? route('penyewaanreklame.titik-reklame.show', $item) : route('penyewaanreklame.katalog.show', $item) }}"
                                       class="btn-secondary flex-1 text-center text-xs">
                                        Detail Titik
                                    </a>
                                    @if ($kontrak && $canManageReklame)
                                        <a href="{{ route('penyewaanreklame.kontrak.show', $kontrak) }}"
                                           class="btn-teal flex-1 text-center text-xs">
                                            Kelola Kontrak
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="py-6 text-center text-xs text-muted">
                        Tidak ditemukan titik reklame atau kontrak dengan kata kunci tersebut.
                    </p>
                @endif
            </section>
        @endif

        {{-- Row 1: Executive Header (7 cols) + 2x2 KPI Grid (5 cols) --}}
        <div class="grid grid-cols-1 items-stretch gap-5 lg:grid-cols-12">
            <section class="sage-card flex flex-col justify-between gap-6 p-6 sm:p-7 lg:col-span-7">
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <span class="inline-flex items-center gap-2 rounded-full border border-sage-border bg-sage-recessed px-3 py-1 text-xs font-semibold text-ink">
                            <span class="h-2 w-2 rounded-full bg-teal"></span>
                            <span>DIVISI ADVERTISING &middot; RESTU GURU PROMOSINDO</span>
                        </span>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold text-white tabular-nums {{ $kontrakAkanHabis->isNotEmpty() ? 'bg-orange' : 'bg-teal' }}">
                            {{ now()->locale('id')->translatedFormat('l, j M Y') }}
                        </span>
                    </div>

                    <div class="space-y-2">
                        <h1 class="text-xl font-extrabold tracking-tight text-ink sm:text-2xl">
                            Ringkasan Titik Reklame &amp; Kontrak Sewa
                        </h1>
                        <p class="max-w-xl text-xs leading-relaxed text-muted sm:text-sm">
                            Saat ini <span class="font-bold text-teal tabular-nums">{{ $summary['tersewa'] }} dari {{ $summary['total'] }} titik reklame sedang tersewa</span> (<span class="font-mono tabular-nums">{{ $okupansiPct }}%</span> okupansi), dengan <span class="font-semibold text-ink tabular-nums">{{ $summary['tersedia'] }} lokasi</span> siap ditawarkan ke calon klien.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-3 pt-1 sm:grid-cols-2">
                        <div class="sage-subcard flex items-center gap-3 p-3.5 text-xs">
                            <span class="stat-icon-box {{ $kontrakAkanHabis->isNotEmpty() ? 'stat-icon-box-orange' : '' }}">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <div class="font-bold text-ink tabular-nums">{{ $kontrakAkanHabis->count() }} Kontrak Jatuh Tempo</div>
                                <div class="truncate text-[11px] {{ $kontrakAkanHabis->isNotEmpty() ? 'font-semibold text-orange-text' : 'text-muted' }}">Pengingat konfirmasi &le; 14 hari</div>
                            </div>
                        </div>

                        <div class="sage-subcard flex items-center gap-3 p-3.5 text-xs">
                            <span class="stat-icon-box {{ $materiPerluDicopot->isNotEmpty() ? 'stat-icon-box-orange' : '' }}">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M7 7v10a2 2 0 002 2h6a2 2 0 002-2V7M10 11v4m4-4v4M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2"/>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <div class="font-bold text-ink tabular-nums">{{ $materiPerluDicopot->count() }} Materi Perlu Dicopot</div>
                                <div class="truncate text-[11px] text-muted">Menunggu penurunan tim lapangan</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 border-t border-sage-border pt-4">
                    @if ($canManageReklame)
                        <a href="{{ route('penyewaanreklame.kontrak.create') }}"
                           class="btn-cta gap-2 px-5 text-xs">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Buat Surat Penawaran</span>
                        </a>
                        <a href="{{ route('penyewaanreklame.titik-reklame.create') }}"
                           class="btn-secondary gap-1.5 px-4 text-xs">
                            <span>Tambah Titik</span>
                        </a>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-sage-border bg-sage-recessed px-3.5 py-2 text-xs font-semibold text-muted">
                            {{ $readOnlySummary }}
                        </span>
                        @if ($canViewTitikReklame)
                            <a href="{{ route('penyewaanreklame.titik-reklame.index') }}"
                               class="btn-teal gap-1.5 px-4 text-xs">
                                <span>Lihat Titik Reklame</span>
                            </a>
                        @endif
                    @endif
                    @if ($canViewLaporanReklame)
                        <a href="{{ route('penyewaanreklame.laporan.index') }}"
                           class="btn-teal gap-1.5 px-4 text-xs">
                            <span>Laporan &amp; Ekspor</span>
                        </a>
                    @endif
                </div>
            </section>

            <div class="grid grid-cols-2 gap-4 lg:col-span-5">
                <div class="sage-card flex flex-col justify-between p-5">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs font-semibold text-muted">Titik Tersedia</span>
                        <span class="stat-icon-box">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </span>
                    </div>
                    <div class="my-2">
                        <span class="font-mono text-2xl font-extrabold text-teal tabular-nums sm:text-3xl">{{ $summary['tersedia'] }}</span>
                        <span class="font-mono text-xs font-medium text-muted tabular-nums">/ {{ $summary['total'] }}</span>
                    </div>
                    <div>
                        <div class="mb-2 h-1.5 w-full overflow-hidden rounded-full bg-sage-track">
                            <div class="h-full rounded-full bg-teal" style="width: {{ $tersediaPct }}%"></div>
                        </div>
                        <div class="text-[11px] font-semibold text-teal tabular-nums">{{ $summary['internal'] }} Internal &middot; {{ $summary['mitra'] }} Mitra</div>
                    </div>
                </div>

                <div class="sage-card flex flex-col justify-between p-5">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs font-semibold text-muted">Titik Tersewa</span>
                        <span class="stat-icon-box">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="4" width="18" height="14" rx="2"/><path stroke-linecap="round" d="M8 21h8M12 18v3"/>
                            </svg>
                        </span>
                    </div>
                    <div class="my-2">
                        <span class="font-mono text-2xl font-extrabold text-teal tabular-nums sm:text-3xl">{{ $summary['tersewa'] }}</span>
                        <span class="text-xs font-medium text-muted">titik</span>
                    </div>
                    <div>
                        <div class="mb-2 h-1.5 w-full overflow-hidden rounded-full bg-sage-track">
                            <div class="h-full rounded-full bg-teal" style="width: {{ $okupansiPct }}%"></div>
                        </div>
                        <div class="text-[11px] font-semibold text-muted tabular-nums">Okupansi {{ $okupansiPct }}% berjalan</div>
                    </div>
                </div>

                <div class="sage-card flex flex-col justify-between p-5">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs font-semibold text-muted">Jatuh Tempo</span>
                        <span class="stat-icon-box {{ $kontrakAkanHabis->isNotEmpty() ? 'stat-icon-box-orange' : '' }}">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                    </div>
                    <div class="my-2">
                        <span class="font-mono text-2xl font-extrabold tabular-nums sm:text-3xl {{ $kontrakAkanHabis->isNotEmpty() ? 'text-orange-text' : 'text-teal' }}">{{ $kontrakAkanHabis->count() }}</span>
                        <span class="text-xs font-medium text-muted">kontrak</span>
                    </div>
                    <div class="text-[11px] font-semibold {{ $kontrakAkanHabis->isNotEmpty() ? 'text-orange-text' : 'text-teal' }}">
                        {{ $kontrakAkanHabis->isNotEmpty() ? 'Perlu konfirmasi klien' : 'Semua masa sewa aman' }}
                    </div>
                </div>

                <div class="sage-card flex flex-col justify-between p-5">
                    <div class="flex items-start justify-between gap-2">
                        <span class="text-xs font-semibold text-muted">Nilai Aktif</span>
                        <span class="stat-icon-box">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 12v-2"/>
                            </svg>
                        </span>
                    </div>
                    <div class="my-2">
                        <span class="font-mono text-base font-extrabold text-teal tabular-nums sm:text-lg">
                            Rp {{ number_format($summary['nilai_kontrak_aktif'], 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="font-mono text-[11px] font-semibold text-muted tabular-nums">
                        Masuk: Rp {{ number_format($summary['total_terbayar'], 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Row 2: 3 Panel Monitoring Operasional --}}
        <div class="grid gap-5 lg:grid-cols-3">
            <div class="sage-card flex flex-col p-5">
                <div class="flex items-center justify-between border-b border-sage-border pb-3">
                    <h2 class="text-xs font-bold uppercase tracking-wide text-ink">Jatuh Tempo (&le; 14 Hari)</h2>
                    <span class="rounded-full px-2.5 py-0.5 font-mono text-[11px] font-semibold text-white tabular-nums {{ $kontrakAkanHabis->isNotEmpty() ? 'bg-orange' : 'bg-teal' }}">
                        {{ $kontrakAkanHabis->count() }} kontrak
                    </span>
                </div>

                <div class="mt-3 flex-1 space-y-2.5">
                    @forelse ($kontrakAkanHabis as $kontrak)
                        @php
                            $sisa = $kontrak->tgl_berakhir ? (int) now()->startOfDay()->diffInDays($kontrak->tgl_berakhir, false) : null;
                        @endphp
                        <div class="sage-subcard flex items-start justify-between gap-3 p-3.5 text-xs">
                            <div class="min-w-0">
                                <div class="font-mono font-bold text-ink tabular-nums">
                                    {{ $kontrak->titikReklame->kode_titik ?? '-' }}
                                    <span class="font-sans font-semibold text-muted">&middot; {{ $kontrak->titikReklame->wilayah ?? '-' }}</span>
                                </div>
                                <div class="mt-0.5 truncate text-ink">{{ $kontrak->klien->nama_klien ?? '-' }}</div>
                                <div class="mt-1 font-mono text-[11px] font-semibold text-orange-text tabular-nums">
                                    {{ optional($kontrak->tgl_berakhir)->format('d M Y') }}
                                    @if ($sisa !== null)
                                        ({{ $sisa <= 0 ? 'Sudah habis' : "Sisa {$sisa} hari" }})
                                    @endif
                                </div>
                            </div>
                            @if ($canManageReklame)
                                <a href="{{ route('penyewaanreklame.kontrak.show', $kontrak) }}"
                                   class="shrink-0 rounded-full border border-teal bg-sage-soft px-3 py-1 font-semibold text-teal transition hover:bg-sage">
                                    Kelola
                                </a>
                            @endif
                        </div>
                    @empty
                        <p class="py-6 text-xs text-muted">Belum ada kontrak sewa yang berakhir dalam 14 hari ke depan.</p>
                    @endforelse
                </div>
            </div>

            <div class="sage-card flex flex-col p-5">
                <div class="flex items-center justify-between border-b border-sage-border pb-3">
                    <h2 class="text-xs font-bold uppercase tracking-wide text-ink">Penurunan Materi Iklan</h2>
                    <span class="rounded-full px-2.5 py-0.5 font-mono text-[11px] font-semibold text-white tabular-nums {{ $materiPerluDicopot->isNotEmpty() ? 'bg-orange' : 'bg-teal' }}">
                        {{ $materiPerluDicopot->count() }} titik
                    </span>
                </div>

                <div class="mt-3 flex-1 space-y-2.5">
                    @forelse ($materiPerluDicopot as $kontrak)
                        <div class="sage-subcard flex items-start justify-between gap-3 p-3.5 text-xs">
                            <div class="min-w-0">
                                <div class="font-mono font-bold text-ink tabular-nums">
                                    {{ $kontrak->titikReklame->kode_titik ?? '-' }}
                                    <span class="font-sans font-semibold text-muted">&middot; {{ $kontrak->titikReklame->wilayah ?? '-' }}</span>
                                </div>
                                <div class="mt-0.5 truncate text-ink">{{ $kontrak->materi_iklan ?? '-' }}</div>
                                <div class="mt-1 font-mono text-[11px] font-semibold text-orange-text tabular-nums">
                                    Habis {{ optional($kontrak->tgl_berakhir)->format('d M Y') }} &mdash; siap dicopot
                                </div>
                            </div>
                            @if ($canManageReklame)
                                <a href="{{ route('penyewaanreklame.kontrak.show', $kontrak) }}"
                                   class="shrink-0 rounded-full bg-orange px-3 py-1 font-semibold text-white transition hover:bg-orange-hover">
                                    Copot
                                </a>
                            @endif
                        </div>
                    @empty
                        <p class="py-6 text-xs text-muted">Belum ada materi iklan yang menunggu pencopotan lapangan.</p>
                    @endforelse
                </div>
            </div>

            <div class="sage-card flex flex-col p-5">
                <div class="flex items-center justify-between border-b border-sage-border pb-3">
                    <h2 class="text-xs font-bold uppercase tracking-wide text-ink">Revisual &amp; Ganti Materi</h2>
                    <span class="rounded-full bg-teal px-2.5 py-0.5 font-mono text-[11px] font-semibold text-white tabular-nums">
                        {{ $revisualTerbaru->count() }} terbaru
                    </span>
                </div>

                <div class="mt-3 flex-1 space-y-2.5">
                    @forelse ($revisualTerbaru as $rev)
                        <div class="sage-subcard flex items-start justify-between gap-3 p-3.5 text-xs">
                            <div class="min-w-0">
                                <div class="font-mono font-bold text-ink tabular-nums">
                                    {{ $rev->kontrakSewa->titikReklame->kode_titik ?? '-' }}
                                    <span class="font-sans font-semibold text-muted">&middot; {{ $rev->kontrakSewa->klien->nama_klien ?? '-' }}</span>
                                </div>
                                <div class="mt-0.5 truncate text-ink">Revisual #{{ $rev->urutan }}: {{ $rev->materi_iklan }}</div>
                                <div class="mt-1 font-mono text-[11px] font-semibold text-teal tabular-nums">
                                    Tayang {{ optional($rev->tgl_tayang_mulai)->format('d M Y') }}
                                    &ndash; {{ optional($rev->tgl_tayang_berakhir)->format('d M Y') ?? 'Berjalan' }}
                                </div>
                            </div>
                            @if ($rev->kontrakSewa && $canManageReklame)
                                <a href="{{ route('penyewaanreklame.kontrak.show', $rev->kontrakSewa) }}"
                                   class="shrink-0 rounded-full border border-teal bg-sage-soft px-3 py-1 font-semibold text-teal transition hover:bg-sage">
                                    Detail
                                </a>
                            @endif
                        </div>
                    @empty
                        <p class="py-6 text-xs text-muted">Belum ada riwayat revisual (ganti materi) yang dicatat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
