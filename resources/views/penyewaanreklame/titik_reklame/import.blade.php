@extends('penyewaanreklame.layouts.app')

@section('title', 'Import Data CSV Titik Reklame')

@section('content')
    @include('penyewaanreklame.partials.flash')

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs font-medium text-muted">
                <a href="{{ route('penyewaanreklame.dashboard') }}" class="hover:text-teal">Dashboard</a>
                <span>/</span>
                <a href="{{ route('penyewaanreklame.titik-reklame.index') }}" class="hover:text-teal">Titik Reklame</a>
                <span>/</span>
                <span class="font-semibold text-ink">Import CSV</span>
            </div>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-ink">Import Data Titik Reklame (CSV)</h1>
            <p class="mt-1 text-sm text-muted">
                Memasukkan data operasional dari spreadsheet perusahaan langsung ke database lokal tanpa menyimpannya di riwayat GitHub.
            </p>
        </div>

        <a href="{{ route('penyewaanreklame.titik-reklame.template') }}"
           class="btn-secondary gap-1.5 px-4 text-xs">
            <i class="ph ph-download-simple text-base"></i>
            Download Template CSV
        </a>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <form method="POST" action="{{ route('penyewaanreklame.titik-reklame.import.store') }}" enctype="multipart/form-data"
              class="sage-card p-6">
            @csrf
            <h2 class="text-sm font-bold uppercase tracking-wide text-teal">Unggah File CSV</h2>
            <p class="mt-1 text-xs text-muted">
                Mendukung pemisah koma (<code>,</code>) maupun titik koma (<code>;</code>). Jika <code>kode_titik</code> sudah ada, datanya akan diperbarui otomatis.
            </p>

            <div class="mt-4">
                <label for="file_csv" class="block text-xs font-semibold uppercase tracking-wide text-muted">
                    Pilih File CSV <span class="text-orange">*</span>
                </label>
                <input id="file_csv" name="file_csv" type="file" accept=".csv,.txt" required
                       class="sipr-input mt-1.5 block w-full py-2 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-teal file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-white">
            </div>

            <div class="mt-6 flex items-center justify-end gap-3 border-t border-sage-border pt-5">
                <a href="{{ route('penyewaanreklame.titik-reklame.index') }}" class="btn-secondary px-5 text-sm">
                    Kembali
                </a>
                <button type="submit" class="btn-cta px-6 text-sm">
                    Mulai Import Data
                </button>
            </div>
        </form>

        <div class="sage-card p-6 text-xs text-muted">
            <h2 class="text-sm font-bold uppercase tracking-wide text-teal">Panduan Format CSV yang Didukung</h2>
            <p class="mt-3 font-semibold text-ink">1. Format Spreadsheet Restu Guru Promosindo (Export Langsung)</p>
            <ul class="mt-1 space-y-1 list-disc pl-4">
                <li>Mendukung langsung file sheet <code>SPACE BALIHO RESTU GURU PROMOSINDO</code> &amp; <code>MITRA</code> dengan kolom <code>No.</code>, <code>TITIK BALIHO</code>, <code>UKURAN</code>, <code>SPESIFIKASI</code>, <code>KETERANGAN</code>, <code>TANGGAL SEWA</code>, <code>MATERI SEWA</code>.</li>
                <li><code>kode_titik</code> (<code>RGP-INT-01</code> / <code>RGP-MTR-01</code>), <code>wilayah</code>, serta klien &amp; kontrak yang sedang <code>TERSEWA</code> otomatis terbuat.</li>
            </ul>
            <p class="mt-4 font-semibold text-ink">2. Format Template Standar Sistem</p>
            <ul class="mt-1 space-y-1 list-disc pl-4">
                <li><strong>Wajib diisi:</strong> <code>kode_titik</code>, <code>wilayah</code>, <code>alamat_lokasi</code>.</li>
                <li><strong>Opsional:</strong> <code>kategori_space</code>, <code>ukuran</code>, <code>spesifikasi_lampu</code>, <code>status_titik</code>, <code>latitude</code>, <code>longitude</code>, <code>google_maps_url</code>, <code>keterangan</code>.</li>
            </ul>
        </div>
    </div>
@endsection
