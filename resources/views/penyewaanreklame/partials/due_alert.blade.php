@if ($dueAlerts->isNotEmpty())
    <div id="sipr-due-toast"
         class="fixed bottom-4 right-4 z-50 hidden w-[calc(100%-2rem)] max-w-sm rounded-2xl border border-amber-300 bg-obsidian p-4 text-white shadow-2xl">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-amber-400/20 text-amber-300">
                    <i class="ph-fill ph-bell-ringing text-base"></i>
                </span>
                <div>
                    <div class="text-xs font-bold uppercase tracking-wide text-amber-300">
                        Pengingat Jatuh Tempo ({{ $dueAlerts->count() }})
                    </div>
                    <div class="text-[11px] text-white/70">Kontrak &le; 14 hari / lewat masa sewa</div>
                </div>
            </div>
            <button type="button" onclick="window.siprHideDueToast()"
                    class="rounded-lg p-1 text-white/60 transition hover:bg-white/10 hover:text-white"
                    title="Tutup sementara">
                <i class="ph ph-x text-base"></i>
            </button>
        </div>

        <div class="mt-3 max-h-44 space-y-2 overflow-y-auto pr-1">
            @foreach ($dueAlerts->take(4) as $alertKontrak)
                @php
                    $sisaAlert = (int) now()->startOfDay()->diffInDays($alertKontrak->tgl_berakhir, false);
                @endphp
                <a href="{{ route('penyewaanreklame.kontrak.show', $alertKontrak) }}"
                   class="block rounded-xl border border-white/10 bg-white/[0.06] p-2.5 text-xs transition hover:bg-white/[0.12]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-mono font-bold text-white">{{ $alertKontrak->titikReklame->kode_titik ?? '-' }}</span>
                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $sisaAlert <= 0 ? 'bg-rose-500/25 text-rose-200' : 'bg-amber-500/25 text-amber-200' }}">
                            {{ $sisaAlert <= 0 ? 'Lewat ' . abs($sisaAlert) . ' hr' : 'Sisa ' . $sisaAlert . ' hr' }}
                        </span>
                    </div>
                    <div class="mt-0.5 truncate text-white/80">{{ $alertKontrak->klien->nama_klien ?? '-' }}</div>
                </a>
            @endforeach
        </div>

        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-white/10 pt-3">
            <button type="button" onclick="window.siprPlayDueChime(true)"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-500 px-3 py-1.5 text-[11px] font-bold text-slate-950 transition hover:bg-emerald-400">
                <i class="ph-fill ph-speaker-high text-sm"></i>
                Bunyikan Alarm
            </button>
            <button type="button" id="sipr-mute-btn" onclick="window.siprToggleMute()"
                    class="rounded-lg border border-white/20 px-2.5 py-1.5 text-[11px] font-medium text-white/80 transition hover:bg-white/10">
                Suara: Aktif
            </button>
        </div>
    </div>

    <script>
        (function () {
            const toast = document.getElementById('sipr-due-toast');
            const muteBtn = document.getElementById('sipr-mute-btn');
            const STORAGE_HIDE_KEY = 'sipr_due_hidden';
            const STORAGE_MUTE_KEY = 'sipr_due_muted';
            const STORAGE_PLAYED_KEY = 'sipr_due_chime_played';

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

            window.siprToggleMute = function () {
                const currentlyMuted = localStorage.getItem(STORAGE_MUTE_KEY) === '1';
                localStorage.setItem(STORAGE_MUTE_KEY, currentlyMuted ? '0' : '1');
                updateMuteLabel();
                if (currentlyMuted) window.siprPlayDueChime(true);
            };

            document.addEventListener('DOMContentLoaded', function () {
                updateMuteLabel();
                if (toast && sessionStorage.getItem(STORAGE_HIDE_KEY) !== '1') {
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
