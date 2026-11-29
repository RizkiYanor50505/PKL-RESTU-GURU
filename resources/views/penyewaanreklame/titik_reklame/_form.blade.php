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
        <label for="kode_titik" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            Kode Titik <span class="text-orange">*</span>
        </label>
        <input id="kode_titik" name="kode_titik" type="text" required
               value="{{ old('kode_titik', $titikReklame->kode_titik) }}"
               placeholder="Contoh: RGP-BJB-001"
               class="sipr-input mt-1.5 w-full">
    </div>

    <div>
        <label for="kategori_space" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            Kategori Space <span class="text-orange">*</span>
        </label>
        <select id="kategori_space" name="kategori_space" required class="sipr-input mt-1.5 w-full">
            <option value="internal" @selected(old('kategori_space', $titikReklame->kategori_space) === 'internal')>
                Space Baliho Restu Guru Promosindo (Internal)
            </option>
            <option value="mitra" @selected(old('kategori_space', $titikReklame->kategori_space) === 'mitra')>
                Space Baliho Mitra Restu Guru Promosindo
            </option>
        </select>
    </div>

    <div>
        <label for="wilayah" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            Wilayah <span class="text-orange">*</span>
        </label>
        <input id="wilayah" name="wilayah" type="text" list="wilayah-options" required
               value="{{ old('wilayah', $titikReklame->wilayah) }}"
               placeholder="Pilih atau ketik kabupaten/kota..."
               class="sipr-input mt-1.5 w-full">
        <datalist id="wilayah-options">
            @foreach ($wilayahOptions as $opt)
                <option value="{{ $opt }}">
            @endforeach
        </datalist>
    </div>

    <div>
        <label for="status_titik" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            Status Titik <span class="text-orange">*</span>
        </label>
        <select id="status_titik" name="status_titik" required class="sipr-input mt-1.5 w-full">
            <option value="Tersedia" @selected(old('status_titik', $titikReklame->status_titik) === 'Tersedia')>Tersedia</option>
            <option value="Tersewa" @selected(old('status_titik', $titikReklame->status_titik) === 'Tersewa')>Tersewa</option>
            <option value="Maintenance" @selected(old('status_titik', $titikReklame->status_titik) === 'Maintenance')>Maintenance</option>
        </select>
    </div>

    <div class="sm:col-span-2">
        <label for="alamat_lokasi" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            Alamat Lokasi &amp; Patokan <span class="text-orange">*</span>
        </label>
        <textarea id="alamat_lokasi" name="alamat_lokasi" rows="2" required
                  placeholder="Contoh: Jl. A. Yani Km. 34 (Patokan: Dekat Bundaran Simpang Empat)"
                  class="sipr-input mt-1.5 w-full">{{ old('alamat_lokasi', $titikReklame->alamat_lokasi) }}</textarea>
    </div>

    <div>
        <label for="ukuran" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            Ukuran Papan <span class="text-orange">*</span>
        </label>
        <input id="ukuran" name="ukuran" type="text" required
               value="{{ old('ukuran', $titikReklame->ukuran) }}"
               placeholder="Contoh: 4m x 8m (Vertikal)"
               class="sipr-input mt-1.5 w-full">
    </div>

    <div>
        <label for="spesifikasi_lampu" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            Spesifikasi Lampu Penerangan
        </label>
        <input id="spesifikasi_lampu" name="spesifikasi_lampu" type="text"
               value="{{ old('spesifikasi_lampu', $titikReklame->spesifikasi_lampu) }}"
               placeholder="Contoh: Frontlite LED 4x100W / Backlite"
               class="sipr-input mt-1.5 w-full">
    </div>

    <div>
        <label for="latitude" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            Latitude (Opsional)
        </label>
        <input id="latitude" name="latitude" type="number" step="0.00000001"
               value="{{ old('latitude', $titikReklame->latitude) }}"
               placeholder="Contoh: -3.440512"
               class="sipr-input mt-1.5 w-full font-mono tabular-nums">
    </div>

    <div>
        <label for="longitude" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            Longitude (Opsional)
        </label>
        <input id="longitude" name="longitude" type="number" step="0.00000001"
               value="{{ old('longitude', $titikReklame->longitude) }}"
               placeholder="Contoh: 114.832145"
               class="sipr-input mt-1.5 w-full font-mono tabular-nums">
    </div>

    <div class="sm:col-span-2">
        <label for="google_maps_url" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            Link Google Maps (Opsional)
        </label>
        <input id="google_maps_url" name="google_maps_url" type="url"
               value="{{ old('google_maps_url', $titikReklame->google_maps_url) }}"
               placeholder="https://maps.google.com/?q=..."
               class="sipr-input mt-1.5 w-full">
    </div>

    <div class="sm:col-span-2">
        <label for="foto_papan" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            Foto Fisik Papan Reklame (JPG/PNG/WEBP, maks 4MB)
        </label>
        <input id="foto_papan" name="foto_papan" type="file" accept="image/jpeg,image/png,image/webp"
               class="sipr-input mt-1.5 block w-full py-2 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-teal file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-white">
        @if ($titikReklame->foto_papan)
            <div class="sage-subcard mt-3 flex items-center gap-4 p-3">
                <img src="{{ asset('storage/' . $titikReklame->foto_papan) }}" alt="Foto saat ini"
                     class="h-16 w-24 rounded-lg object-cover">
                <label class="inline-flex items-center gap-2 text-xs font-semibold text-orange-text">
                    <input type="checkbox" name="hapus_foto" value="1" class="rounded border-sage-border">
                    Hapus foto saat ini
                </label>
            </div>
        @endif
    </div>

    <div class="sm:col-span-2">
        <label for="keterangan" class="block text-xs font-semibold uppercase tracking-wide text-muted">
            Keterangan Tambahan
        </label>
        <textarea id="keterangan" name="keterangan" rows="2"
                  placeholder="Catatan arah pandang, akses lokasi, atau kondisi rangka..."
                  class="sipr-input mt-1.5 w-full">{{ old('keterangan', $titikReklame->keterangan) }}</textarea>
    </div>
</div>
