@if ($dueAlerts->isNotEmpty())
    <div id="sipr-due-toast"
         class="fixed bottom-24 right-4 z-[1070] hidden w-[calc(100%-2rem)] max-w-sm rounded-2xl border border-teal-active/40 bg-ink p-4 text-white shadow-xl lg:bottom-4">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-orange text-white">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </span>
                <div>
                    <div class="text-xs font-bold uppercase tracking-wide text-[#FED7AA]">
                        Pengingat Jatuh Tempo ({{ $dueAlerts->count() }})
                    </div>
                    <div class="text-[11px] text-[#CCFBF1]">Kontrak &le; 14 hari / lewat masa sewa</div>
                </div>
            </div>
            <button type="button" onclick="window.siprHideDueToast()"
                    class="rounded-full p-1 text-white/70 transition hover:bg-white/10 hover:text-white"
                    title="Tutup sementara">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="mt-3 max-h-44 space-y-2 overflow-y-auto pr-1">
            @php
                $canManageAlert = \App\Support\PenyewaanReklame\ReklameAccess::canManage(request());
            @endphp
            @foreach ($dueAlerts->take(4) as $alertKontrak)
                @php
                    $sisaAlert = (int) now()->startOfDay()->diffInDays($alertKontrak->tgl_berakhir, false);
                @endphp
                @if ($canManageAlert)
                    <a href="{{ route('penyewaanreklame.kontrak.show', $alertKontrak) }}"
                       class="block rounded-xl border border-white/10 bg-teal/35 p-2.5 text-xs transition hover:bg-teal/55">
                @else
                    <div class="block rounded-xl border border-white/10 bg-teal/35 p-2.5 text-xs">
                @endif
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono font-bold text-white tabular-nums">{{ $alertKontrak->titikReklame->kode_titik ?? '-' }}</span>
                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold tabular-nums {{ $sisaAlert <= 0 ? 'bg-orange text-white' : 'bg-teal-active text-white' }}">
                            {{ $sisaAlert <= 0 ? 'Lewat ' . abs($sisaAlert) . ' hr' : 'Sisa ' . $sisaAlert . ' hr' }}
                        </span>
                    </div>
                    <div class="mt-0.5 truncate text-[#EAF0EE]">{{ $alertKontrak->klien->nama_klien ?? '-' }}</div>
                @if ($canManageAlert)
                    </a>
                @else
                    </div>
                @endif
            @endforeach
        </div>

        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-white/10 pt-3">
            <button type="button" onclick="window.siprPlayDueChime(true)"
                    class="inline-flex items-center gap-1.5 rounded-full bg-orange px-3.5 py-1.5 text-[11px] font-bold text-white transition hover:bg-orange-hover">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zM15.54 8.46a5 5 0 010 7.07"/>
                </svg>
                Bunyikan Alarm
            </button>
            <div class="flex items-center gap-1.5">
                <button type="button" onclick="window.siprDismissToday()"
                        class="rounded-full border border-white/25 px-2.5 py-1.5 text-[11px] font-medium text-white/80 transition hover:bg-white/10 hover:text-white"
                        title="Jangan tampilkan otomatis lagi hari ini">
                    Tutup Hari Ini
                </button>
                <button type="button" id="sipr-mute-btn" onclick="window.siprToggleMute()"
                        class="rounded-full border border-white/25 px-2.5 py-1.5 text-[11px] font-medium text-[#CCFBF1] transition hover:bg-white/10">
                    Suara: Aktif
                </button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const toast = document.getElementById('sipr-due-toast');
            const muteBtn = document.getElementById('sipr-mute-btn');
            const STORAGE_HIDE_KEY = 'sipr_due_hidden';
            const STORAGE_HIDE_DATE_KEY = 'sipr_due_hidden_date';
            const STORAGE_MUTE_KEY = 'sipr_due_muted';
            const STORAGE_PLAYED_KEY = 'sipr_due_chime_played';
            const TODAY_KEY = new Date().toISOString().slice(0, 10);
            const AUTO_OPEN_PAGE = @json(request()->routeIs('penyewaanreklame.dashboard'));

            function updateMuteLabel() {
                if (!muteBtn) return;
                const muted = localStorage.getItem(STORAGE_MUTE_KEY) === '1';
                muteBtn.textContent = muted ? 'Suara: Bisu' : 'Suara: Aktif';
            }

            window.siprPlayDueChime = function (force) {
                if (!force && localStorage.getItem(STORAGE_MUTE_KEY) === '1') return;
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;

                try {
                    const ctx = new AudioCtx();
                    if (ctx.state === 'suspended') {
                        ctx.resume().catch(() => {});
                    }
                    const notes = [880, 1108.73, 1318.51];
                    const now = ctx.currentTime;
                    notes.forEach((freq, idx) => {
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.type = 'triangle';
                        osc.frequency.setValueAtTime(freq, now + idx * 0.14);
                        gain.gain.setValueAtTime(0.0001, now + idx * 0.14);
                        gain.gain.exponentialRampToValueAtTime(0.14, now + idx * 0.14 + 0.02);
                        gain.gain.exponentialRampToValueAtTime(0.0001, now + idx * 0.14 + 0.35);
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.start(now + idx * 0.14);
                        osc.stop(now + idx * 0.14 + 0.38);
                    });
                } catch (_) {}
            };

            window.siprShowDueToast = function (playSound) {
                if (!toast) return;
                sessionStorage.removeItem(STORAGE_HIDE_KEY);
                toast.classList.remove('hidden');
                if (playSound) window.siprPlayDueChime(true);
            };

            window.siprHideDueToast = function () {
                if (!toast) return;
                sessionStorage.setItem(STORAGE_HIDE_KEY, '1');
                toast.classList.add('hidden');
            };

            window.siprDismissToday = function () {
                if (!toast) return;
                localStorage.setItem(STORAGE_HIDE_DATE_KEY, TODAY_KEY);
                sessionStorage.setItem(STORAGE_HIDE_KEY, '1');
                toast.classList.add('hidden');
            };

            window.siprToggleMute = function () {
                const currentlyMuted = localStorage.getItem(STORAGE_MUTE_KEY) === '1';
                localStorage.setItem(STORAGE_MUTE_KEY, currentlyMuted ? '0' : '1');
                updateMuteLabel();
                if (currentlyMuted) window.siprPlayDueChime(true);
            };

            document.addEventListener('DOMContentLoaded', function () {
                updateMuteLabel();
                const hiddenSession = sessionStorage.getItem(STORAGE_HIDE_KEY) === '1';
                const hiddenToday = localStorage.getItem(STORAGE_HIDE_DATE_KEY) === TODAY_KEY;
                if (toast && AUTO_OPEN_PAGE && !hiddenSession && !hiddenToday) {
                    toast.classList.remove('hidden');
                }

                if (sessionStorage.getItem(STORAGE_PLAYED_KEY) !== '1' && localStorage.getItem(STORAGE_MUTE_KEY) !== '1') {
                    const tryAutoChime = () => {
                        if (sessionStorage.getItem(STORAGE_PLAYED_KEY) === '1') return;
                        sessionStorage.setItem(STORAGE_PLAYED_KEY, '1');
                        window.siprPlayDueChime(false);
                        document.removeEventListener('pointerdown', tryAutoChime);
                        document.removeEventListener('keydown', tryAutoChime);
                    };

                    try {
                        const AudioCtx = window.AudioContext || window.webkitAudioContext;
                        if (AudioCtx) {
                            const probe = new AudioCtx();
                            if (probe.state === 'running') {
                                probe.close().catch(() => {});
                                tryAutoChime();
                            } else {
                                probe.close().catch(() => {});
                                document.addEventListener('pointerdown', tryAutoChime, { once: true });
                                document.addEventListener('keydown', tryAutoChime, { once: true });
                            }
                        }
                    } catch (_) {}
                }
            });
        })();
    </script>
@endif
