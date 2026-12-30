@php
    $isEdit = $asset->exists;
    $lockedBranch = ! empty($isBranchLocked) ? $branches->first() : null;
    $locationList = $locations ?? \App\Models\Asset::query()->distinct()->orderBy('location')->pluck('location');
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="branch_id" class="form-label">Cabang <span class="text-danger">*</span></label>
        @if($lockedBranch)
            <input type="hidden" name="branch_id" id="branch_id" value="{{ $lockedBranch->id }}">
            <input type="text" class="form-control bg-light" value="{{ $lockedBranch->name }} ({{ $lockedBranch->city }})" readonly>
            <div class="form-text">Terkunci sesuai penempatan cabang Anda.</div>
        @else
            <select name="branch_id" id="branch_id" class="form-select @error('branch_id') is-invalid @enderror" required>
                <option value="">-- Pilih Cabang Penempatan --</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" @selected((string) old('branch_id', $asset->branch_id) === (string) $branch->id)>
                        {{ $branch->name }} ({{ $branch->city }})
                    </option>
                @endforeach
            </select>
        @endif
        @error('branch_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="code" class="form-label">Kode Aset <span class="text-danger">*</span></label>
        <input type="text" name="code" id="code" maxlength="30" value="{{ old('code', $asset->code) }}"
               class="form-control mono {{ $isEdit ? '' : 'bg-light' }} @error('code') is-invalid @enderror"
               placeholder="Otomatis" @readonly(! $isEdit) @required($isEdit)>
        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="name" class="form-label">Nama Aset <span class="text-danger">*</span></label>
        <input type="text" name="name" id="name" maxlength="150" value="{{ old('name', $asset->name) }}"
               class="form-control @error('name') is-invalid @enderror" placeholder="Mesin Digital Printing 01" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="subtitle" class="form-label">Deskripsi Singkat / Tipe</label>
        <input type="text" name="subtitle" id="subtitle" maxlength="200" value="{{ old('subtitle', $asset->subtitle) }}"
               class="form-control @error('subtitle') is-invalid @enderror" placeholder="Mesin Cetak Banner & Spanduk Outdoor">
        @error('subtitle')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="location" class="form-label">Lokasi <span class="text-danger">*</span></label>
        <div class="dropdown location-combobox">
            <div class="input-group">
                <input type="text" name="location" id="location" maxlength="150" value="{{ old('location', $asset->location) }}"
                       class="form-control @error('location') is-invalid @enderror"
                       placeholder="Pilih atau ketik lokasi" autocomplete="off" required>
                <button type="button" class="btn btn-location-toggle dropdown-toggle" id="locationDropdownToggle"
                        data-bs-toggle="dropdown" aria-expanded="false" aria-label="Pilih lokasi yang tersedia"></button>
            </div>
            <ul class="dropdown-menu dropdown-menu-end shadow w-100" aria-labelledby="locationDropdownToggle" style="max-height: 240px; overflow-y: auto;">
                @forelse($locationList as $loc)
                    <li>
                        <button type="button" class="dropdown-item location-option-item" data-value="{{ $loc }}">{{ $loc }}</button>
                    </li>
                @empty
                    <li><span class="dropdown-item-text text-muted small">Belum ada lokasi tersimpan</span></li>
                @endforelse
            </ul>
        </div>
        @error('location')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="brand" class="form-label">Merek / Model</label>
        <input type="text" name="brand" id="brand" maxlength="150" value="{{ old('brand', $asset->brand) }}"
               class="form-control @error('brand') is-invalid @enderror" placeholder="Roland Soljet Pro 4 XR-640">
        @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Keterangan</label>
        <textarea name="description" id="description" rows="3" maxlength="2000"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Catatan tambahan tentang aset ini (opsional)">{{ old('description', $asset->description) }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    @if($isEdit)
        <div class="col-12">
            <div class="info-box">
                <i class="bi bi-activity me-1"></i>
                Status aset saat ini: <x-badge :enum="$asset->status" class="ms-1" />
                <span class="ms-2">Status dihitung otomatis dari laporan kendala yang aktif dan tidak diubah manual.</span>
            </div>
        </div>
    @endif
</div>

<div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ $isEdit ? route('pemeliharaanalat.assets.show', $asset) : route('pemeliharaanalat.assets.index') }}" class="btn btn-light border">Batal</a>
    <button type="submit" class="btn btn-primary px-4" id="btn-save-asset">
        <i class="bi bi-check-lg me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Aset' }}
    </button>
</div>

@push('scripts')
    <script>
        (function () {
            const locationEl = document.getElementById('location');
            const locationToggle = document.getElementById('locationDropdownToggle');

            if (locationEl) {
                document.querySelectorAll('.location-option-item').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        locationEl.value = btn.dataset.value || '';
                        locationEl.dispatchEvent(new Event('input', { bubbles: true }));
                        if (locationToggle) {
                            const dd = bootstrap.Dropdown.getInstance(locationToggle);
                            if (dd) dd.hide();
                        }
                    });
                });
            }

            @unless($isEdit)
            const branchEl = document.getElementById('branch_id');
            const codeEl = document.getElementById('code');
            const endpoint = @json(route('pemeliharaanalat.assets.next-code'));

            if (!branchEl || !locationEl || !codeEl) return;

            let debounceTimer = null;
            let activeController = null;

            async function fetchNextCode() {
                const branchId = branchEl.value;
                if (!branchId) {
                    codeEl.value = '';
                    return;
                }

                if (activeController) {
                    activeController.abort();
                }
                activeController = new AbortController();

                const params = new URLSearchParams({
                    branch_id: branchId,
                    location: locationEl.value.trim(),
                });

                try {
                    const response = await fetch(endpoint + '?' + params.toString(), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        signal: activeController.signal,
                    });
                    if (!response.ok) return;

                    const payload = await response.json();
                    if (payload.code) {
                        codeEl.value = payload.code;
                    }
                } catch (err) {
                    if (err.name !== 'AbortError') {
                        console.error('Gagal membuat kode aset otomatis:', err);
                    }
                }
            }

            branchEl.addEventListener('change', fetchNextCode);

            locationEl.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(fetchNextCode, 200);
            });

            if (branchEl.value) {
                fetchNextCode();
            }
            @endunless
        })();
    </script>
@endpush
