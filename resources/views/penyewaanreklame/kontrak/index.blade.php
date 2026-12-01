@extends('penyewaanreklame.layouts.app')

@section('title', 'Penawaran & Kontrak Sewa')

@section('content')
    @include('penyewaanreklame.partials.flash')

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-medium text-muted">
                <a href="{{ route('penyewaanreklame.dashboard') }}" class="hover:text-teal">Dashboard</a>
                <span>/</span>
                <span class="font-semibold text-ink">Penawaran &amp; Kontrak Sewa</span>
            </div>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-ink">Transaksi Penawaran &amp; Kontrak Sewa</h1>
            <p class="mt-1 text-sm text-muted">
                Alur tanpa holding awal: Penawaran &rarr; ACC Klien &rarr; Pembayaran / Pemasangan &rarr; Revisual &amp; Monitoring Jatuh Tempo.
            </p>
        </div>

        <a href="{{ route('penyewaanreklame.kontrak.create') }}" class="btn-cta gap-1.5 px-5 text-xs">
            <i class="ph ph-plus text-base"></i>
            Buat Surat Penawaran
        </a>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="sage-card p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-wide text-muted">Penawaran / ACC</p>
                <span class="stat-icon-box">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 font-mono text-2xl font-extrabold text-ink tabular-nums">{{ $summary['penawaran'] }}</p>
        </div>
        <div class="sage-card p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-wide text-teal">Kontrak Aktif</p>
                <span class="stat-icon-box">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 font-mono text-2xl font-extrabold text-teal tabular-nums">{{ $summary['aktif'] }}</p>
        </div>
        <div class="sage-card p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-wide text-orange-text">Jatuh Tempo &le; 14 Hr</p>
                <span class="stat-icon-box stat-icon-box-orange">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 font-mono text-2xl font-extrabold text-orange-text tabular-nums">{{ $summary['jatuh_tempo'] }}</p>
        </div>
        <div class="sage-card p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-wide text-orange-text">Perlu Pencopotan</p>
                <span class="stat-icon-box stat-icon-box-orange">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M7 7v10a2 2 0 002 2h6a2 2 0 002-2V7"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 font-mono text-2xl font-extrabold text-orange-text tabular-nums">{{ $summary['perlu_dicopot'] }}</p>
        </div>
    </div>

    <form method="GET" action="{{ route('penyewaanreklame.kontrak.index') }}"
          class="sage-card mt-6 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
        <div class="relative">
            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-teal">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                </svg>
            </span>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari no. surat, klien, kode..."
                   class="sipr-input w-full pl-10">
        </div>

        <select name="status_kontrak" class="sipr-input">
            <option value="">Semua Status Kontrak</option>
            <option value="penawaran" @selected(request('status_kontrak') === 'penawaran')>Penawaran</option>
            <option value="acc" @selected(request('status_kontrak') === 'acc')>ACC</option>
            <option value="aktif" @selected(request('status_kontrak') === 'aktif')>Aktif</option>
            <option value="selesai" @selected(request('status_kontrak') === 'selesai')>Selesai</option>
            <option value="batal" @selected(request('status_kontrak') === 'batal')>Batal</option>
        </select>

        <select name="status_materi" class="sipr-input">
            <option value="">Semua Status Materi</option>
            <option value="belum_pasang" @selected(request('status_materi') === 'belum_pasang')>Belum Pasang</option>
            <option value="terpasang" @selected(request('status_materi') === 'terpasang')>Terpasang</option>
            <option value="perlu_dicopot" @selected(request('status_materi') === 'perlu_dicopot')>Perlu Dicopot</option>
            <option value="sudah_dicopot" @selected(request('status_materi') === 'sudah_dicopot')>Sudah Dicopot</option>
        </select>

        <select name="kategori_klien" class="sipr-input">
            <option value="">Semua Kategori Klien</option>
            <option value="perusahaan" @selected(request('kategori_klien') === 'perusahaan')>Perusahaan</option>
            <option value="perorangan" @selected(request('kategori_klien') === 'perorangan')>Perorangan</option>
        </select>

        <div class="flex gap-2">
            <button type="submit" class="btn-teal flex-1 px-4 text-sm">
                Filter
            </button>
            <a href="{{ route('penyewaanreklame.kontrak.index') }}" class="btn-secondary px-4 text-sm">
                Reset
            </a>
        </div>
    </form>

    {{-- Kartu Mobile (< md) --}}
    <div class="mt-6 space-y-3 md:hidden">
        @forelse ($kontraks as $kontrak)
            @php
                $badgeKontrak = match ($kontrak->status_kontrak) {
                    'aktif', 'selesai' => 'bg-teal text-white',
                    'batal' => 'bg-orange text-white',
                    default => 'bg-sage-recessed text-ink border border-sage-border',
                };
            @endphp
            <div class="sage-card p-4 text-xs">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <div class="font-mono font-bold text-ink tabular-nums">{{ $kontrak->no_kontrak ?? $kontrak->no_penawaran }}</div>
                        <div class="mt-0.5 truncate font-semibold text-teal">{{ $kontrak->klien->nama_klien ?? '-' }}</div>
                    </div>
                    <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase {{ $badgeKontrak }}">
                        {{ $kontrak->status_kontrak }}
                    </span>
                </div>
                <div class="mt-1.5 text-muted">
                    {{ $kontrak->titikReklame->kode_titik ?? '-' }} &middot; {{ $kontrak->titikReklame->wilayah ?? '-' }}
                </div>
                <div class="mt-1 font-mono text-[11px] font-semibold text-teal tabular-nums">
                    Tayang: {{ optional($kontrak->revisualTerbaru?->tgl_tayang_mulai ?? $kontrak->tgl_tayang_mulai ?? $kontrak->tgl_mulai)->format('d M Y') ?? '-' }}
                    &ndash; {{ optional($kontrak->revisualTerbaru?->tgl_tayang_berakhir ?? $kontrak->tgl_tayang_berakhir ?? $kontrak->tgl_berakhir)->format('d M Y') ?? '-' }}
                </div>
                <a href="{{ route('penyewaanreklame.kontrak.show', $kontrak) }}"
                   class="btn-teal mt-3 w-full text-xs" style="min-height: 38px;">
                    Kelola Kontrak
                </a>
            </div>
        @empty
            <div class="sage-card p-8 text-center text-xs text-muted">
                Belum ada data penawaran atau kontrak sewa.
            </div>
        @endforelse
    </div>

    <div class="sage-card mt-6 hidden overflow-hidden md:block">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sage-border text-left text-sm">
                <thead class="sage-thead text-xs font-bold uppercase tracking-wide">
                    <tr>
                        <th class="px-4 py-3.5">No. Surat / Kontrak</th>
                        <th class="px-4 py-3.5">Titik Reklame</th>
                        <th class="px-4 py-3.5">Klien</th>
                        <th class="px-4 py-3.5">Kontrak &amp; Masa Tayang</th>
                        <th class="px-4 py-3.5">Harga Deal &amp; Terbayar</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sage-border">
                    @forelse ($kontraks as $kontrak)
                        @php
                            $sisaHari = $kontrak->tgl_berakhir
                                ? (int) now()->startOfDay()->diffInDays($kontrak->tgl_berakhir, false)
                                : null;
                            $badgeKontrak = match ($kontrak->status_kontrak) {
                                'aktif', 'selesai' => 'bg-teal text-white',
                                'batal' => 'bg-orange text-white',
                                default => 'bg-sage text-ink border border-sage-border',
                            };
                            $tayangMulai = $kontrak->revisualTerbaru?->tgl_tayang_mulai ?? $kontrak->tgl_tayang_mulai ?? $kontrak->tgl_mulai;
                            $tayangBerakhir = $kontrak->revisualTerbaru?->tgl_tayang_berakhir ?? $kontrak->tgl_tayang_berakhir ?? $kontrak->tgl_berakhir;
                            $totalTagihanRow = (float) $kontrak->nilai_kontrak + (float) ($kontrak->revisuals_sum_biaya_revisual ?? 0);
                        @endphp
                        <tr class="sage-tr">
                            <td class="whitespace-nowrap px-4 py-4 align-top">
                                <a href="{{ route('penyewaanreklame.kontrak.show', $kontrak) }}"
                                   class="font-mono text-xs font-bold text-ink hover:text-teal hover:underline tabular-nums">
                                    {{ $kontrak->no_kontrak ?? $kontrak->no_penawaran }}
                                </a>
                                @if ($kontrak->no_kontrak)
                                    <div class="mt-0.5 font-mono text-[11px] text-muted tabular-nums">{{ $kontrak->no_penawaran }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-4 align-top text-xs">
                                <div class="font-mono font-bold text-ink tabular-nums">{{ $kontrak->titikReklame->kode_titik ?? '-' }}</div>
                                <div class="text-muted">{{ $kontrak->titikReklame->wilayah ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-4 align-top text-xs">
                                <div class="font-semibold text-ink">{{ $kontrak->klien->nama_klien ?? '-' }}</div>
                                <span class="mt-1 inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-semibold uppercase {{ ($kontrak->klien->kategori_klien ?? '') === 'perusahaan' ? 'bg-teal text-white' : 'bg-orange text-white' }}">
                                    {{ $kontrak->klien->kategori_klien ?? '-' }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 align-top text-xs text-ink">
                                @if ($kontrak->tgl_mulai && $kontrak->tgl_berakhir)
                                    <div class="font-mono text-[11px] text-muted tabular-nums">Kontrak: {{ $kontrak->tgl_mulai->format('d M Y') }} &ndash; {{ $kontrak->tgl_berakhir->format('d M Y') }}</div>
                                    <div class="mt-0.5 font-mono text-[11px] font-semibold text-teal tabular-nums">
                                        Tayang: {{ optional($tayangMulai)->format('d M Y') ?? '-' }} &ndash; {{ optional($tayangBerakhir)->format('d M Y') ?? '-' }}
                                    </div>
                                    @if ($kontrak->status_kontrak === 'aktif' && $sisaHari !== null)
                                        <div class="mt-0.5 font-mono text-[11px] font-semibold tabular-nums {{ $sisaHari <= 14 ? 'text-orange-text' : 'text-muted' }}">
                                            {{ $sisaHari <= 0 ? 'Lewat jatuh tempo' : "Sisa {$sisaHari} hari" }}
                                        </div>
                                    @endif
                                @else
                                    <span class="text-muted">Rencana {{ $kontrak->durasi_bulan }} bulan</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 align-top text-xs">
                                <div class="font-mono font-bold text-ink tabular-nums">
                                    Rp {{ number_format($totalTagihanRow, 0, ',', '.') }}
                                </div>
                                @if ((float) $kontrak->harga_penawaran > 0 && (float) $kontrak->harga_penawaran !== (float) $kontrak->nilai_kontrak)
                                    <div class="font-mono text-[11px] text-muted line-through tabular-nums">
                                        Penawaran: Rp {{ number_format((float) $kontrak->harga_penawaran, 0, ',', '.') }}
                                    </div>
                                @endif
                                <div class="mt-0.5 font-mono text-[11px] text-teal tabular-nums">
                                    Terbayar: Rp {{ number_format((float) ($kontrak->pembayarans_sum_jumlah_bayar ?? 0), 0, ',', '.') }}
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 align-top">
                                <span class="inline-flex rounded-full px-3 py-0.5 text-xs font-semibold uppercase {{ $badgeKontrak }}">
                                    {{ $kontrak->status_kontrak }}
                                </span>
                                @if ($kontrak->status_materi === 'perlu_dicopot')
                                    <div class="mt-1 text-[11px] font-semibold text-orange-text">Materi perlu dicopot</div>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-right align-top">
                                <a href="{{ route('penyewaanreklame.kontrak.show', $kontrak) }}"
                                   class="rounded-full border border-teal bg-sage-soft px-3.5 py-1.5 text-xs font-semibold text-teal transition hover:bg-sage">
                                    Kelola Alur
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-sm text-muted">
                                Belum ada data penawaran atau kontrak sewa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
