@extends('penyewaanreklame.layouts.app')

@section('title', 'Daftar Titik Reklame')

@section('content')
    @include('penyewaanreklame.partials.flash')

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-medium text-muted">
                <a href="{{ route('penyewaanreklame.dashboard') }}" class="hover:text-teal">Dashboard</a>
                <span>/</span>
                <span class="font-semibold text-ink">Master Titik Reklame</span>
            </div>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-ink">Daftar Titik Reklame</h1>
            <p class="mt-1 text-sm text-muted">
                Data operasional lokasi reklame Restu Guru Promosindo (Internal &amp; Mitra).
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('penyewaanreklame.titik-reklame.import') }}" class="btn-secondary gap-1.5 px-4 text-xs">
                <i class="ph ph-upload-simple text-base"></i>
                Import CSV
            </a>
            <a href="{{ route('penyewaanreklame.titik-reklame.create') }}" class="btn-cta gap-1.5 px-5 text-xs">
                <i class="ph ph-plus text-base"></i>
                Tambah Titik Reklame
            </a>
        </div>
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

    {{-- Filter & Pencarian --}}
    <form method="GET" action="{{ route('penyewaanreklame.titik-reklame.index') }}"
          class="sage-card mt-6 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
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
            <a href="{{ route('penyewaanreklame.titik-reklame.index') }}" class="btn-secondary px-4 text-sm">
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
                $kontrakAktif = $titik->kontrakAktif;
                $revTerbaru = $kontrakAktif?->revisualTerbaru;
            @endphp
            <div class="sage-card p-4 text-xs">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <a href="{{ route('penyewaanreklame.titik-reklame.show', $titik) }}" class="font-mono text-sm font-bold text-ink tabular-nums">
                            {{ $titik->kode_titik }}
                        </a>
                        <div class="mt-0.5 font-semibold text-teal">{{ $titik->wilayah }}</div>
                    </div>
                    <span class="shrink-0 rounded-full px-3 py-1 text-[11px] font-semibold {{ $statusBadge }}">
                        {{ $titik->status_titik }}
                    </span>
                </div>
                <p class="mt-1.5 text-muted">{{ $titik->alamat_lokasi }}</p>
                <div class="mt-2 flex flex-wrap gap-2 text-[11px] text-muted tabular-nums">
                    <span>{{ $titik->ukuran }}</span>
                    <span>&middot;</span>
                    <span>{{ $titik->spesifikasi_lampu ?? '-' }}</span>
                </div>
                @if ($kontrakAktif)
                    <div class="sage-subcard mt-2.5 p-2.5 text-[11px]">
                        <span class="font-semibold text-ink">{{ $kontrakAktif->klien->nama_klien ?? '-' }}</span>
                        <span class="text-muted">&middot; {{ $revTerbaru?->materi_iklan ?? ($kontrakAktif->materi_iklan ?? '-') }}</span>
                    </div>
                @endif
                <div class="mt-3 flex gap-2 border-t border-sage-border pt-3">
                    <a href="{{ route('penyewaanreklame.titik-reklame.show', $titik) }}"
                       class="btn-secondary flex-1 text-xs" style="min-height: 38px;">Detail</a>
                    <a href="{{ route('penyewaanreklame.titik-reklame.edit', $titik) }}"
                       class="btn-teal flex-1 text-xs" style="min-height: 38px;">Edit</a>
                    <form method="POST" action="{{ route('penyewaanreklame.titik-reklame.destroy', $titik) }}"
                          class="flex-1"
                          data-confirm="Yakin ingin menghapus titik {{ $titik->kode_titik }}?"
                          onsubmit="return confirm(this.dataset.confirm)">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="btn-cta w-full text-xs" style="min-height: 38px;">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="sage-card p-8 text-center text-xs text-muted">
                Belum ada data titik reklame yang sesuai filter.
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
                        <th class="px-4 py-3.5">Masa Tayang &amp; Revisual</th>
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
                            $kontrakAktif = $titik->kontrakAktif;
                            $revTerbaru = $kontrakAktif?->revisualTerbaru;
                            $tayangMulai = $revTerbaru?->tgl_tayang_mulai ?? $kontrakAktif?->tgl_tayang_mulai ?? $kontrakAktif?->tgl_mulai;
                            $tayangBerakhir = $revTerbaru?->tgl_tayang_berakhir ?? $kontrakAktif?->tgl_tayang_berakhir ?? $kontrakAktif?->tgl_berakhir;
                        @endphp
                        <tr class="sage-tr">
                            <td class="whitespace-nowrap px-4 py-4 align-top">
                                <div class="flex items-start gap-3">
                                    @if ($titik->foto_papan)
                                        <img src="{{ asset('storage/' . $titik->foto_papan) }}" alt="{{ $titik->kode_titik }}"
                                             class="h-11 w-14 shrink-0 rounded-lg object-cover ring-1 ring-sage-border">
                                    @else
                                        <div class="flex h-11 w-14 shrink-0 items-center justify-center rounded-lg border border-sage-border bg-sage text-teal/60">
                                            <i class="ph ph-image text-lg"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <a href="{{ route('penyewaanreklame.titik-reklame.show', $titik) }}"
                                           class="font-mono text-xs font-bold text-ink hover:text-teal hover:underline tabular-nums">
                                            {{ $titik->kode_titik }}
                                        </a>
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
                                @if ($titik->status_titik === 'Tersewa' && $kontrakAktif)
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
                                @if ($kontrakAktif)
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
                                <div class="inline-flex items-center gap-1.5">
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
                                    <a href="{{ route('penyewaanreklame.titik-reklame.edit', $titik) }}"
                                       class="rounded-full bg-teal px-3 py-1 text-xs font-semibold text-white transition hover:bg-teal-deep">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('penyewaanreklame.titik-reklame.destroy', $titik) }}"
                                          data-confirm="Yakin ingin menghapus titik {{ $titik->kode_titik }}?"
                                          onsubmit="return confirm(this.dataset.confirm)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-full bg-orange px-3 py-1 text-xs font-semibold text-white transition hover:bg-orange-hover">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-sm text-muted">
                                Belum ada data titik reklame yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
