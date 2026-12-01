@extends('penyewaanreklame.layouts.app')

@section('title', 'Buat Surat Penawaran')

@section('content')
    <div>
        <div class="flex items-center gap-2 text-xs font-medium text-muted">
            <a href="{{ route('penyewaanreklame.dashboard') }}" class="hover:text-teal">Dashboard</a>
            <span>/</span>
            <a href="{{ route('penyewaanreklame.kontrak.index') }}" class="hover:text-teal">Kontrak Sewa</a>
            <span>/</span>
            <span class="font-semibold text-ink">Buat Penawaran</span>
        </div>
        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-ink">Buat Surat Penawaran Reklame</h1>
        <p class="mt-1 text-sm text-muted">
            Penawaran awal tidak menahan/mengubah status titik reklame (tanpa holding/booking berbayar).
        </p>
    </div>

    @if ($errors->any())
        <div class="sage-subcard mt-5 border-orange/40 bg-[#FFF4ED] p-4 text-sm text-orange-text">
            <div class="font-semibold">Terdapat kesalahan input:</div>
            <ul class="mt-1 list-disc pl-5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('penyewaanreklame.kontrak.store') }}" enctype="multipart/form-data"
          class="sage-card mt-6 p-6">
        @csrf

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="titik_reklame_id" class="block text-xs font-semibold uppercase tracking-wide text-muted">
                    Titik Reklame <span class="text-orange">*</span>
                </label>
                <select id="titik_reklame_id" name="titik_reklame_id" required class="sipr-input mt-1.5 w-full">
                    <option value="">-- Pilih Titik Reklame --</option>
                    @foreach ($titikReklames as $titik)
                        <option value="{{ $titik->id }}"
                            @selected((int) old('titik_reklame_id', $selectedTitikId) === $titik->id)>
                            {{ $titik->kode_titik }} &mdash; {{ $titik->wilayah }} ({{ $titik->ukuran }}) [{{ $titik->status_titik }}]
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="klien_id" class="block text-xs font-semibold uppercase tracking-wide text-muted">
                    Klien / Calon Penyewa <span class="text-orange">*</span>
                </label>
                <select id="klien_id" name="klien_id" required class="sipr-input mt-1.5 w-full">
                    <option value="">-- Pilih Klien --</option>
                    @foreach ($kliens as $klien)
                        <option value="{{ $klien->id }}" @selected((int) old('klien_id') === $klien->id)>
                            {{ $klien->nama_klien }} ({{ ucfirst($klien->kategori_klien) }})
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-[11px] text-muted">
                    Belum ada di daftar? <a href="{{ route('penyewaanreklame.klien.create') }}" class="font-semibold text-teal hover:underline">Tambah Klien Baru</a>
                </p>
            </div>

            <div>
                <label for="no_penawaran" class="block text-xs font-semibold uppercase tracking-wide text-muted">
                    Nomor Surat Penawaran <span class="text-orange">*</span>
                </label>
                <input id="no_penawaran" name="no_penawaran" type="text" required
                       value="{{ old('no_penawaran', 'PNW/RGP/' . date('Y/m') . '/' . str_pad((string) random_int(1, 999), 3, '0', STR_PAD_LEFT)) }}"
                       class="sipr-input mt-1.5 w-full font-mono tabular-nums">
                <p class="mt-1 text-[11px] text-muted">Nomor surat penawaran yang sama dapat digunakan untuk beberapa titik sekaligus.</p>
            </div>

            <div>
                <label for="tgl_penawaran" class="block text-xs font-semibold uppercase tracking-wide text-muted">
                    Tanggal Penawaran <span class="text-orange">*</span>
                </label>
                <input id="tgl_penawaran" name="tgl_penawaran" type="date" required
                       value="{{ old('tgl_penawaran', date('Y-m-d')) }}"
                       class="sipr-input mt-1.5 w-full font-mono tabular-nums">
            </div>

            <div>
                <label for="durasi_bulan" class="block text-xs font-semibold uppercase tracking-wide text-muted">
                    Rencana Durasi Sewa (Bulan) <span class="text-orange">*</span>
                </label>
                <input id="durasi_bulan" name="durasi_bulan" type="number" min="1" max="36" required
                       value="{{ old('durasi_bulan', 3) }}"
                       class="sipr-input mt-1.5 w-full font-mono tabular-nums">
                <p class="mt-1 text-[11px] text-muted">Fleksibel minimal 1 bulan hingga 1 tahun penuh (12 bulan).</p>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="tgl_tayang_mulai" class="block text-xs font-semibold uppercase tracking-wide text-muted">
                        Rencana Tayang Mulai
                    </label>
                    <input id="tgl_tayang_mulai" name="tgl_tayang_mulai" type="date"
                           value="{{ old('tgl_tayang_mulai') }}"
                           class="sipr-input mt-1.5 w-full font-mono tabular-nums">
                </div>
                <div>
                    <label for="tgl_tayang_berakhir" class="block text-xs font-semibold uppercase tracking-wide text-muted">
                        Rencana Tayang Berakhir
                    </label>
                    <input id="tgl_tayang_berakhir" name="tgl_tayang_berakhir" type="date"
                           value="{{ old('tgl_tayang_berakhir') }}"
                           class="sipr-input mt-1.5 w-full font-mono tabular-nums">
                </div>
            </div>

            <div>
                <label for="harga_penawaran" class="block text-xs font-semibold uppercase tracking-wide text-muted">
                    Harga Penawaran Awal (Rp)
                </label>
                <input id="harga_penawaran" name="harga_penawaran" type="number" min="0" step="1000"
                       value="{{ old('harga_penawaran', 0) }}"
                       placeholder="Contoh: 35000000"
                       class="sipr-input mt-1.5 w-full font-mono tabular-nums">
                <p class="mt-1 text-[11px] text-muted">Nominal awal yang diajukan sebelum negosiasi.</p>
            </div>

            <div>
                <label for="nilai_kontrak" class="block text-xs font-semibold uppercase tracking-wide text-muted">
                    Harga Deal / Nilai Sewa (Rp) <span class="text-orange">*</span>
                </label>
                <input id="nilai_kontrak" name="nilai_kontrak" type="number" min="0" step="1000" required
                       value="{{ old('nilai_kontrak', 0) }}"
                       placeholder="Contoh: 30000000"
                       class="sipr-input mt-1.5 w-full font-mono tabular-nums">
                <p class="mt-1 text-[11px] text-muted">Nominal final setelah negosiasi (bisa diperbarui saat ACC).</p>
            </div>

            <div class="sm:col-span-2">
                <label for="file_penawaran" class="block text-xs font-semibold uppercase tracking-wide text-muted">
                    Upload Berkas Penawaran (PDF / Foto / Word, maks 6MB)
                </label>
                <input id="file_penawaran" name="file_penawaran" type="file"
                       accept=".pdf,.doc,.docx,image/jpeg,image/png,image/webp"
                       class="sipr-input mt-1.5 block w-full py-2 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-teal file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-white">
            </div>

            <div class="sm:col-span-2">
                <label for="materi_iklan" class="block text-xs font-semibold uppercase tracking-wide text-muted">
                    Rencana Materi Iklan
                </label>
                <textarea id="materi_iklan" name="materi_iklan" rows="2"
                          placeholder="Deskripsi tema/konten visual reklame yang ditawarkan..."
                          class="sipr-input mt-1.5 w-full">{{ old('materi_iklan') }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label for="catatan" class="block text-xs font-semibold uppercase tracking-wide text-muted">
                    Catatan Tambahan
                </label>
                <textarea id="catatan" name="catatan" rows="2"
                          class="sipr-input mt-1.5 w-full">{{ old('catatan') }}</textarea>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-3 border-t border-sage-border pt-5">
            <a href="{{ route('penyewaanreklame.kontrak.index') }}" class="btn-secondary px-5 text-sm">
                Batal
            </a>
            <button type="submit" class="btn-cta px-6 text-sm">
                Simpan Surat Penawaran
            </button>
        </div>
    </form>
@endsection
