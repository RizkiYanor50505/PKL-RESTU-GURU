<!DOCTYPE html>
<html lang="id" class="h-full bg-[#CBD5D1] antialiased" data-type="software" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="page-type" content="software">
    <meta name="site-kind" content="software">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chatbot WA — WhatsApp Gateway &amp; Bot Platform</title>

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
                    },
                    colors: {
                        canvas: '#CBD5D1',
                        sage: {
                            DEFAULT: '#EAF0EE',
                            cardBorder: '#F5F9F8',
                            border: '#D2DFDB',
                            recessed: '#F3F7F6',
                            recessedBorder: '#D2DFDB',
                            soft: '#E6EFEA',
                            track: '#CBD5D1',
                        },
                        teal: {
                            DEFAULT: '#0F766E',
                            deep: '#115E59',
                            active: '#14B8A6',
                        },
                        orange: {
                            DEFAULT: '#F97316',
                            hover: '#EA580C',
                            text: '#9A3412',
                        },
                        ink: '#0F2E2B',
                        muted: '#3D5754',
                        brand: {
                            50: '#E6EFEA',
                            100: '#CCFBF1',
                            500: '#14B8A6',
                            600: '#0F766E',
                            700: '#115E59',
                        },
                        neutral: {
                            850: '#115E59',
                            900: '#0F2E2B',
                            950: '#081C1A',
                        }
                    },
                    boxShadow: {
                        'subtle': '0 1px 2px rgba(15, 46, 43, 0.05)',
                        'card': '0 1px 3px rgba(15, 46, 43, 0.08), 0 6px 16px -6px rgba(15, 46, 43, 0.07)',
                        'elevated': '0 8px 24px -6px rgba(15, 46, 43, 0.14)',
                    }
                }
            }
        };
    </script>

    <!-- Alpine.js for React-like Instant SPA Reactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        function dashboardApp() {
            const urlParams = new URLSearchParams(window.location.search);
            const serverTab = '{{ in_array($activeTab, ['media', 'poll', 'messaging']) ? 'chat' : $activeTab }}';
            const initialTab = urlParams.get('tab') || serverTab || 'overview';

            return {
                tab: initialTab,
                init() {
                    this.$watch('tab', (val) => {
                        const url = new URL(window.location.href);
                        url.searchParams.set('tab', val);
                        window.history.replaceState(null, '', url.toString());
                        if (val === 'chat') {
                            this.$nextTick(() => this.scrollToBottom());
                        }
                    });

                    // Auto scroll saat pertama kali buka halaman jika sedang di tab chat
                    if (this.tab === 'chat') {
                        this.$nextTick(() => this.scrollToBottom());
                    }
                },
                scrollToBottom(smooth = false) {
                    const el = document.getElementById('chat-stream');
                    if (el) {
                        el.scrollTo({
                            top: el.scrollHeight,
                            behavior: smooth ? 'smooth' : 'auto'
                        });
                    }
                },
                messagingMode: 'compose',
                composerType: '{{ $activeTab === 'poll' ? 'poll' : ($activeTab === 'media' ? 'image' : 'text') }}',
                recipientType: 'private',
                recipientPhone: '{{ $selectedPhone ?: '' }}',
                selectedChat: '{{ $selectedPhone }}',
                quickReplyText: '',
                setQuickReply(text) {
                    this.quickReplyText = text;
                    this.$nextTick(() => {
                        const el = document.getElementById('chat-reply-input');
                        if (el) el.focus();
                    });
                },
                curlModal: false,
                curlCopied: false,
                toast: null,
                liveChatMessages: @json($chatMessagesFormatted ?? []),
                showToast(msg, type = 'success') {
                    this.toast = { msg, type };
                    setTimeout(() => { this.toast = null; }, 4000);
                },
                formatPhoneInput() {
                    if (this.recipientType === 'private' && this.recipientPhone) {
                        let p = this.recipientPhone.replace(/[^\d+]/g, '');
                        if (p.startsWith('+62')) p = '62' + p.substring(3);
                        else if (p.startsWith('08')) p = '62' + p.substring(1);
                        this.recipientPhone = p;
                    }
                },
                cleanPhonePreview() {
                    let p = (this.recipientPhone || '').replace(/[^0-9]/g, '');
                    if (p.startsWith('08')) p = '62' + p.substring(1);
                    return p ? p + '@s.whatsapp.net' : '';
                },
                pollLiveChat() {
                    if (!this.selectedChat || this.tab !== 'chat') return;
                    fetch('/chatbotwa/chat/messages?phone=' + encodeURIComponent(this.selectedChat))
                        .then(res => res.json())
                        .then(data => {
                            if (data && data.messages) {
                                const prevCount = this.liveChatMessages.length;
                                this.liveChatMessages = data.messages;
                                if (data.messages.length > prevCount) {
                                    this.$nextTick(() => this.scrollToBottom(true));
                                }
                            }
                        })
                        .catch(() => {});
                },
                getCurlCommand() {
                    const base = 'http://localhost:3000';
                    const p = this.recipientPhone || '628xxxxxxxxxx';
                    if (this.messagingMode === 'act') {
                        return `curl -X POST ${base}/message/MESSAGE_ID/reaction \\\n  -u user1:pass1 \\\n  -H "Content-Type: application/json" \\\n  -d '{"phone": "${p}", "emoji": "ðŸ‘"}'`;
                    }
                    switch(this.composerType) {
                        case 'text':
                            return `curl -X POST ${base}/send/message \\\n  -u user1:pass1 \\\n  -H "Content-Type: application/json" \\\n  -d '{"phone": "${p}", "message": "Halo dari GOWA!"}'`;
                        case 'image':
                            return `curl -X POST ${base}/send/image \\\n  -u user1:pass1 \\\n  -F "phone=${p}" \\\n  -F "image=@photo.jpg" \\\n  -F "caption=Keterangan gambar"`;
                        case 'video':
                            return `curl -X POST ${base}/send/video \\\n  -u user1:pass1 \\\n  -F "phone=${p}" \\\n  -F "video=@video.mp4" \\\n  -F "caption=Keterangan video"`;
                        case 'file':
                            return `curl -X POST ${base}/send/file \\\n  -u user1:pass1 \\\n  -F "phone=${p}" \\\n  -F "file=@dokumen.pdf"`;
                        case 'audio':
                            return `curl -X POST ${base}/send/audio \\\n  -u user1:pass1 \\\n  -F "phone=${p}" \\\n  -F "audio=@audio.mp3" \\\n  -F "ptt=true"`;
                        case 'sticker':
                            return `curl -X POST ${base}/send/sticker \\\n  -u user1:pass1 \\\n  -F "phone=${p}" \\\n  -F "sticker=@sticker.webp"`;
                        case 'contact':
                            return `curl -X POST ${base}/send/contact \\\n  -u user1:pass1 \\\n  -H "Content-Type: application/json" \\\n  -d '{"phone": "${p}", "contact_name": "John Doe", "contact_phone": "628123456789"}'`;
                        case 'location':
                            return `curl -X POST ${base}/send/location \\\n  -u user1:pass1 \\\n  -H "Content-Type: application/json" \\\n  -d '{"phone": "${p}", "latitude": "-6.200000", "longitude": "106.816666"}'`;
                        case 'link':
                            return `curl -X POST ${base}/send/link \\\n  -u user1:pass1 \\\n  -H "Content-Type: application/json" \\\n  -d '{"phone": "${p}", "link": "https://laravel.com", "caption": "Dokumentasi Resmi"}'`;
                        case 'poll':
                            return `curl -X POST ${base}/send/poll \\\n  -u user1:pass1 \\\n  -H "Content-Type: application/json" \\\n  -d '{"phone": "${p}", "question": "Jadwal rapat?", "options": ["Pagi", "Siang"], "max_answer": 1}'`;
                        case 'presence':
                            return `curl -X POST ${base}/send/presence \\\n  -u user1:pass1 \\\n  -H "Content-Type: application/json" \\\n  -d '{"type": "available"}'`;
                        case 'chat_presence':
                            return `curl -X POST ${base}/send/chat-presence \\\n  -u user1:pass1 \\\n  -H "Content-Type: application/json" \\\n  -d '{"phone": "${p}", "action": "composing"}'`;
                        default:
                            return `curl -X POST ${base}/send/message \\\n  -u user1:pass1 \\\n  -H "Content-Type: application/json" \\\n  -d '{"phone": "${p}", "message": "Halo!"}'`;
                    }
                },
                copyCurl() {
                    navigator.clipboard.writeText(this.getCurlCommand()).then(() => {
                        this.curlCopied = true;
                        setTimeout(() => { this.curlCopied = false; }, 2000);
                    });
                },

                // Auto-Reply Edit Modal State
                editModal: false,
                editRule: { id: null, keyword: '', match_type: 'contains', reply_type: 'text', reply_text: '', latitude: '', longitude: '' },
                openEdit(r) {
                    this.editRule = {
                        id: r.id,
                        keyword: r.keyword || '',
                        match_type: r.match_type || 'contains',
                        reply_type: r.reply_type || 'text',
                        reply_text: r.reply_text || '',
                        latitude: (r.extra_data && r.extra_data.latitude) ? r.extra_data.latitude : '',
                        longitude: (r.extra_data && r.extra_data.longitude) ? r.extra_data.longitude : ''
                    };
                    this.editModal = true;
                },

                // Device Connection & Multi-Device Manager Modal
                deviceModal: false,
                deviceView: 'list', // 'list' or 'pair'
                targetDeviceId: '{{ $gatewayStatus['active_id'] ?? 'default' }}',
                newDeviceId: '',
                pairTab: 'qr', // 'qr' or 'code'
                pairPhone: '',
                pairLoading: false,
                pairCodeResult: null,
                qrLink: null,
                qrDuration: 20,
                qrTimer: 0,
                qrInterval: null,
                devicePolling: null,
                gatewayStatus: @json($gatewayStatus),

                openDeviceModal(view = 'list', devId = null) {
                    this.deviceModal = true;
                    this.deviceView = view;
                    if (devId) {
                        this.targetDeviceId = devId;
                    }
                    this.refreshStatus();
                    if (view === 'pair' && this.pairTab === 'qr') {
                        this.fetchQr();
                    }
                    this.startDevicePolling();
                },
                openPairForDevice(devId, method = 'qr') {
                    this.targetDeviceId = devId;
                    this.deviceView = 'pair';
                    this.pairTab = method;
                    this.pairCodeResult = null;
                    if (method === 'qr') {
                        this.fetchQr();
                    } else {
                        clearInterval(this.qrInterval);
                    }
                },
                closeDeviceModal() {
                    this.deviceModal = false;
                    clearInterval(this.qrInterval);
                    clearInterval(this.devicePolling);
                },
                refreshStatus() {
                    fetch('/chatbotwa/device/status')
                        .then(r => r.json())
                        .then(d => {
                            if (d) {
                                this.gatewayStatus = d;
                            }
                        })
                        .catch(() => {});
                },
                addNewDevice() {
                    if (!this.newDeviceId.trim()) {
                        this.showToast('Masukkan nama/ID perangkat terlebih dahulu', 'error');
                        return;
                    }
                    this.pairLoading = true;
                    fetch('/chatbotwa/device/add', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ device_id: this.newDeviceId.trim() })
                    })
                    .then(r => r.json())
                    .then(d => {
                        this.pairLoading = false;
                        if (d && d.success) {
                            this.newDeviceId = '';
                            if (d.status) this.gatewayStatus = d.status;
                            this.showToast(d.message || 'Perangkat ditambahkan', 'success');
                        } else {
                            this.showToast(d.message || 'Gagal menambah perangkat', 'error');
                        }
                    })
                    .catch(() => {
                        this.pairLoading = false;
                        this.showToast('Gagal menambah perangkat', 'error');
                    });
                },
                selectActiveDevice(devId) {
                    fetch('/chatbotwa/device/select', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ device_id: devId })
                    })
                    .then(r => r.json())
                    .then(d => {
                        if (d && d.success) {
                            if (d.status) this.gatewayStatus = d.status;
                            this.showToast(d.message || 'Perangkat aktif diubah', 'success');
                        }
                    });
                },
                removeDeviceItem(devId) {
                    if (!confirm('Hapus perangkat "' + devId + '" dari daftar?')) return;
                    fetch('/chatbotwa/device/remove', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ device_id: devId })
                    })
                    .then(r => r.json())
                    .then(d => {
                        if (d && d.success) {
                            if (d.status) this.gatewayStatus = d.status;
                            this.showToast(d.message || 'Perangkat dihapus', 'success');
                        } else {
                            this.showToast(d.message || 'Gagal menghapus perangkat', 'error');
                        }
                    });
                },
                logoutDeviceItem(devId) {
                    if (!confirm('Putuskan koneksi nomor WhatsApp pada perangkat "' + devId + '"?')) return;
                    fetch('/chatbotwa/device/logout', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ device_id: devId })
                    })
                    .then(r => r.json())
                    .then(d => {
                        if (d && d.success) {
                            if (d.status) this.gatewayStatus = d.status;
                            this.showToast('Nomor WhatsApp berhasil diputuskan', 'success');
                        } else {
                            this.showToast(d.message || 'Gagal logout perangkat', 'error');
                        }
                    });
                },
                reconnectDeviceItem(devId) {
                    fetch('/chatbotwa/device/reconnect', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ device_id: devId })
                    })
                    .then(r => r.json())
                    .then(d => {
                        if (d && d.success) {
                            if (d.status) this.gatewayStatus = d.status;
                            this.showToast('Menyambungkan ulang perangkat...', 'success');
                        } else {
                            this.showToast(d.message || 'Gagal reconnect', 'error');
                        }
                    });
                },
                fetchQr() {
                    this.pairLoading = true;
                    this.qrLink = null;
                    clearInterval(this.qrInterval);
                    fetch('/chatbotwa/device/qr?device_id=' + encodeURIComponent(this.targetDeviceId))
                        .then(r => r.json())
                        .then(d => {
                            this.pairLoading = false;
                            if (d && d.already_connected) {
                                this.refreshStatus();
                                this.showToast('Perangkat sudah terhubung ke WhatsApp!', 'success');
                                this.deviceView = 'list';
                                return;
                            }
                            if (d && d.success && d.qr_link) {
                                this.qrLink = d.qr_link.startsWith('data:') ? d.qr_link : (d.qr_link + '?t=' + new Date().getTime());
                                this.qrDuration = d.qr_duration || 55;
                                this.qrTimer = this.qrDuration;
                                clearInterval(this.qrInterval);
                                this.qrInterval = setInterval(() => {
                                    if (this.qrTimer > 1) {
                                        this.qrTimer--;
                                    } else {
                                        this.fetchQr();
                                    }
                                }, 1000);
                            } else {
                                this.showToast(d.message || 'Gagal memuat QR Code. Pastikan GOWA menyala.', 'error');
                            }
                        })
                        .catch(e => {
                            this.pairLoading = false;
                            this.showToast('Gagal terhubung ke server GOWA', 'error');
                        });
                },
                requestPairCode() {
                    if (!this.pairPhone) {
                        this.showToast('Masukkan nomor WhatsApp terlebih dahulu', 'error');
                        return;
                    }
                    this.pairLoading = true;
                    this.pairCodeResult = null;
                    fetch('/chatbotwa/device/pair-code', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            phone: this.pairPhone,
                            device_id: this.targetDeviceId
                        })
                    })
                    .then(r => r.json())
                    .then(d => {
                        this.pairLoading = false;
                        if (d && d.success && d.pair_code) {
                            this.pairCodeResult = d.pair_code;
                        } else {
                            this.showToast(d.message || 'Gagal meminta kode tautan', 'error');
                        }
                    })
                    .catch(e => {
                        this.pairLoading = false;
                        this.showToast('Gagal memproses kode tautan', 'error');
                    });
                },
                startDevicePolling() {
                    clearInterval(this.devicePolling);
                    this.devicePolling = setInterval(() => {
                        if (!this.deviceModal) return;
                        fetch('/chatbotwa/device/status')
                            .then(r => r.json())
                            .then(d => {
                                if (!d) return;
                                const wasConnected = this.gatewayStatus.connected;
                                this.gatewayStatus = d;
                                // Jika sedang di layar QR/Pair dan target device baru saja terhubung
                                const targetDev = (d.devices || []).find(x => x.id === this.targetDeviceId);
                                if (this.deviceView === 'pair' && targetDev && targetDev.is_connected) {
                                    clearInterval(this.qrInterval);
                                    this.showToast('Nomor WhatsApp Berhasil Tertaut!', 'success');
                                    this.deviceView = 'list';
                                } else if (!wasConnected && d.connected && this.deviceView === 'pair') {
                                    clearInterval(this.qrInterval);
                                    this.showToast('WhatsApp Berhasil Terhubung!', 'success');
                                    this.deviceView = 'list';
                                }
                            })
                            .catch(() => {});
                    }, 2000);
                },

                // API Tester Tool (ala Foonte)
                showApiKey: false,
                apiTester: {
                    phone: '',
                    message: '',
                    loading: false,
                    response: null,
                    error: null
                },
                testSendMessage() {
                    if (!this.apiTester.phone) {
                        this.showToast('Masukkan nomor HP penerima terlebih dahulu!', 'error');
                        return;
                    }
                    if (!this.apiTester.message) {
                        this.showToast('Isi pesan tidak boleh kosong!', 'error');
                        return;
                    }
                    this.apiTester.loading = true;
                    this.apiTester.response = null;
                    this.apiTester.error = null;

                    fetch('{{ route('chatbotwa.settings.api_test') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            phone: this.apiTester.phone,
                            message: this.apiTester.message
                        })
                    })
                    .then(async res => {
                        const data = await res.json();
                        this.apiTester.loading = false;
                        if (res.ok && data.success) {
                            this.apiTester.response = data;
                            this.showToast('Pesan berhasil terkirim via API!', 'success');
                        } else {
                            this.apiTester.error = data;
                            this.showToast(data.message || 'Gagal mengirim pesan via API', 'error');
                        }
                    })
                    .catch(err => {
                        this.apiTester.loading = false;
                        this.apiTester.error = { message: 'Gagal menghubungi server endpoint: ' + err.message };
                        this.showToast('Koneksi terputus ke API', 'error');
                    });
                }
            };
        }
    </script>

    <style>
        :root {
            color-scheme: light;
            accent-color: #0F766E;
            scrollbar-color: #0F766E #CBD5D1;
            --canvas: #CBD5D1;
            --sage: #EAF0EE;
            --sage-card-border: #F5F9F8;
            --sage-border: #D2DFDB;
            --sage-recessed: #F3F7F6;
            --sage-soft: #E6EFEA;
            --sage-input-border: #B7C9C3;
            --table-head: #E2ECE9;
            --teal: #0F766E;
            --teal-deep: #115E59;
            --teal-active: #14B8A6;
            --orange: #F97316;
            --orange-hover: #EA580C;
            --ink: #0F2E2B;
            --muted: #3D5754;
        }

        body {
            background-color: var(--canvas);
            color: var(--ink);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
        }

        .tabular-nums, .font-mono {
            font-variant-numeric: tabular-nums;
        }

        .sage-card {
            background: var(--sage);
            border: 1px solid var(--sage-card-border);
            border-radius: 1.25rem;
            box-shadow: 0 1px 3px rgba(15, 46, 43, 0.08), 0 6px 16px -6px rgba(15, 46, 43, 0.07);
        }

        .sage-subcard {
            background: var(--sage-recessed);
            border: 1px solid var(--sage-border);
            border-radius: 1rem;
            box-shadow: 0 1px 2px rgba(15, 46, 43, 0.035);
        }

        .nav-pill {
            background: var(--teal);
            color: #F8FAFC;
            border: 1px solid rgba(248, 250, 252, 0.12);
            box-shadow: 0 6px 18px -6px rgba(15, 118, 110, 0.34);
            border-radius: 9999px;
            padding: 6px 8px;
        }

        .stat-icon-box {
            width: 36px;
            height: 36px;
            border-radius: 0.75rem;
            background: var(--teal);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon-box.is-warning {
            background: var(--orange);
        }

        .btn-press:active { transform: scale(0.98); }
        .card-lift { transition: transform 0.15s ease, box-shadow 0.15s ease; }
        .card-lift:hover { transform: translateY(-1.5px); box-shadow: 0 4px 14px rgba(15, 46, 43, 0.08); }
        [x-cloak] { display: none !important; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Anti-silau: pastikan tidak ada card #FFFFFF murni di seluruh tab & modal */
        main .bg-white,
        .sage-modal-surface.bg-white {
            background-color: var(--sage) !important;
            border-color: var(--sage-card-border) !important;
        }

        main .bg-slate-50,
        main .bg-slate-50\/50,
        main .bg-slate-50\/70,
        main .bg-slate-50\/80,
        main .bg-\[\#f8fafc\],
        main .bg-\[\#f8fafc\]\/50 {
            background-color: var(--sage-recessed) !important;
        }

        main .border-slate-200,
        main .border-slate-200\/80,
        main .border-slate-100,
        main .divide-slate-100 > :not([hidden]) ~ :not([hidden]) {
            border-color: var(--sage-border) !important;
        }

        main .text-slate-900,
        main .text-slate-800 {
            color: var(--ink) !important;
        }

        main .text-slate-700,
        main .text-slate-600,
        main .text-slate-500,
        main .text-slate-400 {
            color: var(--muted) !important;
        }

        /* Form Inputs sesuai DESIGN.md */
        main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]),
        main select,
        main textarea,
        .sage-modal-surface input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]),
        .sage-modal-surface select,
        .sage-modal-surface textarea {
            background-color: var(--sage-recessed) !important;
            border: 1px solid var(--sage-input-border) !important;
            border-radius: 0.75rem !important;
            color: var(--ink) !important;
            font-size: 16px;
        }

        @media (min-width: 768px) {
            main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]),
            main select,
            main textarea,
            .sage-modal-surface input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]),
            .sage-modal-surface select,
            .sage-modal-surface textarea {
                font-size: 14px;
            }
        }

        main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        main select:focus,
        main textarea:focus,
        .sage-modal-surface input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        .sage-modal-surface select:focus,
        .sage-modal-surface textarea:focus {
            outline: none !important;
            border-color: var(--teal) !important;
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.16) !important;
        }

        /* Tabel sesuai DESIGN.md */
        main table thead,
        main table thead tr,
        main table thead th {
            background-color: var(--table-head) !important;
            color: var(--teal) !important;
            border-color: var(--sage-border) !important;
        }

        main table tbody tr {
            background-color: var(--sage-recessed) !important;
            border-color: var(--sage-border) !important;
        }

        main table tbody tr:hover {
            background-color: #FAFDFC !important;
        }

        /* Tombol gelap lama (bg-slate-900) diarahkan ke Teal Utama (#0F766E) dan CTA ke Oranye */
        main button.bg-slate-900,
        main a.bg-slate-900 {
            background-color: var(--teal) !important;
            color: #FFFFFF !important;
            border-radius: 9999px !important;
        }
        main button.bg-slate-900:hover,
        main a.bg-slate-900:hover {
            background-color: var(--teal-deep) !important;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: var(--canvas); }
        ::-webkit-scrollbar-thumb { background: var(--teal); border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--teal-deep); }
    </style>
