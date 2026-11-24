@extends('absensi.layouts.app')

@section('title', 'Pemindai QR Presensi')

@push('styles')
<style>
    #qrReader {
        width: 100% !important;
        height: 100% !important;
        border: none !important;
        position: absolute !important;
        inset: 0 !important;
    }
    #qrReader video {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        border-radius: 1.25rem !important;
    }
    #qrReader__scan_region {
        width: 100% !important;
        height: 100% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    #qrReader__scan_region video {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        border-radius: 1.25rem !important;
    }
    #qr-shaded-region {
        border-color: rgba(15, 118, 110, 0.65) !important;
    }
    #qrReader__dashboard_section_csr,
    #qrReader__dashboard_section_swaplink {
        display: none !important;
    }

    @keyframes scanBeam {
        0%, 100% { transform: translateY(0); opacity: 0.4; }
        50% { transform: translateY(196px); opacity: 0.95; }
    }
    .scan-beam {
        animation: scanBeam 2.6s cubic-bezier(0.32, 0.72, 0, 1) infinite;
    }
    @media (prefers-reduced-motion: reduce) {
        .scan-beam { animation: none; opacity: 0.6; }
    }
</style>
@endpush

@section('content')
<div class="space-y-6">

    <!-- Main 2-Column Layout: Left Optical Scanner + Right 8-Layer Security Ledger -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

        <!-- Left (6 cols): Deep Teal Optical Viewfinder Card -->
        <section class="lg:col-span-6 teal-panel p-6 sm:p-7 flex flex-col justify-between gap-6">

            <!-- Scanner Header -->
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <span class="eyebrow-tag-dark">
                        <span class="w-1.5 h-1.5 rounded-full bg-orange" aria-hidden="true"></span>
                        <span>Pemindai Optik · 8 Lapisan</span>
                    </span>
                    <h1 class="text-2xl font-extrabold text-[#F8FAFC] tracking-tight mt-2">Pemindai QR Lokasi</h1>
                    <p class="text-xs text-[#CCFBF1] mt-1">Verifikasi otomatis token lokasi, GPS, dan jaringan kantor.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" id="switchCameraBtn" onclick="switchCamera()"
                            class="hidden inline-flex items-center gap-1.5 px-3 py-2 rounded-full bg-white/12 hover:bg-white/20 border border-white/20 text-xs font-semibold text-[#F8FAFC] transition-colors duration-200"
                            title="Beralih ke kamera lain">
                        <svg viewBox="0 0 24 24" class="w-4 h-4 text-orange shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 0 1-15.5 6.3M3 12a9 9 0 0 1 15.5-6.3"/><polyline points="16 5 19 6 18 9"/><polyline points="8 19 5 18 6 15"/></svg>
                        <span id="switchCameraLabel">Ganti</span>
                    </button>
                    <button type="button" id="toggleFlashBtn"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-white/12 hover:bg-white/20 border border-white/20 text-xs font-semibold text-[#F8FAFC] transition-colors duration-200">
                        <svg viewBox="0 0 24 24" class="w-4 h-4 text-orange shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                        <span id="flashLabelTxt">Flash: Mati</span>
                    </button>
                </div>
            </div>

            <!-- Telemetry HUD Strip (GPS & Radius Status) -->
            <div class="grid grid-cols-2 gap-3">
                <div class="teal-subpanel px-3.5 py-2.5 flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-white/12 text-orange flex items-center justify-center shrink-0">
                        <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="7"/><circle cx="12" cy="12" r="2.2"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/></svg>
                    </span>
                    <div class="min-w-0">
                        <div class="text-[11px] font-medium text-[#CCFBF1] leading-none">Status Sinyal</div>
                        <p id="gpsStatusTxt" class="text-xs font-mono font-bold text-[#F8FAFC] mt-1 truncate tabular-nums">GPS: belum aktif</p>
                    </div>
                </div>
                <div class="teal-subpanel px-3.5 py-2.5 flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-white/12 text-orange flex items-center justify-center shrink-0">
                        <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 4v5c0 5-3.5 8-7 9-3.5-1-7-4-7-9V7l7-4z"/><path d="M9.5 12.5l1.75 1.75L15 10.5"/></svg>
                    </span>
                    <div class="min-w-0">
                        <div class="text-[11px] font-medium text-[#CCFBF1] leading-none">Batas Geofence</div>
                        <p class="text-xs font-mono font-bold text-[#F8FAFC] mt-1 truncate tabular-nums">Radius ≤ {{ number_format(config('attendance.radius_meters'), 0, ',', '.') }} m</p>
                    </div>
                </div>
            </div>

            <!-- Optical Viewfinder Frame -->
            <div class="teal-subpanel p-5 sm:p-6 flex flex-col items-center justify-center space-y-4">
                <div class="relative w-full max-w-[276px] aspect-square rounded-[1.5rem] bg-[#0B2E2B]/90 border border-white/20 flex flex-col items-center justify-center p-6 overflow-hidden">
                    <!-- Live Camera Feed (html5-qrcode) -->
                    <div id="qrReader" class="absolute inset-0 [&_video]:w-full [&_video]:h-full [&_video]:object-cover"></div>

                    <!-- Orange Precision Corner Brackets -->
                    <div class="absolute top-4 left-4 w-8 h-8 border-t-[2.5px] border-l-[2.5px] border-orange rounded-tl-xl z-10 pointer-events-none" aria-hidden="true"></div>
                    <div class="absolute top-4 right-4 w-8 h-8 border-t-[2.5px] border-r-[2.5px] border-orange rounded-tr-xl z-10 pointer-events-none" aria-hidden="true"></div>
                    <div class="absolute bottom-4 left-4 w-8 h-8 border-b-[2.5px] border-l-[2.5px] border-orange rounded-bl-xl z-10 pointer-events-none" aria-hidden="true"></div>
                    <div class="absolute bottom-4 right-4 w-8 h-8 border-b-[2.5px] border-r-[2.5px] border-orange rounded-br-xl z-10 pointer-events-none" aria-hidden="true"></div>

                    <!-- Active Scan Beam -->
                    <div id="qrScanBeam" class="hidden scan-beam absolute left-6 right-6 top-6 h-[2px] bg-orange rounded-full z-10 pointer-events-none" aria-hidden="true"></div>

                    <!-- Idle State -->
                    <div id="qrIdle" class="px-5 py-6 rounded-2xl bg-teal/85 border border-white/20 text-center space-y-2.5 relative z-10">
                        <span class="w-14 h-14 mx-auto rounded-2xl bg-white/12 border border-white/20 flex items-center justify-center text-white">
                            <svg viewBox="0 0 24 24" class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="6" height="6" rx="1"/><rect x="15" y="3" width="6" height="6" rx="1"/><rect x="3" y="15" width="6" height="6" rx="1"/><path d="M15 15h2v2h-2zM19 19h2v2h-2zM15 21h2M21 15v2"/></svg>
                        </span>
                        <div id="qrIdleText" class="font-mono text-xs font-semibold text-[#F8FAFC] tracking-wide">Kamera belum aktif</div>
                        <div class="text-[11px] text-[#CCFBF1]">Tekan tombol oranye untuk mulai</div>
                    </div>
                </div>

                <p class="text-xs text-[#CCFBF1] text-center max-w-sm leading-relaxed">
                    Arahkan kamera ke lembar QR statis kantor. Server memvalidasi token lokasi, subnet IP Wi-Fi, dan radius Haversine secara serentak.
                </p>

                <!-- Camera Helper Notice -->
                <div id="cameraHelpNotice" class="w-full max-w-sm p-3.5 rounded-xl bg-white/10 border border-white/18 text-xs text-[#CCFBF1] space-y-1.5 text-left">
                    <div class="flex items-center gap-1.5 font-bold text-[#F8FAFC]">
                        <svg viewBox="0 0 24 24" class="w-4 h-4 text-orange shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 16v-4M12 8h.01"/></svg>
                        <span>Layar kamera hitam / gelap?</span>
                    </div>
                    <ul class="text-[11px] text-[#CCFBF1] space-y-1 list-disc list-inside leading-snug">
                        <li>Buka <b class="text-white">slider fisik webcam</b> di atas layar laptop (bila ada penutup lensa fisik).</li>
                        <li>Klik tombol <b class="text-white">"Ganti Kamera"</b> di kanan atas untuk berpindah dari sensor IR/virtual ke webcam RGB laptop.</li>
                    </ul>
                </div>
            </div>

            <!-- Primary Orange Action Button (#F97316 + white text) -->
            <div class="pt-1">
                <button type="button" id="btnStartScan" class="btn-cta-orange w-full">
                    <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                    <span id="btnStartScanLabel">Nyalakan Kamera &amp; Pindai QR</span>
                </button>
            </div>

        </section>

        <!-- Right (6 cols): Soft Sage 8-Layer Diagnostics Matrix -->
        <section class="lg:col-span-6 sage-card p-6 sm:p-7 flex flex-col justify-between gap-6">

            <div class="space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-sage-border">
                    <div>
                        <span class="eyebrow-tag">Telemetri Sensor Klien &amp; Server</span>
                        <h2 class="text-xl font-extrabold text-teal tracking-tight mt-2">
                            8 Lapisan Verifikasi Keamanan
                        </h2>
                    </div>
                    <span class="badge-pill badge-teal-solid">
                        <svg viewBox="0 0 24 24" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                        <span>Verifikasi Server Aktif</span>
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="sage-subcard p-4 flex items-start justify-between gap-2.5">
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-ink">1. Token QR Statis</div>
                            <div id="layerQrValue" class="font-mono text-xs text-muted mt-1 truncate">Belum dipindai</div>
                        </div>
                        <span id="layerQrBadge" class="badge-pill badge-orange-solid shrink-0">Menunggu</span>
                    </div>

                    <div class="sage-subcard p-4 flex items-start justify-between gap-2.5">
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-ink">2. Sesi &amp; Token CSRF</div>
                            <div class="font-mono text-xs text-muted mt-1 tabular-nums">PKL-2026-081</div>
                        </div>
                        <span class="badge-pill badge-teal-solid shrink-0">Sah</span>
                    </div>

                    <div class="sage-subcard p-4 flex items-start justify-between gap-2.5">
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-ink">3. Device Binding</div>
                            <div class="font-mono text-xs text-muted mt-1">dev-a54-98a3</div>
                        </div>
                        <span class="badge-pill badge-teal-solid shrink-0">Terikat</span>
                    </div>

                    <div class="sage-subcard p-4 flex items-start justify-between gap-2.5">
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-ink">4. IP Wi-Fi Kantor</div>
                            <div class="font-mono text-xs text-muted mt-1 tabular-nums">103.14.88.19</div>
                        </div>
                        <span class="badge-pill badge-teal-solid shrink-0">Cocok</span>
                    </div>

                    <div class="sage-subcard p-4 flex items-start justify-between gap-2.5">
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-ink">5. Akurasi Sensor GPS</div>
                            <div id="layerGpsValue" class="font-mono text-xs text-muted mt-1 tabular-nums truncate">Menunggu GPS</div>
                        </div>
                        <span id="layerGpsBadge" class="badge-pill badge-orange-solid shrink-0">Menunggu</span>
                    </div>

                    <div class="sage-subcard p-4 flex items-start justify-between gap-2.5">
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-ink">6. Jarak Haversine</div>
                            <div id="layerDistValue" class="font-mono text-xs text-muted mt-1 tabular-nums truncate">Menunggu verifikasi</div>
                        </div>
                        <span id="layerDistBadge" class="badge-pill badge-orange-solid shrink-0">Menunggu</span>
                    </div>

                    <div class="sage-subcard p-4 flex items-start justify-between gap-2.5">
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-ink">7. Duplikasi Sesi Shift</div>
                            <div class="font-mono text-xs text-muted mt-1">Sesi Pulang</div>
                        </div>
                        <span class="badge-pill badge-teal-solid shrink-0">Tersedia</span>
                    </div>

                    <div class="sage-subcard p-4 flex items-start justify-between gap-2.5">
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-ink">8. Waktu Atomik Server</div>
                            <div class="font-mono text-xs text-muted mt-1">NTP Asia/Jakarta</div>
                        </div>
                        <span class="badge-pill badge-teal-solid shrink-0">Sinkron</span>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-sage-border">
                <a href="{{ route('karyawan.dashboard') }}" class="btn-cta-secondary w-full">
                    <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    <span>Kembali ke Ringkasan Beranda</span>
                </a>
            </div>

        </section>

    </div>

    <!-- Modal Sukses Absensi -->
    <div id="modalSuccess" role="dialog" aria-modal="true" aria-labelledby="modalSuccessTitle" class="fixed inset-0 z-50 hidden bg-ink/60 backdrop-blur-sm flex items-end sm:items-center justify-center p-3 sm:p-4">
        <div class="sage-card w-full max-w-md max-h-[90dvh] overflow-y-auto p-6 sm:p-7 space-y-5" id="modalSuccessBox">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="stat-icon-box !w-11 !h-11">
                        <svg viewBox="0 0 24 24" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                    </span>
                    <div>
                        <span class="badge-pill badge-teal-solid">8 Lapisan Terverifikasi</span>
                        <h2 id="modalSuccessTitle" class="text-xl font-extrabold text-teal tracking-tight mt-1">Presensi Tercatat</h2>
                    </div>
                </div>
                <button type="button" onclick="closeScanModals()" class="w-8 h-8 rounded-full bg-sage-recessed border border-sage-recessedBorder hover:bg-sage-soft flex items-center justify-center text-ink transition-colors duration-200" aria-label="Tutup">
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <dl class="sage-subcard p-4 space-y-2.5 text-xs">
                <div class="flex justify-between py-1.5 border-b border-sage-recessedBorder">
                    <dt class="text-muted">Karyawan</dt>
                    <dd class="font-bold text-ink">Ahmad Fauzi (PKL-2026-081)</dd>
                </div>
                <div class="flex justify-between py-1.5 border-b border-sage-recessedBorder">
                    <dt class="text-muted">Waktu Server</dt>
                    <dd id="successTime" class="font-mono font-bold text-teal tabular-nums">-</dd>
                </div>
                <div class="flex justify-between py-1.5 border-b border-sage-recessedBorder">
                    <dt class="text-muted">Jarak Haversine</dt>
                    <dd id="successDistance" class="font-mono font-bold text-teal tabular-nums">-</dd>
                </div>
                <div class="flex justify-between py-1.5">
                    <dt class="text-muted">IP &amp; Device Hash</dt>
                    <dd id="successIp" class="font-mono text-ink tabular-nums">-</dd>
                </div>
            </dl>

            <a href="{{ route('karyawan.dashboard') }}" class="btn-cta-orange w-full">
                <span>Selesai &amp; Kembali ke Beranda</span>
            </a>
        </div>
    </div>

    <!-- Modal Penolakan Absensi -->
    <div id="modalReject" role="dialog" aria-modal="true" aria-labelledby="modalRejectTitle" class="fixed inset-0 z-50 hidden bg-ink/60 backdrop-blur-sm flex items-end sm:items-center justify-center p-3 sm:p-4">
        <div class="sage-card w-full max-w-md max-h-[90dvh] overflow-y-auto p-6 sm:p-7 space-y-5" id="modalRejectBox">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="w-11 h-11 rounded-xl bg-orange text-white flex items-center justify-center shrink-0">
                        <svg viewBox="0 0 24 24" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 9v4M12 17h.01"/><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>
                    </span>
                    <div>
                        <span id="rejectLayerBadge" class="badge-pill badge-orange-solid">Ditolak Server</span>
                        <h2 id="modalRejectTitle" class="text-xl font-extrabold text-ink tracking-tight mt-1">Presensi Ditolak</h2>
                    </div>
                </div>
                <button type="button" onclick="closeRejectModal()" class="w-8 h-8 rounded-full bg-sage-recessed border border-sage-recessedBorder hover:bg-sage-soft flex items-center justify-center text-ink transition-colors duration-200" aria-label="Tutup">
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="sage-subcard p-4 space-y-2 text-xs leading-relaxed text-ink">
                <p id="rejectDetail"></p>
                <p id="rejectHint" class="text-muted pt-2 border-t border-sage-recessedBorder"></p>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button type="button" onclick="closeRejectModal()" class="btn-cta-orange w-full text-xs">
                    <span>Coba Ulangi</span>
                </button>
                <a href="{{ route('karyawan.dashboard') }}" class="btn-cta-secondary w-full text-xs">
                    <span>Beranda</span>
                </a>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    const VERIFY_URL = @json(route('karyawan.scan.verify'));
    const CSRF_TOKEN = @json(csrf_token());

    const el = (id) => document.getElementById(id);
    const formatMeters = (value) => Number(value).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' m';

    let qrScanner = null;
    let isScanning = false;
    let isVerifying = false;
    let flashOn = false;
    let gpsWatchId = null;
    let latestPosition = null;
    let availableCameras = [];
    let currentCameraIndex = 0;

    async function loadCamerasAndSelect() {
        if (!('Html5Qrcode' in window)) return null;

        try {
            const devices = await Html5Qrcode.getCameras();
            if (devices && devices.length > 0) {
                availableCameras = devices;
                const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);

                let chosenIndex = 0;
                if (isMobile) {
                    const backIdx = availableCameras.findIndex(c => /back|rear|environment/i.test(c.label));
                    chosenIndex = backIdx !== -1 ? backIdx : 0;
                } else {
                    const rgbIdx = availableCameras.findIndex(c => {
                        const lbl = (c.label || '').toLowerCase();
                        const isIrOrVirtual = lbl.includes('ir') || lbl.includes('infrared') || lbl.includes('hello') || lbl.includes('virtual') || lbl.includes('depth');
                        return !isIrOrVirtual;
                    });
                    chosenIndex = rgbIdx !== -1 ? rgbIdx : 0;
                }
                currentCameraIndex = chosenIndex;

                if (availableCameras.length > 1) {
                    const switchBtn = el('switchCameraBtn');
                    if (switchBtn) {
                        switchBtn.classList.remove('hidden');
                        updateSwitchBtnLabel();
                    }
                }
                return availableCameras[currentCameraIndex].id;
            }
        } catch (e) {
            console.warn('Gagal membaca daftar kamera perangkat:', e);
        }
        return null;
    }

    function updateSwitchBtnLabel() {
        const switchLabel = el('switchCameraLabel');
        if (switchLabel && availableCameras.length > 0) {
            switchLabel.textContent = `Ganti (${currentCameraIndex + 1}/${availableCameras.length})`;
        }
    }

    async function switchCamera() {
        if (!availableCameras || availableCameras.length < 2) {
            showToast('Satu Kamera', 'Hanya terdeteksi 1 kamera aktif pada perangkat ini.', false);
            return;
        }

        currentCameraIndex = (currentCameraIndex + 1) % availableCameras.length;
        updateSwitchBtnLabel();

        const newCam = availableCameras[currentCameraIndex];
        showToast('Kamera Dialihkan', newCam.label || ('Kamera ' + (currentCameraIndex + 1)), true);

        if (isScanning) {
            await stopScanner(true);
            await startScannerWithConfig(newCam.id);
        }
    }
    window.switchCamera = switchCamera;

    function setLayer(prefix, text, badgeText, isOk) {
        el('layer' + prefix + 'Value').textContent = text;
        const badge = el('layer' + prefix + 'Badge');
        badge.textContent = badgeText;
        badge.className = 'badge-pill shrink-0 ' + (isOk ? 'badge-teal-solid' : 'badge-orange-solid');
    }

    function startGpsWatch() {
        if (!('geolocation' in navigator)) {
            el('gpsStatusTxt').textContent = 'GPS: tidak didukung browser ini';
            return;
        }
        if (gpsWatchId !== null) {
            return;
        }
        el('gpsStatusTxt').textContent = 'GPS: mencari sinyal...';
        gpsWatchId = navigator.geolocation.watchPosition(
            (position) => {
                latestPosition = position.coords;
                const accuracy = position.coords.accuracy;
                el('gpsStatusTxt').textContent = 'GPS: ±' + formatMeters(accuracy);
                setLayer('Gps', '±' + formatMeters(accuracy), accuracy <= 50 ? 'Presisi' : 'Lemah', accuracy <= 50);
            },
            (error) => {
                const reasons = {
                    1: 'izin lokasi ditolak',
                    2: 'lokasi tidak tersedia',
                    3: 'waktu habis mencari sinyal',
                };
                el('gpsStatusTxt').textContent = 'GPS: ' + (reasons[error.code] || 'gagal');
                setLayer('Gps', reasons[error.code] || 'Gagal', 'Gagal', false);
            },
            { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
        );
    }

    function stopGpsWatch() {
        if (gpsWatchId !== null) {
            navigator.geolocation.clearWatch(gpsWatchId);
            gpsWatchId = null;
        }
    }

    async function stopScanner(keepUiScanning = false) {
        if (qrScanner && isScanning) {
            try {
                await qrScanner.stop();
            } catch (e) { /* kamera sudah berhenti */ }
        }
        isScanning = false;
        flashOn = false;
        if (el('flashLabelTxt')) el('flashLabelTxt').textContent = 'Flash: Mati';
        if (el('qrScanBeam')) el('qrScanBeam').classList.add('hidden');
        if (!keepUiScanning) {
            el('qrIdle').classList.remove('hidden');
            el('btnStartScanLabel').textContent = 'Nyalakan Kamera & Pindai QR';
        }
    }

    async function startScannerWithConfig(cameraConfig) {
        startGpsWatch();
        qrScanner = qrScanner || new Html5Qrcode('qrReader');

        const scanConfig = {
            fps: 12,
            qrbox: (w, h) => {
                const size = Math.floor(Math.min(w, h) * 0.78);
                return { width: size, height: size };
            },
            aspectRatio: 1.0,
        };

        try {
            await qrScanner.start(
                cameraConfig,
                scanConfig,
                onQrDecoded,
                () => {}
            );
            isScanning = true;
            el('qrIdle').classList.add('hidden');
            if (el('qrScanBeam')) el('qrScanBeam').classList.remove('hidden');
            el('btnStartScanLabel').textContent = 'Matikan Kamera';
        } catch (error) {
            console.error('Kamera gagal dimulai:', error);
            el('qrIdleText').textContent = 'Kamera gagal dibuka';
            showToast('Kamera Gagal Dibuka', 'Pastikan izin kamera aktif atau coba ganti kamera.', false);
        }
    }

    async function startScanner() {
        if (isScanning || isVerifying) {
            return;
        }
        if (!window.isSecureContext) {
            showToast('Kamera Diblokir', 'Buka lewat HTTPS atau localhost agar browser mengizinkan kamera & GPS.', false);
            el('qrIdleText').textContent = 'Butuh HTTPS / localhost';
            return;
        }

        let selectedCameraId = null;
        if (availableCameras.length === 0) {
            selectedCameraId = await loadCamerasAndSelect();
        } else {
            selectedCameraId = availableCameras[currentCameraIndex]?.id;
        }

        const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
        const cameraConfig = selectedCameraId
            ? selectedCameraId
            : { facingMode: (isMobile ? 'environment' : 'user') };

        await startScannerWithConfig(cameraConfig);
    }

    async function onQrDecoded(decodedText) {
        if (isVerifying) {
            return;
        }
        isVerifying = true;
        await stopScanner();

        if (!latestPosition) {
            isVerifying = false;
            showToast('GPS Belum Siap', 'Tunggu sinyal GPS terkunci lalu pindai ulang.', false);
            return;
        }

        setLayer('Qr', decodedText, 'Diperiksa', true);

        try {
            const response = await fetch(VERIFY_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                },
                body: JSON.stringify({
                    qr_token: decodedText,
                    latitude: latestPosition.latitude,
                    longitude: latestPosition.longitude,
                    accuracy: latestPosition.accuracy,
                }),
            });
            const data = await response.json();

            if (response.ok && data.success) {
                showSuccess(decodedText, data);
            } else {
                showReject(decodedText, data);
            }
        } catch (error) {
            showToast('Server Tidak Terjangkau', 'Periksa koneksi internet lalu coba lagi.', false);
        } finally {
            isVerifying = false;
        }
    }

    function showSuccess(token, data) {
        setLayer('Qr', token, 'Aktif', true);
        setLayer('Dist', formatMeters(data.distance) + ' (≤ ' + formatMeters(data.radius) + ')', 'Valid', true);
        el('successTime').textContent = data.server_time + ' WIB';
        el('modalSuccessTitle').textContent = data.type_label;
        el('successDistance').textContent = formatMeters(data.distance) + ' (≤ ' + formatMeters(data.radius) + ')';
        el('successIp').textContent = data.ip;
        el('modalSuccess').classList.remove('hidden');
        showToast('Presensi Tercatat', 'Token QR, akurasi GPS, dan radius kantor lolos verifikasi.', true);
    }

    function showReject(token, data) {
        const isTokenFailure = data.layer === 1;
        setLayer('Qr', token, isTokenFailure ? 'Tidak Valid' : 'Aktif', !isTokenFailure);
        if (data.distance !== undefined) {
            setLayer('Dist', formatMeters(data.distance) + ' (≤ ' + formatMeters(data.radius) + ')', data.layer === 6 ? 'Di Luar' : 'Valid', data.layer !== 6);
        }

        el('rejectLayerBadge').textContent = 'Ditolak Server · Lapisan Ke-' + (data.layer ?? '?');
        el('modalRejectTitle').textContent = data.title || 'Presensi Ditolak';
        el('rejectDetail').textContent = data.layer === 6
            ? 'Koordinat GPS terdeteksi berjarak ' + formatMeters(data.distance) + ' dari titik kantor. Batas radius adalah ' + formatMeters(data.radius) + '.'
            : (data.layer === 5
                ? 'Akurasi GPS ±' + formatMeters(data.accuracy) + ' melebihi batas ' + formatMeters(data.max_accuracy) + '.'
                : (data.message || 'Data presensi tidak valid.'));
        el('rejectHint').textContent = data.message || '';
        el('modalReject').classList.remove('hidden');
        showToast('Presensi Ditolak', data.title || 'Verifikasi server gagal.', false);
    }

    function closeRejectModal() {
        el('modalReject').classList.add('hidden');
    }

    function closeScanModals() {
        el('modalSuccess').classList.add('hidden');
        el('modalReject').classList.add('hidden');
    }

    el('btnStartScan').addEventListener('click', async function () {
        if (isScanning) {
            await stopScanner();
        } else {
            await startScanner();
        }
    });

    el('toggleFlashBtn').addEventListener('click', async function () {
        if (!isScanning) {
            showToast('Kamera Belum Aktif', 'Nyalakan kamera terlebih dahulu.', false);
            return;
        }
        try {
            await qrScanner.applyVideoConstraints({ advanced: [{ torch: !flashOn }] });
            flashOn = !flashOn;
            el('flashLabelTxt').textContent = flashOn ? 'Flash: Menyala' : 'Flash: Mati';
        } catch (error) {
            showToast('Flash Tidak Tersedia', 'Perangkat atau browser ini tidak mendukung lampu kilat.', false);
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeScanModals();
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        loadCamerasAndSelect();
    });

    window.addEventListener('pagehide', () => {
        stopGpsWatch();
        stopScanner();
    });
</script>
@endpush
