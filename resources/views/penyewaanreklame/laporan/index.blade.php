@extends('penyewaanreklame.layouts.app')

@section('title', 'Laporan & Rekap Reklame')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-medium text-slate-500">
                <a href="{{ route('penyewaanreklame.dashboard') }}" class="hover:text-emerald-600">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700">Laporan &amp; Rekap</span>
            </div>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Laporan Operasional &amp; Sewa Reklame</h1>
            <p class="mt-1 text-sm text-slate-500">
                Rekapitulasi sebaran titik reklame, masa kontrak, masa penayangan &amp; revisual, serta realisasi pembayaran.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('penyewaanreklame.laporan.export-pdf', request()->query()) }}"
               class="inline-flex items-center gap-1.5 rounded-lg bg-obsidian px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-slate-800">
                <i class="ph ph-file-pdf text-base text-rose-400"></i>
                Unduh PDF
            </a>
            <a href="{{ route('penyewaanreklame.laporan.export-excel', request()->query()) }}"
               class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100">
                <i class="ph ph-file-xls text-base"></i>
                Ekspor Excel (.xlsx)
            </a>
            <a href="{{ route('penyewaanreklame.laporan.cetak', request()->query()) }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                <i class="ph ph-printer text-base"></i>
                Pratinjau Cetak
            </a>
        </div>
    </div>

    {{-- Filter Laporan --}}
    <form method="GET" action="{{ route('penyewaanreklame.laporan.index') }}"
          class="mt-6 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-2 lg:grid-cols-6">
        <select name="wilayah" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
            <option value="">Semua Wilayah</option>
            @foreach ($daftarWilayah as $wilayah)
                <option value="{{ $wilayah }}" @selected(request('wilayah') === $wilayah)>{{ $wilayah }}</option>
            @endforeach
        </select>

        <select name="kategori_space" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
            <option value="">Semua Space</option>
            <option value="internal" @selected(request('kategori_space') === 'internal')>Internal RGP</option>
            <option value="mitra" @selected(request('kategori_space') === 'mitra')>Mitra RGP</option>
        </select>

        <select name="status_titik" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            <option value="Tersedia" @selected(request('status_titik') === 'Tersedia')>Tersedia</option>
            <option value="Tersewa" @selected(request('status_titik') === 'Tersewa')>Tersewa</option>
            <option value="Maintenance" @selected(request('status_titik') === 'Maintenance')>Maintenance</option>
        </select>

        <input type="date" name="dari_tgl" value="{{ request('dari_tgl') }}" title="Dari tanggal penawaran"
               class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
        <input type="date" name="sampai_tgl" value="{{ request('sampai_tgl') }}" title="Sampai tanggal penawaran"
               class="rounded-lg border border-slate-200 px-3 py-2 text-sm">

        <div class="flex gap-2">
            <button type="submit"
                    class="flex-1 rounded-lg bg-obsidian px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">
                Terapkan
            </button>
            <a href="{{ route('penyewaanreklame.laporan.index') }}"
               class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                Reset
            </a>
        </div>
    </form>

    {{-- Kartu Rekap Keuangan & Okupansi --}}
    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase text-slate-500">Titik Sesuai Filter</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $rekap['total_titik'] }}</p>
            <p class="mt-0.5 text-xs text-slate-500">{{ $rekap['tersedia'] }} Tersedia &middot; {{ $rekap['tersewa'] }} Tersewa</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase text-slate-900">Total Kontrak (Aktif/Selesai)</p>
            <p class="mt-2 text-xl font-bold text-slate-900">Rp {{ number_format($rekap['total_nilai'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border border-slate-200/90 bg-white p-4">
            <p class="text-xs font-semibold uppercase text-emerald-700">Total Pembayaran Masuk</p>
            <p class="mt-2 text-xl font-bold text-emerald-700">Rp {{ number_format($rekap['total_terbayar'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase text-slate-500">Jumlah Transaksi</p>
            <p class="mt-2 text-2xl font-bold text-slate-900">{{ $kontraks->count() }}</p>
        </div>
    </div>

    {{-- Tabel Rekap Titik Reklame --}}
    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="border-b border-slate-100 px-4 py-3 text-sm font-bold text-slate-800">
            Rekap Titik Reklame &amp; Penyewa Berjalan
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-xs">
                <thead class="bg-slate-50 font-semibold uppercase tracking-wide text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Kode &amp; Space</th>
                        <th class="px-4 py-3">Wilayah &amp; Lokasi</th>
                        <th class="px-4 py-3">Ukuran &amp; Lampu</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Penyewa &amp; Kontrak</th>
                        <th class="px-4 py-3">Masa Tayang &amp; Revisual</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($titikReklames as $titik)
                        @php
                            $kontrak = $titik->kontrakAktif;
                            $rev = $kontrak?->revisualTerbaru;
                        @endphp
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3 align-top">
                                <div class="font-mono font-bold text-slate-900">{{ $titik->kode_titik }}</div>
                                <div class="text-slate-500">{{ $titik->kategori_space === 'internal' ? 'Internal' : 'Mitra' }}</div>
                            </td>
                            <td class="px-4 py-3 align-top">
                                <div class="font-semibold text-slate-900">{{ $titik->wilayah }}</div>
                                <div class="max-w-xs text-slate-600">{{ $titik->alamat_lokasi }}</div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 align-top text-slate-700">
                                <div>{{ $titik->ukuran }}</div>
                                <div class="text-slate-500">{{ $titik->spesifikasi_lampu ?? '-' }}</div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 align-top font-semibold">{{ $titik->status_titik }}</td>
                            <td class="px-4 py-3 align-top">
                                @if ($kontrak)
                                    <div class="font-semibold text-slate-900">{{ $kontrak->klien->nama_klien ?? '-' }}</div>
                                    <div class="text-slate-500">
                                        {{ optional($kontrak->tgl_mulai)->format('d/m/Y') }} - {{ optional($kontrak->tgl_berakhir)->format('d/m/Y') }}
                                    </div>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 align-top text-slate-600">
                                @if ($kontrak)
                                    <div class="font-medium text-emerald-700">
                                        {{ optional($rev?->tgl_tayang_mulai ?? $kontrak->tgl_tayang_mulai ?? $kontrak->tgl_mulai)->format('d/m/Y') ?? '-' }}
                                        &ndash;
                                        {{ optional($rev?->tgl_tayang_berakhir ?? $kontrak->tgl_tayang_berakhir ?? $kontrak->tgl_berakhir)->format('d/m/Y') ?? '-' }}
                                    </div>
                                    <div class="text-slate-500">{{ $rev?->materi_iklan ?? ($kontrak->materi_iklan ?? '-') }}</div>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">Tidak ada data untuk filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
