@if ($errors->any())
    <div class="sage-subcard mb-5 border-orange/40 bg-[#FFF4ED] p-4 text-sm text-orange-text">
        <div class="font-semibold">Terdapat kesalahan input:</div>
        <ul class="mt-1 list-disc pl-5 text-xs">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="nama_klien" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            Nama Perusahaan / Perorangan <span class="text-orange">*</span>
        </label>
        <input id="nama_klien" name="nama_klien" type="text" required
               value="{{ old('nama_klien', $klien->nama_klien) }}"
               placeholder="Contoh: PT Banua Niaga Mandiri"
               class="sipr-input mt-1.5 w-full">
    </div>

    <div>
        <label for="kategori_klien" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            Kategori Klien <span class="text-orange">*</span>
        </label>
        <select id="kategori_klien" name="kategori_klien" required class="sipr-input mt-1.5 w-full">
            <option value="perusahaan" @selected(old('kategori_klien', $klien->kategori_klien) === 'perusahaan')>
                Perusahaan / Instansi (Bayar setelah Berita Acara &amp; Pajak)
            </option>
            <option value="perorangan" @selected(old('kategori_klien', $klien->kategori_klien) === 'perorangan')>
                Perorangan (Wajib bayar di awal sebelum produksi)
            </option>
        </select>
    </div>

    <div>
        <label for="nama_pic" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            Nama PIC / Penanggung Jawab
        </label>
        <input id="nama_pic" name="nama_pic" type="text"
               value="{{ old('nama_pic', $klien->nama_pic) }}"
               placeholder="Contoh: Hendra Wijaya"
               class="sipr-input mt-1.5 w-full">
    </div>

    <div>
        <label for="no_wa" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            Nomor WhatsApp / HP <span class="text-orange">*</span>
        </label>
        <input id="no_wa" name="no_wa" type="text" required
               value="{{ old('no_wa', $klien->no_wa) }}"
               placeholder="Contoh: 6281234567890"
               class="sipr-input mt-1.5 w-full font-mono tabular-nums">
    </div>

    <div>
        <label for="email" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            Email
        </label>
        <input id="email" name="email" type="email"
               value="{{ old('email', $klien->email) }}"
               placeholder="Opsional"
               class="sipr-input mt-1.5 w-full">
    </div>

    <div>
        <label for="npwp" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            NPWP (Untuk Faktur Pajak)
        </label>
        <input id="npwp" name="npwp" type="text"
               value="{{ old('npwp', $klien->npwp) }}"
               placeholder="Contoh: 01.234.567.8-731.000"
               class="sipr-input mt-1.5 w-full font-mono tabular-nums">
    </div>

    <div class="sm:col-span-2">
        <label for="alamat" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            Alamat Lengkap
        </label>
        <textarea id="alamat" name="alamat" rows="2"
                  placeholder="Alamat kantor atau domisili klien..."
                  class="sipr-input mt-1.5 w-full">{{ old('alamat', $klien->alamat) }}</textarea>
    </div>
</div>
