@extends('penyewaanreklame.layouts.app')

@section('title', 'Detail Titik ' . $titikReklame->kode_titik)

@section('content')
    @include('penyewaanreklame.partials.flash')

    @php
        $canManageReklame = \App\Support\PenyewaanReklame\ReklameAccess::canManage(request());
    @endphp

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-medium text-muted">
                <a href="{{ route('penyewaanreklame.dashboard') }}" class="hover:text-teal">Dashboard</a>
                <span>/</span>
                <a href="{{ route('penyewaanreklame.titik-reklame.index') }}" class="hover:text-teal">Titik Reklame</a>
                <span>/</span>
                <span class="font-semibold text-ink">{{ $titikReklame->kode_titik }}</span>
            </div>
            <div class="mt-1.5 flex flex-wrap items-center gap-2.5">
                <h1 class="font-mono text-2xl font-extrabold tracking-tight text-ink tabular-nums">{{ $titikReklame->kode_titik }}</h1>
                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ match ($titikReklame->status_titik) { 'Tersedia' => 'bg-teal text-white', 'Tersewa' => 'bg-orange text-white', default => 'bg-sage-recessed text-ink border border-sage-border' } }}">
                    {{ $titikReklame->status_titik }}
                </span>
                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $titikReklame->kategori_space === 'internal' ? 'bg-teal text-white' : 'bg-sage-recessed text-ink border border-sage-border' }}">
                    {{ $titikReklame->kategori_space === 'internal' ? 'Space Internal RGP' : 'Space Mitra RGP' }}
                </span>
            </div>
        </div>

        <div class="flex flex-wrap gap-2">
            @if ($canManageReklame)
                <a href="{{ route('penyewaanreklame.kontrak.create', ['titik_reklame_id' => $titikReklame->id]) }}"
                   class="btn-cta gap-1.5 px-4 text-xs">
                    <i class="ph ph-file-plus text-sm"></i>
                    Buat Penawaran
                </a>
            @endif
            <a href="{{ route('penyewaanreklame.katalog.show', $titikReklame) }}" target="_blank" rel="noopener"
               class="btn-secondary gap-1.5 px-4 text-xs">
                <i class="ph ph-globe text-sm"></i>
                Pratinjau Publik
            </a>
            @if ($canManageReklame)
                <a href="{{ route('penyewaanreklame.titik-reklame.edit', $titikReklame) }}"
                   class="btn-teal gap-1.5 px-4 text-xs">
                    <i class="ph ph-pencil-simple text-sm"></i>
                    Edit Titik
                </a>
            @endif
        </div>
    </div>

    <div class="mt-6">
        @include('penyewaanreklame.partials.leaflet_map', ['titik' => $titikReklame])
    </div>

    {{-- Informasi Detail Spesifikasi & Riwayat Kontrak --}}
    <div class="mt-6 grid gap-5 lg:grid-cols-2">
        <div class="sage-card p-6">
            <h2 class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-teal">
                <i class="ph ph-sliders-horizontal text-base"></i>
                Spesifikasi Titik &amp; Keterangan
            </h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4 border-b border-sage-border pb-2.5">
                    <dt class="text-muted">Wilayah</dt>
                    <dd class="font-semibold text-ink">{{ $titikReklame->wilayah }}</dd>
                </div>
                <div class="border-b border-sage-border pb-2.5">
                    <dt class="text-muted">Alamat &amp; Patokan</dt>
                    <dd class="mt-1 font-medium text-ink">{{ $titikReklame->alamat_lokasi }}</dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-sage-border pb-2.5">
                    <dt class="text-muted">Ukuran Papan</dt>
                    <dd class="font-semibold text-ink tabular-nums">{{ $titikReklame->ukuran }}</dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-sage-border pb-2.5">
                    <dt class="text-muted">Penerangan</dt>
                    <dd class="font-medium text-ink">{{ $titikReklame->spesifikasi_lampu ?? '-' }}</dd>
                </div>
                <div class="pt-1">
                    <dt class="text-muted">Keterangan Tambahan</dt>
                    <dd class="mt-1 text-xs leading-relaxed text-ink">{{ $titikReklame->keterangan ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        <div class="sage-card p-6">
            <h2 class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-teal">
                <i class="ph ph-clock-counter-clockwise text-base"></i>
                Riwayat Kontrak, Masa Tayang &amp; Revisual
            </h2>
            @forelse ($titikReklame->kontrakSewas as $kontrak)
                @php
                    $revTerbaru = $kontrak->revisuals->first();
                    $tayangMulai = $revTerbaru?->tgl_tayang_mulai ?? $kontrak->tgl_tayang_mulai ?? $kontrak->tgl_mulai;
                    $tayangBerakhir = $revTerbaru?->tgl_tayang_berakhir ?? $kontrak->tgl_tayang_berakhir ?? $kontrak->tgl_berakhir;
                    $badgeStatus = match ($kontrak->status_kontrak) {
                        'aktif', 'selesai' => 'bg-teal text-white',
                        'batal' => 'bg-orange text-white',
                        default => 'bg-sage text-ink border border-sage-border',
                    };
                @endphp
                @if ($canManageReklame)
                    <a href="{{ route('penyewaanreklame.kontrak.show', $kontrak) }}"
                       class="sage-subcard mt-3 block p-4 text-xs transition hover:border-teal/40">
                @else
                    <div class="sage-subcard mt-3 block p-4 text-xs">
                @endif
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono font-bold text-ink tabular-nums">{{ $kontrak->no_kontrak ?? $kontrak->no_penawaran }}</span>
                        <span class="rounded-full px-3 py-0.5 text-[10px] font-semibold uppercase {{ $badgeStatus }}">
                            {{ $kontrak->status_kontrak }}
                        </span>
                    </div>
                    <div class="mt-1.5 font-semibold text-ink">
                        {{ $kontrak->klien->nama_klien ?? '-' }}
                        <span class="font-normal text-muted">({{ ucfirst($kontrak->klien->kategori_klien ?? '-') }})</span>
                    </div>
                    <div class="mt-1 font-mono text-[11px] text-muted tabular-nums">
                        Kontrak: {{ optional($kontrak->tgl_mulai)->format('d M Y') ?? '-' }}
                        &ndash; {{ optional($kontrak->tgl_berakhir)->format('d M Y') ?? '-' }}
                        @if ($kontrak->durasi_bulan)
                            ({{ $kontrak->durasi_bulan }} bulan)
                        @endif
                    </div>
                    <div class="mt-0.5 font-mono text-[11px] font-semibold text-teal tabular-nums">
                        Masa Tayang: {{ optional($tayangMulai)->format('d M Y') ?? '-' }}
                        &ndash; {{ optional($tayangBerakhir)->format('d M Y') ?? '-' }}
                    </div>
                    @if ((float) $kontrak->nilai_kontrak > 0 || (float) $kontrak->harga_penawaran > 0)
                        <div class="mt-0.5 font-mono text-[11px] font-semibold text-ink tabular-nums">
                            Deal: Rp {{ number_format((float) $kontrak->nilai_kontrak, 0, ',', '.') }}
                            @if ((float) $kontrak->harga_penawaran > 0 && (float) $kontrak->harga_penawaran !== (float) $kontrak->nilai_kontrak)
                                <span class="font-normal text-muted">(Penawaran: Rp {{ number_format((float) $kontrak->harga_penawaran, 0, ',', '.') }})</span>
                            @endif
                        </div>
                    @endif
                    @if ($kontrak->materi_iklan)
                        <div class="mt-1 text-muted">Materi Terpasang: {{ $kontrak->materi_iklan }}</div>
                    @endif
                    @if ($kontrak->revisuals->isNotEmpty())
                        <div class="mt-2 flex items-center gap-2 rounded-xl border border-teal/25 bg-sage-soft px-3 py-2 text-[11px] font-semibold text-ink">
                            @if ($revTerbaru?->foto_terpasang)
                                <img src="{{ asset('storage/' . $revTerbaru->foto_terpasang) }}" alt="Revisual"
                                     class="h-8 w-11 shrink-0 rounded object-cover">
                            @endif
                            <span>{{ $kontrak->revisuals->count() }}x Revisual &middot; Terbaru: {{ $revTerbaru->materi_iklan }}</span>
                        </div>
                    @endif
                @if ($canManageReklame)
                    </a>
                @else
                    </div>
                @endif
            @empty
                <div class="flex flex-col items-center justify-center py-10 text-center text-muted">
                    <i class="ph ph-file-dashed text-4xl text-teal/50"></i>
                    <p class="mt-2 text-xs">Belum ada penawaran atau kontrak sewa pada titik reklame ini.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
