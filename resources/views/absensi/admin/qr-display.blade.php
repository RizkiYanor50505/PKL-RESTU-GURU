@extends('absensi.layouts.app')

@section('title', 'Layar Monitor QR · '.$lokasi->nama_lokasi)

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">

    <section class="sage-card p-6 sm:p-8 space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-sage-border">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="eyebrow-tag">Monitor QR Resepsionis</span>
                    <span class="badge-pill badge-teal-solid font-mono">{{ $lokasi->kode_cabang ?? 'CBG' }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-teal tracking-tight mt-2">
                    {{ $lokasi->nama_lokasi }}
                </h1>
                <p class="text-xs sm:text-sm text-muted mt-1">
                    Tampilkan layar ini pada monitor atau laptop lobi cabang. Karyawan wajib berada di radius {{ $lokasi->radius_meters }}m dan terhubung ke Wi-Fi cabang.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if($isSuperAdmin && $branches->count() > 1)
                    <div class="flex flex-wrap items-center gap-1.5 filter-pill-group">
                        @foreach($branches as $branch)
                            <a href="{{ route('admin.qr.display', $branch) }}"
                               class="island-link {{ $branch->id === $lokasi->id ? 'active' : '' }}">
                                {{ $branch->kode_cabang ?? $branch->nama_lokasi }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <button type="button" onclick="toggleMonitorFullscreen()" class="btn-cta-secondary !min-h-[40px] !py-2 !px-4 text-xs">
                    <span>Layar Penuh</span>
                </button>

                <a href="{{ route('admin.dashboard', ['lokasi_id' => $lokasi->id]) }}" class="btn-cta-teal !min-h-[40px] !py-2 !px-4 text-xs">
                    <span>Dashboard Manajemen</span>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-6 flex justify-center">
                <div class="sage-subcard p-6 sm:p-8 w-full max-w-sm text-center space-y-4">
                    <div class="w-64 h-64 sm:w-72 sm:h-72 mx-auto rounded-2xl bg-sage-soft border border-sage-border flex items-center justify-center p-4">
                        <div id="monitorQrContainer" class="flex items-center justify-center [&_img]:mx-auto [&_canvas]:mx-auto"></div>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-muted">Token QR Aktif Cabang</div>
                        <div id="monitorTokenText" class="font-mono text-lg font-extrabold text-teal mt-1 tracking-wide">{{ $lokasi->qr_token }}</div>
                    </div>
                    <button type="button" onclick="downloadMonitorQrPng()" class="btn-cta-secondary w-full !min-h-[40px] text-xs">
                        <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        <span>Unduh QR (PNG)</span>
                    </button>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-4">
                <div class="sage-subcard p-5 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-muted">Waktu Server Cabang</span>
                        <span id="monitorDate" class="text-xs font-semibold text-teal tabular-nums">
                            {{ now(config('attendance.timezone'))->locale('id')->translatedFormat('l, j F Y') }}
                        </span>
                    </div>
                    <div id="monitorClock" class="font-mono text-4xl sm:text-5xl font-extrabold text-teal tabular-nums leading-none">
                        {{ now(config('attendance.timezone'))->format('H:i:s') }}
                    </div>
                </div>

                <div class="sage-subcard p-5 space-y-3 text-xs">
                    <div class="flex items-center justify-between pb-2.5 border-b border-sage-recessedBorder">
                        <span class="font-bold text-ink">Pembaruan QR Otomatis</span>
                        <span id="countdownBadge" class="badge-pill badge-neutral font-mono tabular-nums">Mode Manual</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-end">
                        <div class="space-y-1">
                            <label for="autoRotateInterval" class="block text-xs font-bold text-ink">Interval Rotasi Token</label>
                            <select id="autoRotateInterval" class="haptic-input h-10 text-xs font-semibold py-0">
                                <option value="0" @selected(($lokasi->qr_auto_rotate_minutes ?? 0) === 0)>Manual</option>
                                <option value="1" @selected(($lokasi->qr_auto_rotate_minutes ?? 0) === 1)>Setiap 1 Menit</option>
                                <option value="5" @selected(($lokasi->qr_auto_rotate_minutes ?? 0) === 5)>Setiap 5 Menit</option>
                                <option value="15" @selected(($lokasi->qr_auto_rotate_minutes ?? 0) === 15)>Setiap 15 Menit</option>
                                <option value="30" @selected(($lokasi->qr_auto_rotate_minutes ?? 0) === 30)>Setiap 30 Menit</option>
                            </select>
                        </div>

                        <button type="button" id="btnRotateNow" onclick="rotateMonitorQr()" class="btn-cta-orange w-full !min-h-[40px] text-xs">
                            <span>Rotasi QR Sekarang</span>
                        </button>
                    </div>

                    <div class="flex items-center justify-between pt-2 text-[11px] text-muted">
                        <span>Terakhir diperbarui</span>
                        <span id="lastRotatedText" class="font-mono font-bold text-teal tabular-nums">
                            {{ $lokasi->qr_rotated_at ? $lokasi->qr_rotated_at->timezone(config('attendance.timezone'))->format('H:i:s').' WIB' : 'Baru saja' }}
                        </span>
                    </div>
                </div>

                <div class="sage-subcard p-4 text-xs space-y-1.5">
                    <div class="font-bold text-ink">Kunci Keamanan Ganda Cabang</div>
                    <div class="text-muted">IP Wi-Fi Diizinkan: <span class="font-mono font-semibold text-teal">{{ implode(', ', $lokasi->allowed_ips ?? []) ?: 'Belum dikonfigurasi' }}</span></div>
                    <div class="text-muted">Radius Geofence: <span class="font-mono font-semibold text-teal">{{ $lokasi->radius_meters }} meter</span></div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/qrcode/qrcode.min.js') }}"></script>
<script>
    const ROTATE_URL = @json(route('admin.lokasi.rotate-qr', $lokasi));
    const CSRF_TOKEN = @json(csrf_token());
    const BRANCH_NAME = @json($lokasi->nama_lokasi);
    const BRANCH_CODE = @json($lokasi->kode_cabang ?? 'CBG');
    let currentToken = @json($lokasi->qr_token);
    let intervalMinutes = {{ (int) ($lokasi->qr_auto_rotate_minutes ?? 0) }};
    let remainingSeconds = intervalMinutes * 60;
    let isRotating = false;

    function renderMonitorQr(token) {
        const box = document.getElementById('monitorQrContainer');
        if (!box) return;
        box.innerHTML = '';
        if (typeof QRCode !== 'undefined') {
            new QRCode(box, {
                text: token,
                width: 240,
                height: 240,
                colorDark: '#0F2E2B',
                colorLight: '#E6EFEA',
                correctLevel: QRCode.CorrectLevel.M
            });
        }
        document.getElementById('monitorTokenText').textContent = token;
    }

    async function rotateMonitorQr() {
        if (isRotating) return;
        isRotating = true;
        const btn = document.getElementById('btnRotateNow');
        if (btn) btn.disabled = true;

        try {
            const res = await fetch(ROTATE_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify({
                    qr_auto_rotate_minutes: intervalMinutes
                })
            });
            const data = await res.json();
            if (res.ok && data.success) {
                currentToken = data.qr_token;
                renderMonitorQr(currentToken);
                document.getElementById('lastRotatedText').textContent = data.rotated_at;
                remainingSeconds = intervalMinutes * 60;
                showToast('QR Diperbarui', 'Token baru: ' + currentToken, true);
            } else {
                showToast('Gagal Rotasi QR', data.message || 'Terjadi kesalahan server.', false);
            }
        } catch (err) {
            showToast('Kesalahan Jaringan', 'Tidak dapat terhubung ke server.', false);
        } finally {
            isRotating = false;
            if (btn) btn.disabled = false;
        }
    }

    function updateCountdownDisplay() {
        const badge = document.getElementById('countdownBadge');
        if (!badge) return;
        if (intervalMinutes <= 0) {
            badge.textContent = 'Mode Manual';
            return;
        }
        const m = String(Math.floor(remainingSeconds / 60)).padStart(2, '0');
        const s = String(remainingSeconds % 60).padStart(2, '0');
        badge.textContent = `Rotasi dlm ${m}:${s}`;
    }

    function toggleMonitorFullscreen() {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen?.();
        } else {
            document.exitFullscreen?.();
        }
    }

    function downloadMonitorQrPng() {
        const container = document.getElementById('monitorQrContainer');
        let qrSource = container ? (container.querySelector('canvas') || container.querySelector('img')) : null;
        if (!qrSource && typeof QRCode === 'undefined') {
            showToast('QR Belum Siap', 'Tunggu hingga gambar QR selesai dimuat.', false);
            return;
        }

        let tempContainer = null;
        if (typeof QRCode !== 'undefined') {
            tempContainer = document.createElement('div');
            tempContainer.style.position = 'fixed';
            tempContainer.style.left = '-9999px';
            tempContainer.style.top = '0';
            document.body.appendChild(tempContainer);
            new QRCode(tempContainer, {
                text: currentToken,
                width: 336,
                height: 336,
                colorDark: '#000000',
                colorLight: '#FFFFFF',
                correctLevel: QRCode.CorrectLevel.M
            });
            const hiContrastSource = tempContainer.querySelector('canvas') || tempContainer.querySelector('img');
            if (hiContrastSource) {
                qrSource = hiContrastSource;
            }
        }

        const out = document.createElement('canvas');
        out.width = 520;
        out.height = 610;
        const ctx = out.getContext('2d');

        ctx.fillStyle = '#F8FAFC';
        ctx.fillRect(0, 0, out.width, out.height);

        ctx.fillStyle = '#0F766E';
        ctx.font = 'bold 22px "Plus Jakarta Sans", system-ui, sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText(BRANCH_NAME, out.width / 2, 52);

        ctx.fillStyle = '#3D5754';
        ctx.font = '600 13px "Plus Jakarta Sans", system-ui, sans-serif';
        ctx.fillText('RGP Portal · QR Presensi Resmi Cabang', out.width / 2, 76);

        // White quiet-zone card with pure black-on-white QR modules
        ctx.fillStyle = '#FFFFFF';
        ctx.fillRect(60, 100, 400, 400);
        ctx.imageSmoothingEnabled = false;
        ctx.drawImage(qrSource, 92, 132, 336, 336);

        if (tempContainer) {
            tempContainer.remove();
        }

        ctx.fillStyle = '#0F2E2B';
        ctx.font = 'bold 20px "JetBrains Mono", monospace';
        ctx.fillText(currentToken, out.width / 2, 548);

        ctx.fillStyle = '#3D5754';
        ctx.font = '500 12px "Plus Jakarta Sans", system-ui, sans-serif';
        ctx.fillText('Kode Cabang: ' + BRANCH_CODE, out.width / 2, 574);

        const link = document.createElement('a');
        link.href = out.toDataURL('image/png');
        link.download = 'QR_' + BRANCH_CODE + '_' + currentToken + '.png';
        document.body.appendChild(link);
        link.click();
        link.remove();

        showToast('QR Diunduh', 'Gambar QR_' + BRANCH_CODE + '_' + currentToken + '.png berhasil diunduh.', true);
    }

    document.getElementById('autoRotateInterval').addEventListener('change', function () {
        intervalMinutes = parseInt(this.value, 10) || 0;
        remainingSeconds = intervalMinutes * 60;
        updateCountdownDisplay();
    });

    setInterval(() => {
        const now = new Date();
        const clock = document.getElementById('monitorClock');
        if (clock) {
            clock.textContent = now.toTimeString().slice(0, 8);
        }
        if (intervalMinutes > 0) {
            remainingSeconds -= 1;
            if (remainingSeconds <= 0) {
                rotateMonitorQr();
            } else {
                updateCountdownDisplay();
            }
        }
    }, 1000);

    document.addEventListener('DOMContentLoaded', () => {
        renderMonitorQr(currentToken);
        updateCountdownDisplay();
    });
</script>
@endpush
