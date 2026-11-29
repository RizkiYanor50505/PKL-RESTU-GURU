@extends('penyewaanreklame.layouts.app')

@section('title', 'Laporan & Rekap Reklame')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-medium text-muted">
                <a href="{{ route('penyewaanreklame.dashboard') }}" class="hover:text-teal">Dashboard</a>
                <span>/</span>
                <span class="font-semibold text-ink">Laporan &amp; Rekap</span>
            </div>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-ink">Laporan Operasional &amp; Sewa Reklame</h1>
            <p class="mt-1 text-sm text-muted">
                Rekapitulasi sebaran titik reklame, masa kontrak, masa penayangan &amp; revisual, serta realisasi pembayaran.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('penyewaanreklame.laporan.export-pdf', request()->query()) }}"
               class="btn-cta gap-1.5 px-4 text-xs">
                <i class="ph ph-file-pdf text-base"></i>
                Unduh PDF
            </a>
            <a href="{{ route('penyewaanreklame.laporan.export-excel', request()->query()) }}"
               class="btn-teal gap-1.5 px-4 text-xs">
                <i class="ph ph-file-xls text-base"></i>
                Ekspor Excel (.xlsx)
            </a>
            <a href="{{ route('penyewaanreklame.laporan.cetak', request()->query()) }}" target="_blank" rel="noopener"
               class="btn-secondary gap-1.5 px-4 text-xs">
                <i class="ph ph-printer text-base"></i>
                Pratinjau Cetak
            </a>
        </div>
    </div>

    {{-- Filter Laporan --}}
    <form method="GET" action="{{ route('penyewaanreklame.laporan.index') }}"
          class="sage-card mt-6 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-6">
        <select name="wilayah" class="sipr-input">
            <option value="">Semua Wilayah</option>
            @foreach ($daftarWilayah as $wilayah)
                <option value="{{ $wilayah }}" @selected(request('wilayah') === $wilayah)>{{ $wilayah }}</option>
            @endforeach
        </select>

        <select name="kategori_space" class="sipr-input">
            <option value="">Semua Space</option>
            <option value="internal" @selected(request('kategori_space') === 'internal')>Internal RGP</option>
            <option value="mitra" @selected(request('kategori_space') === 'mitra')>Mitra RGP</option>
        </select>

        <select name="status_titik" class="sipr-input">
            <option value="">Semua Status</option>
            <option value="Tersedia" @selected(request('status_titik') === 'Tersedia')>Tersedia</option>
            <option value="Tersewa" @selected(request('status_titik') === 'Tersewa')>Tersewa</option>
            <option value="Maintenance" @selected(request('status_titik') === 'Maintenance')>Maintenance</option>
        </select>

        <input type="date" name="dari_tgl" value="{{ request('dari_tgl') }}" title="Dari tanggal penawaran"
               class="sipr-input">
        <input type="date" name="sampai_tgl" value="{{ request('sampai_tgl') }}" title="Sampai tanggal penawaran"
               class="sipr-input">

        <div class="flex gap-2">
            <button type="submit" class="btn-teal flex-1 px-4 text-sm">
                Terapkan
            </button>
            <a href="{{ route('penyewaanreklame.laporan.index') }}" class="btn-secondary px-4 text-sm">
                Reset
            </a>
        </div>
    </form>

    {{-- Kartu Rekap Keuangan & Okupansi --}}
    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="sage-card p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase text-muted">Titik Sesuai Filter</p>
                <span class="stat-icon-box">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.33-6-10a6 6 0 1112 0c0 4.67-6 10-6 10z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 font-mono text-2xl font-extrabold text-teal tabular-nums">{{ $rekap['total_titik'] }}</p>
            <p class="mt-0.5 text-xs text-muted tabular-nums">{{ $rekap['tersedia'] }} Tersedia &middot; {{ $rekap['tersewa'] }} Tersewa</p>
        </div>
        <div class="sage-card p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase text-ink">Total Nilai Kontrak</p>
                <span class="stat-icon-box">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 12v-2"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 font-mono text-lg font-extrabold text-ink tabular-nums sm:text-xl">Rp {{ number_format($rekap['total_nilai'], 0, ',', '.') }}</p>
        </div>
        <div class="sage-card p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase text-teal">Pembayaran Masuk</p>
                <span class="stat-icon-box">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 font-mono text-lg font-extrabold text-teal tabular-nums sm:text-xl">Rp {{ number_format($rekap['total_terbayar'], 0, ',', '.') }}</p>
        </div>
        <div class="sage-card p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase text-muted">Jumlah Transaksi</p>
                <span class="stat-icon-box stat-icon-box-orange">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 font-mono text-2xl font-extrabold text-ink tabular-nums">{{ $kontraks->count() }}</p>
        </div>
    </div>

    {{-- Tabel Rekap Titik Reklame --}}
    <div class="sage-card mt-6 overflow-hidden">
        <div class="border-b border-sage-border px-4 py-3 text-sm font-bold text-ink">
            Rekap Titik Reklame &amp; Penyewa Berjalan
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sage-border text-left text-xs">
                <thead class="sage-thead font-bold uppercase tracking-wide">
                    <tr>
                        <th class="px-4 py-3.5">Kode &amp; Space</th>
                        <th class="px-4 py-3.5">Wilayah &amp; Lokasi</th>
                        <th class="px-4 py-3.5">Ukuran &amp; Lampu</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5">Penyewa &amp; Kontrak</th>
                        <th class="px-4 py-3.5">Masa Tayang &amp; Revisual</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sage-border">
                    @forelse ($titikReklames as $titik)
                        @php
                            $kontrak = $titik->kontrakAktif;
                            $rev = $kontrak?->revisualTerbaru;
                        @endphp
                        <tr class="sage-tr">
                            <td class="whitespace-nowrap px-4 py-3.5 align-top">
                                <div class="font-mono font-bold text-ink tabular-nums">{{ $titik->kode_titik }}</div>
                                <div class="text-muted">{{ $titik->kategori_space === 'internal' ? 'Internal' : 'Mitra' }}</div>
                            </td>
                            <td class="px-4 py-3.5 align-top">
                                <div class="font-semibold text-ink">{{ $titik->wilayah }}</div>
                                <div class="max-w-xs text-muted">{{ $titik->alamat_lokasi }}</div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 align-top text-ink">
                                <div class="tabular-nums">{{ $titik->ukuran }}</div>
                                <div class="text-muted">{{ $titik->spesifikasi_lampu ?? '-' }}</div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 align-top">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $titik->status_titik === 'Tersedia' ? 'bg-teal text-white' : ($titik->status_titik === 'Tersewa' ? 'bg-orange text-white' : 'bg-sage text-ink border border-sage-border') }}">
                                    {{ $titik->status_titik }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 align-top">
                                @if ($kontrak)
                                    <div class="font-semibold text-ink">{{ $kontrak->klien->nama_klien ?? '-' }}</div>
                                    <div class="font-mono text-muted tabular-nums">
                                        {{ optional($kontrak->tgl_mulai)->format('d/m/Y') }} - {{ optional($kontrak->tgl_berakhir)->format('d/m/Y') }}
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5 align-top">
                                @if ($kontrak)
                                    <div class="font-mono font-semibold text-teal tabular-nums">
                                        {{ optional($rev?->tgl_tayang_mulai ?? $kontrak->tgl_tayang_mulai ?? $kontrak->tgl_mulai)->format('d/m/Y') ?? '-' }}
                                        &ndash;
                                        {{ optional($rev?->tgl_tayang_berakhir ?? $kontrak->tgl_tayang_berakhir ?? $kontrak->tgl_berakhir)->format('d/m/Y') ?? '-' }}
                                    </div>
                                    <div class="text-muted">{{ $rev?->materi_iklan ?? ($kontrak->materi_iklan ?? '-') }}</div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-muted">Tidak ada data untuk filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
