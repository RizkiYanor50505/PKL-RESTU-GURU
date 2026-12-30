@extends('penyewaanreklame.layouts.app')

@section('title', 'Detail Klien ' . $klien->nama_klien)

@section('content')
    @include('penyewaanreklame.partials.flash')

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-medium text-muted">
                <a href="{{ route('penyewaanreklame.dashboard') }}" class="hover:text-teal">Dashboard</a>
                <span>/</span>
                <a href="{{ route('penyewaanreklame.klien.index') }}" class="hover:text-teal">Data Klien</a>
                <span>/</span>
                <span class="font-semibold text-ink">Detail</span>
            </div>
            <div class="mt-1.5 flex flex-wrap items-center gap-2.5">
                <h1 class="text-2xl font-extrabold tracking-tight text-ink">{{ $klien->nama_klien }}</h1>
                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $klien->kategori_klien === 'perusahaan' ? 'bg-teal text-white' : 'bg-orange text-white' }}">
                    {{ ucfirst($klien->kategori_klien) }}
                </span>
            </div>
        </div>

        <div class="flex flex-wrap gap-2">
            @php
                $waDigits = preg_replace('/\D+/', '', (string) $klien->no_wa);
                if (str_starts_with($waDigits, '0')) {
                    $waDigits = '62' . substr($waDigits, 1);
                }
            @endphp
            @if (strlen($waDigits) >= 8)
                <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener"
                   class="btn-secondary gap-1.5 px-4 text-xs">
                    <i class="ph ph-whatsapp-logo text-base"></i>
                    Chat WhatsApp
                </a>
            @else
                <span class="inline-flex items-center gap-1.5 rounded-full border border-sage-border bg-sage-recessed px-4 py-2 text-xs font-medium text-muted">
                    <i class="ph ph-whatsapp-logo text-base"></i>
                    No. WA belum diisi
                </span>
            @endif
            <a href="{{ route('penyewaanreklame.klien.edit', $klien) }}"
               class="btn-cta gap-1.5 px-4 text-xs">
                <i class="ph ph-pencil-simple text-sm"></i>
                Edit Klien
            </a>
        </div>
    </div>

    <div class="mt-6 grid gap-5 lg:grid-cols-2">
        <div class="sage-card p-5">
            <h2 class="text-xs font-bold uppercase tracking-wide text-teal">Identitas &amp; Dokumen Pajak</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex justify-between gap-4 border-b border-sage-border pb-2">
                    <dt class="text-muted">PIC</dt>
                    <dd class="font-semibold text-ink">{{ $klien->nama_pic ?? '-' }}</dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-sage-border pb-2">
                    <dt class="text-muted">No. WhatsApp</dt>
                    <dd class="font-mono font-medium text-ink tabular-nums">{{ $klien->no_wa }}</dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-sage-border pb-2">
                    <dt class="text-muted">Email</dt>
                    <dd class="font-medium text-ink">{{ $klien->email ?? '-' }}</dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-sage-border pb-2">
                    <dt class="text-muted">NPWP</dt>
                    <dd class="font-mono text-xs font-semibold text-ink tabular-nums">{{ $klien->npwp ?? 'Belum diisi' }}</dd>
                </div>
                <div>
                    <dt class="text-muted">Alamat</dt>
                    <dd class="mt-1 text-ink">{{ $klien->alamat ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        <div class="sage-card p-5">
            <h2 class="text-xs font-bold uppercase tracking-wide text-teal">Riwayat Penawaran &amp; Kontrak</h2>
            @forelse ($klien->kontrakSewas as $kontrak)
                <a href="{{ route('penyewaanreklame.kontrak.show', $kontrak) }}"
                   class="sage-subcard mt-3 block p-3.5 text-xs transition hover:border-teal/40">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono font-bold text-ink tabular-nums">{{ $kontrak->no_kontrak ?? $kontrak->no_penawaran }}</span>
                        <span class="rounded-full px-3 py-0.5 text-[10px] font-semibold uppercase {{ in_array($kontrak->status_kontrak, ['aktif', 'selesai'], true) ? 'bg-teal text-white' : ($kontrak->status_kontrak === 'batal' ? 'bg-orange text-white' : 'bg-sage text-ink border border-sage-border') }}">
                            {{ $kontrak->status_kontrak }}
                        </span>
                    </div>
                    <div class="mt-1 font-semibold text-ink">
                        {{ $kontrak->titikReklame->kode_titik ?? '-' }} &mdash; {{ $kontrak->titikReklame->wilayah ?? '-' }}
                    </div>
                    <div class="mt-0.5 font-mono text-[11px] text-muted tabular-nums">
                        Rp {{ number_format((float) $kontrak->nilai_kontrak, 0, ',', '.') }}
                        &middot; {{ $kontrak->durasi_bulan }} bulan
                    </div>
                </a>
            @empty
                <p class="mt-4 text-sm text-muted">Klien ini belum memiliki riwayat penawaran atau kontrak.</p>
            @endforelse
        </div>
    </div>
@endsection
