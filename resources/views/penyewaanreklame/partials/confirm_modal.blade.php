{{-- Modal Konfirmasi Global di Tengah Layar (menggantikan window.confirm bawaan browser) --}}
<div id="siprConfirmModal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="siprConfirmTitle"
     aria-describedby="siprConfirmMessage"
     class="fixed inset-0 z-[1250] hidden items-center justify-center bg-ink/55 p-4 backdrop-blur-sm">
    <div class="w-full max-w-md rounded-2xl border border-sage-cardBorder bg-sage p-6 shadow-2xl">
        <div class="flex items-start gap-3.5">
            <span id="siprConfirmIconWrap"
                  class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-orange text-white shadow-sm">
                <i id="siprConfirmIcon" class="ph ph-warning text-xl"></i>
            </span>
            <div class="min-w-0 flex-1">
                <h2 id="siprConfirmTitle" class="text-base font-extrabold tracking-tight text-ink">
                    Konfirmasi Tindakan
                </h2>
                <p id="siprConfirmMessage" class="mt-1.5 text-sm leading-relaxed text-muted">
                    Apakah Anda yakin ingin melanjutkan?
                </p>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-2.5">
            <button type="button" id="siprConfirmCancel"
                    class="btn-secondary px-5 text-xs" style="min-height: 40px;">
                Batal
            </button>
            <button type="button" id="siprConfirmOk"
                    class="btn-cta px-5 text-xs" style="min-height: 40px;">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('siprConfirmModal');
        const titleEl = document.getElementById('siprConfirmTitle');
        const msgEl = document.getElementById('siprConfirmMessage');
        const iconWrap = document.getElementById('siprConfirmIconWrap');
        const iconEl = document.getElementById('siprConfirmIcon');
        const cancelBtn = document.getElementById('siprConfirmCancel');
        const okBtn = document.getElementById('siprConfirmOk');
        let pendingCallback = null;

        function closeModal() {
            if (!modal || modal.classList.contains('hidden')) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
            pendingCallback = null;
        }

        function openModal(message, onConfirm, options = {}) {
            if (!modal) {
                if (typeof onConfirm === 'function') onConfirm();
                return;
            }

            const tone = options.tone === 'teal' ? 'teal' : 'orange';
            titleEl.textContent = options.title || 'Konfirmasi Tindakan';
            msgEl.textContent = message || 'Apakah Anda yakin ingin melanjutkan?';
            okBtn.textContent = options.okLabel || 'Ya, Lanjutkan';

            if (tone === 'teal') {
                iconWrap.className = 'flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-teal text-white shadow-sm';
                iconEl.className = 'ph ph-check-circle text-xl';
                okBtn.className = 'btn-teal px-5 text-xs';
            } else {
                iconWrap.className = 'flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-orange text-white shadow-sm';
                iconEl.className = 'ph ph-warning text-xl';
                okBtn.className = 'btn-cta px-5 text-xs';
            }

            pendingCallback = typeof onConfirm === 'function' ? onConfirm : null;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
            cancelBtn.focus();
        }

        window.siprConfirm = openModal;

        cancelBtn?.addEventListener('click', closeModal);
        modal?.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
        okBtn?.addEventListener('click', () => {
            const cb = pendingCallback;
            closeModal();
            if (cb) cb();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) return;
            const message = form.dataset.confirm;
            if (!message) return;

            e.preventDefault();
            openModal(
                message,
                () => HTMLFormElement.prototype.submit.call(form),
                {
                    title: form.dataset.confirmTitle || 'Konfirmasi Tindakan',
                    okLabel: form.dataset.confirmOk || 'Ya, Lanjutkan',
                    tone: form.dataset.confirmTone || 'orange',
                }
            );
        });
    })();
</script>
