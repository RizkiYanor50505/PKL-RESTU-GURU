@extends('penyewaanreklame.layouts.app')

@section('title', 'Detail Lokasi ' . $titikReklame->kode_titik)

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route('penyewaanreklame.katalog') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-teal hover:text-teal-deep">
                <i class="ph ph-arrow-left text-sm"></i>
                Kembali ke Katalog Titik Reklame
            </a>
            <div class="mt-2 flex flex-wrap items-center gap-2.5">
                <span class="rounded-full bg-teal px-3 py-1 font-mono text-xs font-bold text-white tabular-nums">{{ $titikReklame->kode_titik }}</span>
                <h1 class="text-2xl font-extrabold tracking-tight text-ink">{{ $titikReklame->wilayah }}</h1>
                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ match ($titikReklame->status_titik) { 'Tersedia' => 'bg-teal text-white', 'Tersewa' => 'bg-orange text-white', default => 'bg-sage-recessed text-ink border border-sage-border' } }}">
                    {{ $titikReklame->status_titik }}
                </span>
            </div>
            <p class="mt-1.5 text-sm text-muted">{{ $titikReklame->alamat_lokasi }}</p>
        </div>
    </div>

    <div class="mt-6">
        @include('penyewaanreklame.partials.leaflet_map', ['titik' => $titikReklame])
    </div>

    <div class="mt-6 grid gap-5 lg:grid-cols-2">
        <div class="sage-card p-6">
            <h2 class="text-xs font-bold uppercase tracking-wide text-teal">Informasi Spesifikasi Titik</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4 border-b border-sage-border pb-2.5">
                    <dt class="text-muted">Kode Titik</dt>
                    <dd class="font-mono font-bold text-ink tabular-nums">{{ $titikReklame->kode_titik }}</dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-sage-border pb-2.5">
                    <dt class="text-muted">Kepemilikan Space</dt>
                    <dd class="font-semibold text-ink">
                        {{ $titikReklame->kategori_space === 'internal' ? 'Space Restu Guru Promosindo' : 'Space Mitra Restu Guru Promosindo' }}
                    </dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-sage-border pb-2.5">
                    <dt class="text-muted">Ukuran Papan</dt>
                    <dd class="font-semibold text-ink tabular-nums">{{ $titikReklame->ukuran }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-muted">Spesifikasi Penerangan</dt>
                    <dd class="font-medium text-ink">{{ $titikReklame->spesifikasi_lampu ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        <div class="sage-card p-6">
            <h2 class="text-xs font-bold uppercase tracking-wide text-teal">Status Ketersediaan</h2>
            @if ($titikReklame->status_titik === 'Tersewa' && $titikReklame->kontrakAktif)
                <div class="sage-subcard mt-4 p-4 text-sm">
                    <div class="font-bold text-ink">Sedang Tersewa Aktif</div>
                    <div class="mt-2 text-ink">
                        <span class="text-muted">Penyewa:</span>
                        <span class="font-semibold">{{ $titikReklame->kontrakAktif->klien->nama_klien ?? '-' }}</span>
                    </div>
                    <div class="mt-1 text-ink">
                        <span class="text-muted">Masa Tayang:</span>
                        <span class="font-mono text-xs font-semibold text-teal tabular-nums">
                            {{ optional($titikReklame->kontrakAktif->revisualTerbaru?->tgl_tayang_mulai ?? $titikReklame->kontrakAktif->tgl_tayang_mulai ?? $titikReklame->kontrakAktif->tgl_mulai)->format('d M Y') }}
                            &ndash; {{ optional($titikReklame->kontrakAktif->revisualTerbaru?->tgl_tayang_berakhir ?? $titikReklame->kontrakAktif->tgl_tayang_berakhir ?? $titikReklame->kontrakAktif->tgl_berakhir)->format('d M Y') }}
                            @if ($titikReklame->kontrakAktif->durasi_bulan)
                                ({{ $titikReklame->kontrakAktif->durasi_bulan }} bulan)
                            @endif
                        </span>
                    </div>
                </div>
            @elseif ($titikReklame->status_titik === 'Tersedia')
                <div class="sage-subcard mt-4 border-teal/30 bg-sage-soft p-4 text-sm text-ink">
                    <div class="font-bold text-teal">Titik Tersedia untuk Disewa</div>
                    <p class="mt-1 text-xs leading-relaxed text-muted">
                        Hubungi tim Advertising Restu Guru Promosindo untuk permintaan surat penawaran lokasi ini (durasi fleksibel 1 bulan hingga 1 tahun penuh).
                    </p>
                </div>
            @else
                <div class="sage-subcard mt-4 border-orange/40 bg-[#FFF4ED] p-4 text-sm text-orange-text">
                    <div class="font-bold">Sedang Dalam Maintenance</div>
                    <p class="mt-1 text-xs">Titik reklame ini sedang dalam pemeliharaan rangka atau lampu penerangan.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