</head>
<body class="min-h-full flex flex-col text-ink bg-canvas"
      x-data="dashboardApp()"
      x-init="
          @if(session('success')) showToast('{{ session('success') }}', 'success'); @endif
          @if(session('error')) showToast('{{ session('error') }}', 'error'); @endif
          @if($errors->any()) showToast('{{ addslashes($errors->first()) }}', 'error'); @endif
          setInterval(() => pollLiveChat(), 3500);
      ">

    <!-- Top Floating Toast Notification -->
    <div x-cloak x-show="toast"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-2"
         class="fixed bottom-20 md:bottom-6 right-4 sm:right-6 z-50 max-w-md w-[calc(100%-2rem)] sm:w-full shadow-elevated rounded-2xl border p-4 flex items-center justify-between gap-3 text-sm font-medium"
         :class="toast?.type === 'error' ? 'bg-[#9A3412] text-white border-[#EA580C]' : 'bg-[#0F766E] text-white border-[#14B8A6]/40'">
        <div class="flex items-center gap-2.5 min-w-0">
            <template x-if="toast?.type !== 'error'">
                <svg class="w-4 h-4 text-[#CCFBF1] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </template>
            <template x-if="toast?.type === 'error'">
                <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </template>
            <span x-text="toast?.msg" class="leading-snug text-xs sm:text-sm"></span>
        </div>
        <button @click="toast = null" class="text-[#CCFBF1] hover:text-white p-1 rounded-full shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <!-- Navbar Mengambang (3 Kapsul Terpisah sesuai DESIGN.md) -->
    @php
        $unreadChatCount = collect($contacts ?? [])->where('is_inbound', true)->count();
    @endphp
    <header class="sticky top-3 z-40 px-3 sm:px-6 lg:px-8 max-w-[1440px] mx-auto w-full">
        <div class="flex items-center justify-between gap-2">
            <!-- Kapsul Kiri: Logo + Nama Aplikasi -->
            <div class="nav-pill flex items-center gap-2.5 pr-4 shrink-0">
                <div class="w-8 h-8 rounded-full bg-[#14B8A6] flex items-center justify-center text-white shadow-sm shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
                <span class="font-bold text-[#F8FAFC] text-sm tracking-tight whitespace-nowrap">Chatbot WA</span>
            </div>

            <!-- Kapsul Tengah (Desktop >= 768px): Daftar Menu -->
            <nav class="nav-pill hidden md:flex items-center gap-0.5 lg:gap-1 overflow-x-auto lg:overflow-visible no-scrollbar min-w-0 text-[11px] xl:text-xs font-medium whitespace-nowrap" style="padding: 6px 10px;">
                <button @click="tab = 'overview'" :class="tab === 'overview' ? 'bg-[#14B8A6] text-white font-bold shadow-sm' : 'text-[#CCFBF1] hover:text-white hover:bg-white/10'" class="px-2.5 py-1.5 rounded-full transition btn-press flex items-center gap-1.5 shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Beranda</span>
                </button>
                <button @click="tab = 'chat'" :class="tab === 'chat' ? 'bg-[#14B8A6] text-white font-bold shadow-sm' : 'text-[#CCFBF1] hover:text-white hover:bg-white/10'" class="px-2.5 py-1.5 rounded-full transition btn-press flex items-center gap-1.5 shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    <span>Live Chat</span>
                    @if($unreadChatCount > 0)
                        <span class="px-1.5 py-0.2 text-[10px] rounded-full bg-[#F97316] text-white font-bold tabular-nums">{{ $unreadChatCount }}</span>
                    @endif
                </button>
                <button @click="tab = 'broadcast'" :class="tab === 'broadcast' ? 'bg-[#14B8A6] text-white font-bold shadow-sm' : 'text-[#CCFBF1] hover:text-white hover:bg-white/10'" class="px-2.5 py-1.5 rounded-full transition btn-press flex items-center gap-1.5 shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    <span>Broadcast</span>
                </button>
                <button @click="tab = 'contacts'" :class="tab === 'contacts' ? 'bg-[#14B8A6] text-white font-bold shadow-sm' : 'text-[#CCFBF1] hover:text-white hover:bg-white/10'" class="px-2.5 py-1.5 rounded-full transition btn-press flex items-center gap-1.5 shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Kontak</span>
                    @if(($stats['total_contacts'] ?? 0) > 0)
                        <span class="px-1.5 py-0.2 text-[10px] rounded-full bg-white/20 text-white font-semibold tabular-nums">{{ $stats['total_contacts'] }}</span>
                    @endif
                </button>
                <button @click="tab = 'rules'" :class="tab === 'rules' ? 'bg-[#14B8A6] text-white font-bold shadow-sm' : 'text-[#CCFBF1] hover:text-white hover:bg-white/10'" class="px-2.5 py-1.5 rounded-full transition btn-press flex items-center gap-1.5 shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    <span>Auto Reply</span>
                    @if(($stats['total_rules'] ?? 0) > 0)
                        <span class="px-1.5 py-0.2 text-[10px] rounded-full bg-white/20 text-white font-semibold tabular-nums">{{ $stats['total_rules'] }}</span>
                    @endif
                </button>
                <button @click="tab = 'logs'" :class="tab === 'logs' ? 'bg-[#14B8A6] text-white font-bold shadow-sm' : 'text-[#CCFBF1] hover:text-white hover:bg-white/10'" class="px-2.5 py-1.5 rounded-full transition btn-press flex items-center gap-1.5 shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Riwayat</span>
                    @if(($stats['total_failed'] ?? 0) > 0)
                        <span class="px-1.5 py-0.2 text-[10px] rounded-full bg-[#F97316] text-white font-bold tabular-nums" title="{{ $stats['total_failed'] }} pesan gagal">{{ $stats['total_failed'] }}</span>
                    @endif
                </button>
                <button @click="tab = 'checker'" :class="(tab === 'checker' || tab === 'groups') ? 'bg-[#14B8A6] text-white font-bold shadow-sm' : 'text-[#CCFBF1] hover:text-white hover:bg-white/10'" class="px-2.5 py-1.5 rounded-full transition btn-press flex items-center gap-1.5 shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Cek &amp; Grup</span>
                </button>
                <button @click="tab = 'api'" :class="tab === 'api' ? 'bg-[#14B8A6] text-white font-bold shadow-sm' : 'text-[#CCFBF1] hover:text-white hover:bg-white/10'" class="px-2.5 py-1.5 rounded-full transition btn-press flex items-center gap-1.5 shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                    <span>API</span>
                    <span class="w-2 h-2 rounded-full {{ ($apiEnabled ?? true) ? 'bg-[#CCFBF1]' : 'bg-[#F97316]' }}" title="{{ ($apiEnabled ?? true) ? 'API Aktif' : 'API Nonaktif' }}"></span>
                </button>
            </nav>

            <!-- Kapsul Kanan: Status WA, Perangkat & Tombol Keluar -->
            <div class="nav-pill flex items-center gap-1.5 shrink-0">
                <div class="hidden 2xl:flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-medium text-[#CCFBF1]">
                    <span class="w-2 h-2 rounded-full shrink-0"
                          :class="!gatewayStatus.online ? 'bg-[#F97316]' : (gatewayStatus.connected ? 'bg-[#14B8A6] animate-pulse' : 'bg-[#F97316] animate-pulse')"></span>
                    <template x-if="!gatewayStatus.online">
                        <span>Gateway: <strong class="text-white">Offline</strong></span>
                    </template>
                    <template x-if="gatewayStatus.online && !gatewayStatus.connected">
                        <span>WA: <strong class="text-white">Belum Tertaut</strong></span>
                    </template>
                    <template x-if="gatewayStatus.online && gatewayStatus.connected">
                        <span>WA: <strong class="text-white">Terhubung</strong></span>
                    </template>
                </div>

                <button type="button"
                        @click="openDeviceModal('list')"
                        :class="gatewayStatus.connected
                            ? 'bg-[#E6EFEA] hover:bg-[#F3F7F6] text-[#0F766E]'
                            : 'bg-[#14B8A6] hover:bg-[#115E59] text-white'"
                        class="text-xs font-semibold px-3 py-1.5 rounded-full transition flex items-center gap-1.5 btn-press whitespace-nowrap">
                    <span class="2xl:hidden w-2 h-2 rounded-full shrink-0" :class="gatewayStatus.connected ? 'bg-[#14B8A6]' : 'bg-[#F97316]'"></span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <span class="hidden sm:inline" x-text="gatewayStatus.connected ? 'Perangkat (' + (gatewayStatus.connected_count || 1) + ')' : 'Tautkan WA'"></span>
                    <span class="sm:hidden tabular-nums" x-text="gatewayStatus.connected ? (gatewayStatus.connected_count || 1) : 'QR'"></span>
                </button>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3.5 py-1.5 text-xs font-semibold rounded-full bg-[#F97316] hover:bg-[#EA580C] text-white transition flex items-center gap-1.5 btn-press whitespace-nowrap">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Mobile Bottom Dock (<768px) sesuai DESIGN.md -->
    <nav class="md:hidden fixed bottom-3 inset-x-3 z-40 nav-pill flex items-center gap-1 overflow-x-auto no-scrollbar text-xs font-medium whitespace-nowrap">
        <button @click="tab = 'overview'" :class="tab === 'overview' ? 'bg-[#14B8A6] text-white font-bold shadow-sm' : 'text-[#CCFBF1] hover:text-white'" class="min-h-[48px] px-3.5 rounded-full transition flex items-center gap-1.5 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            <span>Beranda</span>
        </button>
        <button @click="tab = 'chat'" :class="tab === 'chat' ? 'bg-[#14B8A6] text-white font-bold shadow-sm' : 'text-[#CCFBF1] hover:text-white'" class="min-h-[48px] px-3.5 rounded-full transition flex items-center gap-1.5 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            <span>Live Chat</span>
        </button>
        <button @click="tab = 'broadcast'" :class="tab === 'broadcast' ? 'bg-[#14B8A6] text-white font-bold shadow-sm' : 'text-[#CCFBF1] hover:text-white'" class="min-h-[48px] px-3.5 rounded-full transition flex items-center gap-1.5 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
            <span>Broadcast</span>
        </button>
        <button @click="tab = 'contacts'" :class="tab === 'contacts' ? 'bg-[#14B8A6] text-white font-bold shadow-sm' : 'text-[#CCFBF1] hover:text-white'" class="min-h-[48px] px-3.5 rounded-full transition flex items-center gap-1.5 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <span>Kontak</span>
        </button>
        <button @click="tab = 'rules'" :class="tab === 'rules' ? 'bg-[#14B8A6] text-white font-bold shadow-sm' : 'text-[#CCFBF1] hover:text-white'" class="min-h-[48px] px-3.5 rounded-full transition flex items-center gap-1.5 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            <span>Auto Reply</span>
        </button>
        <button @click="tab = 'logs'" :class="tab === 'logs' ? 'bg-[#14B8A6] text-white font-bold shadow-sm' : 'text-[#CCFBF1] hover:text-white'" class="min-h-[48px] px-3.5 rounded-full transition flex items-center gap-1.5 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span>Riwayat</span>
        </button>
        <button @click="tab = 'checker'" :class="(tab === 'checker' || tab === 'groups') ? 'bg-[#14B8A6] text-white font-bold shadow-sm' : 'text-[#CCFBF1] hover:text-white'" class="min-h-[48px] px-3.5 rounded-full transition flex items-center gap-1.5 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <span>Cek &amp; Grup</span>
        </button>
        <button @click="tab = 'api'" :class="tab === 'api' ? 'bg-[#14B8A6] text-white font-bold shadow-sm' : 'text-[#CCFBF1] hover:text-white'" class="min-h-[48px] px-3.5 rounded-full transition flex items-center gap-1.5 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
            <span>API</span>
        </button>
    </nav>

    <!-- Main Container -->
    <main class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 pt-6 pb-24 md:pb-8 w-full flex-1">

        {{-- ========================================================================= --}}
        {{-- TAB 1: OVERVIEW --}}
        {{-- ========================================================================= --}}
        <section x-show="tab === 'overview'" x-cloak class="space-y-6">
            <!-- Banner Peringatan Jika Belum Tertaut / Offline -->
            <template x-if="!gatewayStatus.connected">
                <div class="p-4 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-subtle"
                     :class="!gatewayStatus.online ? 'bg-rose-50/90 border-rose-200 text-rose-900' : 'bg-amber-50/90 border-amber-200 text-amber-900'">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 mt-0.5"
                             :class="!gatewayStatus.online ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold" x-text="!gatewayStatus.online ? 'Layanan WhatsApp Gateway Belum Aktif' : 'Nomor WhatsApp Bot Belum Ditautkan'"></h3>
                            <p class="text-xs mt-0.5 opacity-90" x-text="!gatewayStatus.online ? 'Jalankan file jalankan-chatbotwa.bat untuk mengaktifkan koneksi WhatsApp.' : 'Layanan WhatsApp sudah aktif, silakan scan QR Code untuk menghubungkan nomor WhatsApp bot.'"></p>
                        </div>
                    </div>
                    <template x-if="gatewayStatus.online">
                        <button type="button" @click="openPairForDevice(gatewayStatus.active_id || 'default', 'qr'); deviceModal = true; startDevicePolling();" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg shrink-0 transition flex items-center gap-1.5 shadow-subtle btn-press">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                            <span>Scan QR Sekarang</span>
                        </button>
                    </template>
                </div>
            </template>

            <!-- 3 Kartu Ringkasan Metrik (KPI sesuai DESIGN.md) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sage-card p-5 card-lift">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted">Pesan Diterima</p>
                        <div class="stat-icon-box">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                        </div>
                    </div>
                    <div class="flex items-baseline justify-between gap-2">
                        <h3 class="text-3xl font-extrabold text-teal font-mono tabular-nums tracking-tight">{{ number_format($stats['total_inbound']) }}</h3>
                        <span class="bg-[#0F766E] text-white rounded-full px-3 py-1 text-xs font-semibold">Masuk</span>
                    </div>
                </div>

                <div class="sage-card p-5 card-lift">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted">Pesan Terkirim</p>
                        <div class="stat-icon-box">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        </div>
                    </div>
                    <div class="flex items-baseline justify-between gap-2">
                        <h3 class="text-3xl font-extrabold text-teal font-mono tabular-nums tracking-tight">{{ number_format($stats['total_outbound']) }}</h3>
                        <span class="bg-[#F3F7F6] text-[#0F2E2B] border border-[#D2DFDB] rounded-full px-3 py-1 text-xs font-semibold">Keluar</span>
                    </div>
                </div>

                <div class="sage-card p-5 card-lift">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted">Balasan Otomatis</p>
                        <div class="stat-icon-box {{ ($stats['total_failed'] ?? 0) > 0 ? 'is-warning' : '' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                    </div>
                    <div class="flex items-baseline justify-between gap-2">
                        <h3 class="text-3xl font-extrabold text-teal font-mono tabular-nums tracking-tight">{{ $stats['total_rules'] }}</h3>
                        <span class="bg-[#0F766E] text-white rounded-full px-3 py-1 text-xs font-semibold">Aturan Aktif</span>
                    </div>
                </div>
            </div>

            <!-- Grafik Tren Aktivitas Pesan 7 Hari Terakhir -->
            @php
                $chartData = $dailyChart ?? [];
                $maxChartTotal = max(collect($chartData)->max('total') ?: 1, 1);
            @endphp
            <div class="sage-card p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5 pb-3 border-b border-sage-border">
                    <div>
                        <h2 class="text-sm font-bold text-ink">Grafik Aktivitas Pesan (7 Hari Terakhir)</h2>
                    </div>
                    <div class="flex items-center gap-4 text-xs">
                        <span class="inline-flex items-center gap-1.5 text-ink font-medium">
                            <span class="w-2.5 h-2.5 rounded-sm bg-[#0F766E]"></span>
                            Pesan Masuk
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-ink font-medium">
                            <span class="w-2.5 h-2.5 rounded-sm bg-[#F97316]"></span>
                            Pesan Keluar
                        </span>
                    </div>
                </div>
                <div class="grid grid-cols-7 gap-2 sm:gap-4 items-end h-36 pt-4 px-1 sm:px-2">
                    @foreach($chartData as $day)
                        @php
                            $inHeight = $day['inbound'] > 0 ? max(intval(($day['inbound'] / $maxChartTotal) * 100), 12) : 4;
                            $outHeight = $day['outbound'] > 0 ? max(intval(($day['outbound'] / $maxChartTotal) * 100), 12) : 4;
                        @endphp
                        <div class="flex flex-col items-center h-full justify-end group">
                            <div class="text-[10px] font-mono tabular-nums text-muted mb-1 opacity-85 group-hover:opacity-100 font-semibold">
                                {{ $day['total'] }}
                            </div>
                            <div class="w-full max-w-[44px] flex items-end justify-center gap-1 h-24 bg-[#CBD5D1]/60 rounded-t-lg p-1 border-b border-sage-border">
                                <div class="w-1/2 bg-[#0F766E] rounded-t transition-all duration-300"
                                     style="height: {{ $inHeight }}%"
                                     title="Masuk: {{ $day['inbound'] }}"></div>
                                <div class="w-1/2 bg-[#F97316] rounded-t transition-all duration-300"
                                     style="height: {{ $outHeight }}%"
                                     title="Keluar: {{ $day['outbound'] }}"></div>
                            </div>
                            <span class="text-[11px] font-medium font-mono tabular-nums text-muted mt-2">{{ $day['date'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Two Columns: Quick Actions & Live Feed -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Quick Send Form -->
                <div class="lg:col-span-5 sage-card p-6">
                    <div class="flex items-center justify-between mb-4 pb-3 border-b border-sage-border">
                        <div>
                            <h2 class="text-sm font-bold text-ink">Kirim Pesan Instan</h2>
                        </div>
                    </div>

                    <form action="{{ route('chatbotwa.send.manual') }}" method="POST">
                        @csrf
                        <input type="hidden" name="source" value="overview">
                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-ink mb-1.5" for="quick_phone">
                                Nomor WhatsApp Tujuan
                            </label>
                            <input type="text" id="quick_phone" name="phone" placeholder="Contoh: 628123456789 atau 0812..." required
                                   class="w-full h-[44px] px-3.5 text-sm border rounded-xl transition">
                            <p class="text-[11px] text-muted mt-1">Otomatis diformat ke kode negara 62xxx.</p>
                        </div>

                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-ink mb-1.5" for="quick_message">
                                Isi Pesan Teks
                            </label>
                            <textarea id="quick_message" name="message" rows="4" placeholder="Tulis pesan..." required
                                      class="w-full px-3.5 py-2.5 text-sm border rounded-xl transition"></textarea>
                        </div>

                        <button type="submit" class="w-full min-h-[44px] px-5 bg-[#F97316] hover:bg-[#EA580C] text-white text-xs font-bold rounded-full shadow-sm transition btn-press flex items-center justify-center gap-2">
                            <span>Kirim Pesan Sekarang</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </form>
                </div>

                <!-- Recent Activity Feed -->
                <div class="lg:col-span-7 bg-white p-6 rounded-xl border border-slate-200/80 shadow-card flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                            <div>
                                <h2 class="text-sm font-bold text-slate-900">Aktivitas Chat Terakhir</h2>
                            </div>
                            <button @click="tab = 'logs'" class="text-xs font-semibold text-slate-900 hover:underline">Lihat Semua</button>
                        </div>

                        <div class="divide-y divide-slate-100">
                            @forelse($messageLogs->take(5) as $log)
                                <div class="py-3 flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="font-semibold text-xs text-slate-900 truncate">{{ $log->sender_name ?: $log->sender_phone }}</span>
                                            <span class="text-[10px] px-2 py-0.5 rounded font-medium {{ $log->direction === 'inbound' ? 'bg-slate-100 text-slate-700' : 'bg-emerald-50 text-emerald-700' }}">
                                                {{ $log->direction === 'inbound' ? 'Masuk' : 'Keluar' }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-slate-600 mt-1 line-clamp-1">{{ $log->body }}</p>
                                    </div>
                                    <span class="text-[11px] text-slate-400 whitespace-nowrap">{{ $log->created_at->diffForHumans() }}</span>
                                </div>
                            @empty
                                <div class="text-center py-8 text-slate-400 text-xs">
                                    Belum ada aktivitas percakapan yang tercatat.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <span>Sinkronisasi otomatis melalui webhook.</span>
                        <button @click="tab = 'chat'" class="font-semibold text-slate-900 hover:underline">Buka Live Chat &rarr;</button>
                    </div>
                </div>
            </div>

            <!-- Modal Edit Aturan Balasan Otomatis -->
            <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
                <div @click.away="editModal = false" class="bg-white w-full max-w-lg rounded-2xl border border-slate-200 shadow-elevated p-6 relative">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Perbarui Aturan Balasan Otomatis</h3>
                        </div>
                        <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form :action="'{{ url('chatbotwa/auto-replies') }}/' + editRule.id" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="reply_type" :value="editRule.reply_type">

                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Kunci (Keyword)</label>
                            <input type="text" name="keyword" x-model="editRule.keyword" required
                                   class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900">
                        </div>

                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Cara Pencocokan Pesan</label>
                            <select name="match_type" x-model="editRule.match_type" class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900">
                                <option value="contains">Pesan Mengandung Kata Ini (Disarankan - Mudah Cocok)</option>
                                <option value="exact">Pesan Harus Sama Persis</option>
                                <option value="starts_with">Pesan Diawali Kata Ini</option>
                            </select>
                        </div>

                        <!-- Update Lampiran Gambar jika tipe image -->
                        <div x-show="editRule.reply_type === 'image'" class="mb-4 p-3 bg-emerald-50/60 rounded-xl border border-emerald-100">
                            <label class="block text-xs font-semibold text-slate-800 mb-1">Ganti Foto / Brosur (Opsional)</label>
                            <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-slate-900 file:text-white">
                        </div>

                        <!-- Update Lampiran Dokumen jika tipe file -->
                        <div x-show="editRule.reply_type === 'file'" class="mb-4 p-3 bg-indigo-50/60 rounded-xl border border-indigo-100">
                            <label class="block text-xs font-semibold text-slate-800 mb-1">Ganti Dokumen PDF / Berkas (Opsional)</label>
                            <input type="file" name="doc_file" accept=".pdf,.doc,.docx,.xls,.xlsx,.zip" class="w-full text-xs text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-slate-900 file:text-white">
                        </div>

                        <!-- Update Koordinat jika tipe location -->
                        <div x-show="editRule.reply_type === 'location'" class="mb-4 grid grid-cols-2 gap-2 p-3 bg-amber-50/60 rounded-xl border border-amber-100">
                            <div>
                                <label class="text-[10px] text-slate-500">Latitude</label>
                                <input type="text" name="latitude" x-model="editRule.latitude" class="w-full px-2.5 py-1.5 text-xs border border-slate-200 rounded-lg">
                            </div>
                            <div>
                                <label class="text-[10px] text-slate-500">Longitude</label>
                                <input type="text" name="longitude" x-model="editRule.longitude" class="w-full px-2.5 py-1.5 text-xs border border-slate-200 rounded-lg">
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pesan Balasan Teks</label>
                            <textarea name="reply_text" x-model="editRule.reply_text" rows="4" placeholder="Tulis jawaban bot..."
                                      class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900"></textarea>
                            <p class="text-[11px] text-slate-400 mt-1">Gunakan tag <code>{nama}</code> untuk menyapa nama pengirim secara personal.</p>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                            <button type="button" @click="editModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">
                                Batal
                            </button>
                            <button type="submit" class="px-5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg transition shadow-subtle btn-press">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </section>

        {{-- ========================================================================= --}}
        {{-- TAB: LIVE CHAT & INBOX --}}
        {{-- ========================================================================= --}}
        <section x-show="tab === 'chat'" x-cloak>
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-card overflow-hidden grid grid-cols-1 md:grid-cols-12 min-h-[580px]">
                <!-- Contact List Sidebar (Col 4) -->
                <div class="md:col-span-4 border-r border-slate-200/80 flex flex-col bg-slate-50/50" x-data="{ searchContact: '' }">
                    <div class="p-3.5 border-b border-slate-200/80 bg-white">
                        <div class="flex items-center justify-between mb-2">
                            <div>
                                <h2 class="text-sm font-bold text-slate-900">Daftar Percakapan</h2>
                            </div>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                Live Sync
                            </span>
                        </div>
                        <!-- Input Cari Kontak -->
                        <div class="relative">
                            <input type="text" x-model="searchContact" placeholder="Cari nama atau nomor..."
                                   class="w-full pl-8 pr-3 py-1.5 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900 bg-slate-50">
                            <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                    </div>

                    <div class="overflow-y-auto divide-y divide-slate-100 flex-1">
                        @forelse($contacts as $c)
                            <a href="{{ route('chatbotwa.dashboard', ['tab' => 'chat', 'chat' => $c->phone]) }}"
                               x-show="!searchContact || @js(strtolower($c->name)).includes(searchContact.toLowerCase()) || @js((string) $c->phone).includes(searchContact)"
                               class="p-3 block transition rounded-xl mx-2 my-1 {{ $selectedPhone === $c->phone ? 'bg-[#E6EFEA] ring-1 ring-[#0F766E]/35 shadow-sm' : 'hover:bg-[#E6EFEA]/60' }}">
                                <div class="flex items-center justify-between mb-0.5">
                                    <div class="flex items-center gap-1.5 min-w-0">
                                        @if($c->is_inbound)
                                            <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0" title="Pesan baru masuk"></span>
                                        @endif
                                        <span class="text-xs text-slate-900 font-semibold truncate">{{ $c->name }}</span>
                                    </div>
                                    <span class="text-[10px] text-slate-400 whitespace-nowrap">{{ $c->latest_time ?: '' }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-[11px] text-slate-500 truncate flex-1">{{ $c->latest_message ?: 'Belum ada percakapan' }}</p>
                                    <span class="text-[9px] text-slate-400 font-mono">{{ substr($c->phone, -4) }}</span>
                                </div>
                            </a>
                        @empty
                            <div class="p-6 text-center text-xs text-slate-400">
                                Belum ada kontak tersimpan. Hubungkan WhatsApp untuk memulai.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Chat Messages Pane (Col 8) -->
                <div class="md:col-span-8 flex flex-col bg-white">
                    <div class="p-4 border-b border-slate-200/80 flex items-center justify-between bg-slate-50/70">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">{{ $selectedContact ? $selectedContact->name : 'Pilih Kontak' }}</h3>
                            <p class="text-xs text-slate-500 font-mono">{{ $selectedPhone ?: 'Tidak ada nomor yang dipilih' }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            @if($selectedPhone)
                                <span class="text-[11px] px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 font-medium">Sesi Aktif</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex-1 p-4 overflow-y-auto space-y-3 bg-[#f8fafc]/50 max-h-[420px] scroll-smooth" id="chat-stream"
                         x-init="$nextTick(() => { $el.scrollTop = $el.scrollHeight; })">
                        <template x-for="msg in liveChatMessages" :key="msg.id">
                            <div class="flex" :class="msg.direction === 'outbound' ? 'justify-end' : 'justify-start'">
                                <div class="max-w-[75%] px-4 py-2.5 rounded-2xl text-xs sm:text-sm shadow-subtle"
                                     :class="msg.direction === 'outbound' ? 'bg-[#0F766E] text-white rounded-br-none' : 'bg-[#F3F7F6] border border-[#D2DFDB] text-[#0F2E2B] rounded-bl-none'">
                                    <p class="whitespace-pre-line leading-relaxed" x-text="msg.body"></p>
                                    <span class="block text-[10px] mt-1 text-right flex items-center justify-end gap-1"
                                          :class="msg.direction === 'outbound' ? 'text-[#CCFBF1]' : 'text-[#3D5754]'">
                                        <span class="font-mono tabular-nums" x-text="msg.time"></span> &bull;
                                        <template x-if="msg.status === 'sent' || msg.status === 'received'">
                                            <span class="inline-flex items-center gap-0.5 font-semibold" :class="msg.direction === 'outbound' ? 'text-[#CCFBF1]' : 'text-[#0F766E]'">✓✓ Terkirim</span>
                                        </template>
                                        <template x-if="msg.status !== 'sent' && msg.status !== 'received'">
                                            <span class="inline-flex items-center gap-0.5 font-semibold" :class="msg.direction === 'outbound' ? 'text-[#FDE68A]' : 'text-[#9A3412]'">✕ Gagal</span>
                                        </template>
                                    </span>
                                </div>
                            </div>
                        </template>
                        <div x-show="liveChatMessages.length === 0" class="text-center py-16 text-slate-400 text-xs">
                            Belum ada riwayat percakapan dengan kontak ini.
                        </div>
                    </div>

                    @if($selectedPhone)
                        <div class="border-t border-slate-200/80 bg-white p-3">
                            <form action="{{ route('chatbotwa.send.manual') }}" method="POST" class="flex gap-2">
                                @csrf
                                <input type="hidden" name="phone" value="{{ $selectedPhone }}">
                                <input type="text" id="chat-reply-input" name="message" x-model="quickReplyText" placeholder="Ketik pesan balasan..." required
                                       class="flex-1 px-3.5 py-2 text-xs sm:text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900 focus:border-slate-900 transition">
                                <button type="submit" class="px-6 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg shadow-subtle transition btn-press flex items-center gap-1.5">
                                    <span>Kirim</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- ========================================================================= --}}
        {{-- TAB: BROADCAST TOOL --}}
        {{-- ========================================================================= --}}
        <section x-show="tab === 'broadcast'" x-cloak>
            <div class="max-w-3xl mx-auto" x-data="{ broadcastMessage: '' }">
                <!-- Form Kirim Pesan Massal -->
                <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-card">
                    <div class="mb-5 pb-4 border-b border-slate-100">
                        <h2 class="text-sm font-bold text-slate-900">Kirim Pesan Massal (Broadcast Campaign)</h2>
                    </div>

                    <form action="{{ route('chatbotwa.send.broadcast') }}" method="POST"
                          x-data="{
                              broadcastTarget: 'manual',
                              sending: false,
                              progress: 0,
                              totalEstimate: 1,
                              elapsedSec: 0,
                              startBroadcast(e) {
                                  if (this.sending) { e.preventDefault(); return; }
                                  if (!confirm('Kirim pesan massal sekarang ke target terpilih?')) { e.preventDefault(); return; }
                                  let count = 1;
                                  if (this.broadcastTarget === 'all_contacts') {
                                      count = Math.max(1, {{ (int) ($stats['total_contacts'] ?? 1) }});
                                  } else if (this.broadcastTarget === 'manual') {
                                      const raw = (this.$refs.phonesInput ? this.$refs.phonesInput.value : '') || '';
                                      const list = raw.split(/[\n,]+/).map(s => s.trim()).filter(Boolean);
                                      count = Math.max(1, list.length);
                                  } else {
                                      count = Math.max(1, {{ (int) ($stats['total_contacts'] ?? 1) }});
                                  }
                                  this.totalEstimate = count;
                                  this.sending = true;
                                  this.progress = 8;
                                  this.elapsedSec = 0;
                                  const estMs = Math.max(2000, count * 1600);
                                  const startedAt = Date.now();
                                  setInterval(() => {
                                      const diff = Date.now() - startedAt;
                                      this.elapsedSec = Math.floor(diff / 1000);
                                      const pct = Math.min(95, Math.round((diff / estMs) * 92) + 6);
                                      if (pct > this.progress) { this.progress = pct; }
                                  }, 250);
                              }
                          }"
                          @submit="startBroadcast($event)">
                        @csrf
                        <div class="mb-5">
                            <label class="block text-xs font-semibold text-slate-700 mb-2">Target Penerima</label>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <label class="flex items-center gap-2.5 p-3 border border-slate-200 rounded-lg cursor-pointer hover:bg-slate-50 transition"
                                       :class="broadcastTarget === 'manual' ? 'border-slate-900 bg-slate-50/60 font-semibold' : ''">
                                    <input type="radio" name="target_type" value="manual" x-model="broadcastTarget" class="text-slate-900 focus:ring-slate-900">
                                    <span class="text-xs text-slate-800">Nomor Manual</span>
                                </label>
                                <label class="flex items-center gap-2.5 p-3 border border-slate-200 rounded-lg cursor-pointer hover:bg-slate-50 transition"
                                       :class="broadcastTarget === 'all_contacts' ? 'border-slate-900 bg-slate-50/60 font-semibold' : ''">
                                    <input type="radio" name="target_type" value="all_contacts" x-model="broadcastTarget" class="text-slate-900 focus:ring-slate-900">
                                    <span class="text-xs text-slate-800">Semua Kontak ({{ $stats['total_contacts'] }})</span>
                                </label>
                                <label class="flex items-center gap-2.5 p-3 border border-slate-200 rounded-lg cursor-pointer hover:bg-slate-50 transition"
                                       :class="broadcastTarget === 'category' ? 'border-slate-900 bg-slate-50/60 font-semibold' : ''">
                                    <input type="radio" name="target_type" value="category" x-model="broadcastTarget" class="text-slate-900 focus:ring-slate-900">
                                    <span class="text-xs text-slate-800">Kategori Kontak</span>
                                </label>
                            </div>

                            <!-- Manual Phone List Input -->
                            <div class="mt-4" x-show="broadcastTarget === 'manual'">
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5" for="phones">
                                    Daftar Nomor Telepon (Pisahkan baris baru atau koma)
                                </label>
                                <textarea id="phones" x-ref="phonesInput" name="phones" rows="4" placeholder="081234567890&#10;089876543210&#10;6281122334455"
                                          class="w-full px-3 py-2 text-xs font-mono border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900"></textarea>
                            </div>

                            <!-- Category Selector Input -->
                            <div class="mt-4" x-show="broadcastTarget === 'category'" x-cloak>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Kategori Kontak Tujuan</label>
                                <select name="category" class="w-full px-3 py-2 text-xs font-medium border border-slate-200 rounded-lg bg-white focus:outline-none focus:ring-1 focus:ring-slate-900">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat }}">{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-5">
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="block text-xs font-semibold text-slate-700" for="broadcast_message">
                                    Isi Pesan Broadcast
                                </label>
                                <span class="text-[11px] text-slate-500">
                                    Gunakan <code class="bg-slate-100 text-slate-800 px-1 py-0.5 rounded font-mono font-semibold">{nama}</code> untuk nama personal penerima
                                </span>
                            </div>
                            <textarea id="broadcast_message" name="message" x-model="broadcastMessage" rows="5" placeholder="Contoh: Halo {nama}, berikut pengumuman penting hari ini..." required
                                      class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900"></textarea>
                        </div>

                        <div class="mb-5 p-3 bg-slate-50 border border-slate-200 rounded-lg flex items-center gap-2 text-xs text-slate-600">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span>Sistem otomatis menyisipkan jeda 1–2 detik per pesan agar nomor WhatsApp tetap aman dari blokir/spam.</span>
                        </div>

                        <!-- Progress Bar Pengiriman Broadcast -->
                        <div x-show="sending" x-cloak class="mb-5 p-4 rounded-xl bg-[#EAF0EE] border border-[#0F766E]/25 space-y-2.5">
                            <div class="flex items-center justify-between text-xs font-semibold text-ink">
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-[#0F766E] animate-spin shrink-0" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                    </svg>
                                    <span>Mengirim pesan massal dengan jeda aman (<span class="tabular-nums" x-text="totalEstimate"></span> target)...</span>
                                </span>
                                <span class="font-mono tabular-nums text-[#0F766E]" x-text="progress + '%'"></span>
                            </div>
                            <div class="w-full h-2.5 bg-[#CBD5D1] rounded-full overflow-hidden">
                                <div class="h-full bg-[#0F766E] rounded-full transition-all duration-300 ease-out" :style="'width: ' + progress + '%'"></div>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-muted">
                                <span>Mohon tunggu dan jangan tutup halaman sampai pengiriman selesai.</span>
                                <span class="font-mono tabular-nums" x-text="elapsedSec + ' detik'"></span>
                            </div>
                        </div>

                        <button type="submit" :disabled="sending" class="w-full py-2.5 px-4 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg shadow-sm transition btn-press flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed">
                            <template x-if="!sending">
                                <span class="flex items-center gap-2">
                                    <span>Kirim Pesan Massal Sekarang</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </span>
                            </template>
                            <template x-if="sending">
                                <span class="flex items-center gap-2">
                                    <span>Sedang Mengirim Broadcast...</span>
                                </span>
                            </template>
                        </button>
                    </form>
                </div>
            </div>
        </section>

        {{-- ========================================================================= --}}
        {{-- TAB: CEK NOMOR WHATSAPP (UTILITAS) --}}
        {{-- ========================================================================= --}}
        <section x-show="tab === 'checker'" x-cloak class="space-y-4">
            <!-- Sub-tab Navigation for Laporan & Utilitas -->
            <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-xl w-fit">
                <button type="button" @click="tab = 'logs'" class="px-3.5 py-1.5 rounded-lg text-xs transition text-slate-600 hover:text-slate-900 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Riwayat Log Pesan</span>
                </button>
                <button type="button" @click="tab = 'checker'" class="px-3.5 py-1.5 rounded-lg text-xs transition bg-white text-slate-900 font-bold shadow-subtle flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Cek Nomor WA</span>
                </button>
                <button type="button" @click="tab = 'groups'" class="px-3.5 py-1.5 rounded-lg text-xs transition text-slate-600 hover:text-slate-900 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Grup WhatsApp ({{ count($groups) }})</span>
                </button>
            </div>

            <div class="max-w-2xl mx-auto bg-white p-6 rounded-xl border border-slate-200/80 shadow-card">
                <div class="mb-5 pb-4 border-b border-slate-100">
                    <h2 class="text-sm font-bold text-slate-900">Validasi & Cek Nomor WhatsApp</h2>
                </div>

                <form action="{{ route('chatbotwa.tools.check_user') }}" method="POST" class="mb-6">
                    @csrf
                    <div class="flex gap-2">
                        <input type="text" name="phone" placeholder="Masukkan nomor (Contoh: 08123456789 atau 628...)" required
                               class="flex-1 px-3.5 py-2 text-xs sm:text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900">
                        <button type="submit" class="px-5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg shadow-sm transition btn-press">
                            Cek Status Nomor
                        </button>
                    </div>
                </form>

                @if($userCheckResult)
                    <div class="p-5 rounded-xl border border-emerald-200 bg-emerald-50/50 flex items-center gap-4">
                        @if(!empty($userCheckResult['avatar']))
                            <img src="{{ $userCheckResult['avatar'] }}" alt="Avatar" class="w-14 h-14 rounded-full border border-white shadow-sm object-cover">
                        @else
                            <div class="w-14 h-14 rounded-full bg-emerald-200 text-emerald-800 flex items-center justify-center font-bold text-lg">
                                WA
                            </div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-100 text-emerald-800 mb-1">
                                &check; Terdaftar di WhatsApp
                            </span>
                            <h3 class="font-bold text-slate-900 text-sm font-mono">{{ $userCheckResult['phone'] }}</h3>
                            <p class="text-[11px] text-slate-500 font-mono">{{ $userCheckResult['jid'] }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        {{-- ========================================================================= --}}
        {{-- TAB: GRUP WHATSAPP (UTILITAS) --}}
        {{-- ========================================================================= --}}
        <section x-show="tab === 'groups'" x-cloak class="space-y-4">
            <!-- Sub-tab Navigation for Laporan & Utilitas -->
            <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-xl w-fit">
                <button type="button" @click="tab = 'logs'" class="px-3.5 py-1.5 rounded-lg text-xs transition text-slate-600 hover:text-slate-900 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Riwayat Log Pesan</span>
                </button>
                <button type="button" @click="tab = 'checker'" class="px-3.5 py-1.5 rounded-lg text-xs transition text-slate-600 hover:text-slate-900 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Cek Nomor WA</span>
                </button>
                <button type="button" @click="tab = 'groups'" class="px-3.5 py-1.5 rounded-lg text-xs transition bg-white text-slate-900 font-bold shadow-subtle flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>Grup WhatsApp ({{ count($groups) }})</span>
                </button>
            </div>

            <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-card">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Daftar Grup WhatsApp Bot</h2>
                    </div>
                    <span class="text-xs text-slate-400 font-mono">{{ count($groups) }} Grup</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse($groups as $grp)
                        <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 flex flex-col justify-between card-lift">
                            <div>
                                <h3 class="font-bold text-xs sm:text-sm text-slate-900 truncate">{{ $grp['Name'] ?? ($grp['subject'] ?? 'Grup WhatsApp') }}</h3>
                                <p class="text-[11px] text-slate-400 font-mono mt-0.5 truncate">{{ $grp['JID'] ?? ($grp['jid'] ?? '') }}</p>
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-200/80 flex items-center justify-between text-xs">
                                <span class="text-slate-500 font-medium">{{ count($grp['Participants'] ?? []) }} Peserta</span>
                                <a href="{{ route('chatbotwa.dashboard', ['tab' => 'chat']) }}" class="text-slate-900 font-semibold hover:underline">
                                    Buka Live Chat &rarr;
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12 text-slate-400 text-xs">
                            Bot belum bergabung ke grup WhatsApp mana pun.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- ========================================================================= --}}
        {{-- TAB: ATURAN AUTO-REPLY / FAQ LAYANAN --}}
        {{-- ========================================================================= --}}
        <section x-show="tab === 'rules'" x-cloak>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6"
                 x-data="{
                     autoReplyType: 'text',
                     previewKeyword: '',
                     previewReplyText: '',
                     searchRule: '',
                     filterType: 'all',
                     filterStatus: 'all',
                     matchRule(rule) {
                         const matchKeyword = !this.searchRule || 
                             rule.keyword.toLowerCase().includes(this.searchRule.toLowerCase()) || 
                             (rule.reply_text && rule.reply_text.toLowerCase().includes(this.searchRule.toLowerCase()));
                         const matchType = this.filterType === 'all' || rule.reply_type === this.filterType;
                         const matchStatus = this.filterStatus === 'all' || 
                             (this.filterStatus === 'active' && rule.is_active) || 
                             (this.filterStatus === 'inactive' && !rule.is_active);
                         return matchKeyword && matchType && matchStatus;
                     }
                 }">
                <!-- Form Tambah Rule -->
                <div class="lg:col-span-5 bg-white p-6 rounded-xl border border-slate-200/80 shadow-card">
                    <h2 class="text-sm font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Tambah Aturan Balasan Otomatis</h2>

                    <form action="{{ route('chatbotwa.auto-replies.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5" for="keyword">
                                Kata Kunci (Keyword)
                            </label>
                            <input type="text" id="keyword" name="keyword" x-model="previewKeyword" placeholder="Contoh: info, syarat, 1, pendaftaran" required
                                   class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900">
                            <p class="text-[11px] text-slate-400 mt-1">Bisa berupa kata kunci atau angka menu (contoh: <strong>1</strong> atau <strong>info</strong>).</p>
                        </div>

                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5" for="match_type">
                                Cara Pencocokan Pesan
                            </label>
                            <select id="match_type" name="match_type" class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900">
                                <option value="contains">Pesan Mengandung Kata Ini (Disarankan - Mudah Cocok)</option>
                                <option value="exact">Pesan Harus Sama Persis</option>
                                <option value="starts_with">Pesan Diawali Kata Ini</option>
                            </select>
                        </div>

                        <!-- Selector Format Balasan Media -->
                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Format Balasan WhatsApp
                            </label>
                            <div class="grid grid-cols-4 gap-1.5 p-1 bg-slate-100 rounded-lg text-xs">
                                <button type="button" @click="autoReplyType = 'text'" :class="autoReplyType === 'text' ? 'bg-white font-bold text-slate-900 shadow-subtle' : 'text-slate-600 hover:text-slate-900'" class="py-1.5 flex items-center justify-center gap-1 rounded-md transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                    Teks
                                </button>
                                <button type="button" @click="autoReplyType = 'image'" :class="autoReplyType === 'image' ? 'bg-white font-bold text-slate-900 shadow-subtle' : 'text-slate-600 hover:text-slate-900'" class="py-1.5 flex items-center justify-center gap-1 rounded-md transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Gambar
                                </button>
                                <button type="button" @click="autoReplyType = 'file'" :class="autoReplyType === 'file' ? 'bg-white font-bold text-slate-900 shadow-subtle' : 'text-slate-600 hover:text-slate-900'" class="py-1.5 flex items-center justify-center gap-1 rounded-md transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    PDF/File
                                </button>
                                <button type="button" @click="autoReplyType = 'location'" :class="autoReplyType === 'location' ? 'bg-white font-bold text-slate-900 shadow-subtle' : 'text-slate-600 hover:text-slate-900'" class="py-1.5 flex items-center justify-center gap-1 rounded-md transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Lokasi
                                </button>
                            </div>
                            <input type="hidden" name="reply_type" :value="autoReplyType">
                        </div>

                        <!-- Upload Gambar / Brosur -->
                        <div x-show="autoReplyType === 'image'" x-cloak class="mb-4 p-3.5 bg-emerald-50/60 rounded-xl border border-emerald-100">
                            <label class="block text-xs font-semibold text-slate-800 mb-1">
                                Upload Foto / Brosur (.jpg, .png, .webp)
                            </label>
                            <input type="file" name="image_file" accept="image/*"
                                   class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-slate-900 file:text-white hover:file:bg-slate-800">
                        </div>

                        <!-- Upload Dokumen / Formulir PDF -->
                        <div x-show="autoReplyType === 'file'" x-cloak class="mb-4 p-3.5 bg-indigo-50/60 rounded-xl border border-indigo-100">
                            <label class="block text-xs font-semibold text-slate-800 mb-1">
                                Upload Dokumen PDF / Formulir (.pdf, .docx, .xlsx, .zip)
                            </label>
                            <input type="file" name="doc_file" accept=".pdf,.doc,.docx,.xls,.xlsx,.zip"
                                   class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-slate-900 file:text-white hover:file:bg-slate-800">
                        </div>

                        <!-- Titik Koordinat Lokasi -->
                        <div x-show="autoReplyType === 'location'" x-cloak class="mb-4 p-3.5 bg-amber-50/60 rounded-xl border border-amber-100 space-y-2">
                            <label class="block text-xs font-semibold text-slate-800">
                                Titik Koordinat Lokasi Kantor (Google Maps)
                            </label>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="text-[10px] text-slate-500">Latitude</label>
                                    <input type="text" name="latitude" value="-6.175392" placeholder="-6.175392"
                                           class="w-full px-2.5 py-1.5 text-xs border border-slate-200 rounded-lg">
                                </div>
                                <div>
                                    <label class="text-[10px] text-slate-500">Longitude</label>
                                    <input type="text" name="longitude" value="106.827153" placeholder="106.827153"
                                           class="w-full px-2.5 py-1.5 text-xs border border-slate-200 rounded-lg">
                                </div>
                            </div>
                        </div>

                        <!-- Teks Pesan / Caption -->
                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5" for="reply_text">
                                <span x-text="autoReplyType === 'text' ? 'Pesan Balasan Teks' : 'Keterangan / Caption Pesan (Opsional)'"></span>
                            </label>
                            <textarea id="reply_text" name="reply_text" x-model="previewReplyText" rows="4" placeholder="Tulis jawaban bot atau keterangan lampiran. Gunakan {nama} untuk menyebut nama pengirim."
                                      class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900"></textarea>
                        </div>

                        <!-- Live Preview Gelembung Chat WhatsApp -->
                        <div class="mb-4 p-3.5 bg-slate-100/80 rounded-xl border border-slate-200">
                            <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2 flex items-center gap-1">
                                <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Pratinjau Balasan WhatsApp
                            </span>
                            <div class="space-y-2">
                                <!-- Pesan Masuk dari Pengguna -->
                                <div class="flex justify-start">
                                    <div class="bg-white px-3 py-1.5 rounded-lg rounded-bl-none text-xs text-slate-800 shadow-sm border border-slate-200 max-w-[85%]">
                                        <span x-text="previewKeyword ? previewKeyword : 'info pendaftaran'"></span>
                                        <span class="block text-[9px] text-slate-400 text-right mt-0.5">10:00</span>
                                    </div>
                                </div>
                                <!-- Balasan Bot -->
                                <div class="flex justify-end">
                                    <div class="bg-[#dcf8c6] px-3 py-1.5 rounded-lg rounded-br-none text-xs text-slate-900 shadow-sm border border-emerald-200/60 max-w-[85%]">
                                        <span class="whitespace-pre-line" x-text="previewReplyText ? previewReplyText.replace('{nama}', '[Nama Pengirim]').replace('{name}', '[Nama Pengirim]') : 'Berikut informasi layanan kami...'"></span>
                                        <span class="block text-[9px] text-slate-500 text-right mt-0.5">10:00 &bull; ✓✓</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-2.5 px-4 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg shadow-sm transition btn-press">
                            Simpan Aturan Baru
                        </button>
                    </form>
                </div>

                <!-- Daftar Rules Aktif -->
                <div class="lg:col-span-7 bg-white p-6 rounded-xl border border-slate-200/80 shadow-card">
                    <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Daftar Aturan Balasan Otomatis</h2>
                        </div>
                        <span class="text-xs text-slate-400 font-medium font-mono">{{ count($autoReplies) }} Aturan Tersimpan</span>
                    </div>

                    <!-- Bar Pencarian & Filter Cepat (Feature 6) -->
                    <div class="mb-4 grid grid-cols-1 sm:grid-cols-12 gap-2 bg-slate-50 p-2.5 rounded-xl border border-slate-200/80">
                        <div class="sm:col-span-6 relative">
                            <input type="text" x-model="searchRule" placeholder="Cari kata kunci / isi balasan..."
                                   class="w-full pl-8 pr-3 py-1.5 text-xs bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900">
                            <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <div class="sm:col-span-3">
                            <select x-model="filterType" class="w-full px-2.5 py-1.5 text-xs bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900">
                                <option value="all">Semua Tipe</option>
                                <option value="text">Teks</option>
                                <option value="image">Gambar</option>
                                <option value="file">Dokumen PDF</option>
                                <option value="location">Lokasi</option>
                            </select>
                        </div>
                        <div class="sm:col-span-3">
                            <select x-model="filterStatus" class="w-full px-2.5 py-1.5 text-xs bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900">
                                <option value="all">Semua Status</option>
                                <option value="active">Aktif Saja</option>
                                <option value="inactive">Nonaktif Saja</option>
                            </select>
                        </div>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse($autoReplies as $rule)
                            <div class="py-3.5 flex items-start justify-between gap-4"
                                 x-show="matchRule({{ json_encode($rule->toArray()) }})">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-mono font-bold text-xs bg-slate-100 px-2 py-0.5 rounded text-slate-900">
                                            {{ $rule->keyword }}
                                        </span>
                                        <span class="text-[11px] text-slate-500 font-medium">[{{ $rule->match_type }}]</span>

                                        @if(($rule->reply_type ?? 'text') === 'image')
                                            <span class="text-[10px] px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-semibold inline-flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                Gambar
                                            </span>
                                        @elseif(($rule->reply_type ?? 'text') === 'file')
                                            <span class="text-[10px] px-2 py-0.5 rounded bg-indigo-100 text-indigo-800 font-semibold inline-flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                Dokumen
                                            </span>
                                        @elseif(($rule->reply_type ?? 'text') === 'location')
                                            <span class="text-[10px] px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-semibold inline-flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                Lokasi
                                            </span>
                                        @else
                                            <span class="text-[10px] px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium inline-flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                                Teks
                                            </span>
                                        @endif

                                        <span class="text-[10px] px-2 py-0.5 rounded-full {{ $rule->is_active ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $rule->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </div>

                                    @if($rule->reply_text)
                                        <p class="text-xs text-slate-600 mt-1.5 whitespace-pre-line line-clamp-3 leading-relaxed">{{ $rule->reply_text }}</p>
                                    @endif

                                    @if($rule->media_path)
                                        <div class="mt-2 flex items-center gap-2">
                                            @if(($rule->reply_type ?? 'text') === 'image')
                                                <a href="{{ asset('storage/' . $rule->media_path) }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] text-emerald-700 hover:underline font-medium">
                                                    <img src="{{ asset('storage/' . $rule->media_path) }}" alt="Preview" class="w-8 h-8 rounded object-cover border border-slate-200">
                                                    <span>Lihat Foto / Brosur &rarr;</span>
                                                </a>
                                            @elseif(($rule->reply_type ?? 'text') === 'file')
                                                <a href="{{ asset('storage/' . $rule->media_path) }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] text-indigo-700 hover:underline font-mono bg-indigo-50/60 px-2.5 py-1 rounded-md border border-indigo-100">
                                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                                    <span>{{ $rule->media_name ?: 'Unduh File Dokumen / PDF' }}</span>
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <div class="flex items-center gap-1 shrink-0">
                                    <!-- Tombol Edit Aturan (Icon) -->
                                    <button type="button" 
                                            @click="openEdit({{ json_encode($rule->toArray()) }})" 
                                            title="Edit Aturan"
                                            class="p-1.5 text-slate-500 hover:text-slate-900 hover:bg-slate-100 rounded-lg border border-slate-200 transition btn-press">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>

                                    <!-- Tombol Aktif / Nonaktif (Icon) -->
                                    <form action="{{ route('chatbotwa.auto-replies.toggle', $rule) }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                                title="{{ $rule->is_active ? 'Matikan Aturan' : 'Aktifkan Aturan' }}"
                                                class="p-1.5 rounded-lg border transition btn-press {{ $rule->is_active ? 'text-amber-600 border-amber-200 hover:bg-amber-50' : 'text-emerald-600 border-emerald-200 hover:bg-emerald-50' }}">
                                            @if($rule->is_active)
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            @else
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            @endif
                                        </button>
                                    </form>

                                    <!-- Tombol Hapus (Icon) -->
                                    <form action="{{ route('chatbotwa.auto-replies.destroy', $rule) }}" method="POST" onsubmit="return confirm('Hapus aturan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                title="Hapus Aturan"
                                                class="p-1.5 rounded-lg text-rose-500 border border-rose-200 hover:bg-rose-50 hover:text-rose-700 transition btn-press">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12 text-slate-400 text-xs">
                                Belum ada aturan auto-reply yang dibuat.
                            </div>
                        @endforelse
                    </div>

                    <!-- Panel Pengaturan Balasan Default (Smart Fallback) -->
                    <div class="mt-6 pt-5 border-t border-slate-200">
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h3 class="text-xs font-bold text-slate-900 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Pengaturan Pesan Default (Jika Chat Tidak Cocok)
                                </h3>
                            </div>
                        </div>

                        <form action="{{ route('chatbotwa.settings.fallback') }}" method="POST" class="bg-slate-50/70 p-4 rounded-xl border border-slate-200">
                            @csrf
                            <div class="flex items-center gap-2 mb-3">
                                <input type="checkbox" id="fallback_enabled" name="fallback_enabled" value="1" {{ ($fallbackEnabled ?? true) ? 'checked' : '' }}
                                       class="rounded border-slate-300 text-slate-900 focus:ring-slate-900 h-4 w-4">
                                <label for="fallback_enabled" class="text-xs font-semibold text-slate-800 cursor-pointer">
                                    Aktifkan Balasan Otomatis untuk Chat Tak Dikenal
                                </label>
                            </div>

                            <div class="mb-3">
                                <label class="block text-[11px] font-semibold text-slate-700 mb-1">
                                    Isi Pesan Fallback (Gunakan tag <code>{nama}</code> untuk menyapa):
                                </label>
                                <textarea name="fallback_text" rows="2" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900 bg-white" placeholder="Tulis balasan saat kata kunci tidak cocok...">{{ $fallbackText ?? "Halo {nama}! Pesan Anda telah kami terima. Ketik *MENU* untuk melihat daftar informasi otomatis, atau tunggu admin kami menghubungi Anda." }}</textarea>
                            </div>

                            <div class="flex justify-between items-center text-[11px] text-slate-500">
                                <span>* Jika dinonaktifkan, bot akan diam saat chat tidak dikenali.</span>
                                <button type="submit" class="px-3.5 py-1.5 bg-slate-900 hover:bg-slate-800 text-white font-semibold rounded-lg text-xs transition btn-press">
                                    Simpan Pengaturan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Edit Aturan Balasan Otomatis -->
            <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
                <div @click.away="editModal = false" class="bg-white w-full max-w-lg rounded-2xl border border-slate-200 shadow-elevated p-6 relative">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Perbarui Aturan Balasan Otomatis</h3>
                        </div>
                        <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form :action="'{{ url('chatbotwa/auto-replies') }}/' + editRule.id" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="reply_type" :value="editRule.reply_type">

                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Kunci (Keyword)</label>
                            <input type="text" name="keyword" x-model="editRule.keyword" required
                                   class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900">
                        </div>

                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Cara Pencocokan Pesan</label>
                            <select name="match_type" x-model="editRule.match_type" class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900">
                                <option value="contains">Pesan Mengandung Kata Ini (Disarankan - Mudah Cocok)</option>
                                <option value="exact">Pesan Harus Sama Persis</option>
                                <option value="starts_with">Pesan Diawali Kata Ini</option>
                            </select>
                        </div>

                        <!-- Update Lampiran Gambar jika tipe image -->
                        <div x-show="editRule.reply_type === 'image'" class="mb-4 p-3 bg-emerald-50/60 rounded-xl border border-emerald-100">
                            <label class="block text-xs font-semibold text-slate-800 mb-1">Ganti Foto / Brosur (Opsional)</label>
                            <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-slate-900 file:text-white">
                        </div>

                        <!-- Update Lampiran Dokumen jika tipe file -->
                        <div x-show="editRule.reply_type === 'file'" class="mb-4 p-3 bg-indigo-50/60 rounded-xl border border-indigo-100">
                            <label class="block text-xs font-semibold text-slate-800 mb-1">Ganti Dokumen PDF / Berkas (Opsional)</label>
                            <input type="file" name="doc_file" accept=".pdf,.doc,.docx,.xls,.xlsx,.zip" class="w-full text-xs text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-slate-900 file:text-white">
                        </div>

                        <!-- Update Koordinat jika tipe location -->
                        <div x-show="editRule.reply_type === 'location'" class="mb-4 grid grid-cols-2 gap-2 p-3 bg-amber-50/60 rounded-xl border border-amber-100">
                            <div>
                                <label class="text-[10px] text-slate-500">Latitude</label>
                                <input type="text" name="latitude" x-model="editRule.latitude" class="w-full px-2.5 py-1.5 text-xs border border-slate-200 rounded-lg">
                            </div>
                            <div>
                                <label class="text-[10px] text-slate-500">Longitude</label>
                                <input type="text" name="longitude" x-model="editRule.longitude" class="w-full px-2.5 py-1.5 text-xs border border-slate-200 rounded-lg">
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pesan Balasan Teks</label>
                            <textarea name="reply_text" x-model="editRule.reply_text" rows="4" placeholder="Tulis jawaban bot..."
                                      class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900"></textarea>
                            <p class="text-[11px] text-slate-400 mt-1">Gunakan tag <code>{nama}</code> untuk menyapa nama pengirim secara personal.</p>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                            <button type="button" @click="editModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">
                                Batal
                            </button>
                            <button type="submit" class="px-5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg transition shadow-subtle btn-press">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        {{-- ========================================================================= --}}
        {{-- TAB: BUKU KONTAK --}}
        {{-- ========================================================================= --}}
        <section x-show="tab === 'contacts'" x-cloak
                 x-data="{
                     searchQuery: '',
                     contactModalOpen: false,
                     isEditing: false,
                     editContactId: null,
                     editActionUrl: '{{ route('chatbotwa.contacts.store') }}',
                     formData: {
                         name: '',
                         phone: '',
                         category: ''
                     },
                     openCreate() {
                         this.isEditing = false;
                         this.editContactId = null;
                         this.editActionUrl = '{{ route('chatbotwa.contacts.store') }}';
                         this.formData = { name: '', phone: '', category: '' };
                         this.contactModalOpen = true;
                     },
                     openEdit(contact) {
                         this.isEditing = true;
                         this.editContactId = contact.id;
                         this.editActionUrl = '{{ url('chatbotwa/contacts') }}/' + contact.id;
                         this.formData = {
                             name: contact.name,
                             phone: contact.phone,
                             category: contact.category || ''
                         };
                         this.contactModalOpen = true;
                     },
                     closeModal() {
                         this.contactModalOpen = false;
                         this.isEditing = false;
                         this.editContactId = null;
                     }
                 }">
            <!-- Tabel Buku Kontak Full-Width Bersih & Lapang -->
            <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-card">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5 pb-4 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Daftar Buku Kontak WhatsApp</h2>
                        <p class="text-xs text-slate-500 mt-0.5">{{ count($contacts) }} Kontak Tersimpan di Database</p>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <!-- Kotak Pencarian Kontak -->
                        <div class="relative w-full sm:w-64">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </span>
                            <input type="text" x-model="searchQuery" placeholder="Cari nama atau nomor WA..." class="w-full pl-9 pr-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900 focus:border-slate-900 transition">
                        </div>

                        <!-- Tombol Tambah Kontak (Buka Modal Pop-up) -->
                        <button type="button" @click="openCreate()" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg shadow-sm transition btn-press flex items-center gap-1.5 shrink-0">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Tambah Kontak</span>
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="text-[11px] text-slate-700 uppercase bg-slate-50 border-b border-slate-200 font-semibold">
                            <tr>
                                <th class="px-5 py-3.5">Nama Kontak</th>
                                <th class="px-5 py-3.5">Nomor WhatsApp</th>
                                <th class="px-5 py-3.5">Kategori / Tag</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($contacts as $c)
                                <tr class="hover:bg-slate-50/70 transition"
                                    x-show="!searchQuery || '{{ strtolower($c->name) }}'.includes(searchQuery.toLowerCase()) || '{{ $c->phone }}'.includes(searchQuery)">
                                    <td class="px-5 py-3.5">
                                        <div class="font-semibold text-slate-900 text-xs sm:text-sm">{{ $c->name }}</div>
                                    </td>
                                    <td class="px-5 py-3.5 font-mono text-slate-600">{{ $c->phone }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="inline-flex items-center px-2.5 py-0.5 text-[11px] rounded-full bg-slate-100 font-medium text-slate-700 border border-slate-200/60">
                                            {{ $c->category }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <div class="inline-flex items-center justify-end gap-2 flex-wrap">
                                            <a href="{{ route('chatbotwa.dashboard', ['tab' => 'chat', 'chat' => $c->phone]) }}" class="px-3 py-1.5 text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg transition inline-flex items-center gap-1.5 shadow-xs">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                                <span>Live Chat</span>
                                            </a>
                                            <!-- Tombol Edit (Buka Modal Pop-up) -->
                                            <button type="button"
                                                    @click="openEdit({ id: {{ $c->id }}, name: @js($c->name), phone: @js($c->phone), category: @js($c->category) })"
                                                    class="px-3 py-1.5 text-xs font-semibold bg-white border border-slate-200 hover:bg-slate-50 hover:border-slate-300 text-slate-700 rounded-lg transition inline-flex items-center gap-1.5 shadow-xs">
                                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                <span>Edit</span>
                                            </button>
                                            <!-- Tombol Hapus -->
                                            <form action="{{ route('chatbotwa.contacts.destroy', $c) }}" method="POST" onsubmit="return confirm('Hapus kontak ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1.5 text-xs font-semibold text-rose-600 rounded-lg border border-rose-200 hover:bg-rose-50 transition inline-flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-12 text-center text-slate-400 text-xs">
                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            <span>Belum ada kontak tersimpan. Klik <strong>Tambah Kontak</strong> untuk mulai menyimpan kontak WhatsApp.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ========================================================================= -->
            <!-- MODAL POP-UP: TAMBAH & EDIT KONTAK (INTERAKTIF & RINGKAS) -->
            <!-- ========================================================================= -->
            <div x-show="contactModalOpen" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0">

                <div @click.away="closeModal()"
                     class="bg-white w-full max-w-md rounded-2xl border border-slate-200 shadow-elevated overflow-hidden transition-all">
                    
                    <!-- Modal Header -->
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xs"
                                 :class="isEditing ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700'">
                                <template x-if="!isEditing">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                </template>
                                <template x-if="isEditing">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </template>
                            </div>
                            <div>
                                <h3 class="font-bold text-sm text-slate-900" x-text="isEditing ? 'Edit Kontak WhatsApp' : 'Tambah Kontak Baru'"></h3>
                            </div>
                        </div>
                        <button type="button" @click="closeModal()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Modal Body / Form -->
                    <form :action="isEditing ? editActionUrl : '{{ route('chatbotwa.contacts.store') }}'" method="POST" class="p-6 space-y-4">
                        @csrf
                        <template x-if="isEditing">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5" for="modal_contact_name">
                                Nama Lengkap
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </span>
                                <input type="text" id="modal_contact_name" name="name" x-model="formData.name" placeholder="Contoh: Adi Santoso" required
                                       class="w-full pl-9 pr-3 py-2 text-xs sm:text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900 focus:border-slate-900 transition">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5" for="modal_contact_phone">
                                Nomor WhatsApp
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </span>
                                <input type="text" id="modal_contact_phone" name="phone" x-model="formData.phone" placeholder="0812... atau 628..." required
                                       class="w-full pl-9 pr-3 py-2 text-xs sm:text-sm font-mono border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900 focus:border-slate-900 transition">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5" for="modal_contact_category">
                                Kategori / Tag
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                </span>
                                <input type="text" id="modal_contact_category" name="category" x-model="formData.category" placeholder="Contoh: Pelanggan, Tim PKL, VIP"
                                       class="w-full pl-9 pr-3 py-2 text-xs sm:text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900 focus:border-slate-900 transition">
                            </div>
                        </div>

                        <!-- Modal Actions -->
                        <div class="flex items-center justify-end gap-2 pt-4 border-t border-slate-100">
                            <button type="button" @click="closeModal()" class="px-4 py-2 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold rounded-lg transition">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-5 py-2 text-white text-xs font-semibold rounded-lg shadow-sm transition btn-press inline-flex items-center gap-1.5"
                                    :class="isEditing ? 'bg-amber-600 hover:bg-amber-700' : 'bg-slate-900 hover:bg-slate-800'">
                                <template x-if="!isEditing">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                </template>
                                <template x-if="isEditing">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </template>
                                <span x-text="isEditing ? 'Perbarui Kontak' : 'Simpan Kontak'"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Edit Aturan Balasan Otomatis -->
            <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
                <div @click.away="editModal = false" class="bg-white w-full max-w-lg rounded-2xl border border-slate-200 shadow-elevated p-6 relative">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Perbarui Aturan Balasan Otomatis</h3>
                        </div>
                        <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form :action="'{{ url('chatbotwa/auto-replies') }}/' + editRule.id" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="reply_type" :value="editRule.reply_type">

                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Kunci (Keyword)</label>
                            <input type="text" name="keyword" x-model="editRule.keyword" required
                                   class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900">
                        </div>

                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Cara Pencocokan Pesan</label>
                            <select name="match_type" x-model="editRule.match_type" class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900">
                                <option value="contains">Pesan Mengandung Kata Ini (Disarankan - Mudah Cocok)</option>
                                <option value="exact">Pesan Harus Sama Persis</option>
                                <option value="starts_with">Pesan Diawali Kata Ini</option>
                            </select>
                        </div>

                        <!-- Update Lampiran Gambar jika tipe image -->
                        <div x-show="editRule.reply_type === 'image'" class="mb-4 p-3 bg-emerald-50/60 rounded-xl border border-emerald-100">
                            <label class="block text-xs font-semibold text-slate-800 mb-1">Ganti Foto / Brosur (Opsional)</label>
                            <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-slate-900 file:text-white">
                        </div>

                        <!-- Update Lampiran Dokumen jika tipe file -->
                        <div x-show="editRule.reply_type === 'file'" class="mb-4 p-3 bg-indigo-50/60 rounded-xl border border-indigo-100">
                            <label class="block text-xs font-semibold text-slate-800 mb-1">Ganti Dokumen PDF / Berkas (Opsional)</label>
                            <input type="file" name="doc_file" accept=".pdf,.doc,.docx,.xls,.xlsx,.zip" class="w-full text-xs text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-slate-900 file:text-white">
                        </div>

                        <!-- Update Koordinat jika tipe location -->
                        <div x-show="editRule.reply_type === 'location'" class="mb-4 grid grid-cols-2 gap-2 p-3 bg-amber-50/60 rounded-xl border border-amber-100">
                            <div>
                                <label class="text-[10px] text-slate-500">Latitude</label>
                                <input type="text" name="latitude" x-model="editRule.latitude" class="w-full px-2.5 py-1.5 text-xs border border-slate-200 rounded-lg">
                            </div>
                            <div>
                                <label class="text-[10px] text-slate-500">Longitude</label>
                                <input type="text" name="longitude" x-model="editRule.longitude" class="w-full px-2.5 py-1.5 text-xs border border-slate-200 rounded-lg">
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pesan Balasan Teks</label>
                            <textarea name="reply_text" x-model="editRule.reply_text" rows="4" placeholder="Tulis jawaban bot..."
                                      class="w-full px-3 py-2 text-xs sm:text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-slate-900"></textarea>
                            <p class="text-[11px] text-slate-400 mt-1">Gunakan tag <code>{nama}</code> untuk menyapa nama pengirim secara personal.</p>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                            <button type="button" @click="editModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">
                                Batal
                            </button>
                            <button type="submit" class="px-5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg transition shadow-subtle btn-press">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </section>

        {{-- ========================================================================= --}}
        {{-- TAB: LOG AKTIVITAS PESAN & LAPORAN --}}
        {{-- ========================================================================= --}}
        <section x-show="tab === 'logs'" x-cloak class="space-y-4">
            <!-- Sub-tab Navigation for Laporan & Utilitas -->
            <div class="flex items-center justify-between flex-wrap gap-3 pb-2 border-b border-slate-200/80">
                <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-xl">
                    <button type="button" @click="tab = 'logs'" :class="tab === 'logs' ? 'bg-white text-slate-900 font-bold shadow-subtle' : 'text-slate-600 hover:text-slate-900'" class="px-3.5 py-1.5 rounded-lg text-xs transition flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        Riwayat Log Pesan
                    </button>
                    <button type="button" @click="tab = 'checker'" :class="tab === 'checker' ? 'bg-white text-slate-900 font-bold shadow-subtle' : 'text-slate-600 hover:text-slate-900'" class="px-3.5 py-1.5 rounded-lg text-xs transition flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Cek Nomor WA
                    </button>
                    <button type="button" @click="tab = 'groups'" :class="tab === 'groups' ? 'bg-white text-slate-900 font-bold shadow-subtle' : 'text-slate-600 hover:text-slate-900'" class="px-3.5 py-1.5 rounded-lg text-xs transition flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Grup WhatsApp ({{ count($groups) }})
                    </button>
                </div>

                <div class="flex items-center gap-2 flex-wrap">
                    @if(($stats['total_failed'] ?? 0) > 0)
                        <form action="{{ route('chatbotwa.logs.retry_all') }}" method="POST" onsubmit="return confirm('Kirim ulang semua ({{ $stats['total_failed'] }}) pesan yang berstatus gagal?')">
                            @csrf
                            <button type="submit" class="px-3.5 py-1.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-lg shadow-subtle transition flex items-center gap-1.5 btn-press">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                <span>Kirim Ulang Gagal ({{ $stats['total_failed'] }})</span>
                            </button>
                        </form>
                    @endif
                    <!-- Dropdown Menu Bersihkan Log Berdasarkan Rentang Waktu -->
                    <div class="relative" x-data="{ pruneMenuOpen: false }">
                        <button type="button" @click="pruneMenuOpen = !pruneMenuOpen"
                                class="px-3.5 py-1.5 bg-white hover:bg-rose-50 text-rose-600 text-xs font-semibold rounded-lg border border-rose-200 shadow-subtle transition flex items-center gap-1.5 btn-press">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            <span>Bersihkan Log</span>
                            <svg class="w-3 h-3 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="pruneMenuOpen" @click.away="pruneMenuOpen = false" x-cloak
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-1.5 w-60 bg-white rounded-xl shadow-elevated border border-slate-200 py-1.5 z-30 text-xs">
                            
                            <div class="px-3 py-1.5 border-b border-slate-100 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                                Hapus Pesan Paling Lama
                            </div>
                            <form action="{{ route('chatbotwa.logs.prune') }}" method="POST" onsubmit="return confirm('Hapus seluruh pesan yang lebih lama dari 90 hari?')">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="days" value="90">
                                <input type="hidden" name="direction" value="older">
                                <button type="submit" class="w-full text-left px-3.5 py-2 text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition flex items-center justify-between">
                                    <span>Lebih dari 90 Hari yang lalu</span>
                                    <span class="text-[10px] text-slate-400">&gt;3 bln</span>
                                </button>
                            </form>
                            <form action="{{ route('chatbotwa.logs.prune') }}" method="POST" onsubmit="return confirm('Hapus seluruh pesan yang lebih lama dari 30 hari?')">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="days" value="30">
                                <input type="hidden" name="direction" value="older">
                                <button type="submit" class="w-full text-left px-3.5 py-2 text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition flex items-center justify-between">
                                    <span>Lebih dari 30 Hari yang lalu</span>
                                    <span class="text-[10px] text-slate-400">&gt;1 bln</span>
                                </button>
                            </form>
                            <form action="{{ route('chatbotwa.logs.prune') }}" method="POST" onsubmit="return confirm('Hapus seluruh pesan yang lebih lama dari 7 hari?')">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="days" value="7">
                                <input type="hidden" name="direction" value="older">
                                <button type="submit" class="w-full text-left px-3.5 py-2 text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition flex items-center justify-between">
                                    <span>Lebih dari 7 Hari yang lalu</span>
                                    <span class="text-[10px] text-slate-400">&gt;1 mgg</span>
                                </button>
                            </form>

                            <div class="px-3 py-1.5 border-t border-b border-slate-100 text-[11px] font-semibold text-slate-400 uppercase tracking-wider mt-1">
                                Hapus Pesan Terdekat / Baru
                            </div>
                            <form action="{{ route('chatbotwa.logs.prune') }}" method="POST" onsubmit="return confirm('Hapus pesan terdekat dalam 24 jam terakhir?')">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="days" value="1">
                                <input type="hidden" name="direction" value="newer">
                                <button type="submit" class="w-full text-left px-3.5 py-2 text-rose-600 hover:bg-rose-50 transition flex items-center justify-between">
                                    <span>24 Jam Terakhir (Hari Ini)</span>
                                    <span class="text-[10px] text-rose-400">Terbaru</span>
                                </button>
                            </form>
                            <form action="{{ route('chatbotwa.logs.prune') }}" method="POST" onsubmit="return confirm('Hapus seluruh pesan dalam 7 hari terakhir?')">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="days" value="7">
                                <input type="hidden" name="direction" value="newer">
                                <button type="submit" class="w-full text-left px-3.5 py-2 text-rose-600 hover:bg-rose-50 transition flex items-center justify-between">
                                    <span>7 Hari Terakhir</span>
                                    <span class="text-[10px] text-rose-400">1 Minggu</span>
                                </button>
                            </form>
                        </div>
                    </div>
                    <a href="{{ route('chatbotwa.logs.export') }}" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-subtle transition flex items-center gap-1.5 btn-press">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Unduh Laporan (.CSV / Excel)</span>
                    </a>
                    <button type="button" onclick="window.print()" class="px-3 py-1.5 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-lg border border-slate-200 shadow-subtle transition flex items-center gap-1.5 btn-press">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Cetak</span>
                    </button>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl border border-slate-200/80 shadow-card">
                <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Audit Log Pesan Masuk &amp; Keluar</h2>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="text-[11px] text-slate-700 uppercase bg-slate-50 border-b border-slate-200 font-semibold">
                            <tr>
                                <th class="px-4 py-3">Waktu</th>
                                <th class="px-4 py-3">Arah</th>
                                <th class="px-4 py-3">Pengirim / Nomor</th>
                                <th class="px-4 py-3">Isi Pesan</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($messageLogs as $log)
                                <tr class="hover:bg-slate-50/50">
                                    <td class="px-4 py-3 text-slate-400 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-0.5 text-[10px] rounded-full font-medium {{ $log->direction === 'inbound' ? 'bg-slate-100 text-slate-700' : 'bg-emerald-50 text-emerald-700' }}">
                                            {{ $log->direction === 'inbound' ? 'Inbound' : 'Outbound' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="font-semibold text-slate-900">{{ $log->sender_name ?: 'Pengguna' }}</span>
                                        <span class="block text-[11px] font-mono text-slate-400">{{ $log->sender_phone }}</span>
                                    </td>
                                    <td class="px-4 py-3 max-w-md">
                                        <p class="text-slate-700 line-clamp-2 leading-relaxed">{{ $log->body }}</p>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            @if($log->status === 'sent' || $log->status === 'received')
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <span>✓✓</span>
                                                    <span>{{ $log->status === 'received' ? 'Diterima' : 'Terkirim' }}</span>
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                                    <span>✕</span>
                                                    <span>Gagal</span>
                                                </span>
                                                @if($log->direction === 'outbound')
                                                    <form action="{{ route('chatbotwa.logs.retry', $log) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="px-2 py-0.5 text-[11px] font-semibold bg-slate-900 hover:bg-slate-800 text-white rounded transition" title="Coba kirim ulang pesan ini">
                                                            Kirim Ulang
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-12 text-center text-slate-400 text-xs">
                                        Belum ada rekaman pesan yang tercatat di database.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100">
                    {{ $messageLogs->links() }}
                </div>
            </div>
        </section>
        {{-- ========================================================================= --}}
        {{-- TAB: AKSES API & INTEGRASI WEB / APLIKASI (ONBOARDING STEPPER)           --}}
        {{-- ========================================================================= --}}
        <section x-show="tab === 'api'" x-cloak class="space-y-6" x-data="{
            guideTab: 'laravel',
            copyText(text, msg = 'Berhasil disalin!') {
                navigator.clipboard.writeText(text);
                this.showToast(msg, 'success');
            },
            copyCode(refName) {
                const el = this.$refs[refName];
                if (!el) { return; }
                navigator.clipboard.writeText(el.innerText);
                this.showToast('Contoh kode berhasil disalin!', 'success');
            },
            copyAiPrompt() {
                const promptText = [
                    'Integrasikan aplikasi saya dengan WhatsApp Gateway API berikut:',
                    '- Endpoint Kirim Pesan: POST {{ url('/chatbotwa/api/v1/send-message') }}',
                    '- Endpoint Cek Status: GET {{ url('/chatbotwa/api/v1/status') }}',
                    '- Header Autentikasi: X-API-KEY: <ambil dari environment variable CHATBOTWA_API_KEY, JANGAN hardcode atau taruh di frontend browser>',
                    '- Header Content-Type: application/json',
                    '- Body JSON: ' + JSON.stringify({ phone: '6281234567890', message: 'Isi pesan' }),
                    '- Gunakan environment variable CHATBOTWA_URL dan CHATBOTWA_API_KEY.'
                ].join('\n');
                navigator.clipboard.writeText(promptText);
                this.showToast('Prompt integrasi AI berhasil disalin!', 'success');
            }
        }">
            {{-- Header Status & Toggle API --}}
            <div class="sage-card p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-[#0F766E] text-white flex items-center justify-center shadow-sm shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h2 class="text-base font-bold text-ink">Akses API &amp; Integrasi WhatsApp</h2>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ ($apiEnabled ?? true) ? 'bg-[#0F766E] text-white' : 'bg-[#F97316] text-white' }}">
                                {{ ($apiEnabled ?? true) ? 'Status API: Aktif' : 'Status API: Nonaktif' }}
                            </span>
                        </div>
                    </div>
                </div>
                <form method="POST" action="{{ route('chatbotwa.settings.api_key.toggle') }}" class="shrink-0">
                    @csrf
                    <input type="hidden" name="enabled" value="{{ ($apiEnabled ?? true) ? '0' : '1' }}">
                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-semibold transition-all cursor-pointer {{ ($apiEnabled ?? true) ? 'bg-[#F97316] hover:bg-[#EA580C] text-white shadow-sm' : 'bg-[#0F766E] hover:bg-[#115E59] text-white shadow-sm' }}">
                        {{ ($apiEnabled ?? true) ? 'Nonaktifkan API' : 'Aktifkan API' }}
                    </button>
                </form>
            </div>

            {{-- Quick AI Prompt Bar (ala ngrok "Working agentically?") --}}
            <div class="sage-card px-5 py-3.5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 text-sm font-medium text-ink">
                    <span class="w-8 h-8 rounded-xl bg-[#0F766E]/10 text-[#0F766E] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </span>
                    <span>Pakai AI coding assistant? Salin prompt siap pakai untuk pasang API ini otomatis.</span>
                </div>
                <button type="button" @click="copyAiPrompt()" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#0F2E2B] hover:bg-[#143D39] text-white text-xs font-semibold transition-colors cursor-pointer shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    <span>Salin Prompt Integrasi</span>
                </button>
            </div>

            {{-- Vertical Numbered Stepper Card (1 -> 2 -> 3 -> 4) --}}
            <div class="sage-card p-6 sm:p-8">
                <div class="relative space-y-8">
                    {{-- Vertical Connector Line --}}
                    <div class="hidden sm:block absolute left-4 top-8 bottom-8 w-px bg-[#0F766E]/25" aria-hidden="true"></div>

                    {{-- ======================================================= --}}
                    {{-- STEP 1: PILIH PLATFORM / BAHASA                         --}}
                    {{-- ======================================================= --}}
                    <div class="relative flex flex-col sm:flex-row gap-4 sm:gap-5">
                        <div class="relative z-10 w-8 h-8 rounded-full bg-[#0F766E] text-white text-xs font-bold tabular-nums flex items-center justify-center shrink-0 shadow-sm">
                            1
                        </div>
                        <div class="flex-1 min-w-0 space-y-3">
                            <h3 class="text-base font-bold text-ink leading-8">Pilih Platform Aplikasi Anda</h3>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                {{-- Kolom Backend --}}
                                <div class="sage-subcard p-3 space-y-1.5">
                                    <p class="px-2 text-[11px] font-bold uppercase tracking-wider text-muted">Backend Web</p>
                                    <button type="button" @click="guideTab = 'laravel'"
                                        class="w-full flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-xs font-semibold transition-all cursor-pointer text-left"
                                        :class="guideTab === 'laravel' ? 'bg-[#0F766E] text-white shadow-sm' : 'text-ink hover:bg-[#0F766E]/10'">
                                        <span class="truncate">Laravel / PHP</span>
                                        <svg x-show="guideTab === 'laravel'" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                    <button type="button" @click="guideTab = 'php'"
                                        class="w-full flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-xs font-semibold transition-all cursor-pointer text-left"
                                        :class="guideTab === 'php' ? 'bg-[#0F766E] text-white shadow-sm' : 'text-ink hover:bg-[#0F766E]/10'">
                                        <span class="truncate">PHP Native (cURL)</span>
                                        <svg x-show="guideTab === 'php'" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                    <button type="button" @click="guideTab = 'js'"
                                        class="w-full flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-xs font-semibold transition-all cursor-pointer text-left"
                                        :class="guideTab === 'js' ? 'bg-[#0F766E] text-white shadow-sm' : 'text-ink hover:bg-[#0F766E]/10'">
                                        <span class="truncate">Node.js (Backend)</span>
                                        <svg x-show="guideTab === 'js'" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                </div>

                                {{-- Kolom Script & Bot --}}
                                <div class="sage-subcard p-3 space-y-1.5">
                                    <p class="px-2 text-[11px] font-bold uppercase tracking-wider text-muted">Script &amp; Otomasi</p>
                                    <button type="button" @click="guideTab = 'python'"
                                        class="w-full flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-xs font-semibold transition-all cursor-pointer text-left"
                                        :class="guideTab === 'python' ? 'bg-[#0F766E] text-white shadow-sm' : 'text-ink hover:bg-[#0F766E]/10'">
                                        <span class="truncate">Python (Requests)</span>
                                        <svg x-show="guideTab === 'python'" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                </div>

                                {{-- Kolom Terminal & Tool --}}
                                <div class="sage-subcard p-3 space-y-1.5">
                                    <p class="px-2 text-[11px] font-bold uppercase tracking-wider text-muted">Terminal &amp; Testing</p>
                                    <button type="button" @click="guideTab = 'curl'"
                                        class="w-full flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-xs font-semibold transition-all cursor-pointer text-left"
                                        :class="guideTab === 'curl' ? 'bg-[#0F766E] text-white shadow-sm' : 'text-ink hover:bg-[#0F766E]/10'">
                                        <span class="truncate">cURL / Postman</span>
                                        <svg x-show="guideTab === 'curl'" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ======================================================= --}}
                    {{-- STEP 2: PASANG SECRET API KEY (.ENV & TOKEN)            --}}
                    {{-- ======================================================= --}}
                    <div class="relative flex flex-col sm:flex-row gap-4 sm:gap-5">
                        <div class="relative z-10 w-8 h-8 rounded-full bg-[#0F766E] text-white text-xs font-bold tabular-nums flex items-center justify-center shrink-0 shadow-sm">
                            2
                        </div>
                        <div class="flex-1 min-w-0 space-y-3">
                            <h3 class="text-base font-bold text-ink leading-8">Simpan API Key di Server Anda</h3>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                {{-- Secret Token Card --}}
                                <div class="sage-subcard p-4 space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold uppercase tracking-wider text-muted">Secret API Key (X-API-KEY)</span>
                                        <form method="POST" action="{{ route('chatbotwa.settings.api_key.regenerate') }}" onsubmit="return confirm('Buat ulang API Key? Aplikasi lama yang memakai kunci ini harus diperbarui.')">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-1 text-xs font-semibold text-[#F97316] hover:text-[#EA580C] cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                                <span>Regenerate</span>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input :type="showApiKey ? 'text' : 'password'" readonly value="{{ $apiKey ?? '' }}" class="flex-1 min-w-0 px-3 py-2.5 rounded-xl bg-[#EAF0EE] border border-[#0F766E]/20 text-xs font-mono text-ink outline-none">
                                        <button type="button" @click="showApiKey = !showApiKey" title="Tampilkan / Sembunyikan" class="px-3 py-2.5 rounded-xl bg-[#EAF0EE] hover:bg-[#0F766E]/10 text-ink transition-colors cursor-pointer shrink-0">
                                            <svg x-show="!showApiKey" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            <svg x-show="showApiKey" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                        </button>
                                        <button type="button" @click="copyText('{{ $apiKey ?? '' }}', 'API Key berhasil disalin!')" class="px-3.5 py-2.5 rounded-xl bg-[#0F766E] hover:bg-[#115E59] text-white text-xs font-semibold transition-colors cursor-pointer shrink-0">
                                            Salin Key
                                        </button>
                                    </div>
                                    <p class="text-[11px] text-muted flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-[#F97316] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        <span>Simpan di server (`.env`). Jangan menaruh API Key di JavaScript frontend/browser publik.</span>
                                    </p>
                                </div>

                                {{-- .env Snippet Block --}}
                                <div class="rounded-2xl overflow-hidden border border-[#0F766E]/20 bg-[#0F2E2B]">
                                    <div class="flex items-center justify-between px-4 py-2.5 bg-[#0A2220] border-b border-white/10">
                                        <span class="text-[11px] font-semibold text-white/80 font-mono">File .env Aplikasi Anda</span>
                                        <button type="button" @click="copyCode('envBlock')" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#0F766E] hover:bg-[#14B8A6] text-white text-[11px] font-semibold transition-colors cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                            <span>Salin .env</span>
                                        </button>
                                    </div>
                                    <pre x-ref="envBlock" class="p-4 text-xs text-emerald-100 font-mono overflow-x-auto leading-relaxed">CHATBOTWA_URL={{ url('/chatbotwa/api/v1/send-message') }}
CHATBOTWA_API_KEY=PASTE_TOKEN_API_ANDA_DISINI</pre>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ======================================================= --}}
                    {{-- STEP 3: PASANG KODE INTEGRASI & CEK STATUS GATEWAY      --}}
                    {{-- ======================================================= --}}
                    <div class="relative flex flex-col sm:flex-row gap-4 sm:gap-5">
                        <div class="relative z-10 w-8 h-8 rounded-full bg-[#0F766E] text-white text-xs font-bold tabular-nums flex items-center justify-center shrink-0 shadow-sm">
                            3
                        </div>
                        <div class="flex-1 min-w-0 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h3 class="text-base font-bold text-ink leading-8">Pasang Kode Kirim Pesan</h3>
                                <span class="px-2.5 py-1 rounded-lg bg-[#0F766E]/10 text-[#0F766E] text-[11px] font-mono font-semibold">POST {{ url('/chatbotwa/api/v1/send-message') }}</span>
                            </div>

                            {{-- Code Block: Laravel --}}
                            <div x-show="guideTab === 'laravel'" class="rounded-2xl overflow-hidden border border-[#0F766E]/20 bg-[#0F2E2B]">
                                <div class="flex items-center justify-between px-4 py-2.5 bg-[#0A2220] border-b border-white/10">
                                    <span class="text-[11px] font-semibold text-white/80 font-mono">Laravel HTTP Client (Controller / Service)</span>
                                    <button type="button" @click="copyCode('laravelCode')" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#0F766E] hover:bg-[#14B8A6] text-white text-xs font-semibold transition-colors cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        <span>Salin Kode</span>
                                    </button>
                                </div>
                                <pre x-ref="laravelCode" class="p-4 text-xs text-emerald-100 font-mono overflow-x-auto leading-relaxed">use Illuminate\Support\Facades\Http;

$response = Http::withHeaders([
    'X-API-KEY' =&gt; env('CHATBOTWA_API_KEY'),
    'Accept'    =&gt; 'application/json',
])-&gt;post(env('CHATBOTWA_URL'), [
    'phone'   =&gt; '6281234567890', // contoh: ganti dengan nomor WA tujuan (awalan 62)
    'message' =&gt; 'Halo! Notifikasi WhatsApp berhasil dikirim.',
]);</pre>
                            </div>

                            {{-- Code Block: PHP Native --}}
                            <div x-show="guideTab === 'php'" x-cloak class="rounded-2xl overflow-hidden border border-[#0F766E]/20 bg-[#0F2E2B]">
                                <div class="flex items-center justify-between px-4 py-2.5 bg-[#0A2220] border-b border-white/10">
                                    <span class="text-[11px] font-semibold text-white/80 font-mono">PHP Native (cURL)</span>
                                    <button type="button" @click="copyCode('phpCode')" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#0F766E] hover:bg-[#14B8A6] text-white text-xs font-semibold transition-colors cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        <span>Salin Kode</span>
                                    </button>
                                </div>
                                <pre x-ref="phpCode" class="p-4 text-xs text-emerald-100 font-mono overflow-x-auto leading-relaxed">$ch = curl_init('{{ url('/chatbotwa/api/v1/send-message') }}');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER =&gt; true,
    CURLOPT_POST           =&gt; true,
    CURLOPT_HTTPHEADER     =&gt; [
        'Content-Type: application/json',
        'X-API-KEY: ' . getenv('CHATBOTWA_API_KEY'),
    ],
    CURLOPT_POSTFIELDS     =&gt; json_encode([
        'phone'   =&gt; '6281234567890', // contoh: ganti dengan nomor WA tujuan (awalan 62)
        'message' =&gt; 'Halo dari PHP Native!',
    ]),
]);
$result = curl_exec($ch);
curl_close($ch);</pre>
                            </div>

                            {{-- Code Block: Node.js --}}
                            <div x-show="guideTab === 'js'" x-cloak class="rounded-2xl overflow-hidden border border-[#0F766E]/20 bg-[#0F2E2B]">
                                <div class="flex items-center justify-between px-4 py-2.5 bg-[#0A2220] border-b border-white/10">
                                    <span class="text-[11px] font-semibold text-white/80 font-mono">Node.js / Express (Server-side Fetch)</span>
                                    <button type="button" @click="copyCode('jsCode')" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#0F766E] hover:bg-[#14B8A6] text-white text-xs font-semibold transition-colors cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        <span>Salin Kode</span>
                                    </button>
                                </div>
                                <pre x-ref="jsCode" class="p-4 text-xs text-emerald-100 font-mono overflow-x-auto leading-relaxed">const response = await fetch(process.env.CHATBOTWA_URL, {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'X-API-KEY': process.env.CHATBOTWA_API_KEY,
  },
  body: JSON.stringify({
    phone: '6281234567890', // contoh: ganti dengan nomor WA tujuan (awalan 62)
    message: 'Notifikasi order baru dari Node.js',
  }),
});

