@extends('penyewaanreklame.layouts.app')

@section('title', 'Detail Titik ' . $titikReklame->kode_titik)

@section('content')
    @include('penyewaanreklame.partials.flash')

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('penyewaanreklame.dashboard') }}" class="hover:text-emerald-600">Dashboard</a>
                <span>/</span>
                <a href="{{ route('penyewaanreklame.titik-reklame.index') }}" class="hover:text-emerald-600">Titik Reklame</a>
                <span>/</span>
                <span class="text-slate-700">{{ $titikReklame->kode_titik }}</span>
            </div>
            <div class="mt-1.5 flex flex-wrap items-center gap-2.5">
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">{{ $titikReklame->kode_titik }}</h1>
                <span class="rounded-full px-3 py-0.5 text-xs font-bold {{ match ($titikReklame->status_titik) { 'Tersedia' => 'bg-emerald-100 text-emerald-700', 'Tersewa' => 'bg-slate-900 text-white', default => 'bg-amber-100 text-amber-700' } }}">
                    {{ $titikReklame->status_titik }}
                </span>
                <span class="rounded-lg px-2.5 py-0.5 text-xs font-semibold {{ $titikReklame->kategori_space === 'internal' ? 'bg-slate-900 text-white' : 'bg-sky-100 text-sky-700' }}">
                    {{ $titikReklame->kategori_space === 'internal' ? 'Space Internal RGP' : 'Space Mitra RGP' }}
                </span>
            </div>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('penyewaanreklame.kontrak.create', ['titik_reklame_id' => $titikReklame->id]) }}"
               class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2 text-xs font-semibold text-slate-900 transition hover:bg-slate-200">
                <i class="ph ph-file-plus text-sm"></i>
                Buat Penawaran
            </a>
            <a href="{{ route('penyewaanreklame.katalog.show', $titikReklame) }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700  transition hover:bg-slate-50">
                <i class="ph ph-globe text-sm text-emerald-600"></i>
                Pratinjau Publik
            </a>
            <a href="{{ route('penyewaanreklame.titik-reklame.edit', $titikReklame) }}"
               class="inline-flex items-center gap-1.5 rounded-xl bg-obsidian px-4 py-2 text-xs font-semibold text-white transition hover:bg-slate-800">
                <i class="ph ph-pencil-simple text-sm"></i>
                Edit Titik
            </a>
        </div>
    </div>

    <div class="mt-6">
        @include('penyewaanreklame.partials.leaflet_map', ['titik' => $titikReklame])
    </div>

    {{-- Informasi Detail Spesifikasi & Riwayat Kontrak --}}
    <div class="mt-6 grid gap-5 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 ">
            <h2 class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-slate-700">
                <i class="ph ph-sliders-horizontal text-base text-emerald-600"></i>
                Spesifikasi Titik &amp; Keterangan
            </h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4 border-b border-slate-100 pb-2.5">
                    <dt class="text-slate-500">Wilayah</dt>
                    <dd class="font-semibold text-slate-900">{{ $titikReklame->wilayah }}</dd>
                </div>
                <div class="border-b border-slate-100 pb-2.5">
                    <dt class="text-slate-500">Alamat &amp; Patokan</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $titikReklame->alamat_lokasi }}</dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-slate-100 pb-2.5">
                    <dt class="text-slate-500">Ukuran Papan</dt>
                    <dd class="font-semibold text-slate-900">{{ $titikReklame->ukuran }}</dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-slate-100 pb-2.5">
                    <dt class="text-slate-500">Penerangan</dt>
                    <dd class="font-medium text-slate-900">{{ $titikReklame->spesifikasi_lampu ?? '-' }}</dd>
                </div>
                <div class="pt-1">
                    <dt class="text-slate-500">Keterangan Tambahan</dt>
                    <dd class="mt-1 text-xs leading-relaxed text-slate-700">{{ $titikReklame->keterangan ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 ">
            <h2 class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-slate-700">
                <i class="ph ph-clock-counter-clockwise text-base text-emerald-600"></i>
                Riwayat Kontrak, Masa Tayang &amp; Revisual
            </h2>
            @forelse ($titikReklame->kontrakSewas as $kontrak)
                @php
                    $revTerbaru = $kontrak->revisuals->first();
                    $tayangMulai = $revTerbaru?->tgl_tayang_mulai ?? $kontrak->tgl_tayang_mulai ?? $kontrak->tgl_mulai;
                    $tayangBerakhir = $revTerbaru?->tgl_tayang_berakhir ?? $kontrak->tgl_tayang_berakhir ?? $kontrak->tgl_berakhir;
                @endphp
                <a href="{{ route('penyewaanreklame.kontrak.show', $kontrak) }}"
                   class="mt-3 block rounded-xl border border-slate-100 bg-slate-50 p-3.5 text-xs transition hover:border-slate-200 hover:bg-slate-100/70">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono font-bold text-slate-900">{{ $kontrak->no_kontrak ?? $kontrak->no_penawaran }}</span>
                        <span class="rounded-full bg-slate-900 px-2.5 py-0.5 font-semibold uppercase text-white">
                            {{ $kontrak->status_kontrak }}
                        </span>
                    </div>
                    <div class="mt-1.5 font-semibold text-slate-900">
                        {{ $kontrak->klien->nama_klien ?? '-' }}
                        <span class="font-normal text-slate-500">({{ ucfirst($kontrak->klien->kategori_klien ?? '-') }})</span>
                    </div>
                    <div class="mt-1 text-slate-600">
                        Kontrak: {{ optional($kontrak->tgl_mulai)->format('d M Y') ?? '-' }}
                        &ndash; {{ optional($kontrak->tgl_berakhir)->format('d M Y') ?? '-' }}
                        @if ($kontrak->durasi_bulan)
                            ({{ $kontrak->durasi_bulan }} bulan)
                        @endif
                    </div>
                    <div class="mt-0.5 font-medium text-emerald-700">
                        Masa Tayang: {{ optional($tayangMulai)->format('d M Y') ?? '-' }}
                        &ndash; {{ optional($tayangBerakhir)->format('d M Y') ?? '-' }}
                    </div>
                    @if ((float) $kontrak->nilai_kontrak > 0 || (float) $kontrak->harga_penawaran > 0)
                        <div class="mt-0.5 font-mono text-[11px] text-slate-700">
                            Deal: Rp {{ number_format((float) $kontrak->nilai_kontrak, 0, ',', '.') }}
                            @if ((float) $kontrak->harga_penawaran > 0 && (float) $kontrak->harga_penawaran !== (float) $kontrak->nilai_kontrak)
                                <span class="text-slate-400">(Penawaran: Rp {{ number_format((float) $kontrak->harga_penawaran, 0, ',', '.') }})</span>
                            @endif
                        </div>
                    @endif
                    @if ($kontrak->materi_iklan)
                        <div class="mt-1 text-slate-500">Materi Terpasang: {{ $kontrak->materi_iklan }}</div>
                    @endif
                    @if ($kontrak->revisuals->isNotEmpty())
                        <div class="mt-2 flex items-center gap-2 rounded-lg border border-emerald-200/80 bg-emerald-50/70 px-2.5 py-1.5 text-[11px] text-emerald-900">
                            @if ($revTerbaru?->foto_terpasang)
                                <img src="{{ asset('storage/' . $revTerbaru->foto_terpasang) }}" alt="Revisual"
                                     class="h-8 w-11 shrink-0 rounded object-cover">
                            @endif
                            <span>{{ $kontrak->revisuals->count() }}x Revisual &middot; Terbaru: {{ $revTerbaru->materi_iklan }}</span>
                        </div>
                    @endif
                </a>
            @empty
                <div class="flex flex-col items-center justify-center py-10 text-center text-slate-400">
                    <i class="ph ph-files text-3xl"></i>
                    <p class="mt-2 text-sm text-slate-500">Belum ada riwayat penawaran atau kontrak sewa pada titik ini.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
