@extends('penyewaanreklame.layouts.app')

@section('title', $showArchive ? 'Arsip Titik Reklame' : 'Daftar Titik Reklame')

@section('content')
    @include('penyewaanreklame.partials.flash')

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-medium text-muted">
                <a href="{{ route('penyewaanreklame.dashboard') }}" class="hover:text-teal">Dashboard</a>
                <span>/</span>
                @if ($showArchive)
                    <a href="{{ route('penyewaanreklame.titik-reklame.index') }}" class="hover:text-teal">Master Titik Reklame</a>
                    <span>/</span>
                    <span class="font-semibold text-ink">Arsip</span>
                @else
                    <span class="font-semibold text-ink">Master Titik Reklame</span>
                @endif
            </div>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-ink">
                {{ $showArchive ? 'Arsip Titik Reklame' : 'Daftar Titik Reklame' }}
            </h1>
            <p class="mt-1 text-sm text-muted">
                @if ($showArchive)
                    Cadangan titik reklame yang sudah diarsipkan. Data &amp; foto tetap aman untuk dipulihkan kapan saja.
                @else
                    Data operasional lokasi reklame Restu Guru Promosindo (Internal &amp; Mitra).
                @endif
            </p>
        </div>

        @if ($canManage)
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('penyewaanreklame.titik-reklame.backup') }}" class="btn-secondary gap-1.5 px-4 text-xs"
                   title="Unduh cadangan seluruh titik reklame (aktif + arsip) dalam format CSV">
                    <i class="ph ph-download-simple text-base"></i>
                    Unduh Backup CSV
                </a>
                <a href="{{ route('penyewaanreklame.titik-reklame.import') }}" class="btn-secondary gap-1.5 px-4 text-xs">
                    <i class="ph ph-upload-simple text-base"></i>
                    Import CSV
                </a>
                <a href="{{ route('penyewaanreklame.titik-reklame.create') }}" class="btn-cta gap-1.5 px-5 text-xs">
                    <i class="ph ph-plus text-base"></i>
                    Tambah Titik Reklame
                </a>
            </div>
        @else
            <span class="inline-flex items-center gap-1.5 rounded-full border border-sage-border bg-sage-recessed px-4 py-2 text-xs font-semibold text-muted">
                <i class="ph ph-eye text-sm text-teal"></i>
                Mode Lihat Saja
            </span>
        @endif
    </div>

    {{-- Kartu Ringkasan Status Titik --}}
    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="sage-card p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-wide text-muted">Total Titik</p>
                <span class="stat-icon-box">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.33-6-10a6 6 0 1112 0c0 4.67-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 font-mono text-2xl font-extrabold text-teal tabular-nums">{{ $summary['total'] }}</p>
        </div>
        <div class="sage-card p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-wide text-teal">Tersedia</p>
                <span class="stat-icon-box">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 font-mono text-2xl font-extrabold text-teal tabular-nums">{{ $summary['tersedia'] }}</p>
        </div>
        <div class="sage-card p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-wide text-muted">Tersewa</p>
                <span class="stat-icon-box stat-icon-box-orange">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="14" rx="2"/><path stroke-linecap="round" d="M8 21h8M12 18v3"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 font-mono text-2xl font-extrabold text-ink tabular-nums">{{ $summary['tersewa'] }}</p>
        </div>
        <div class="sage-card p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-wide text-orange-text">Maintenance</p>
                <span class="stat-icon-box stat-icon-box-orange">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 font-mono text-2xl font-extrabold text-orange-text tabular-nums">{{ $summary['maintenance'] }}</p>
        </div>
    </div>

    {{-- Tab Aktif vs Arsip (khusus Supervisor / pengelola penuh) --}}
    @if ($canManage)
        <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex rounded-full border border-sage-border bg-sage p-1 shadow-sm">
                <a href="{{ route('penyewaanreklame.titik-reklame.index') }}"
                   class="inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 text-xs font-bold transition {{ ! $showArchive ? 'bg-teal text-white shadow-sm' : 'text-muted hover:text-teal' }}">
                    <span>Titik Aktif</span>
                    <span class="rounded-full px-2 py-0.5 font-mono text-[10px] tabular-nums {{ ! $showArchive ? 'bg-white/20 text-white' : 'bg-sage-recessed text-ink' }}">
                        {{ $summary['total'] }}
                    </span>
                </a>
                <a href="{{ route('penyewaanreklame.titik-reklame.index', ['arsip' => 1]) }}"
                   class="inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 text-xs font-bold transition {{ $showArchive ? 'bg-orange text-white shadow-sm' : 'text-muted hover:text-orange-text' }}">
                    <i class="ph ph-archive-box text-sm"></i>
                    <span>Arsip</span>
                    <span class="rounded-full px-2 py-0.5 font-mono text-[10px] tabular-nums {{ $showArchive ? 'bg-white/20 text-white' : 'bg-sage-recessed text-ink' }}">
                        {{ $summary['terhapus'] }}
                    </span>
                </a>
            </div>

            @if ($showArchive && $summary['terhapus'] > 0)
                <a href="{{ route('penyewaanreklame.titik-reklame.backup', ['scope' => 'terhapus']) }}"
                   class="inline-flex items-center gap-1.5 rounded-full border border-sage-border bg-sage px-3.5 py-1.5 text-xs font-semibold text-ink transition hover:border-teal hover:text-teal">
                    <i class="ph ph-file-csv text-base text-teal"></i>
                    Unduh CSV Arsip
                </a>
            @endif
        </div>
    @endif

    @if ($showArchive)
        <div class="mt-4 flex items-start gap-2.5 rounded-2xl border border-sage-border bg-sage-soft px-4 py-3 text-xs text-ink">
            <i class="ph ph-info mt-0.5 shrink-0 text-base text-teal"></i>
            <p>
                Titik yang diarsipkan tersimpan aman di sini beserta foto &amp; riwayat kontraknya.
                Klik <strong>Pulihkan</strong> untuk mengembalikan ke daftar aktif, atau <strong>Hapus Permanen</strong> (khusus yang tanpa riwayat kontrak) bila memang ingin dihapus selamanya.
            </p>
        </div>
    @endif

    {{-- Filter & Pencarian --}}
    <form method="GET" action="{{ route('penyewaanreklame.titik-reklame.index') }}"
          class="sage-card mt-4 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
        @if ($showArchive)
            <input type="hidden" name="arsip" value="1">
        @endif

        <div class="relative">
            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-teal">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                </svg>
            </span>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode, alamat, ukuran, klien..."
                   class="sipr-input w-full pl-10">
        </div>

        <select name="wilayah" class="sipr-input">
            <option value="">Semua Wilayah</option>
            @foreach ($daftarWilayah as $wilayah)
                <option value="{{ $wilayah }}" @selected(request('wilayah') === $wilayah)>{{ $wilayah }}</option>
            @endforeach
        </select>

        <select name="kategori_space" class="sipr-input">
            <option value="">Semua Kategori Space</option>
            <option value="internal" @selected(request('kategori_space') === 'internal')>Internal (Restu Guru)</option>
            <option value="mitra" @selected(request('kategori_space') === 'mitra')>Mitra Restu Guru</option>
        </select>

        <select name="status_titik" class="sipr-input">
            <option value="">Semua Status</option>
            <option value="Tersedia" @selected(request('status_titik') === 'Tersedia')>Tersedia</option>
            <option value="Tersewa" @selected(request('status_titik') === 'Tersewa')>Tersewa</option>
            <option value="Maintenance" @selected(request('status_titik') === 'Maintenance')>Maintenance</option>
        </select>

        <div class="flex gap-2">
            <button type="submit" class="btn-teal flex-1 px-4 text-sm">
                Filter
            </button>
            <a href="{{ route('penyewaanreklame.titik-reklame.index', $showArchive ? ['arsip' => 1] : []) }}"
               class="btn-secondary px-4 text-sm">
                Reset
            </a>
        </div>
    </form>

    {{-- Kartu Mobile (< md) --}}
    <div class="mt-6 space-y-3 md:hidden">
        @forelse ($titikReklames as $titik)
            @php
                $statusBadge = match ($titik->status_titik) {
                    'Tersedia' => 'bg-teal text-white',
                    'Tersewa' => 'bg-orange text-white',
                    default => 'bg-sage-recessed text-ink border border-sage-border',
                };
                $fotoUrl = $titik->foto_papan ? asset('storage/' . $titik->foto_papan) : null;
                $kontrakAktif = $titik->kontrakAktif;
                $revTerbaru = $kontrakAktif?->revisualTerbaru;
                $hasHistory = (int) ($titik->kontrak_sewas_count ?? 0) > 0;
                $penawaranItems = $showArchive ? [] : $titik->penawarans->map(fn ($p): array => [
                    'id' => $p->id,
                    'no' => $p->no_penawaran,
                    'klien' => $p->klien->nama_klien ?? '-',
                    'status' => strtoupper((string) $p->status_kontrak),
                    'durasi' => (int) ($p->durasi_bulan ?? 0),
                    'url' => route('penyewaanreklame.kontrak.show', $p),
                ])->values()->all();
            @endphp
            <div class="sage-card p-4 text-xs">
                <div class="flex items-start gap-3">
                    @if ($fotoUrl)
                        <button type="button"
                                class="group relative h-14 w-16 shrink-0 overflow-hidden rounded-lg ring-1 ring-sage-border focus:outline-none focus:ring-2 focus:ring-teal"
                                data-lightbox-src="{{ $fotoUrl }}"
                                data-lightbox-title="{{ $titik->kode_titik }}"
                                data-lightbox-subtitle="{{ $titik->wilayah }} · {{ $titik->alamat_lokasi }}"
                                aria-label="Perbesar foto {{ $titik->kode_titik }}">
                            <img src="{{ $fotoUrl }}" alt="{{ $titik->kode_titik }}"
                                 class="h-full w-full object-cover transition group-hover:scale-105">
                            <span class="pointer-events-none absolute inset-0 flex items-center justify-center bg-ink/35 text-white opacity-0 transition group-hover:opacity-100">
                                <i class="ph ph-magnifying-glass-plus text-base"></i>
                            </span>
                        </button>
                    @else
                        <div class="flex h-14 w-16 shrink-0 items-center justify-center rounded-lg border border-sage-border bg-sage text-teal/60">
                            <i class="ph ph-image text-lg"></i>
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                @if ($showArchive)
                                    <span class="font-mono text-sm font-bold text-ink tabular-nums">{{ $titik->kode_titik }}</span>
                                @else
                                    <a href="{{ route('penyewaanreklame.titik-reklame.show', $titik) }}"
                                       class="font-mono text-sm font-bold text-ink tabular-nums">
                                        {{ $titik->kode_titik }}
                                    </a>
                                @endif
                                <div class="mt-0.5 font-semibold text-teal">{{ $titik->wilayah }}</div>
                            </div>
                            <span class="shrink-0 rounded-full px-3 py-1 text-[11px] font-semibold {{ $statusBadge }}">
                                {{ $titik->status_titik }}
                            </span>
                        </div>
                        <p class="mt-1 text-muted">{{ $titik->alamat_lokasi }}</p>
                    </div>
                </div>
                <div class="mt-2 flex flex-wrap gap-2 text-[11px] text-muted tabular-nums">
                    <span>{{ $titik->ukuran }}</span>
                    <span>&middot;</span>
                    <span>{{ $titik->spesifikasi_lampu ?? '-' }}</span>
                    @if ($showArchive && $titik->deleted_at)
                        <span>&middot;</span>
                        <span class="font-semibold text-orange-text">Diarsipkan {{ $titik->deleted_at->format('d M Y H:i') }}</span>
                    @endif
                </div>
                @if (! $showArchive && $kontrakAktif)
                    <div class="sage-subcard mt-2.5 p-2.5 text-[11px]">
                        <span class="font-semibold text-ink">{{ $kontrakAktif->klien->nama_klien ?? '-' }}</span>
                        <span class="text-muted">&middot; {{ $revTerbaru?->materi_iklan ?? ($kontrakAktif->materi_iklan ?? '-') }}</span>
                    </div>
                @endif
                <div class="mt-3 flex items-center gap-2 border-t border-sage-border pt-3">
                    @if ($showArchive)
                        <form method="POST" action="{{ route('penyewaanreklame.titik-reklame.restore', $titik->id) }}" class="flex-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-teal w-full gap-1.5 text-xs" style="min-height: 38px;">
                                <i class="ph ph-arrow-counter-clockwise text-sm"></i>
                                Pulihkan
                            </button>
                        </form>
                        @if (! $hasHistory)
                            <form method="POST" action="{{ route('penyewaanreklame.titik-reklame.force-delete', $titik->id) }}"
                                  class="flex-1"
                                  data-confirm="Yakin ingin menghapus permanen titik {{ $titik->kode_titik }}? Data dan foto akan dihapus selamanya dan tidak dapat dipulihkan."
                                  data-confirm-title="Hapus Permanen Titik?"
                                  data-confirm-ok="Ya, Hapus Permanen">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-cta w-full text-xs" style="min-height: 38px;">
                                    Hapus Permanen
                                </button>
                            </form>
                        @else
                            <span class="inline-flex flex-1 items-center justify-center gap-1 rounded-full border border-sage-border bg-sage-recessed px-3 text-[11px] font-medium text-muted" style="min-height: 38px;">
                                <i class="ph ph-lock-simple text-xs"></i>
                                {{ $titik->kontrak_sewas_count }} kontrak
                            </span>
                        @endif
                    @else
                        @if ($canManage)
                            <button type="button"
                                    class="btn-teal relative flex-1 gap-1.5 text-xs"
                                    style="min-height: 38px;"
                                    data-minat-trigger
                                    data-minat-url="{{ route('penyewaanreklame.titik-reklame.klien-minat', $titik) }}"
                                    data-minat-kode="{{ $titik->kode_titik }}"
                                    data-minat-meta="{{ $titik->wilayah }} · Status: {{ $titik->status_titik }}"
                                    data-minat-list="{{ json_encode($penawaranItems) }}">
                                <i class="ph ph-user-plus text-sm"></i>
                                <span>Minat{{ count($penawaranItems) > 0 ? ' (' . count($penawaranItems) . ')' : '' }}</span>
                            </button>
                        @endif
                        <a href="{{ route('penyewaanreklame.titik-reklame.show', $titik) }}"
                           class="btn-secondary flex-1 text-xs" style="min-height: 38px;">Detail</a>
                        @if ($canManage)
                            <button type="button"
                                    class="inline-flex h-[38px] w-[38px] shrink-0 items-center justify-center rounded-full border border-sage-border bg-sage-recessed text-ink transition hover:border-teal hover:bg-sage hover:text-teal"
                                    data-kebab-trigger
                                    data-edit-url="{{ route('penyewaanreklame.titik-reklame.edit', $titik) }}"
                                    data-delete-url="{{ route('penyewaanreklame.titik-reklame.destroy', $titik) }}"
                                    data-delete-confirm="Pindahkan titik {{ $titik->kode_titik }} ke tab Arsip? Data dan foto tetap aman dan masih bisa dipulihkan kembali."
                                    aria-haspopup="menu"
                                    aria-expanded="false"
                                    aria-label="Menu aksi {{ $titik->kode_titik }}">
                                <i class="ph ph-dots-three-vertical text-lg"></i>
                            </button>
                        @endif
                    @endif
                </div>
            </div>
        @empty
            <div class="sage-card p-8 text-center text-xs text-muted">
                {{ $showArchive ? 'Belum ada titik reklame di Arsip.' : 'Belum ada data titik reklame yang sesuai filter.' }}
            </div>
        @endforelse
    </div>

    {{-- Tabel Desktop (>= md) --}}
    <div class="sage-card mt-6 hidden overflow-hidden md:block">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sage-border text-left text-sm">
                <thead class="sage-thead text-xs font-bold uppercase tracking-wide">
                    <tr>
                        <th class="px-4 py-3.5">Foto &amp; Kode</th>
                        <th class="px-4 py-3.5">Wilayah &amp; Lokasi</th>
                        <th class="px-4 py-3.5">Spesifikasi</th>
                        <th class="px-4 py-3.5">Status &amp; Penyewa Aktif</th>
                        <th class="px-4 py-3.5">{{ $showArchive ? 'Info Arsip' : 'Masa Tayang & Revisual' }}</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sage-border">
                    @forelse ($titikReklames as $titik)
                        @php
                            $statusBadge = match ($titik->status_titik) {
                                'Tersedia' => 'bg-teal text-white',
                                'Tersewa' => 'bg-orange text-white',
                                default => 'bg-sage-recessed text-ink border border-sage-border',
                            };
                            $mapsUrl = $titik->google_maps_url
                                ?? ($titik->latitude && $titik->longitude
                                    ? "https://maps.google.com/?q={$titik->latitude},{$titik->longitude}"
                                    : null);
                            $fotoUrl = $titik->foto_papan ? asset('storage/' . $titik->foto_papan) : null;
                            $kontrakAktif = $titik->kontrakAktif;
                            $revTerbaru = $kontrakAktif?->revisualTerbaru;
                            $tayangMulai = $revTerbaru?->tgl_tayang_mulai ?? $kontrakAktif?->tgl_tayang_mulai ?? $kontrakAktif?->tgl_mulai;
                            $tayangBerakhir = $revTerbaru?->tgl_tayang_berakhir ?? $kontrakAktif?->tgl_tayang_berakhir ?? $kontrakAktif?->tgl_berakhir;
                            $hasHistory = (int) ($titik->kontrak_sewas_count ?? 0) > 0;
                            $penawaranItems = $showArchive ? [] : $titik->penawarans->map(fn ($p): array => [
                                'id' => $p->id,
                                'no' => $p->no_penawaran,
                                'klien' => $p->klien->nama_klien ?? '-',
                                'status' => strtoupper((string) $p->status_kontrak),
                                'durasi' => (int) ($p->durasi_bulan ?? 0),
                                'url' => route('penyewaanreklame.kontrak.show', $p),
                            ])->values()->all();
                        @endphp
                        <tr class="sage-tr">
                            <td class="whitespace-nowrap px-4 py-4 align-top">
                                <div class="flex items-start gap-3">
                                    @if ($fotoUrl)
                                        <button type="button"
                                                class="group relative h-11 w-14 shrink-0 overflow-hidden rounded-lg ring-1 ring-sage-border transition hover:ring-2 hover:ring-teal focus:outline-none focus:ring-2 focus:ring-teal"
                                                data-lightbox-src="{{ $fotoUrl }}"
                                                data-lightbox-title="{{ $titik->kode_titik }}"
                                                data-lightbox-subtitle="{{ $titik->wilayah }} · {{ $titik->alamat_lokasi }}"
                                                title="Klik untuk memperbesar foto"
                                                aria-label="Perbesar foto {{ $titik->kode_titik }}">
                                            <img src="{{ $fotoUrl }}" alt="{{ $titik->kode_titik }}"
                                                 class="h-full w-full object-cover transition group-hover:scale-105">
                                            <span class="pointer-events-none absolute inset-0 flex items-center justify-center bg-ink/35 text-white opacity-0 transition group-hover:opacity-100">
                                                <i class="ph ph-magnifying-glass-plus text-sm"></i>
                                            </span>
                                        </button>
                                    @else
                                        <div class="flex h-11 w-14 shrink-0 items-center justify-center rounded-lg border border-sage-border bg-sage text-teal/60">
                                            <i class="ph ph-image text-lg"></i>
                                        </div>
                                    @endif
                                    <div>
                                        @if ($showArchive)
                                            <span class="font-mono text-xs font-bold text-ink tabular-nums">{{ $titik->kode_titik }}</span>
                                        @else
                                            <a href="{{ route('penyewaanreklame.titik-reklame.show', $titik) }}"
                                               class="font-mono text-xs font-bold text-ink hover:text-teal hover:underline tabular-nums">
                                                {{ $titik->kode_titik }}
                                            </a>
                                        @endif
                                        <div>
                                            <span class="mt-1 inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $titik->kategori_space === 'internal' ? 'bg-teal text-white' : 'bg-sage text-ink border border-sage-border' }}">
                                                {{ $titik->kategori_space === 'internal' ? 'Internal RGP' : 'Mitra RGP' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 align-top">
                                <div class="font-bold text-ink">{{ $titik->wilayah }}</div>
                                <div class="mt-0.5 max-w-sm text-xs leading-relaxed text-muted">{{ $titik->alamat_lokasi }}</div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 align-top text-xs text-ink">
                                <div class="font-semibold tabular-nums">{{ $titik->ukuran }}</div>
                                <div class="mt-0.5 text-muted">{{ $titik->spesifikasi_lampu ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-4 align-top">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusBadge }}">
                                    {{ $titik->status_titik }}
                                </span>
                                @if (! $showArchive && $titik->status_titik === 'Tersewa' && $kontrakAktif)
                                    <div class="mt-1.5 text-xs">
                                        <div class="font-semibold text-ink">
                                            {{ $kontrakAktif->klien->nama_klien ?? '-' }}
                                        </div>
                                        <div class="font-mono text-[11px] text-muted tabular-nums">
                                            {{ optional($kontrakAktif->tgl_mulai)->format('d M Y') }}
                                            &ndash;
                                            {{ optional($kontrakAktif->tgl_berakhir)->format('d M Y') }}
                                            ({{ $kontrakAktif->durasi_bulan }} bln)
                                        </div>
                                    </div>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 align-top text-xs">
                                @if ($showArchive)
                                    <div class="font-semibold text-orange-text">
                                        Diarsipkan {{ optional($titik->deleted_at)->format('d M Y H:i') ?? '-' }}
                                    </div>
                                    <div class="mt-0.5 text-muted">
                                        {{ $hasHistory ? "{$titik->kontrak_sewas_count} riwayat kontrak tersimpan" : 'Tidak ada riwayat kontrak' }}
                                    </div>
                                @elseif ($kontrakAktif)
                                    <div class="font-semibold text-ink">
                                        {{ $revTerbaru?->materi_iklan ?? ($kontrakAktif->materi_iklan ?? '-') }}
                                    </div>
                                    <div class="mt-0.5 font-mono text-[11px] font-semibold text-teal tabular-nums">
                                        Tayang: {{ optional($tayangMulai)->format('d M Y') ?? '-' }}
                                        &ndash; {{ optional($tayangBerakhir)->format('d M Y') ?? '-' }}
                                    </div>
                                    @if ($revTerbaru)
                                        <span class="mt-1 inline-flex rounded-full bg-teal px-2.5 py-0.5 text-[10px] font-semibold text-white">
                                            Revisual #{{ $revTerbaru->urutan }}
                                        </span>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-right align-top">
                                @if ($showArchive)
                                    <div class="inline-flex items-center gap-1.5">
                                        <form method="POST" action="{{ route('penyewaanreklame.titik-reklame.restore', $titik->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 rounded-full bg-teal px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-teal-deep">
                                                <i class="ph ph-arrow-counter-clockwise text-xs"></i>
                                                Pulihkan
                                            </button>
                                        </form>
                                        @if (! $hasHistory)
                                            <form method="POST" action="{{ route('penyewaanreklame.titik-reklame.force-delete', $titik->id) }}"
                                                  data-confirm="Yakin ingin menghapus permanen titik {{ $titik->kode_titik }}? Data dan foto akan dihapus selamanya dan tidak dapat dipulihkan."
                                                  data-confirm-title="Hapus Permanen Titik?"
                                                  data-confirm-ok="Ya, Hapus Permanen">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="rounded-full bg-orange px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-orange-hover">
                                                    Hapus Permanen
                                                </button>
                                            </form>
                                        @else
                                            <span title="Terkunci karena memiliki riwayat kontrak sewa"
                                                  class="inline-flex items-center gap-1 rounded-full border border-sage-border bg-sage-recessed px-3 py-1.5 text-xs font-medium text-muted">
                                                <i class="ph ph-lock-simple text-xs"></i>
                                                Terkunci
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <div class="inline-flex items-center gap-1.5">
                                        @if ($canManage)
                                            <button type="button"
                                                    title="Klien yang ingin menyewa titik ini"
                                                    aria-label="Klien yang ingin menyewa {{ $titik->kode_titik }}"
                                                    data-minat-trigger
                                                    data-minat-url="{{ route('penyewaanreklame.titik-reklame.klien-minat', $titik) }}"
                                                    data-minat-kode="{{ $titik->kode_titik }}"
                                                    data-minat-meta="{{ $titik->wilayah }} · Status: {{ $titik->status_titik }}"
                                                    data-minat-list="{{ json_encode($penawaranItems) }}"
                                                    class="relative inline-flex h-8 w-8 items-center justify-center rounded-full border border-teal bg-sage-soft text-teal transition hover:bg-teal hover:text-white">
                                                <i class="ph ph-user-plus text-sm"></i>
                                                @if (count($penawaranItems) > 0)
                                                    <span class="absolute -right-1 -top-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-orange px-1 font-mono text-[9px] font-bold text-white shadow-sm tabular-nums">
                                                        {{ count($penawaranItems) }}
                                                    </span>
                                                @endif
                                            </button>
                                        @endif
                                        @if ($mapsUrl)
                                            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener" title="Buka Google Maps"
                                               class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-teal bg-sage-soft text-teal transition hover:bg-sage">
                                                <i class="ph ph-map-pin text-sm"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('penyewaanreklame.titik-reklame.show', $titik) }}"
                                           class="rounded-full border border-teal bg-sage-soft px-3 py-1 text-xs font-semibold text-teal transition hover:bg-sage">
                                            Detail
                                        </a>
                                        @if ($canManage)
                                            <button type="button"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-sage-border bg-sage-recessed text-ink transition hover:border-teal hover:bg-sage hover:text-teal"
                                                    data-kebab-trigger
                                                    data-edit-url="{{ route('penyewaanreklame.titik-reklame.edit', $titik) }}"
                                                    data-delete-url="{{ route('penyewaanreklame.titik-reklame.destroy', $titik) }}"
                                                    data-delete-confirm="Pindahkan titik {{ $titik->kode_titik }} ke tab Arsip? Data dan foto tetap aman dan masih bisa dipulihkan kembali."
                                                    title="Menu aksi lain"
                                                    aria-haspopup="menu"
                                                    aria-expanded="false"
                                                    aria-label="Menu aksi {{ $titik->kode_titik }}">
                                                <i class="ph ph-dots-three-vertical text-base"></i>
                                            </button>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-sm text-muted">
                                {{ $showArchive ? 'Belum ada titik reklame di Arsip.' : 'Belum ada data titik reklame yang sesuai filter.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($canManage)
        {{-- Floating Popover Menu Titik Tiga (anti terpotong overflow tabel) --}}
        <div id="siprKebabMenu"
             role="menu"
             class="fixed z-[1150] hidden min-w-[172px] rounded-2xl border border-sage-border bg-sage-recessed p-1.5 shadow-xl">
            <a id="siprKebabEdit" href="#" role="menuitem"
               class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold text-ink transition hover:bg-sage hover:text-teal">
                <i class="ph ph-pencil-simple text-sm text-teal"></i>
                Edit Titik
            </a>
            <form id="siprKebabDeleteForm" method="POST" action="#"
                  data-confirm="Arsipkan titik ini?"
                  data-confirm-title="Arsipkan Titik Reklame?"
                  data-confirm-ok="Ya, Arsipkan">
                @csrf
                @method('DELETE')
                <button type="submit" role="menuitem"
                        class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-left text-xs font-semibold text-orange-text transition hover:bg-orange/15">
                    <i class="ph ph-archive-box text-sm text-orange"></i>
                    Arsipkan
                </button>
            </form>
        </div>

        {{-- Modal Klien yang Ingin Menyewa (sebelah kiri Google Maps, tanpa ubah Edit Titik Reklame) --}}
        <div id="siprKlienMinatModal"
             role="dialog"
             aria-modal="true"
             aria-labelledby="siprMinatTitle"
             class="fixed inset-0 z-[1220] hidden items-center justify-center bg-ink/60 p-4 backdrop-blur-sm">
            <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl border border-sage-cardBorder bg-sage p-6 shadow-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-sage-border pb-3.5">
                    <div class="min-w-0">
                        <div class="text-[11px] font-bold uppercase tracking-wide text-teal">Klien yang Ingin Menyewa</div>
                        <h2 id="siprMinatTitle" class="mt-0.5 font-mono text-lg font-extrabold text-ink tabular-nums">-</h2>
                        <p id="siprMinatMeta" class="text-xs text-muted">-</p>
                    </div>
                    <button type="button" id="siprMinatClose"
                            aria-label="Tutup form klien minat"
                            class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-orange text-white transition hover:bg-orange-hover">
                        <i class="ph ph-x text-base"></i>
                    </button>
                </div>

                <div id="siprMinatExistingWrap" class="mt-4 hidden">
                    <div class="text-xs font-bold uppercase tracking-wide text-muted">Daftar Calon Penyewa Saat Ini</div>
                    <div id="siprMinatExistingList" class="mt-2 space-y-2"></div>
                </div>

                <form id="siprMinatForm" method="POST" action="#" class="mt-4 space-y-3.5">
                    @csrf
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <label for="siprMinatKlien" class="text-xs font-semibold uppercase tracking-wide text-muted">
                                Nama Klien <span class="text-orange">*</span>
                            </label>
                            <a href="{{ route('penyewaanreklame.klien.create') }}"
                               class="inline-flex items-center gap-1 text-[11px] font-bold text-teal hover:underline">
                                <i class="ph ph-plus text-xs"></i>
                                Tambah Klien Baru
                            </a>
                        </div>
                        <select id="siprMinatKlien" name="klien_id" required class="sipr-input mt-1 w-full">
                            <option value="">-- Pilih Nama Klien --</option>
                            @foreach ($daftarKlien as $klienOpt)
                                <option value="{{ $klienOpt->id }}">
                                    {{ $klienOpt->nama_klien }} ({{ ucfirst($klienOpt->kategori_klien) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="siprMinatDurasi" class="block text-xs font-semibold uppercase tracking-wide text-muted">
                                Rencana Durasi (Bulan) <span class="text-orange">*</span>
                            </label>
                            <input id="siprMinatDurasi" name="durasi_bulan" type="number" min="1" max="36" value="3" required
                                   class="sipr-input mt-1 w-full font-mono tabular-nums">
                        </div>
                        <div>
                            <label for="siprMinatHarga" class="block text-xs font-semibold uppercase tracking-wide text-muted">
                                Estimasi Penawaran (Rp)
                            </label>
                            <input id="siprMinatHarga" name="harga_penawaran" type="number" min="0" step="1000" placeholder="0"
                                   class="sipr-input mt-1 w-full font-mono tabular-nums">
                        </div>
                    </div>

                    <div>
                        <label for="siprMinatCatatan" class="block text-xs font-semibold uppercase tracking-wide text-muted">
                            Catatan / Rencana Materi
                        </label>
                        <textarea id="siprMinatCatatan" name="catatan" rows="2" placeholder="Opsional: rencana tanggal tayang, materi, atau catatan negosiasi..."
                                  class="sipr-input mt-1 w-full"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button" id="siprMinatCancel" class="btn-secondary px-5 text-xs" style="min-height: 40px;">
                            Batal
                        </button>
                        <button type="submit" class="btn-cta gap-1.5 px-5 text-xs" style="min-height: 40px;">
                            <i class="ph ph-check text-sm"></i>
                            Simpan Klien Minat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal Lightbox Preview Foto Titik Reklame --}}
    <div id="siprPhotoLightbox"
         role="dialog"
         aria-modal="true"
         aria-labelledby="siprLightboxTitle"
         class="fixed inset-0 z-[1200] hidden items-center justify-center bg-ink/80 p-4 backdrop-blur-sm">
        <div class="relative w-full max-w-4xl overflow-hidden rounded-2xl border border-sage-cardBorder bg-sage shadow-2xl">
            <div class="flex items-start justify-between gap-3 border-b border-sage-border px-5 py-3.5">
                <div class="min-w-0">
                    <h2 id="siprLightboxTitle" class="font-mono text-base font-extrabold text-ink tabular-nums">-</h2>
                    <p id="siprLightboxSubtitle" class="truncate text-xs text-muted">-</p>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <a id="siprLightboxOpenRaw" href="#" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1 rounded-full border border-teal bg-sage-soft px-3 py-1.5 text-xs font-semibold text-teal transition hover:bg-sage">
                        <i class="ph ph-arrow-square-out text-sm"></i>
                        Buka Asli
                    </a>
                    <button type="button" id="siprLightboxClose"
                            aria-label="Tutup pratinjau foto"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-orange text-white transition hover:bg-orange-hover">
                        <i class="ph ph-x text-base"></i>
                    </button>
                </div>
            </div>
            <div class="flex max-h-[75vh] items-center justify-center bg-ink/5 p-3 sm:p-4">
                <img id="siprLightboxImg" src="" alt=""
                     class="max-h-[70vh] w-auto max-w-full rounded-xl object-contain shadow-md">
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const lightbox = document.getElementById('siprPhotoLightbox');
            const lightboxImg = document.getElementById('siprLightboxImg');
            const lightboxTitle = document.getElementById('siprLightboxTitle');
            const lightboxSubtitle = document.getElementById('siprLightboxSubtitle');
            const lightboxRaw = document.getElementById('siprLightboxOpenRaw');
            const lightboxClose = document.getElementById('siprLightboxClose');

            function openLightbox(btn) {
                const src = btn.dataset.lightboxSrc;
                if (!src) return;
                lightboxImg.src = src;
                lightboxImg.alt = btn.dataset.lightboxTitle || 'Foto Titik Reklame';
                lightboxTitle.textContent = btn.dataset.lightboxTitle || 'Foto Titik Reklame';
                lightboxSubtitle.textContent = btn.dataset.lightboxSubtitle || '';
                lightboxRaw.href = src;
                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }

            function closeLightbox() {
                if (!lightbox || lightbox.classList.contains('hidden')) return;
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                lightboxImg.src = '';
                document.body.classList.remove('overflow-hidden');
            }

            document.querySelectorAll('[data-lightbox-src]').forEach((btn) => {
                btn.addEventListener('click', () => openLightbox(btn));
            });
            lightboxClose?.addEventListener('click', closeLightbox);
            lightbox?.addEventListener('click', (e) => {
                if (e.target === lightbox) closeLightbox();
            });

            // Floating Kebab Menu (titik tiga)
            const menu = document.getElementById('siprKebabMenu');
            const editLink = document.getElementById('siprKebabEdit');
            const deleteForm = document.getElementById('siprKebabDeleteForm');
            let activeTrigger = null;

            function closeMenu() {
                if (!menu) return;
                menu.classList.add('hidden');
                if (activeTrigger) {
                    activeTrigger.setAttribute('aria-expanded', 'false');
                    activeTrigger = null;
                }
            }

            function positionAndOpenMenu(trigger) {
                const rect = trigger.getBoundingClientRect();
                editLink.href = trigger.dataset.editUrl || '#';
                deleteForm.action = trigger.dataset.deleteUrl || '#';
                deleteForm.dataset.confirm = trigger.dataset.deleteConfirm || 'Arsipkan titik ini?';

                menu.classList.remove('hidden');
                const menuW = menu.offsetWidth || 180;
                const menuH = menu.offsetHeight || 88;
                const margin = 8;

                let left = rect.right - menuW;
                if (left < margin) left = margin;
                if (left + menuW > window.innerWidth - margin) {
                    left = window.innerWidth - menuW - margin;
                }

                let top = rect.bottom + 6;
                if (top + menuH > window.innerHeight - margin) {
                    top = Math.max(margin, rect.top - menuH - 6);
                }

                menu.style.left = `${left}px`;
                menu.style.top = `${top}px`;
                trigger.setAttribute('aria-expanded', 'true');
                activeTrigger = trigger;
            }

            deleteForm?.addEventListener('submit', () => {
                closeMenu();
            });

            document.querySelectorAll('[data-kebab-trigger]').forEach((trigger) => {
                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (activeTrigger === trigger) {
                        closeMenu();
                        return;
                    }
                    closeMenu();
                    positionAndOpenMenu(trigger);
                });
            });

            document.addEventListener('click', (e) => {
                if (!menu || menu.classList.contains('hidden')) return;
                if (!menu.contains(e.target) && !e.target.closest('[data-kebab-trigger]')) {
                    closeMenu();
                }
            });
            window.addEventListener('scroll', closeMenu, true);
            window.addEventListener('resize', closeMenu);
            // Modal Klien yang Ingin Menyewa
            const minatModal = document.getElementById('siprKlienMinatModal');
            const minatTitle = document.getElementById('siprMinatTitle');
            const minatMeta = document.getElementById('siprMinatMeta');
            const minatForm = document.getElementById('siprMinatForm');
            const minatWrap = document.getElementById('siprMinatExistingWrap');
            const minatList = document.getElementById('siprMinatExistingList');
            const minatClose = document.getElementById('siprMinatClose');
            const minatCancel = document.getElementById('siprMinatCancel');

            function closeMinat() {
                if (!minatModal || minatModal.classList.contains('hidden')) return;
                minatModal.classList.add('hidden');
                minatModal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }

            function openMinat(btn) {
                minatTitle.textContent = btn.dataset.minatKode || '-';
                minatMeta.textContent = btn.dataset.minatMeta || '';
                minatForm.action = btn.dataset.minatUrl || '#';
                minatForm.reset();

                let items = [];
                try {
                    items = JSON.parse(btn.dataset.minatList || '[]');
                } catch (_) {
                    items = [];
                }

                minatList.innerHTML = '';
                if (Array.isArray(items) && items.length > 0) {
                    items.forEach((item) => {
                        const row = document.createElement('a');
                        row.href = item.url || '#';
                        row.className = 'flex items-center justify-between gap-2 rounded-xl border border-sage-border bg-sage-recessed px-3 py-2 text-xs transition hover:border-teal hover:bg-sage-soft';

                        const left = document.createElement('div');
                        left.className = 'min-w-0';
                        const name = document.createElement('div');
                        name.className = 'truncate font-bold text-ink';
                        name.textContent = item.klien || '-';
                        const sub = document.createElement('div');
                        sub.className = 'font-mono text-[11px] text-muted tabular-nums';
                        sub.textContent = `${item.no || '-'} · ${item.durasi || 0} bln`;
                        left.appendChild(name);
                        left.appendChild(sub);

                        const badge = document.createElement('span');
                        badge.className = 'shrink-0 rounded-full bg-teal px-2.5 py-0.5 text-[10px] font-bold text-white';
                        badge.textContent = item.status || 'PENAWARAN';

                        row.appendChild(left);
                        row.appendChild(badge);
                        minatList.appendChild(row);
                    });
                    minatWrap.classList.remove('hidden');
                } else {
                    minatWrap.classList.add('hidden');
                }

                minatModal.classList.remove('hidden');
                minatModal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }

            document.querySelectorAll('[data-minat-trigger]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    closeMenu();
                    openMinat(btn);
                });
            });
            minatClose?.addEventListener('click', closeMinat);
            minatCancel?.addEventListener('click', closeMinat);
            minatModal?.addEventListener('click', (e) => {
                if (e.target === minatModal) closeMinat();
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeLightbox();
                    closeMenu();
                    closeMinat();
                }
            });
        })();
    </script>
@endpush