const data = await response.json();</pre>
                            </div>

                            {{-- Code Block: Python --}}
                            <div x-show="guideTab === 'python'" x-cloak class="rounded-2xl overflow-hidden border border-[#0F766E]/20 bg-[#0F2E2B]">
                                <div class="flex items-center justify-between px-4 py-2.5 bg-[#0A2220] border-b border-white/10">
                                    <span class="text-[11px] font-semibold text-white/80 font-mono">Python (Requests)</span>
                                    <button type="button" @click="copyCode('pythonCode')" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#0F766E] hover:bg-[#14B8A6] text-white text-xs font-semibold transition-colors cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        <span>Salin Kode</span>
                                    </button>
                                </div>
                                <pre x-ref="pythonCode" class="p-4 text-xs text-emerald-100 font-mono overflow-x-auto leading-relaxed">import os
import requests

res = requests.post(
    os.environ["CHATBOTWA_URL"],
    headers={"X-API-KEY": os.environ["CHATBOTWA_API_KEY"]},
    json={"phone": "6281234567890", "message": "Halo dari Python!"},  # contoh: ganti dengan nomor WA tujuan (awalan 62)
)
print(res.json())</pre>
                            </div>

                            {{-- Code Block: cURL --}}
                            <div x-show="guideTab === 'curl'" x-cloak class="rounded-2xl overflow-hidden border border-[#0F766E]/20 bg-[#0F2E2B]">
                                <div class="flex items-center justify-between px-4 py-2.5 bg-[#0A2220] border-b border-white/10">
                                    <span class="text-[11px] font-semibold text-white/80 font-mono">Terminal cURL</span>
                                    <button type="button" @click="copyCode('curlCode')" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#0F766E] hover:bg-[#14B8A6] text-white text-xs font-semibold transition-colors cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        <span>Salin Kode</span>
                                    </button>
                                </div>
                                <pre x-ref="curlCode" class="p-4 text-xs text-emerald-100 font-mono overflow-x-auto leading-relaxed"># Ganti 6281234567890 dengan nomor WA tujuan (awalan 62)
