@extends('absensi.layouts.app')

@section('title', 'Pengajuan Izin & Cuti')

@section('content')
<div class="space-y-6">

    <!-- Top Quota Strip (4 Soft Sage Cards with #0F766E Inline SVG Icon Boxes) -->
    <section aria-label="Ringkasan Kuota Izin" class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="sage-card p-5 flex flex-col justify-between gap-2">
            <div class="flex items-start justify-between gap-2">
                <span class="text-xs font-bold text-ink leading-snug">Sisa Cuti Tahunan</span>
                <span class="stat-icon-box" aria-hidden="true">
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 13h18"/></svg>
                </span>
            </div>
            <div class="mt-1 flex items-baseline gap-1.5">
                <span class="text-3xl font-extrabold font-mono text-teal tabular-nums">{{ $remainingAnnualLeave }}</span>
                <span class="text-xs font-semibold text-muted">/ {{ $annualQuota }} hari</span>
            </div>
            <div class="text-[11px] font-bold text-teal">Aktif s/d 31 Des {{ now()->year }}</div>
        </div>

        <div class="sage-card p-5 flex flex-col justify-between gap-2">
            <div class="flex items-start justify-between gap-2">
                <span class="text-xs font-bold text-ink leading-snug">Menunggu Review</span>
                <span class="stat-icon-box !bg-orange" aria-hidden="true">
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 2h14M5 22h14M7 2v4.5a5 5 0 0 0 5 5 5 5 0 0 0 5-5V2M7 22v-4.5a5 5 0 0 1 5-5 5 5 0 0 1 5 5V22"/></svg>
                </span>
            </div>
            <div class="mt-1 flex items-baseline gap-1.5">
                <span id="pendingCountValue" class="text-3xl font-extrabold font-mono text-teal tabular-nums">{{ $pendingCount }}</span>
                <span class="text-xs font-semibold text-muted">berkas</span>
            </div>
            <div class="text-[11px] font-bold text-orange-text">SLA Keputusan ≤ 4 Jam</div>
        </div>

        <div class="sage-card p-5 flex flex-col justify-between gap-2">
            <div class="flex items-start justify-between gap-2">
                <span class="text-xs font-bold text-ink leading-snug">Telah Disetujui</span>
                <span class="stat-icon-box" aria-hidden="true">
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2 4-4"/></svg>
                </span>
            </div>
            <div class="mt-1 flex items-baseline gap-1.5">
                @php($lastApproved = $requests->firstWhere('status_izin', 'disetujui'))
                <span class="text-3xl font-extrabold font-mono text-teal tabular-nums">{{ $approvedCount }}</span>
                <span class="text-xs font-semibold text-muted">permohonan</span>
            </div>
            <div class="text-[11px] font-bold text-teal">{{ $lastApproved ? $lastApproved->tgl_mulai->translatedFormat('j M').' · '.$lastApproved->jenis : 'Belum ada' }}</div>
        </div>

        <div class="sage-card p-5 flex flex-col justify-between gap-2">
            <div class="flex items-start justify-between gap-2">
                <span class="text-xs font-bold text-ink leading-snug">Permohonan Ditolak</span>
                <span class="stat-icon-box" aria-hidden="true">
                    <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M15 9l-6 6M9 9l6 6"/></svg>
                </span>
            </div>
            <div class="mt-1 flex items-baseline gap-1.5">
                @php($lastRejected = $requests->firstWhere('status_izin', 'ditolak'))
                <span class="text-3xl font-extrabold font-mono text-teal tabular-nums">{{ $rejectedCount }}</span>
                <span class="text-xs font-semibold text-muted">permohonan</span>
            </div>
            <div class="text-[11px] font-bold text-teal">{{ $lastRejected ? $lastRejected->tgl_mulai->translatedFormat('j M').' · '.$lastRejected->jenis : 'Belum ada' }}</div>
        </div>
    </section>

    <!-- Mobile Tab Switcher (<1024px) -->
    <div class="lg:hidden filter-pill-group grid grid-cols-2 gap-1">
        <button type="button" id="tabFormBtn" onclick="switchIzinTab('form')" class="island-link active justify-center">
            <span>Formulir Baru</span>
        </button>
        <button type="button" id="tabListBtn" onclick="switchIzinTab('list')" class="island-link justify-center">
            <span>Riwayat Status ({{ $requests->count() }})</span>
        </button>
    </div>

    <!-- Main 2-Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left (7 cols): Unified Soft Sage Leave Request Form -->
        <section id="sectionForm" class="lg:col-span-7 sage-card p-6 sm:p-8 space-y-6">
            <div class="pb-5 border-b border-sage-border">
                <span class="eyebrow-tag">Administrasi Kehadiran</span>
                <h1 class="text-2xl font-extrabold text-teal tracking-tight mt-2">Formulir Pengajuan Izin &amp; Cuti</h1>
                <p class="text-xs sm:text-[13px] text-muted mt-1 leading-relaxed">
                    Pilih kategori izin, rentang tanggal, serta unggah dokumen pendukung untuk diverifikasi oleh Manajemen.
                </p>
            </div>

            <form id="leaveForm" onsubmit="submitLeaveForm(event)" class="space-y-6">

                <!-- Kategori Izin -->
                <fieldset>
                    <legend class="block text-xs font-bold text-ink mb-3">Kategori Permohonan</legend>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <label class="leave-type-card sage-subcard p-4 flex items-start justify-between gap-3 cursor-pointer ring-2 ring-teal bg-[#F8FBFA] transition-all duration-200" onclick="selectType(this, 'Sakit')">
                            <input type="radio" name="jenis" value="Sakit" checked class="sr-only">
                            <div>
                                <span class="block text-sm font-bold text-ink">Izin Sakit</span>
                                <span class="block text-xs text-muted mt-1">Wajib lampirkan surat dokter</span>
                            </div>
                            <span class="w-8 h-8 rounded-lg bg-teal text-white flex items-center justify-center shrink-0">
                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M12 9v6M9 12h6"/></svg>
                            </span>
                        </label>

                        <label class="leave-type-card sage-subcard p-4 flex items-start justify-between gap-3 cursor-pointer hover:border-teal transition-all duration-200" onclick="selectType(this, 'Izin Khusus')">
                            <input type="radio" name="jenis" value="Izin Khusus" class="sr-only">
                            <div>
                                <span class="block text-sm font-bold text-ink">Izin Khusus</span>
                                <span class="block text-xs text-muted mt-1">Urusan keluarga / akademik</span>
                            </div>
                            <span class="w-8 h-8 rounded-lg bg-sage border border-sage-border text-teal flex items-center justify-center shrink-0">
                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 20a8 8 0 0 1 16 0"/></svg>
                            </span>
                        </label>

                        <label class="leave-type-card sage-subcard p-4 flex items-start justify-between gap-3 cursor-pointer hover:border-teal transition-all duration-200" onclick="selectType(this, 'Cuti Tahunan')">
                            <input type="radio" name="jenis" value="Cuti Tahunan" class="sr-only">
                            <div>
                                <span class="block text-sm font-bold text-ink">Cuti Tahunan</span>
                                <span class="block text-xs text-muted mt-1">Memotong kuota (Sisa {{ $remainingAnnualLeave }} hari)</span>
                            </div>
                            <span class="w-8 h-8 rounded-lg bg-sage border border-sage-border text-teal flex items-center justify-center shrink-0">
                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                            </span>
                        </label>

                        <label class="leave-type-card sage-subcard p-4 flex items-start justify-between gap-3 cursor-pointer hover:border-teal transition-all duration-200" onclick="selectType(this, 'Izin Terlambat')">
                            <input type="radio" name="jenis" value="Izin Terlambat" class="sr-only">
                            <div>
                                <span class="block text-sm font-bold text-ink">Izin Terlambat</span>
                                <span class="block text-xs text-muted mt-1">Kendala darurat perjalanan</span>
                            </div>
                            <span class="w-8 h-8 rounded-lg bg-sage border border-sage-border text-orange flex items-center justify-center shrink-0">
                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                            </span>
                        </label>
                    </div>
                </fieldset>

                <!-- Periode Tanggal -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label for="leaveStartDate" class="block text-xs font-bold text-ink">Tanggal Mulai</label>
                        <input type="date" id="leaveStartDate" name="tgl_mulai" required value="{{ now()->toDateString() }}" class="haptic-input font-mono tabular-nums">
                    </div>
                    <div class="space-y-2">
                        <label for="leaveEndDate" class="block text-xs font-bold text-ink">Tanggal Selesai</label>
                        <input type="date" id="leaveEndDate" name="tgl_selesai" required value="{{ now()->toDateString() }}" class="haptic-input font-mono tabular-nums">
                    </div>
                </div>

                <!-- Conditional Field: Jam Estimasi Tiba -->
                <div id="fieldJamTiba" class="hidden sage-subcard p-4 space-y-2">
                    <label for="leaveArrivalTime" class="block text-xs font-bold text-ink">Estimasi Jam Tiba di Kantor</label>
                    <input type="time" id="leaveArrivalTime" name="jam_tiba" value="09:15" class="haptic-input font-mono max-w-xs tabular-nums">
                </div>

                <!-- Alasan -->
                <div class="space-y-2">
                    <label for="leaveReasonInput" class="block text-xs font-bold text-ink">Alasan &amp; Keterangan Lengkap</label>
                    <textarea id="leaveReasonInput" name="alasan" rows="3" required
                              placeholder="Jelaskan alasan pengajuan secara spesifik..."
                              class="haptic-textarea"></textarea>
                </div>

                <!-- Recessed Sage Upload Dropzone Card -->
                <div class="space-y-2.5">
                    <label for="fotoBuktiInput" class="block text-xs font-bold text-ink">Lampiran Dokumen Bukti</label>
                    <div class="bg-sage-recessed border border-dashed border-teal/45 hover:border-teal rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-colors duration-200">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <span class="stat-icon-box !w-10 !h-10" aria-hidden="true">
                                <svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            </span>
                            <div class="min-w-0">
                                <div id="fileNameTxt" class="text-sm font-bold text-ink truncate">Belum ada berkas dipilih</div>
                                <p id="fileConstraintHelp" class="text-xs text-muted mt-0.5">Format JPG, PNG, atau PDF · Maksimal 2 MB</p>
                            </div>
                        </div>
                        <div class="shrink-0">
                            <input type="file" id="fotoBuktiInput" name="foto_bukti" accept="image/*,.pdf" aria-describedby="fileConstraintHelp" class="sr-only" onchange="previewUpload(event)">
                            <button type="button" onclick="triggerFileInput()" class="btn-cta-secondary !min-h-[40px] !py-2 !px-4 text-xs w-full sm:w-auto">
                                <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                                <span>Pilih Berkas</span>
                            </button>
                        </div>
                    </div>

                    <div id="uploadPreview" class="hidden sage-subcard p-3.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <img id="previewImg" src="" alt="Pratinjau bukti" class="h-12 w-12 rounded-xl object-cover border border-sage-recessedBorder shrink-0">
                            <div class="min-w-0">
                                <div id="previewFileName" class="text-xs font-bold text-ink truncate">surat_dokter.jpg</div>
                                <div class="text-[11px] font-bold text-teal mt-0.5">Siap dilampirkan</div>
                            </div>
                        </div>
                        <button type="button" onclick="triggerFileInput()" class="text-xs font-bold text-teal hover:underline shrink-0">
                            Ganti
                        </button>
                    </div>
                </div>

                <div class="pt-3 border-t border-sage-border flex flex-wrap items-center justify-end gap-3">
                    <button type="submit" class="btn-cta-orange w-full sm:w-auto">
                        <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        <span>Kirim Permohonan Izin</span>
                    </button>
                </div>
            </form>
        </section>

        <!-- Right (5 cols): Status History Rail -->
        <aside id="sectionList" class="hidden lg:block lg:col-span-5 sage-card p-6 sm:p-7 space-y-5">
            <div class="flex items-center justify-between gap-2 pb-4 border-b border-sage-border">
                <div>
                    <span class="eyebrow-tag">Log Permohonan</span>
                    <h2 class="text-lg font-extrabold text-teal tracking-tight mt-1.5">Riwayat Status Pengajuan</h2>
                </div>
                <span class="font-mono text-xs font-bold text-teal bg-sage-recessed border border-sage-recessedBorder px-3 py-1 rounded-full tabular-nums">{{ $requests->count() }} Berkas</span>
            </div>

            <div id="leaveHistoryItems" class="space-y-3.5">
                @forelse($requests as $item)
                    @php($badge = match ($item->status_izin) {
                        'disetujui' => ['badge-teal-solid', 'Disetujui', 'text-teal'],
                        'ditolak' => ['badge-orange-solid', 'Ditolak', 'text-orange-strong'],
                        default => ['badge-orange-solid', 'Menunggu HRD', 'text-muted'],
                    })
                    <article class="sage-subcard p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="text-sm font-bold text-ink">{{ $item->jenis }} ({{ $item->durationDays() }} Hari)</span>
                                <div class="font-mono text-xs text-muted mt-0.5 tabular-nums">
                                    {{ $item->tgl_mulai->translatedFormat('j M Y') }}@if($item->durationDays() > 1) - {{ $item->tgl_selesai->translatedFormat('j M Y') }}@endif
                                </div>
                            </div>
                            <span class="badge-pill {{ $badge[0] }}">{{ $badge[1] }}</span>
                        </div>
                        <p class="text-xs text-ink bg-sage p-3 rounded-xl border border-sage-border leading-relaxed">"{{ $item->alasan }}"</p>
                        @if($item->isPending())
                            <div class="flex items-center justify-between gap-3 text-[11px] text-muted font-mono pt-0.5 min-w-0">
                                @if($item->foto_bukti)
                                    <a href="{{ route('karyawan.izin.bukti', $item) }}" target="_blank" rel="noopener" title="{{ basename($item->foto_bukti) }}" class="min-w-0 flex-1 truncate underline text-teal hover:text-teal-deep font-semibold">
                                        {{ basename($item->foto_bukti) }}
                                    </a>
                                @else
                                    <span class="truncate">Tanpa lampiran</span>
                                @endif
                                <span class="tabular-nums shrink-0 whitespace-nowrap">{{ $item->created_at->timezone(config('attendance.timezone'))->format('j M · H:i') }} WIB</span>
                            </div>
                        @else
                            <div class="text-xs font-semibold {{ $badge[2] }}">
                                {{ $badge[1] }} oleh {{ $item->approver?->name ?? 'HRD' }}@if($item->catatan_admin): {{ $item->catatan_admin }}@endif
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="sage-subcard p-5 text-center space-y-1">
                        <p class="text-sm font-bold text-ink">Belum ada pengajuan izin</p>
                        <p class="text-xs text-muted">Kirim permohonan pertama Anda melalui formulir di samping.</p>
                    </div>
                @endforelse
            </div>
        </aside>

    </div>

</div>
@endsection

@push('scripts')
<script>
    let selectedLeaveCategory = 'Sakit';

    function switchIzinTab(tabName) {
        const formSec = document.getElementById('sectionForm');
        const listSec = document.getElementById('sectionList');
        const formBtn = document.getElementById('tabFormBtn');
        const listBtn = document.getElementById('tabListBtn');

        if (tabName === 'form') {
            formSec.classList.remove('hidden');
            listSec.classList.add('hidden');
            formBtn.classList.add('active');
            listBtn.classList.remove('active');
        } else {
            formSec.classList.add('hidden');
            listSec.classList.remove('hidden');
            formBtn.classList.remove('active');
            listBtn.classList.add('active');
        }
    }

    function selectType(element, type) {
        selectedLeaveCategory = type;
        document.querySelectorAll('.leave-type-card').forEach(el => {
            el.className = 'leave-type-card sage-subcard p-4 flex items-start justify-between gap-3 cursor-pointer hover:border-teal transition-all duration-200';
            const iconWrap = el.querySelector(':scope > span:last-child');
            if (iconWrap) iconWrap.className = 'w-8 h-8 rounded-lg bg-sage border border-sage-border text-teal flex items-center justify-center shrink-0';
        });
        element.className = 'leave-type-card sage-subcard p-4 flex items-start justify-between gap-3 cursor-pointer ring-2 ring-teal bg-[#F8FBFA] transition-all duration-200';
        const activeIconWrap = element.querySelector(':scope > span:last-child');
        if (activeIconWrap) activeIconWrap.className = 'w-8 h-8 rounded-lg bg-teal text-white flex items-center justify-center shrink-0';

        const jamTibaField = document.getElementById('fieldJamTiba');
        if (type === 'Izin Terlambat') {
            jamTibaField.classList.remove('hidden');
        } else {
            jamTibaField.classList.add('hidden');
        }
    }

    function triggerFileInput() {
        document.getElementById('fotoBuktiInput').click();
    }

    function previewUpload(event) {
        const file = event.target.files[0];
        if (!file) return;

        document.getElementById('fileNameTxt').textContent = file.name;
        document.getElementById('previewFileName').textContent = file.name;

        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('uploadPreview').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            document.getElementById('uploadPreview').classList.add('hidden');
        }
        showToast('Berkas Terpilih', `Lampiran ${file.name} siap dikirim.`, true);
    }

    async function submitLeaveForm(e) {
        e.preventDefault();
        const form = document.getElementById('leaveForm');
        const submitBtn = form.querySelector('button[type="submit"]');
        const data = new FormData(form);
        data.set('jenis', selectedLeaveCategory);
        if (selectedLeaveCategory !== 'Izin Terlambat') {
            data.delete('jam_tiba');
        }
        const file = document.getElementById('fotoBuktiInput').files[0];
        if (!file) {
            data.delete('foto_bukti');
        }

        submitBtn.disabled = true;
        try {
            const res = await fetch(@json(route('karyawan.izin.store')), {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) },
                body: data,
            });
            const body = await res.json();

            if (!res.ok) {
                const firstError = body.errors ? Object.values(body.errors)[0][0] : null;
                showToast('Gagal Mengirim', firstError || body.message || 'Periksa kembali isian formulir.', false);
                submitBtn.disabled = false;
                return;
            }

            showToast('Permohonan Terkirim', body.message, true);
            setTimeout(() => window.location.reload(), 1100);
        } catch (err) {
            showToast('Kesalahan Jaringan', 'Tidak dapat menghubungi server.', false);
            submitBtn.disabled = false;
        }
    }
</script>
@endpush
