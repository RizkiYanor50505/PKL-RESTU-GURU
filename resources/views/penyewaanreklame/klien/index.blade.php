@extends('penyewaanreklame.layouts.app')

@section('title', 'Data Klien')

@section('content')
    @include('penyewaanreklame.partials.flash')

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-medium text-muted">
                <a href="{{ route('penyewaanreklame.dashboard') }}" class="hover:text-teal">Dashboard</a>
                <span>/</span>
                <span class="font-semibold text-ink">Data Klien</span>
            </div>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-ink">Master Data Klien &amp; Penyewa</h1>
            <p class="mt-1 text-sm text-muted">
                Kategori klien membedakan alur penagihan Perusahaan (pasca Berita Acara &amp; NPWP) dan Perorangan (bayar di awal).
            </p>
        </div>

        <a href="{{ route('penyewaanreklame.klien.create') }}" class="btn-cta gap-1.5 px-5 text-xs">
            <i class="ph ph-plus text-base"></i>
            Tambah Klien
        </a>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="sage-card p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-wide text-muted">Total Klien</p>
                <span class="stat-icon-box">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 font-mono text-2xl font-extrabold text-teal tabular-nums">{{ $summary['total'] }}</p>
        </div>
        <div class="sage-card p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-wide text-teal">Perusahaan</p>
                <span class="stat-icon-box">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18m6 0V11l-6-3"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 font-mono text-2xl font-extrabold text-teal tabular-nums">{{ $summary['perusahaan'] }}</p>
        </div>
        <div class="sage-card p-5">
            <div class="flex items-start justify-between gap-2">
                <p class="text-xs font-semibold uppercase tracking-wide text-orange-text">Perorangan</p>
                <span class="stat-icon-box stat-icon-box-orange">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M5.5 21a6.5 6.5 0 0113 0"/>
                    </svg>
                </span>
            </div>
            <p class="mt-2 font-mono text-2xl font-extrabold text-orange-text tabular-nums">{{ $summary['perorangan'] }}</p>
        </div>
    </div>

    <form method="GET" action="{{ route('penyewaanreklame.klien.index') }}"
          class="sage-card mt-6 grid gap-3 p-4 sm:grid-cols-4">
        <div class="relative sm:col-span-2">
            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-teal">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                </svg>
            </span>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama klien, PIC, WA, NPWP..."
                   class="sipr-input w-full pl-10">
        </div>

        <select name="kategori_klien" class="sipr-input">
            <option value="">Semua Kategori</option>
            <option value="perusahaan" @selected(request('kategori_klien') === 'perusahaan')>Perusahaan</option>
            <option value="perorangan" @selected(request('kategori_klien') === 'perorangan')>Perorangan</option>
        </select>

        <div class="flex gap-2">
            <button type="submit" class="btn-teal flex-1 px-4 text-sm">
                Filter
            </button>
            <a href="{{ route('penyewaanreklame.klien.index') }}" class="btn-secondary px-4 text-sm">
                Reset
            </a>
        </div>
    </form>

    {{-- Kartu Mobile (< md) --}}
    <div class="mt-6 space-y-3 md:hidden">
        @forelse ($kliens as $klien)
            <div class="sage-card p-4 text-xs">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <div class="truncate text-sm font-bold text-ink">{{ $klien->nama_klien }}</div>
                        <div class="mt-0.5 text-muted">PIC: {{ $klien->nama_pic ?? '-' }} &middot; WA: {{ $klien->no_wa }}</div>
                    </div>
                    <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold uppercase {{ $klien->kategori_klien === 'perusahaan' ? 'bg-teal text-white' : 'bg-orange text-white' }}">
                        {{ $klien->kategori_klien }}
                    </span>
                </div>
                <div class="mt-3 flex gap-2 border-t border-sage-border pt-3">
                    <a href="{{ route('penyewaanreklame.klien.show', $klien) }}"
                       class="btn-secondary flex-1 text-xs" style="min-height: 38px;">Detail</a>
                    <a href="{{ route('penyewaanreklame.klien.edit', $klien) }}"
                       class="btn-teal flex-1 text-xs" style="min-height: 38px;">Edit</a>
                    <form method="POST" action="{{ route('penyewaanreklame.klien.destroy', $klien) }}"
                          class="flex-1"
                          data-confirm="Yakin ingin menghapus klien {{ $klien->nama_klien }}?"
                          data-confirm-title="Hapus Data Klien?"
                          data-confirm-ok="Ya, Hapus">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="btn-cta w-full text-xs" style="min-height: 38px;">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="sage-card p-8 text-center text-xs text-muted">
                Belum ada data klien.
            </div>
        @endforelse
    </div>

    <div class="sage-card mt-6 hidden overflow-hidden md:block">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sage-border text-left text-sm">
                <thead class="sage-thead text-xs font-bold uppercase tracking-wide">
                    <tr>
                        <th class="px-4 py-3.5">Nama Klien &amp; Kategori</th>
                        <th class="px-4 py-3.5">PIC &amp; Kontak WA</th>
                        <th class="px-4 py-3.5">NPWP</th>
                        <th class="px-4 py-3.5">Kontrak</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sage-border">
                    @forelse ($kliens as $klien)
                        <tr class="sage-tr">
                            <td class="px-4 py-4 align-top">
                                <div class="flex items-start gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-xs font-bold {{ $klien->kategori_klien === 'perusahaan' ? 'bg-teal text-white' : 'bg-orange text-white' }}">
                                        {{ strtoupper(substr($klien->nama_klien, 0, 2)) }}
                                    </span>
                                    <div>
                                        <a href="{{ route('penyewaanreklame.klien.show', $klien) }}"
                                           class="font-bold text-ink hover:text-teal">
                                            {{ $klien->nama_klien }}
                                        </a>
                                        <div>
                                            <span class="mt-1 inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $klien->kategori_klien === 'perusahaan' ? 'bg-teal text-white' : 'bg-orange text-white' }}">
                                                {{ ucfirst($klien->kategori_klien) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 align-top text-xs text-ink">
                                <div class="font-medium">{{ $klien->nama_pic ?? '-' }}</div>
                                @php
                                    $waDigits = preg_replace('/\D+/', '', (string) $klien->no_wa);
                                    if (str_starts_with($waDigits, '0')) {
                                        $waDigits = '62' . substr($waDigits, 1);
                                    }
                                @endphp
                                @if (strlen($waDigits) >= 8)
                                    <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener"
                                       class="mt-1 inline-flex items-center gap-1 rounded-full border border-teal/30 bg-sage-soft px-2.5 py-0.5 font-mono font-semibold text-teal hover:bg-sage">
                                        <i class="ph ph-whatsapp-logo"></i>
                                        {{ $klien->no_wa }}
                                    </a>
                                @else
                                    <span class="mt-1 inline-flex items-center gap-1 rounded-full border border-sage-border bg-sage-recessed px-2.5 py-0.5 font-mono text-muted">
                                        <i class="ph ph-whatsapp-logo"></i>
                                        Belum ada WA
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 align-top font-mono text-xs text-muted tabular-nums">
                                {{ $klien->npwp ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 align-top font-mono text-xs font-semibold text-ink tabular-nums">
                                {{ $klien->kontrak_sewas_count }} transaksi
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-right align-top">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('penyewaanreklame.klien.show', $klien) }}"
                                       class="rounded-full border border-teal bg-sage-soft px-3 py-1 text-xs font-semibold text-teal transition hover:bg-sage">
                                        Detail
                                    </a>
                                    <a href="{{ route('penyewaanreklame.klien.edit', $klien) }}"
                                       class="rounded-full bg-teal px-3 py-1 text-xs font-semibold text-white transition hover:bg-teal-deep">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('penyewaanreklame.klien.destroy', $klien) }}"
                                          data-confirm="Yakin ingin menghapus klien {{ $klien->nama_klien }}?"
                                          data-confirm-title="Hapus Data Klien?"
                                          data-confirm-ok="Ya, Hapus">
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
                            <td colspan="5" class="px-4 py-12 text-center text-sm text-muted">
                                Belum ada data klien.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