curl -X POST "{{ url('/chatbotwa/api/v1/send-message') }}" \
  -H "Content-Type: application/json" \
  -H "X-API-KEY: PASTE_TOKEN_API_ANDA_DISINI" \
  -d '{"phone": "6281234567890", "message": "Tes pesan cURL"}'</pre>
                            </div>

                            {{-- Live Gateway Status Bar (ala ngrok "Waiting for your app to come online..") --}}
                            <div class="sage-subcard p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="w-3 h-3 rounded-full shrink-0" :class="gatewayStatus.connected ? 'bg-[#0F766E]' : 'bg-[#F97316] animate-pulse'"></span>
                                    <div class="text-xs">
                                        <p class="font-bold text-ink" x-text="gatewayStatus.connected ? 'WhatsApp Gateway Terhubung &amp; Siap Menerima Request API' : 'WhatsApp Belum Tertaut — Scan QR untuk mengaktifkan pengiriman pesan API'"></p>
                                        <p class="text-[11px] font-mono text-muted mt-0.5">GET {{ url('/chatbotwa/api/v1/status') }}</p>
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                    <button type="button" x-show="!gatewayStatus.connected" @click="openDeviceModal('list')" class="px-3 py-1.5 rounded-lg bg-[#F97316] hover:bg-[#EA580C] text-white text-xs font-semibold transition-colors cursor-pointer">
                                        Tautkan WA Sekarang
                                    </button>
                                    <button type="button" @click="copyText('{{ url('/chatbotwa/api/v1/status') }}', 'URL Status API disalin!')" class="px-3 py-1.5 rounded-lg bg-[#EAF0EE] hover:bg-[#0F766E]/10 text-ink text-xs font-semibold transition-colors cursor-pointer">
                                        Salin URL Status
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ======================================================= --}}
                    {{-- STEP 4: UJI COBA LANGSUNG & REFERENSI PARAMETER         --}}
                    {{-- ======================================================= --}}
                    <div class="relative flex flex-col sm:flex-row gap-4 sm:gap-5">
                        <div class="relative z-10 w-8 h-8 rounded-full bg-[#0F766E] text-white text-xs font-bold tabular-nums flex items-center justify-center shrink-0 shadow-sm">
                            4
                        </div>
                        <div class="flex-1 min-w-0 space-y-4">
                            <h3 class="text-base font-bold text-ink leading-8">Uji Coba Kirim Pesan &amp; Referensi</h3>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                {{-- Live API Tester --}}
                                <div class="sage-subcard p-4 space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold text-ink">Uji Kirim Pesan Langsung</span>
                                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold" :class="gatewayStatus.connected ? 'bg-[#0F766E]/15 text-[#0F766E]' : 'bg-[#F97316]/15 text-[#F97316]'" x-text="gatewayStatus.connected ? 'Gateway Siap' : 'Gateway Terputus'"></span>
                                    </div>
                                    <div x-show="!gatewayStatus.connected" class="p-2.5 rounded-xl bg-[#F97316]/10 border border-[#F97316]/30 flex items-center justify-between gap-2 text-xs">
                                        <span class="text-[#9A3412] font-medium">Tautkan WhatsApp terlebih dahulu agar tes pengiriman berhasil.</span>
                                        <button type="button" @click="openDeviceModal('list')" class="px-2.5 py-1 rounded-lg bg-[#F97316] hover:bg-[#EA580C] text-white text-[11px] font-semibold transition-colors cursor-pointer shrink-0">
                                            Tautkan WA
                                        </button>
                                    </div>
                                    <div class="space-y-2.5">
                                        <input type="text" x-model="apiTester.phone" placeholder="Nomor WhatsApp tujuan (contoh: 6281234567890)" class="w-full px-3.5 py-2 rounded-xl bg-[#EAF0EE] border border-[#0F766E]/20 text-xs text-ink outline-none focus:border-[#0F766E] tabular-nums">
                                        <textarea x-model="apiTester.message" rows="3" placeholder="Ketik pesan tes di sini..." class="w-full px-3.5 py-2 rounded-xl bg-[#EAF0EE] border border-[#0F766E]/20 text-xs text-ink outline-none focus:border-[#0F766E] resize-none"></textarea>
                                        <button type="button" @click="testSendMessage()" :disabled="apiTester.loading" class="w-full py-2.5 rounded-xl bg-[#0F766E] hover:bg-[#115E59] text-white text-xs font-semibold transition-all cursor-pointer disabled:opacity-50">
                                            <span x-show="!apiTester.loading">Kirim Tes API Sekarang</span>
                                            <span x-show="apiTester.loading" x-cloak>Mengirim Request...</span>
                                        </button>
                                    </div>
                                    <div x-show="apiTester.response" x-cloak class="p-3 rounded-xl bg-[#0F2E2B] text-emerald-100 text-[11px] font-mono overflow-x-auto">
                                        <pre x-text="apiTester.response"></pre>
                                    </div>
                                    <div x-show="apiTester.error" x-cloak class="p-3 rounded-xl bg-[#F97316]/15 border border-[#F97316]/30 text-[#9A3412] text-xs font-medium" x-text="apiTester.error"></div>
                                </div>

                                {{-- Compact Parameter & HTTP Status Tables --}}
                                <div class="space-y-3">
                                    <div class="sage-subcard p-4">
                                        <p class="text-xs font-bold text-ink mb-2">Parameter JSON Body</p>
                                        <div class="overflow-x-auto">
                                            <table class="w-full text-left text-xs">
                                                <thead class="text-[11px] uppercase text-muted border-b border-[#0F766E]/15">
                                                    <tr>
                                                        <th class="py-1.5 pr-3">Field</th>
                                                        <th class="py-1.5 pr-3">Tipe</th>
                                                        <th class="py-1.5">Format</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-[#0F766E]/10 text-ink">
                                                    <tr>
                                                        <td class="py-1.5 pr-3 font-mono font-semibold text-[#0F766E]">phone</td>
                                                        <td class="py-1.5 pr-3">string</td>
                                                        <td class="py-1.5 text-muted">62812xxx atau ID grup `@g.us`</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="py-1.5 pr-3 font-mono font-semibold text-[#0F766E]">message</td>
                                                        <td class="py-1.5 pr-3">string</td>
                                                        <td class="py-1.5 text-muted">Teks pesan (mendukung baris baru)</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="sage-subcard p-4">
                                        <p class="text-xs font-bold text-ink mb-2">Kode Status HTTP</p>
                                        <div class="grid grid-cols-2 gap-2 text-xs">
                                            <div class="flex items-center gap-2">
                                                <span class="px-2 py-0.5 rounded bg-[#0F766E] text-white font-mono text-[11px] font-bold tabular-nums">200</span>
                                                <span class="text-muted">Pesan terkirim</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <span class="px-2 py-0.5 rounded bg-[#F97316] text-white font-mono text-[11px] font-bold tabular-nums">401</span>
                                                <span class="text-muted">API Key salah</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <span class="px-2 py-0.5 rounded bg-[#F97316] text-white font-mono text-[11px] font-bold tabular-nums">422</span>
                                                <span class="text-muted">Input tidak valid</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <span class="px-2 py-0.5 rounded bg-[#0F2E2B] text-white font-mono text-[11px] font-bold tabular-nums">503</span>
                                                <span class="text-muted">Gateway offline</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <span class="px-2 py-0.5 rounded bg-[#F97316] text-white font-mono text-[11px] font-bold tabular-nums">429</span>
                                                <span class="text-muted">Batas 60 req/menit</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="sage-subcard p-3.5 flex items-start gap-2.5 text-xs">
                                        <svg class="w-4 h-4 text-[#0F766E] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        <p class="text-muted leading-relaxed">
                                            <strong class="text-ink">Proteksi Anti-Spam &amp; Ban WA:</strong> Setiap pesan keluar via API otomatis diberi <strong class="text-ink">jeda minimal 1,2 detik</strong> dan dibatasi maksimal <strong class="text-ink">60 request/menit</strong> untuk menghindari deteksi spam serta blokir nomor WhatsApp.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Modal Manajemen Multi-Perangkat & Penautan WhatsApp -->
    <div x-cloak x-show="deviceModal"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
        
        <div @click.away="closeDeviceModal()"
             class="sage-modal-surface bg-[#EAF0EE] rounded-2xl shadow-elevated border border-[#F5F9F8] max-w-lg w-full overflow-hidden transition-all">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-sm text-slate-900" x-text="deviceView === 'list' ? 'Manajemen Perangkat WhatsApp' : 'Tautkan Perangkat: ' + targetDeviceId"></h3>
                    </div>
                </div>
                <div class="flex items-center gap-1">
                    <template x-if="deviceView === 'pair'">
                        <button type="button" @click="deviceView = 'list'; clearInterval(qrInterval);" class="px-2.5 py-1 text-xs font-semibold text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 rounded-lg transition flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            <span>Daftar Device</span>
                        </button>
                    </template>
                    <button type="button" @click="closeDeviceModal()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <!-- VIEW 1: DAFTAR PERANGKAT (MULTI-DEVICE LIST) -->
            <div x-show="deviceView === 'list'" class="p-6 space-y-5 max-h-[75vh] overflow-y-auto">
                <!-- Form Tambah Slot Perangkat Baru -->
                <div class="p-4 bg-slate-50/80 rounded-xl border border-slate-200/80">
                    <label class="block text-xs font-semibold text-slate-800 mb-2">Tambah Slot Perangkat / Nomor Baru</label>
                    <div class="flex items-center gap-2">
                        <div class="relative flex-1">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            </span>
                            <input type="text" x-model="newDeviceId" placeholder="Contoh: cs-utama, bot-kampus, admin-2..." class="w-full pl-9 pr-3 py-2 text-xs bg-white border border-slate-200 rounded-lg focus:border-slate-900 focus:ring-1 focus:ring-slate-900 focus:outline-none transition font-mono">
                        </div>
                        <button type="button" @click="addNewDevice()" :disabled="pairLoading" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 disabled:opacity-50 text-white text-xs font-semibold rounded-lg transition flex items-center gap-1.5 shrink-0 btn-press shadow-xs">
                            <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <span>Tambah Perangkat</span>
                        </button>
                    </div>
                </div>

                <!-- Daftar Perangkat -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between text-xs font-semibold text-slate-700">
                        <span>Perangkat Terdaftar (<span x-text="(gatewayStatus.devices || []).length"></span>)</span>
                        <button type="button" @click="refreshStatus()" class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600 hover:text-emerald-700 bg-emerald-50 hover:bg-emerald-100/80 px-2.5 py-1 rounded-md transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>Segarkan</span>
                        </button>
                    </div>

                    <template x-if="!gatewayStatus.devices || gatewayStatus.devices.length === 0">
                        <div class="text-center py-8 px-4 bg-slate-50 rounded-xl border border-dashed border-slate-200 text-xs text-slate-500 space-y-2">
                            <p>Belum ada perangkat yang terdaftar di Gateway.</p>
                            <button type="button" @click="newDeviceId = 'default'; addNewDevice();" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>Buat Perangkat Default &amp; Scan QR</span>
                            </button>
                        </div>
                    </template>

                    <template x-for="dev in (gatewayStatus.devices || [])" :key="dev.id">
                        <div class="p-4 rounded-xl border transition flex flex-col gap-3 shadow-xs"
                             :class="dev.is_connected ? 'bg-white border-emerald-200/90 ring-1 ring-emerald-500/10' : 'bg-white border-slate-200'">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0"
                                         :class="dev.is_connected ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-slate-100 text-slate-400 border border-slate-200'">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-bold text-xs text-slate-900 font-mono tracking-tight" x-text="dev.id"></span>
                                            <template x-if="gatewayStatus.active_id === dev.id">
                                                <span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-900 text-white font-semibold">Digunakan Aktif</span>
                                            </template>
                                            <span class="inline-flex items-center gap-1.5 text-[10px] px-2.5 py-0.5 rounded-full font-semibold"
                                                  :class="dev.is_connected ? 'bg-emerald-50 text-emerald-700 border border-emerald-200/80' : 'bg-amber-50 text-amber-700 border border-amber-200/80'">
                                                <span class="w-1.5 h-1.5 rounded-full" :class="dev.is_connected ? 'bg-emerald-500' : 'bg-amber-500'"></span>
                                                <span x-text="dev.is_connected ? 'Terhubung' : 'Belum Tertaut'"></span>
                                            </span>
                                        </div>
                                        <div class="text-xs text-slate-600 mt-1 truncate">
                                            <template x-if="dev.is_connected">
                                                <span>
                                                    Nomor WA: <strong class="font-mono text-slate-900" x-text="dev.phone_number ? '+' + dev.phone_number : (dev.jid || 'Terkoneksi')"></strong>
                                                    <span x-show="dev.display_name" class="text-slate-500" x-text="' (' + dev.display_name + ')'"></span>
                                                </span>
                                            </template>
                                            <template x-if="!dev.is_connected">
                                                <span class="text-slate-400">Belum ada nomor WhatsApp yang di-scan pada perangkat ini</span>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Aksi Per Perangkat (Clean, Ringkas, Berikon SVG) -->
                            <div class="flex items-center justify-between gap-2 pt-3 border-t border-slate-100 flex-wrap">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <!-- Jika Belum Tertaut: Munculkan Tombol Scan QR & Pairing Kode -->
                                    <template x-if="!dev.is_connected">
                                        <div class="flex items-center gap-2">
                                            <button type="button" @click="openPairForDevice(dev.id, 'qr')" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg transition inline-flex items-center gap-1.5 shadow-xs btn-press">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                                <span>Scan QR</span>
                                            </button>
                                            <button type="button" @click="openPairForDevice(dev.id, 'code')" class="px-3 py-1.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-lg transition inline-flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                                <span>Pakai Kode</span>
                                            </button>
                                        </div>
                                    </template>

                                    <!-- Jika Sudah Terhubung: Munculkan Jadikan Aktif, Reconnect & Putuskan WA -->
                                    <template x-if="dev.is_connected">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <template x-if="gatewayStatus.active_id !== dev.id">
                                                <button type="button" @click="selectActiveDevice(dev.id)" class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg transition inline-flex items-center gap-1.5 shadow-xs">
                                                    <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                    <span>Jadikan Aktif</span>
                                                </button>
                                            </template>
                                            <button type="button" @click="reconnectDeviceItem(dev.id)" class="px-3 py-1.5 bg-white border border-slate-200 hover:bg-slate-50 hover:border-slate-300 text-slate-700 text-xs font-semibold rounded-lg transition inline-flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                                <span>Reconnect</span>
                                            </button>
                                            <button type="button" @click="logoutDeviceItem(dev.id)" class="px-3 py-1.5 bg-white border border-rose-200 hover:bg-rose-50 text-rose-600 text-xs font-semibold rounded-lg transition inline-flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                                <span>Putuskan WA</span>
                                            </button>
                                        </div>
                                    </template>
                                </div>

                                <button type="button" @click="removeDeviceItem(dev.id)" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus Slot Perangkat">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- VIEW 2: SCAN QR CODE / PAIRING CODE UNTUK PERANGKAT TERTENTU -->
            <div x-show="deviceView === 'pair'" class="p-6">
                <div class="grid grid-cols-2 gap-1 p-1 bg-slate-100 rounded-xl text-xs font-semibold mb-5">
                    <button type="button" @click="pairTab = 'qr'; fetchQr()" :class="pairTab === 'qr' ? 'bg-white text-slate-900 shadow-subtle' : 'text-slate-600 hover:text-slate-900'" class="py-2 flex items-center justify-center gap-1.5 rounded-lg transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                        <span>Scan QR Code</span>
                    </button>
                    <button type="button" @click="pairTab = 'code'; clearInterval(qrInterval);" :class="pairTab === 'code' ? 'bg-white text-slate-900 shadow-subtle' : 'text-slate-600 hover:text-slate-900'" class="py-2 flex items-center justify-center gap-1.5 rounded-lg transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        <span>Kode Tautan (Pairing)</span>
                    </button>
                </div>

                <!-- TAMPILAN 1: SCAN QR CODE -->
                <div x-show="pairTab === 'qr'" class="text-center space-y-4">
                    <div class="relative w-56 h-56 mx-auto bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-center overflow-hidden shadow-inner">
                        <template x-if="qrLink">
                            <img :src="qrLink" alt="Scan QR Code" class="w-full h-full object-contain p-2">
                        </template>
                        <template x-if="!qrLink && !pairLoading">
                            <div class="text-xs text-slate-400 p-4">
                                <svg class="w-8 h-8 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                Pastikan gateway GOWA sudah berjalan di port 3000
                            </div>
                        </template>
                        <template x-if="pairLoading">
                            <div class="text-xs text-slate-500 font-medium flex flex-col items-center gap-2">
                                <svg class="w-6 h-6 animate-spin text-emerald-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                <span>Memuat QR Code...</span>
                            </div>
                        </template>
                    </div>

                    <div class="space-y-1.5 text-xs text-slate-600 text-left bg-slate-50 p-3.5 rounded-xl border border-slate-200/60">
                        <p class="font-semibold text-slate-800">Petunjuk Menghubungkan (<span class="font-mono" x-text="targetDeviceId"></span>):</p>
                        <ol class="list-decimal list-inside space-y-1 text-slate-500 text-[11px]">
                            <li>Buka WhatsApp di HP Anda</li>
                            <li>Ketuk <strong>Menu (titik 3)</strong> atau <strong>Pengaturan</strong> &gt; <strong>Perangkat Tertaut</strong></li>
                            <li>Ketuk <strong>Tautkan Perangkat</strong> lalu arahkan kamera ke QR Code di atas</li>
                        </ol>
                    </div>

                    <div class="flex items-center justify-between text-xs text-slate-500 pt-1">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Auto-refresh: <strong class="font-mono text-slate-700" x-text="qrTimer + 's'"></strong>
                        </span>
                        <button type="button" @click="fetchQr()" class="text-emerald-700 font-semibold hover:underline flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            Muat Ulang QR
                        </button>
                    </div>
                </div>

                <!-- TAMPILAN 2: PAIRING CODE (KODE 8 DIGIT) -->
                <div x-show="pairTab === 'code'" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor WhatsApp untuk Perangkat <span class="font-mono text-emerald-700" x-text="targetDeviceId"></span></label>
                        <div class="flex items-center gap-2">
                            <input type="text" x-model="pairPhone" placeholder="Contoh: 08123456789 atau 62812..." class="flex-1 px-3 py-2 text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            <button type="button" @click="requestPairCode()" :disabled="pairLoading" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white text-xs font-semibold rounded-lg transition flex items-center gap-1.5 btn-press shadow-subtle">
                                <span x-show="!pairLoading">Dapatkan Kode</span>
                                <span x-show="pairLoading">Memproses...</span>
                            </button>
                        </div>
                    </div>

                    <!-- Hasil Kode 8 Digit -->
                    <template x-if="pairCodeResult">
                        <div class="text-center p-4 bg-emerald-50 rounded-xl border border-emerald-200">
                            <p class="text-xs text-emerald-800 font-medium mb-1">Kode Tautan WhatsApp Anda:</p>
                            <div class="font-mono text-2xl font-black text-emerald-900 tracking-widest my-2 select-all" x-text="pairCodeResult"></div>
                            <p class="text-[11px] text-emerald-700">Masukkan kode ini pada notifikasi atau menu <em>Tautkan dengan nomor telepon</em> di WhatsApp HP Anda.</p>
                        </div>
                    </template>

                    <div class="space-y-1.5 text-xs text-slate-600 bg-slate-50 p-3.5 rounded-xl border border-slate-200/60">
                        <p class="font-semibold text-slate-800">Langkah Menautkan dengan Kode:</p>
                        <ol class="list-decimal list-inside space-y-1 text-slate-500 text-[11px]">
                            <li>Buka WhatsApp di HP Anda &gt; <strong>Perangkat Tertaut</strong></li>
                            <li>Ketuk <strong>Tautkan Perangkat</strong> &gt; Pilih <strong>Tautkan dengan nomor telepon saja</strong></li>
                            <li>Ketik 8 digit kode yang muncul di atas</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full" :class="gatewayStatus.connected ? 'bg-emerald-500' : 'bg-amber-500 animate-ping'"></span>
                    <span x-text="gatewayStatus.connected ? (gatewayStatus.connected_count + ' perangkat WhatsApp aktif terhubung') : 'Menunggu penautan nomor WhatsApp...'"></span>
                </span>
                <button type="button" @click="closeDeviceModal()" class="px-3.5 py-1.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 rounded-lg font-medium transition">
                    Tutup
                </button>
            </div>

        </div>
    </div>

    <!-- Footer (One-line refined credit) -->
    <footer class="bg-[#EAF0EE] border-t border-[#D2DFDB] mt-auto py-3.5 mb-20 md:mb-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between text-xs text-[#3D5754] gap-2">
            <div>
                <strong class="text-[#0F2E2B]">Chatbot WA</strong> &mdash; Modern WhatsApp Enterprise Automation Suite on Laravel 12 &amp; Golang.
            </div>
            <div class="text-[11px] text-[#3D5754] font-mono tabular-nums">
                Engine: whatsmeow &bull; Transport: Fiber v3
            </div>
        </div>
    </footer>

</body>
</html>
