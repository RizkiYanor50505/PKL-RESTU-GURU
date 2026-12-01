@extends('absensi.layouts.app')

@section('title', 'Izin & Cuti · '.$lokasi->nama_lokasi)

@section('content')
<div class="space-y-6">

    @component('absensi.admin.partials.branch-bar', [
        'lokasi' => $lokasi,
        'branches' => $branches,
        'isSuperAdmin' => $isSuperAdmin,
        'routeName' => 'admin.izin',
    ])
    @endcomponent

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left (7 cols): Antrean Persetujuan Izin -->
        <section id="leaveApprovalCard" class="lg:col-span-7 sage-card p-6 space-y-5">
            <div class="flex items-center justify-between gap-2 pb-3.5 border-b border-sage-border">
                <div>
                    <h1 class="text-lg font-extrabold text-teal tracking-tight">Antrean Persetujuan Izin</h1>
                    <p class="text-xs text-muted mt-0.5">Pengajuan izin dan cuti karyawan cabang {{ $lokasi->nama_lokasi }}.</p>
                </div>
                <span id="approvalQueueBadge" class="badge-pill {{ $pendingLeaves->isEmpty() ? 'badge-teal-solid' : 'badge-orange-solid' }}">
                    {{ $pendingLeaves->isEmpty() ? 'Semua Selesai' : $pendingLeaves->count().' Menunggu' }}
                </span>
            </div>

            <div id="approvalList" class="space-y-3.5">
                @forelse($pendingLeaves as $leave)
                    <div id="leaveCard-{{ $leave->id }}" class="approval-item sage-subcard p-4 space-y-3.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="text-sm font-bold text-ink">{{ $leave->user->name }}</div>
                                <div class="text-xs text-muted mt-0.5">{{ $leave->user->division }} · {{ $leave->jenis }} ({{ $leave->durationDays() }} Hari)</div>
                            </div>
                            <span class="font-mono text-[11px] text-muted tabular-nums shrink-0">{{ $leave->created_at->timezone(config('attendance.timezone'))->format('d M H:i') }} WIB</span>
                        </div>

                        <div class="font-mono text-[11px] text-muted tabular-nums">{{ $leave->tgl_mulai->translatedFormat('j M Y') }} - {{ $leave->tgl_selesai->translatedFormat('j M Y') }}</div>

                        <p class="text-xs text-ink bg-sage p-3 rounded-xl border border-sage-border leading-relaxed">"{{ $leave->alasan }}"</p>

                        @if($leave->foto_bukti)
                            <a href="{{ route('admin.izin.bukti', $leave) }}" target="_blank" rel="noopener" title="{{ basename($leave->foto_bukti) }}"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-sage-soft border border-teal flex items-center justify-between gap-3 text-xs hover:bg-sage transition-colors duration-200 min-w-0">
                                <span class="min-w-0 flex-1 font-bold text-teal truncate">{{ basename($leave->foto_bukti) }}</span>
                                <span class="font-mono text-teal shrink-0">Buka</span>
                            </a>
                        @endif

                        <div class="leave-actions grid grid-cols-2 gap-2.5 pt-1">
                            <button type="button" onclick="decideLeave({{ $leave->id }}, true)" class="btn-cta-teal w-full !min-h-[38px] !py-1.5 text-xs">
                                <span>Setujui (ACC)</span>
                            </button>
                            <button type="button" onclick="decideLeave({{ $leave->id }}, false)" class="btn-cta-orange w-full !min-h-[38px] !py-1.5 text-xs">
                                <span>Tolak</span>
                            </button>
                        </div>
                    </div>
                @empty
                    <div id="approvalEmpty" class="sage-subcard p-5 text-xs font-semibold text-teal text-center">Tidak ada pengajuan izin yang menunggu keputusan di cabang ini.</div>
                @endforelse
            </div>
        </section>

        <!-- Right (5 cols): Input Cuti Langsung -->
        <section id="managementLeaveCard" class="lg:col-span-5 sage-card p-6 space-y-5">
            <div class="pb-3.5 border-b border-sage-border">
                <h2 id="managementLeaveTitle" class="text-lg font-extrabold text-teal tracking-tight">Input Cuti Langsung</h2>
                <p class="text-xs text-muted mt-0.5">Otomatis menandai presensi karyawan berstatus Cuti selama rentang tanggal.</p>
            </div>

            <form id="formInputCuti" method="POST" action="{{ route('admin.cuti.store') }}" enctype="multipart/form-data" aria-labelledby="managementLeaveTitle" class="space-y-4">
                @csrf
                <div class="space-y-1">
                    <label for="cutiUserId" class="block text-xs font-bold text-ink">Pilih Karyawan <span aria-hidden="true">*</span></label>
                    <select id="cutiUserId" name="user_id" required data-error="cutiUserError" class="haptic-input h-10 text-xs font-semibold py-0">
                        <option value="">-- Pilih Karyawan {{ $lokasi->nama_lokasi }} --</option>
                        @foreach($branchEmployees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->nik }})</option>
                        @endforeach
                    </select>
                    <p id="cutiUserError" class="hidden text-[11px] font-semibold text-orange-strong">Error: Pilih karyawan terlebih dahulu.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1">
                        <label for="cutiTglMulai" class="block text-xs font-bold text-ink">Tanggal Mulai <span aria-hidden="true">*</span></label>
                        <input type="date" id="cutiTglMulai" name="tgl_mulai" required value="{{ now(config('attendance.timezone'))->toDateString() }}" class="haptic-input h-10 text-xs">
                    </div>
                    <div class="space-y-1">
                        <label for="cutiTglSelesai" class="block text-xs font-bold text-ink">Tanggal Selesai <span aria-hidden="true">*</span></label>
                        <input type="date" id="cutiTglSelesai" name="tgl_selesai" required value="{{ now(config('attendance.timezone'))->toDateString() }}" class="haptic-input h-10 text-xs">
                    </div>
                </div>

                <div class="space-y-1">
                    <label for="cutiAlasan" class="block text-xs font-bold text-ink">Keterangan / Alasan Cuti <span aria-hidden="true">*</span></label>
                    <textarea id="cutiAlasan" name="alasan" rows="2" required data-error="cutiAlasanError"
                              placeholder="Misal: Cuti tahunan disetujui sesuai surat permohonan."
                              class="haptic-textarea text-xs"></textarea>
                    <p id="cutiAlasanError" class="hidden text-[11px] font-semibold text-orange-strong">Error: Masukkan keterangan cuti.</p>
                </div>

                <div class="space-y-1">
                    <label for="cutiFotoBukti" class="block text-xs font-bold text-ink">Foto / Dokumen Surat Cuti (JPG, PNG, PDF)</label>
                    <input type="file" id="cutiFotoBukti" name="foto_bukti" accept=".jpg,.jpeg,.png,.pdf"
                           class="w-full text-xs text-muted file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border file:border-teal file:bg-sage-soft file:text-xs file:font-bold file:text-teal hover:file:bg-sage cursor-pointer">
                </div>

                <button type="submit" id="btnSubmitCuti" class="btn-cta-orange w-full text-xs sm:text-sm">
                    <span id="btnSubmitCutiLabel">Simpan Cuti &amp; Tandai Presensi</span>
                </button>
            </form>
        </section>

    </div>

</div>
@endsection

@push('scripts')
<script>
    window.HADIR_ADMIN_CONFIG = {
        lokasiId: {{ (int) $lokasi->id }},
        managementLeaveUrl: @json(route('admin.cuti.store')),
        leaveDecideUrl: @json(route('admin.izin.decide', ['izin' => '__ID__'])),
        csrfToken: @json(csrf_token())
    };
</script>
<script src="{{ asset('js/admin-dashboard.js') }}?v={{ time() }}"></script>
@endpush
