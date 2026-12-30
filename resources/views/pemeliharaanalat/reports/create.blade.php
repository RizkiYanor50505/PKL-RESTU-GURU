@extends('pemeliharaanalat.layouts.app')

@section('title', 'Lapor Kendala')

@section('content')
    <div class="mb-3">
        <a href="{{ route('pemeliharaanalat.reports.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Laporan
        </a>
    </div>

    <div class="page-head">
        <div>
            <h1>Lapor Kendala Mesin</h1>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-7 col-lg-9">
            <form action="{{ route('pemeliharaanalat.reports.store') }}" method="POST" enctype="multipart/form-data" class="card-panel" id="form-report">
                @csrf
                <div class="panel-body p-4">
                    <div class="mb-4">
                        @php
                            $initAssetId = old('asset_id', $selectedAsset);
                            $initAsset = null;
                            if ($initAssetId) {
                                foreach($branches as $b) {
                                    if ($found = $b->assets->firstWhere('id', $initAssetId)) {
                                        $initAsset = $found;
                                        break;
                                    }
                                }
                            }
                        @endphp
                        <label class="form-label">Mesin / Aset <span class="text-danger">*</span></label>

                        {{-- Custom Asset Dropdown Picker --}}
                        <div class="dropdown custom-asset-picker">
                            <button class="custom-asset-picker-btn dropdown-toggle @error('asset_id') border-danger @enderror"
                                    type="button" id="assetPickerToggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="d-inline-flex align-items-center gap-2 text-truncate" id="assetPickerLabel">
                                    <i class="bi bi-printer text-teal fs-6"></i>
                                    <span class="text-truncate fw-semibold" id="assetPickerText">
                                        {{ $initAsset ? ($initAsset->name . ' (' . $initAsset->code . ')') : '— Pilih mesin yang bermasalah —' }}
                                    </span>
                                </span>
                            </button>
                            <ul class="dropdown-menu shadow w-100 asset-picker-menu" aria-labelledby="assetPickerToggle">
                                <li class="asset-picker-search-wrap">
                                    <div class="input-group input-group-sm input-group-pill">
                                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                                        <input type="text" class="form-control" id="assetSearchFilter" placeholder="Ketik nama mesin atau kode..." autocomplete="off">
                                    </div>
                                </li>
                                @foreach($branches as $branch)
                                    @continue($branch->assets->isEmpty())
                                    <li class="dropdown-header text-uppercase small fw-bold px-3 py-2 mt-2 mb-1 branch-group-header" data-branch-group="{{ $branch->id }}">
                                        <i class="bi bi-buildings me-1"></i> {{ $branch->name }} ({{ $branch->city }})
                                    </li>
                                    @foreach($branch->assets as $asset)
                                        <li class="asset-item-wrapper" data-branch-id="{{ $branch->id }}">
                                            <a href="javascript:void(0)"
                                               class="dropdown-item asset-pick-item {{ $initAssetId == $asset->id ? 'active' : '' }}"
                                               data-id="{{ $asset->id }}"
                                               data-label="{{ $asset->name }} ({{ $asset->code }})">
                                                <div class="asset-pick-main">
                                                    <div class="asset-pick-name">{{ $asset->name }}</div>
                                                    <div class="asset-pick-meta">
                                                        <span class="mono"><i class="bi bi-upc me-1"></i>{{ $asset->code }}</span>
                                                        <span class="opacity-50">•</span>
                                                        <span><i class="bi bi-geo-alt me-1"></i>{{ $asset->location }}</span>
                                                    </div>
                                                </div>
                                                <span class="asset-pick-status {{ $asset->status->value === 'normal' ? 'is-normal' : 'is-problem' }}">
                                                    {{ $asset->status->value === 'normal' ? 'Normal' : $asset->status->label() }}
                                                </span>
                                            </a>
                                        </li>
                                    @endforeach
                                @endforeach
                            </ul>
                        </div>

                        {{-- Hidden real select for backend compatibility --}}
                        <select name="asset_id" id="asset_id" class="d-none" required>
                            <option value="">— Pilih mesin yang bermasalah —</option>
                            @foreach($branches as $branch)
                                <optgroup label="🏢 {{ $branch->name }} ({{ $branch->city }})">
                                    @foreach($branch->assets as $asset)
                                        <option value="{{ $asset->id }}"
                                                data-branch="{{ $branch->name }} ({{ $branch->city }})"
                                                data-code="{{ $asset->code }}"
                                                data-location="{{ $asset->location }}"
                                                data-brand="{{ $asset->brand ?? $asset->subtitle }}"
                                                data-subtitle="{{ $asset->subtitle }}"
                                                data-status="{{ $asset->status->label() }}"
                                                @selected($initAssetId == $asset->id)>
                                            {{ $asset->name }} ({{ $asset->code }})
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('asset_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror

                        {{-- Auto-fill info mesin --}}
                        <div class="info-box mt-3 d-none" id="asset-info">
                            <div class="row g-2">
                                <div class="col-sm-6"><i class="bi bi-buildings me-1 text-primary"></i><strong>Cabang:</strong> <span id="info-branch">-</span></div>
                                <div class="col-sm-6"><i class="bi bi-upc-scan me-1"></i><strong>Kode:</strong> <span id="info-code">-</span></div>
                                <div class="col-sm-6"><i class="bi bi-geo-alt me-1"></i><strong>Lokasi:</strong> <span id="info-location">-</span></div>
                                <div class="col-sm-6"><i class="bi bi-cpu me-1"></i><strong>Merek/Tipe:</strong> <span id="info-brand">-</span></div>
                                <div class="col-sm-12"><i class="bi bi-activity me-1"></i><strong>Status saat ini:</strong> <span id="info-status">-</span></div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="reporter_name" class="form-label">Nama Pelapor <span class="text-danger">*</span></label>
                        <input type="text" name="reporter_name" id="reporter_name"
                                value="{{ old('reporter_name', auth()->user()?->name ?? session('auth_user.name', '')) }}"
                                class="form-control @error('reporter_name') is-invalid @enderror" maxlength="100" required>
                        @error('reporter_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="issue_description" class="form-label">Penjelasan Kendala <span class="text-danger">*</span></label>
                        <textarea name="issue_description" id="issue_description" rows="5" maxlength="2000"
                                  class="form-control @error('issue_description') is-invalid @enderror"
                                  placeholder="Tuliskan penjelasan kendala mesin atau alat..."
                                  required>{{ old('issue_description') }}</textarea>
                        @error('issue_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        {{-- Input file tersembunyi untuk submit form standar --}}
                        <input type="file" name="photo" id="photo-input" accept="image/jpeg,image/png,image/jpg,image/webp" class="visually-hidden @error('photo') is-invalid @enderror">
                        {{-- Input kamera khusus HP (visually-hidden agar atribut capture="environment" selalu dihormati Android & iOS) --}}
                        <input type="file" id="photo-camera-mobile" accept="image/*" capture="environment" class="visually-hidden">

                        {{-- Tombol Aksi Pengambilan Foto --}}
                        <div id="photo-actions" class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
                            <div class="d-flex flex-wrap gap-2 align-items-center">
                                <label for="photo-camera-mobile" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm mb-0" id="btn-camera-trigger" role="button">
                                    <i class="bi bi-camera-fill"></i>
                                    <span class="fw-semibold">Ambil Foto</span>
                                </label>
                                <button type="button" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2" id="btn-gallery-trigger">
                                    <i class="bi bi-images"></i>
                                    <span>Pilih dari Galeri / File</span>
                                </button>
                            </div>
                            <span class="badge text-bg-light border text-muted fw-normal" style="font-size: .75rem">Maks. 5 MB</span>
                        </div>

                        @error('photo')<div class="text-danger small mt-2"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror

                        {{-- Pratinjau Foto Setelah Dijepret / Dipilih --}}
                        <div id="photo-preview-wrapper" class="mt-3 d-none">
                            <div class="p-2 border rounded bg-light d-inline-block position-relative shadow-sm" style="max-width: 100%;">
                                <img id="photo-preview" src="#" alt="Pratinjau Foto" class="rounded border" style="max-height: 240px; max-width: 100%; object-fit: contain; display: block; background: #fff;">
                                <div class="d-flex justify-content-between align-items-center mt-2 px-1 gap-2 flex-wrap">
                                    <span id="photo-filename" class="small text-muted text-truncate" style="max-width: 220px;"></span>
                                    <div class="d-flex gap-1">
                                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" id="btn-retake-photo" style="font-size: .75rem;">
                                            <i class="bi bi-arrow-repeat me-1"></i> Foto Ulang
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" id="btn-remove-photo" style="font-size: .75rem;">
                                            <i class="bi bi-trash me-1"></i> Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('pemeliharaanalat.reports.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary px-4" id="btn-submit-report">
                            <i class="bi bi-send me-1"></i> Kirim Laporan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Live Camera --}}
    <div class="modal fade" id="cameraModal" tabindex="-1" aria-labelledby="cameraModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content camera-modal-content">
                <div class="modal-header camera-modal-header">
                    <h5 class="modal-title fs-6 fw-bold d-flex align-items-center gap-2 mb-0" id="cameraModalLabel">
                        <i class="bi bi-camera-fill text-teal"></i>
                        <span>Ambil Foto</span>
                    </h5>
                    <button type="button" class="btn-close" id="btn-close-camera-x" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-2 p-sm-3 text-center bg-dark">
                    <div class="position-relative d-inline-block w-100" style="max-height: 440px; overflow: hidden; border-radius: 12px;">
                        <video id="camera-stream" autoplay playsinline class="w-100 rounded" style="max-height: 440px; object-fit: contain; background: #000;"></video>
                        <canvas id="camera-canvas" class="d-none"></canvas>
                    </div>
                    <div id="camera-error" class="alert alert-danger d-none mt-2 text-start small"></div>
                </div>
                <div class="modal-footer camera-modal-footer">
                    <button type="button" class="btn-camera-shutter" id="btn-snap-photo" aria-label="Jepret Foto" title="Jepret Foto">
                        <i class="bi bi-camera-fill"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const select = document.getElementById('asset_id');
        const box = document.getElementById('asset-info');
        const fields = { branch: 'info-branch', code: 'info-code', location: 'info-location', brand: 'info-brand', status: 'info-status' };

        function render() {
            const option = select.options[select.selectedIndex];
            if (!option || !option.value) { box.classList.add('d-none'); return; }

            Object.entries(fields).forEach(([key, id]) => {
                document.getElementById(id).textContent = option.dataset[key] || '-';
            });
            box.classList.remove('d-none');
        }

        select.addEventListener('change', render);
        render();

        // Asset Dropdown Picker Handler
        const pickerText = document.getElementById('assetPickerText');
        const assetPickerToggle = document.getElementById('assetPickerToggle');
        const assetSearch = document.getElementById('assetSearchFilter');

        document.querySelectorAll('.asset-pick-item').forEach(item => {
            item.addEventListener('click', function () {
                const id = this.dataset.id;
                const label = this.dataset.label;

                select.value = id;
                if (pickerText) pickerText.textContent = label;

                document.querySelectorAll('.asset-pick-item').forEach(el => el.classList.remove('active'));
                this.classList.add('active');

                // Trigger change to update asset-info box
                select.dispatchEvent(new Event('change'));

                // Close bootstrap dropdown
                if (assetPickerToggle) {
                    const dd = bootstrap.Dropdown.getInstance(assetPickerToggle);
                    if (dd) dd.hide();
                }
            });
        });

        // Filter search inside asset dropdown
        assetSearch?.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            const visiblePerBranch = {};

            document.querySelectorAll('.asset-item-wrapper').forEach(wrapper => {
                const text = wrapper.textContent.toLowerCase();
                const isMatch = text.includes(q);
                wrapper.style.display = isMatch ? '' : 'none';

                const branchId = wrapper.dataset.branchId;
                if (isMatch && branchId) {
                    visiblePerBranch[branchId] = (visiblePerBranch[branchId] || 0) + 1;
                }
            });

            document.querySelectorAll('.branch-group-header').forEach(header => {
                const branchId = header.dataset.branchGroup;
                header.style.display = (visiblePerBranch[branchId] || 0) > 0 ? '' : 'none';
            });
        });

        // Elemen Foto & Kamera
        const photoInput = document.getElementById('photo-input');
        const photoMobileInput = document.getElementById('photo-camera-mobile');
        const btnCameraTrigger = document.getElementById('btn-camera-trigger');
        const btnGalleryTrigger = document.getElementById('btn-gallery-trigger');
        const btnRetakePhoto = document.getElementById('btn-retake-photo');
        const btnRemovePhoto = document.getElementById('btn-remove-photo');
        const previewWrapper = document.getElementById('photo-preview-wrapper');
        const previewImg = document.getElementById('photo-preview');
        const photoFilename = document.getElementById('photo-filename');

        // Elemen Modal Webcam Laptop/Desktop
        const cameraModalEl = document.getElementById('cameraModal');
        const cameraModal = cameraModalEl ? bootstrap.Modal.getOrCreateInstance(cameraModalEl) : null;
        const videoStream = document.getElementById('camera-stream');
        const canvas = document.getElementById('camera-canvas');
        const btnSnapPhoto = document.getElementById('btn-snap-photo');
        const cameraError = document.getElementById('camera-error');
        let activeMediaStream = null;

        function canUseLiveCamera() {
            return Boolean(navigator.mediaDevices && typeof navigator.mediaDevices.getUserMedia === 'function');
        }

        function compressImageIfNeeded(file) {
            const MAX_DIMENSION = 1600;
            const THRESHOLD_BYTES = 800 * 1024; // 800 KB
            const JPEG_QUALITY = 0.82;

            if (!file || !file.type || !file.type.startsWith('image/')) {
                return Promise.resolve({ file, originalSize: file ? file.size : 0, compressed: false });
            }

            return new Promise((resolve) => {
                const objectUrl = URL.createObjectURL(file);
                const img = new Image();

                img.onload = function () {
                    URL.revokeObjectURL(objectUrl);

                    const needsResize = img.width > MAX_DIMENSION || img.height > MAX_DIMENSION;
                    const needsCompress = file.size > THRESHOLD_BYTES;

                    if (!needsResize && !needsCompress) {
                        resolve({ file, originalSize: file.size, compressed: false });
                        return;
                    }

                    let targetW = img.width;
                    let targetH = img.height;
                    if (needsResize) {
                        const scale = MAX_DIMENSION / Math.max(img.width, img.height);
                        targetW = Math.round(img.width * scale);
                        targetH = Math.round(img.height * scale);
                    }

                    const offscreen = document.createElement('canvas');
                    offscreen.width = targetW;
                    offscreen.height = targetH;
                    const ctx = offscreen.getContext('2d');
                    if (!ctx) {
                        resolve({ file, originalSize: file.size, compressed: false });
                        return;
                    }

                    ctx.fillStyle = '#FFFFFF';
                    ctx.fillRect(0, 0, targetW, targetH);
                    ctx.drawImage(img, 0, 0, targetW, targetH);

                    offscreen.toBlob(function (blob) {
                        if (!blob || (blob.size >= file.size && file.size <= 5 * 1024 * 1024)) {
                            resolve({ file, originalSize: file.size, compressed: false });
                            return;
                        }

                        const baseName = file.name.replace(/\.[^/.]+$/, '') || 'foto-kendala';
                        const compressedFile = new File([blob], baseName + '.jpg', {
                            type: 'image/jpeg',
                            lastModified: Date.now(),
                        });

                        resolve({ file: compressedFile, originalSize: file.size, compressed: true });
                    }, 'image/jpeg', JPEG_QUALITY);
                };

                img.onerror = function () {
                    URL.revokeObjectURL(objectUrl);
                    resolve({ file, originalSize: file.size, compressed: false });
                };

                img.src = objectUrl;
            });
        }

        function applyFile(file, meta = {}) {
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
                if (meta.compressed && meta.originalSize) {
                    const origMb = (meta.originalSize / (1024 * 1024)).toFixed(2);
                    photoFilename.textContent = file.name + ' (' + sizeMb + ' MB · dari ' + origMb + ' MB)';
                } else {
                    photoFilename.textContent = file.name + ' (' + sizeMb + ' MB)';
                }
                previewWrapper.classList.remove('d-none');
            };
            reader.readAsDataURL(file);

            // Pasang ke photoInput utama lewat DataTransfer jika dari input lain/webcam/hasil kompresi
            if (photoInput.files[0] !== file) {
                try {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    photoInput.files = dt.files;
                } catch (e) {
                    console.log('DataTransfer fallback', e);
                }
            }
        }

        async function handleSelectedPhoto(rawFile) {
            if (!rawFile) return;
            const result = await compressImageIfNeeded(rawFile);
            applyFile(result.file, result);
        }

        // 1. Trigger Kamera Langsung
        // Jika WebRTC tersedia (localhost / HTTPS / ngrok), langsung buka modal Live Camera
        // (agar di laptop/DevTools maupun HP HTTPS tidak malah membuka File Explorer/Galeri).
        // Jika dibuka di HP lewat HTTP IP lokal (tanpa HTTPS), biarkan <label for="photo-camera-mobile">
        // memicu kamera bawaan HP secara native.
        btnCameraTrigger.addEventListener('click', function (e) {
            if (canUseLiveCamera()) {
                e.preventDefault();
                openWebcam();
            }
        });

        // Tangkap hasil dari kamera HP
        photoMobileInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                handleSelectedPhoto(this.files[0]);
            }
        });

        // 2. Trigger Galeri / File Manager
        btnGalleryTrigger.addEventListener('click', function () {
            photoInput.click();
        });

        photoInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                handleSelectedPhoto(this.files[0]);
            }
        });

        // 3. Tombol Foto Ulang & Hapus
        btnRetakePhoto.addEventListener('click', function () {
            if (canUseLiveCamera()) {
                openWebcam();
            } else {
                photoMobileInput.click();
            }
        });

        btnRemovePhoto.addEventListener('click', function () {
            photoInput.value = '';
            photoMobileInput.value = '';
            previewWrapper.classList.add('d-none');
            previewImg.src = '#';
        });

        // 4. Logika Live Camera (Webcam Laptop / Kamera Belakang HP via HTTPS)
        async function openWebcam() {
            if (!canUseLiveCamera()) {
                photoMobileInput.click();
                return;
            }

            cameraError.classList.add('d-none');
            cameraModal.show();

            try {
                activeMediaStream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: { ideal: 'environment' }, width: { ideal: 1280 }, height: { ideal: 720 } },
                    audio: false
                });
                videoStream.srcObject = activeMediaStream;
            } catch (err) {
                console.error('Kamera gagal diakses:', err);
                cameraError.textContent = 'Gagal mengakses kamera langsung. Pastikan izin kamera diizinkan di browser, atau gunakan tombol "Pilih dari Galeri / File".';
                cameraError.classList.remove('d-none');
            }
        }

        function stopWebcam() {
            if (activeMediaStream) {
                activeMediaStream.getTracks().forEach(track => track.stop());
                activeMediaStream = null;
            }
            if (videoStream) {
                videoStream.srcObject = null;
            }
        }

        if (cameraModalEl) {
            cameraModalEl.addEventListener('hidden.bs.modal', stopWebcam);
        }

        // Jepret foto dari webcam
        btnSnapPhoto.addEventListener('click', function () {
            if (!videoStream.videoWidth) return;

            canvas.width = videoStream.videoWidth;
            canvas.height = videoStream.videoHeight;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(videoStream, 0, 0, canvas.width, canvas.height);

            canvas.toBlob(function (blob) {
                if (!blob) return;
                const capturedFile = new File([blob], 'foto-kendala-' + Date.now() + '.jpg', { type: 'image/jpeg' });
                applyFile(capturedFile);
                cameraModal.hide();
            }, 'image/jpeg', 0.88);
        });
    })();
</script>
@endpush
