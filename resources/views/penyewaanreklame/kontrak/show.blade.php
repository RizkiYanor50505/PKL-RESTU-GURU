@extends('penyewaanreklame.layouts.app')

@section('title', 'Detail Transaksi ' . ($kontrak->no_kontrak ?? $kontrak->no_penawaran))

@section('content')
    @include('penyewaanreklame.partials.flash')

    @php
        $isPerorangan = ($kontrak->klien->kategori_klien ?? '') === 'perorangan';
        $sisaBayar = max(0, $totalTagihan - $totalDibayar);
        $sisaHari = $kontrak->tgl_berakhir
            ? (int) now()->startOfDay()->diffInDays($kontrak->tgl_berakhir, false)
            : null;
        $stepIndex = match ($kontrak->status_kontrak) {
            'penawaran' => 1,
            'acc' => 2,
            'aktif' => 3,
            'selesai' => 4,
            default => 0,
        };
        $tayangMulai = $kontrak->revisualTerbaru?->tgl_tayang_mulai ?? $kontrak->tgl_tayang_mulai ?? $kontrak->tgl_mulai;
        $tayangBerakhir = $kontrak->revisualTerbaru?->tgl_tayang_berakhir ?? $kontrak->tgl_tayang_berakhir ?? $kontrak->tgl_berakhir;
        $statusKontrakBadge = match ($kontrak->status_kontrak) {
            'aktif', 'selesai' => 'bg-teal text-white',
            'batal' => 'bg-orange text-white',
            default => 'bg-sage text-ink border border-sage-border',
        };
    @endphp

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-medium text-muted">
                <a href="{{ route('penyewaanreklame.dashboard') }}" class="hover:text-teal">Dashboard</a>
                <span>/</span>
                <a href="{{ route('penyewaanreklame.kontrak.index') }}" class="hover:text-teal">Kontrak Sewa</a>
                <span>/</span>
                <span class="font-semibold text-ink">{{ $kontrak->no_kontrak ?? $kontrak->no_penawaran }}</span>
            </div>
            <div class="mt-1.5 flex flex-wrap items-center gap-2.5">
                <h1 class="font-mono text-2xl font-extrabold tracking-tight text-ink tabular-nums">
                    {{ $kontrak->no_kontrak ?? $kontrak->no_penawaran }}
                </h1>
                <span class="rounded-full px-3 py-1 text-xs font-semibold uppercase {{ $statusKontrakBadge }}">
                    {{ $kontrak->status_kontrak }}
                </span>
                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $kontrak->status_materi === 'perlu_dicopot' ? 'bg-orange text-white' : 'bg-sage-recessed text-ink border border-sage-border' }}">
                    Materi: {{ str_replace('_', ' ', $kontrak->status_materi) }}
                </span>
            </div>
        </div>

        @if (in_array($kontrak->status_kontrak, ['penawaran', 'acc', 'aktif'], true))
            <form method="POST" action="{{ route('penyewaanreklame.kontrak.batal', $kontrak) }}"
                  data-confirm="Batalkan penawaran/kontrak ini?"
                  data-confirm-title="Batalkan Transaksi?"
                  data-confirm-ok="Ya, Batalkan">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn-cta px-4 text-xs" style="min-height: 38px;">
                    Batalkan Transaksi
                </button>
            </form>
        @endif
    </div>

    {{-- Stepper Alur Kontrak --}}
    @if ($stepIndex > 0)
        <div class="sage-card mt-6 grid grid-cols-2 gap-3 p-4 sm:grid-cols-4">
            @foreach ([1 => '1. Penawaran', 2 => '2. ACC Klien', 3 => '3. Aktif & Terpasang', 4 => '4. Selesai / Copot'] as $idx => $label)
                @php
                    $done = $stepIndex > $idx;
                    $current = $stepIndex === $idx;
                @endphp
                <div class="flex items-center gap-2.5 rounded-full px-3.5 py-2 text-xs font-semibold {{ $current ? 'bg-teal text-white' : ($done ? 'bg-sage-soft text-teal border border-teal/30' : 'bg-sage-recessed text-muted border border-sage-border') }}">
                    <i class="ph {{ $done ? 'ph-check-circle' : ($current ? 'ph-dot-outline' : 'ph-circle') }} text-base"></i>
                    <span>{{ $label }}</span>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Ringkasan Titik, Klien, & Nilai Deal --}}
    <div class="mt-6 grid gap-4 lg:grid-cols-3">
        <div class="sage-card p-5">
            <div class="text-xs font-bold uppercase tracking-wide text-teal">Titik Reklame</div>
            <a href="{{ route('penyewaanreklame.titik-reklame.show', $kontrak->titikReklame) }}"
               class="mt-2 block font-mono text-lg font-extrabold text-ink hover:text-teal hover:underline tabular-nums">
                {{ $kontrak->titikReklame->kode_titik }}
            </a>
            <div class="text-sm font-semibold text-ink">{{ $kontrak->titikReklame->wilayah }}</div>
            <p class="mt-1 text-xs text-muted">{{ $kontrak->titikReklame->alamat_lokasi }}</p>
            <div class="mt-2 text-xs font-medium text-muted">
                Status Papan: <span class="font-bold text-ink">{{ $kontrak->titikReklame->status_titik }}</span>
            </div>
        </div>

        <div class="sage-card p-5">
            <div class="text-xs font-bold uppercase tracking-wide text-teal">Klien &amp; Skema Bayar</div>
            <a href="{{ route('penyewaanreklame.klien.show', $kontrak->klien) }}"
               class="mt-2 block text-lg font-extrabold text-ink hover:text-teal">
                {{ $kontrak->klien->nama_klien }}
            </a>
            <span class="mt-1 inline-flex rounded-full px-3 py-0.5 text-xs font-semibold {{ $isPerorangan ? 'bg-orange text-white' : 'bg-teal text-white' }}">
                Kategori: {{ ucfirst($kontrak->klien->kategori_klien) }}
            </span>
            <p class="mt-2 text-xs text-muted">
                @if ($isPerorangan)
                    Aturan: Wajib pembayaran di awal sebelum produksi &amp; pemasangan.
                @else
                    Aturan: Produksi &amp; pemasangan pasca ACC, penagihan setelah Berita Acara &amp; NPWP lengkap.
                @endif
            </p>
            <div class="mt-1 font-mono text-xs text-muted tabular-nums">NPWP: {{ $kontrak->klien->npwp ?? 'Belum diisi' }}</div>
        </div>

        <div class="sage-card p-5">
            <div class="text-xs font-bold uppercase tracking-wide text-teal">Nilai Deal, Masa Tayang &amp; Berkas</div>
            <div class="mt-2 font-mono text-2xl font-extrabold text-teal tabular-nums">
                Rp {{ number_format($totalTagihan, 0, ',', '.') }}
            </div>
            <div class="mt-1 space-y-0.5 text-xs text-muted">
                <div>
                    Penawaran Awal:
                    <span class="font-mono font-semibold text-ink tabular-nums">Rp {{ number_format((float) $kontrak->harga_penawaran, 0, ',', '.') }}</span>
                    &rarr; Deal:
                    <span class="font-mono font-bold text-ink tabular-nums">Rp {{ number_format((float) $kontrak->nilai_kontrak, 0, ',', '.') }}</span>
                </div>
                @if ($totalBiayaRevisual > 0)
                    <div>Biaya Revisual ({{ $kontrak->revisuals->count() }}x): <span class="font-mono font-semibold text-ink tabular-nums">+ Rp {{ number_format($totalBiayaRevisual, 0, ',', '.') }}</span></div>
                @endif
                <div class="font-semibold text-teal tabular-nums">
                    Sudah dibayar: <span class="font-mono font-bold">Rp {{ number_format($totalDibayar, 0, ',', '.') }}</span>
                    &middot; Sisa: <span class="font-mono">Rp {{ number_format($sisaBayar, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="sage-subcard mt-3 p-3 text-xs">
                <div class="text-muted">
                    Kontrak: <span class="font-mono font-semibold text-ink tabular-nums">{{ optional($kontrak->tgl_mulai)->format('d M Y') ?? '-' }} &ndash; {{ optional($kontrak->tgl_berakhir)->format('d M Y') ?? '-' }}</span>
                </div>
                <div class="mt-0.5 text-teal">
                    Masa Tayang: <span class="font-mono font-bold tabular-nums">{{ optional($tayangMulai)->format('d M Y') ?? '-' }} &ndash; {{ optional($tayangBerakhir)->format('d M Y') ?? '-' }}</span>
                </div>
            </div>

            <div class="mt-3 flex flex-wrap gap-2">
                @if ($kontrak->file_penawaran)
                    <a href="{{ asset('storage/' . $kontrak->file_penawaran) }}" target="_blank" rel="noopener"
                       class="btn-secondary gap-1 px-3 text-[11px]" style="min-height: 32px;">
                        <i class="ph ph-file-text text-sm"></i>
                        Berkas Penawaran
                    </a>
                @endif
                @if ($kontrak->file_kontrak)
                    <a href="{{ asset('storage/' . $kontrak->file_kontrak) }}" target="_blank" rel="noopener"
                       class="btn-secondary gap-1 px-3 text-[11px]" style="min-height: 32px;">
                        <i class="ph ph-file-pdf text-sm"></i>
                        Berkas Kontrak
                    </a>
                @endif
                @if ($kontrak->file_berita_acara)
                    <a href="{{ asset('storage/' . $kontrak->file_berita_acara) }}" target="_blank" rel="noopener"
                       class="btn-secondary gap-1 px-3 text-[11px]" style="min-height: 32px;">
                        <i class="ph ph-clipboard-text text-sm"></i>
                        Berita Acara
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        {{-- Kolom Kiri: Aksi Tahapan Alur Kontrak --}}
        <div class="space-y-5">
            @if ($kontrak->status_kontrak === 'penawaran')
                <form method="POST" action="{{ route('penyewaanreklame.kontrak.acc', $kontrak) }}" enctype="multipart/form-data"
                      class="sage-card p-5">
                    @csrf
                    @method('PATCH')
                    <h2 class="text-sm font-bold uppercase tracking-wide text-teal">
                        Tahap Berikutnya: Persetujuan (ACC) Klien
                    </h2>
                    <p class="mt-1 text-xs text-muted">
                        Catat tanggal ACC, harga final setelah negosiasi, dan unggah berkas kontrak bila sudah ada.
                    </p>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold text-muted">Tanggal ACC</label>
                            <input type="date" name="tgl_acc" value="{{ date('Y-m-d') }}" required
                                   class="sipr-input mt-1 w-full font-mono tabular-nums">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted">No. Kontrak (Opsional)</label>
                            <input type="text" name="no_kontrak" value="{{ old('no_kontrak') }}"
                                   placeholder="CTR/RGP/..."
                                   class="sipr-input mt-1 w-full font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted">Harga Deal / Nego (Rp)</label>
                            <input type="number" name="nilai_kontrak" min="0" step="1000"
                                   value="{{ old('nilai_kontrak', (int) $kontrak->nilai_kontrak) }}"
                                   class="sipr-input mt-1 w-full font-mono tabular-nums">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted">Upload Berkas Kontrak (PDF/Foto/Word)</label>
                            <input type="file" name="file_kontrak" accept=".pdf,.doc,.docx,image/jpeg,image/png,image/webp"
                                   class="sipr-input mt-1 block w-full py-2 text-xs file:mr-2 file:rounded-full file:border-0 file:bg-teal file:px-3 file:py-1 file:font-semibold file:text-white">
                        </div>
                    </div>
                    <button type="submit" class="btn-cta mt-4 px-5 text-xs">
                        Tandai Penawaran ACC
                    </button>
                </form>
            @endif

            @if (in_array($kontrak->status_kontrak, ['acc', 'aktif'], true))
                <form method="POST" action="{{ route('penyewaanreklame.kontrak.pasang', $kontrak) }}" enctype="multipart/form-data"
                      class="sage-card p-5">
                    @csrf
                    @method('PATCH')
                    <h2 class="text-sm font-bold uppercase tracking-wide text-teal">
                        {{ $kontrak->status_kontrak === 'acc' ? 'Aktivasi Kontrak, Pemasangan & Masa Tayang' : 'Perbarui Data Pemasangan, Masa Tayang & BA' }}
                    </h2>

                    @if ($isPerorangan && $totalDibayar <= 0)
                        <div class="sage-subcard mt-3 border-orange/40 bg-[#FFF4ED] p-3 text-xs font-medium text-orange-text">
                            Klien <strong>Perorangan</strong> wajib mencatat pembayaran di awal (pada panel kanan) sebelum mengaktifkan produksi &amp; pemasangan.
                        </div>
                    @endif

                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold text-muted">No. Kontrak</label>
                            <input type="text" name="no_kontrak" value="{{ old('no_kontrak', $kontrak->no_kontrak) }}"
                                   placeholder="CTR/RGP/..."
                                   class="sipr-input mt-1 w-full font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted">Durasi (Bulan)</label>
                            <input type="number" name="durasi_bulan" min="1" max="36" required
                                   value="{{ old('durasi_bulan', $kontrak->durasi_bulan ?? 3) }}"
                                   class="sipr-input mt-1 w-full font-mono tabular-nums">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted">Tanggal Mulai Kontrak</label>
                            <input type="date" name="tgl_mulai" required
                                   value="{{ old('tgl_mulai', optional($kontrak->tgl_mulai)->format('Y-m-d') ?? date('Y-m-d')) }}"
                                   class="sipr-input mt-1 w-full font-mono tabular-nums">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted">Tanggal Berakhir Kontrak</label>
                            <input type="date" name="tgl_berakhir" required
                                   value="{{ old('tgl_berakhir', optional($kontrak->tgl_berakhir)->format('Y-m-d') ?? now()->addMonths($kontrak->durasi_bulan ?? 3)->format('Y-m-d')) }}"
                                   class="sipr-input mt-1 w-full font-mono tabular-nums">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted">Masa Tayang Mulai</label>
                            <input type="date" name="tgl_tayang_mulai"
                                   value="{{ old('tgl_tayang_mulai', optional($kontrak->tgl_tayang_mulai ?? $kontrak->tgl_mulai)->format('Y-m-d') ?? date('Y-m-d')) }}"
                                   class="sipr-input mt-1 w-full font-mono tabular-nums">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted">Masa Tayang Berakhir</label>
                            <input type="date" name="tgl_tayang_berakhir"
                                   value="{{ old('tgl_tayang_berakhir', optional($kontrak->tgl_tayang_berakhir ?? $kontrak->tgl_berakhir)->format('Y-m-d')) }}"
                                   class="sipr-input mt-1 w-full font-mono tabular-nums">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted">Tanggal Pemasangan</label>
                            <input type="date" name="tgl_pemasangan" required
                                   value="{{ old('tgl_pemasangan', optional($kontrak->tgl_pemasangan)->format('Y-m-d') ?? date('Y-m-d')) }}"
                                   class="sipr-input mt-1 w-full font-mono tabular-nums">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted">Upload Berita Acara (PDF/Foto/Word)</label>
                            <input type="file" name="file_berita_acara" accept=".pdf,.doc,.docx,image/jpeg,image/png,image/webp"
                                   class="sipr-input mt-1 block w-full py-2 text-xs file:mr-2 file:rounded-full file:border-0 file:bg-teal file:px-3 file:py-1 file:font-semibold file:text-white">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-muted">Materi Iklan Terpasang</label>
                            <textarea name="materi_iklan" rows="2"
                                      class="sipr-input mt-1 w-full">{{ old('materi_iklan', $kontrak->materi_iklan) }}</textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn-cta mt-4 px-5 text-xs">
                        Simpan Pemasangan &amp; Aktifkan Sewa
                    </button>
                </form>
            @endif

            @if ($kontrak->status_kontrak !== 'batal')
                <form method="POST" action="{{ route('penyewaanreklame.kontrak.dokumen', $kontrak) }}" enctype="multipart/form-data"
                      class="sage-card p-5">
                    @csrf
                    @method('PATCH')
                    <h2 class="text-sm font-bold uppercase tracking-wide text-teal">
                        Harga Negosiasi, Masa Tayang &amp; Berkas Dokumen
                    </h2>
                    <p class="mt-1 text-xs text-muted">
                        Catat harga penawaran awal vs harga deal, atur masa penayangan, dan unggah berkas penawaran / kontrak (Foto, PDF, Word).
                    </p>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-semibold text-muted">Harga Penawaran Awal (Rp)</label>
                            <input type="number" name="harga_penawaran" min="0" step="1000" required
                                   value="{{ old('harga_penawaran', (int) $kontrak->harga_penawaran) }}"
                                   class="sipr-input mt-1 w-full font-mono tabular-nums">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted">Harga Deal / Negosiasi (Rp)</label>
                            <input type="number" name="nilai_kontrak" min="0" step="1000" required
                                   value="{{ old('nilai_kontrak', (int) $kontrak->nilai_kontrak) }}"
                                   class="sipr-input mt-1 w-full font-mono tabular-nums">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted">No. Kontrak</label>
                            <input type="text" name="no_kontrak" value="{{ old('no_kontrak', $kontrak->no_kontrak) }}"
                                   placeholder="CTR/RGP/..."
                                   class="sipr-input mt-1 w-full font-mono">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-semibold text-muted">Tayang Mulai</label>
                                <input type="date" name="tgl_tayang_mulai"
                                       value="{{ old('tgl_tayang_mulai', optional($kontrak->tgl_tayang_mulai)->format('Y-m-d')) }}"
                                       class="sipr-input mt-1 w-full px-2 font-mono text-xs tabular-nums">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-muted">Tayang Selesai</label>
                                <input type="date" name="tgl_tayang_berakhir"
                                       value="{{ old('tgl_tayang_berakhir', optional($kontrak->tgl_tayang_berakhir)->format('Y-m-d')) }}"
                                       class="sipr-input mt-1 w-full px-2 font-mono text-xs tabular-nums">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted">Berkas Penawaran (PDF/Foto/Word)</label>
                            <input type="file" name="file_penawaran" accept=".pdf,.doc,.docx,image/jpeg,image/png,image/webp"
                                   class="sipr-input mt-1 block w-full py-2 text-xs file:mr-2 file:rounded-full file:border-0 file:bg-teal file:px-3 file:py-1 file:font-semibold file:text-white">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-muted">Berkas Kontrak (PDF/Foto/Word)</label>
                            <input type="file" name="file_kontrak" accept=".pdf,.doc,.docx,image/jpeg,image/png,image/webp"
                                   class="sipr-input mt-1 block w-full py-2 text-xs file:mr-2 file:rounded-full file:border-0 file:bg-teal file:px-3 file:py-1 file:font-semibold file:text-white">
                        </div>
                    </div>
                    <button type="submit" class="btn-teal mt-4 px-5 text-xs">
                        Simpan Harga &amp; Berkas Dokumen
                    </button>
                </form>
            @endif

            @if ($kontrak->status_kontrak === 'aktif')
                <div class="sage-card p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-sm font-bold uppercase tracking-wide text-teal">
                            Konfirmasi Perpanjangan &amp; Penurunan Materi
                        </h2>
                        @if ($sisaHari !== null)
                            <span class="shrink-0 whitespace-nowrap rounded-full px-3 py-1 font-mono text-xs font-semibold text-white tabular-nums {{ $sisaHari <= 14 ? 'bg-orange' : 'bg-teal' }}">
                                {{ $sisaHari <= 0 ? 'Kontrak telah berakhir' : "Sisa {$sisaHari} hari" }}
                            </span>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('penyewaanreklame.kontrak.perpanjangan', $kontrak) }}" class="mt-4 flex flex-wrap gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="status_perpanjangan" class="sipr-input flex-1 text-xs font-medium">
                            <option value="belum_konfirmasi" @selected($kontrak->status_perpanjangan === 'belum_konfirmasi')>Belum Konfirmasi (Pengingat 1-2 Minggu)</option>
                            <option value="diperpanjang" @selected($kontrak->status_perpanjangan === 'diperpanjang')>Klien Akan Perpanjang</option>
                            <option value="tidak_diperpanjang" @selected($kontrak->status_perpanjangan === 'tidak_diperpanjang')>Tidak Diperpanjang</option>
                        </select>
                        <button type="submit" class="btn-teal px-4 text-xs">
                            Simpan Status
                        </button>
                    </form>

                    <div class="mt-4 flex flex-wrap gap-2 border-t border-sage-border pt-4">
                        @if ($kontrak->status_materi === 'terpasang')
                            <form method="POST" action="{{ route('penyewaanreklame.kontrak.perlu-dicopot', $kontrak) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-secondary px-4 text-xs">
                                    Tandai Perlu Pencopotan Materi
                                </button>
                            </form>
                        @endif

                        <form method="POST" action="{{ route('penyewaanreklame.kontrak.turunkan-materi', $kontrak) }}"
                              data-confirm="Konfirmasi materi sudah dicopot dan kembalikan status papan ke Tersedia?"
                              data-confirm-title="Selesaikan Kontrak &amp; Turunkan Materi?"
                              data-confirm-ok="Ya, Konfirmasi"
                              data-confirm-tone="teal">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-cta px-4 text-xs">
                                Konfirmasi Materi Sudah Dicopot &amp; Selesai
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>

        {{-- Kolom Kanan: Revisual (Ganti Materi) & Pencatatan Pembayaran --}}
        <div class="space-y-5">
            @if (in_array($kontrak->status_kontrak, ['acc', 'aktif', 'selesai'], true))
                <div class="sage-card p-5">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-sm font-bold uppercase tracking-wide text-teal">
                            Masa Tayang &amp; Revisual (Ganti Materi)
                        </h2>
                        <span class="rounded-full bg-teal px-3 py-0.5 font-mono text-[11px] font-semibold text-white tabular-nums">
                            {{ $kontrak->revisuals->count() }}x revisual
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-muted">
                        Catat pergantian materi iklan tiap periode tayang lengkap dengan foto terpasang dan biaya revisual (lokasi peta titik tetap).
                    </p>

                    <form method="POST" action="{{ route('penyewaanreklame.revisual.store', $kontrak) }}" enctype="multipart/form-data"
                          class="sage-subcard mt-4 p-4">
                        @csrf
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-muted">Materi Iklan Baru *</label>
                                <input type="text" name="materi_iklan" required
                                       placeholder="Contoh: Ciputra Promo Akhir Tahun (Revisual November)"
                                       class="sipr-input mt-1 w-full">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-muted">Tayang Mulai *</label>
                                <input type="date" name="tgl_tayang_mulai" value="{{ date('Y-m-d') }}" required
                                       class="sipr-input mt-1 w-full font-mono tabular-nums">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-muted">Tayang Berakhir</label>
                                <input type="date" name="tgl_tayang_berakhir"
                                       value="{{ optional($kontrak->tgl_berakhir)->format('Y-m-d') }}"
                                       class="sipr-input mt-1 w-full font-mono tabular-nums">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-muted">Biaya Revisual (Rp)</label>
                                <input type="number" name="biaya_revisual" min="0" step="1000" value="0"
                                       placeholder="0 jika termasuk kontrak"
                                       class="sipr-input mt-1 w-full font-mono tabular-nums">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-muted">Foto Terpasang (JPG/PNG/WEBP)</label>
                                <input type="file" name="foto_terpasang" accept="image/jpeg,image/png,image/webp"
                                       class="sipr-input mt-1 block w-full py-2 text-xs file:mr-2 file:rounded-full file:border-0 file:bg-teal file:px-3 file:py-1 file:font-semibold file:text-white">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-muted">Catatan Revisual</label>
                                <input type="text" name="catatan" placeholder="Opsional (misal: ganti cover area Batulicin)"
                                       class="sipr-input mt-1 w-full">
                            </div>
                        </div>
                        <button type="submit" class="btn-cta mt-3 px-5 text-xs">
                            Simpan Revisual &amp; Foto Tayang
                        </button>
                    </form>

                    @if ($kontrak->revisuals->isNotEmpty())
                        <div class="mt-4 space-y-2.5">
                            @foreach ($kontrak->revisuals as $rev)
                                <div class="sage-subcard flex items-start justify-between gap-3 p-3 text-xs">
                                    <div class="flex min-w-0 items-start gap-3">
                                        @if ($rev->foto_terpasang)
                                            <a href="{{ asset('storage/' . $rev->foto_terpasang) }}" target="_blank" rel="noopener" class="shrink-0">
                                                <img src="{{ asset('storage/' . $rev->foto_terpasang) }}" alt="Revisual #{{ $rev->urutan }}"
                                                     class="h-14 w-20 rounded-lg object-cover ring-1 ring-sage-border">
                                            </a>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="truncate font-bold text-ink">
                                                Revisual #{{ $rev->urutan }} &middot; {{ $rev->materi_iklan }}
                                            </div>
                                            <div class="mt-0.5 font-mono text-[11px] font-semibold text-teal tabular-nums">
                                                Tayang: {{ optional($rev->tgl_tayang_mulai)->format('d M Y') }}
                                                &ndash; {{ optional($rev->tgl_tayang_berakhir)->format('d M Y') ?? 'Berjalan' }}
                                            </div>
                                            @if ((float) $rev->biaya_revisual > 0)
                                                <div class="mt-0.5 font-mono text-[11px] font-semibold text-ink tabular-nums">
                                                    Biaya Revisual: Rp {{ number_format((float) $rev->biaya_revisual, 0, ',', '.') }}
                                                </div>
                                            @endif
                                            @if ($rev->catatan)
                                                <div class="mt-0.5 text-muted">{{ $rev->catatan }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <form method="POST" action="{{ route('penyewaanreklame.revisual.destroy', $rev) }}"
                                          data-confirm="Hapus catatan revisual ini?"
                                          data-confirm-title="Hapus Catatan Revisual?"
                                          data-confirm-ok="Ya, Hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-semibold text-orange-text hover:underline">Hapus</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            <form method="POST" action="{{ route('penyewaanreklame.pembayaran.store', $kontrak) }}" enctype="multipart/form-data"
                  class="sage-card p-5">
                @csrf
                <h2 class="text-sm font-bold uppercase tracking-wide text-teal">Catat Pembayaran Baru</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-semibold text-muted">Tanggal Bayar</label>
                        <input type="date" name="tgl_bayar" value="{{ date('Y-m-d') }}" required
                               class="sipr-input mt-1 w-full font-mono tabular-nums">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted">Jumlah Bayar (Rp)</label>
                        <input type="number" name="jumlah_bayar" min="1" step="1000" required
                               value="{{ $sisaBayar > 0 ? (int) $sisaBayar : '' }}"
                               class="sipr-input mt-1 w-full font-mono tabular-nums">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted">Jenis Pembayaran</label>
                        <select name="jenis_pembayaran" required class="sipr-input mt-1 w-full">
                            @if ($isPerorangan)
                                <option value="bayar_awal">Bayar Awal (Perorangan)</option>
                            @else
                                <option value="tagihan_perusahaan">Tagihan Perusahaan (Pasca BA)</option>
                            @endif
                            <option value="dp">DP</option>
                            <option value="pelunasan">Pelunasan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-muted">Metode Pembayaran</label>
                        <input type="text" name="metode_pembayaran" placeholder="Transfer Bank / Tunai"
                               class="sipr-input mt-1 w-full">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-muted">Upload Bukti Pembayaran (JPG/PNG/PDF)</label>
                        <input type="file" name="bukti_pembayaran" accept="image/jpeg,image/png,image/webp,.pdf"
                               class="sipr-input mt-1 block w-full py-2 text-xs file:mr-2 file:rounded-full file:border-0 file:bg-teal file:px-3 file:py-1 file:font-semibold file:text-white">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-muted">Catatan</label>
                        <input type="text" name="catatan" placeholder="Opsional"
                               class="sipr-input mt-1 w-full">
                    </div>
                </div>

                <button type="submit" class="btn-teal mt-4 px-5 text-xs">
                    Simpan Pembayaran
                </button>
            </form>

            <div class="sage-card p-5">
                <h2 class="text-sm font-bold uppercase tracking-wide text-teal">Riwayat Pembayaran</h2>
                @forelse ($kontrak->pembayarans as $bayar)
                    <div class="sage-subcard mt-3 flex items-start justify-between gap-3 p-3.5 text-xs">
                        <div>
                            <div class="font-mono font-bold text-ink tabular-nums">
                                Rp {{ number_format((float) $bayar->jumlah_bayar, 0, ',', '.') }}
                                <span class="ml-1 rounded-full bg-teal px-2.5 py-0.5 font-sans text-[10px] font-semibold uppercase text-white">
                                    {{ str_replace('_', ' ', $bayar->jenis_pembayaran) }}
                                </span>
                            </div>
                            <div class="mt-0.5 font-mono text-muted tabular-nums">
                                {{ $bayar->tgl_bayar->format('d M Y') }} &middot; {{ $bayar->metode_pembayaran ?? '-' }}
                            </div>
                            @if ($bayar->catatan)
                                <div class="mt-0.5 text-muted">{{ $bayar->catatan }}</div>
                            @endif
                            @if ($bayar->bukti_pembayaran)
                                <a href="{{ asset('storage/' . $bayar->bukti_pembayaran) }}" target="_blank" rel="noopener"
                                   class="mt-1 inline-flex items-center gap-1 font-semibold text-teal hover:underline">
                                    <i class="ph ph-receipt"></i> Lihat Bukti Bayar
                                </a>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('penyewaanreklame.pembayaran.destroy', $bayar) }}"
                              data-confirm="Hapus catatan pembayaran ini?"
                              data-confirm-title="Hapus Catatan Pembayaran?"
                              data-confirm-ok="Ya, Hapus">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-semibold text-orange-text hover:underline">Hapus</button>
                        </form>
                    </div>
                @empty
                    <p class="mt-3 text-sm text-muted">Belum ada pembayaran yang tercatat pada transaksi ini.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
