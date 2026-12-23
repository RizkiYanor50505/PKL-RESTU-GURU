/**
 * RGP Portal - Command Center & Interactive Geofence Manager
 * Version 2.5
 */
(function (window, document) {
    'use strict';

    // =========================================================
    // GLOBAL STATE & HELPERS
    // =========================================================
    let geofenceMap = null;
    let officeMarker = null;
    let geofenceCircle = null;
    let streetLayer = null;
    let satelliteLayer = null;
    let isSatellite = false;
    let reverseGeocodeTimer = null;
    let qrGeneratorInstance = null;

    let currentStatusFilter = 'semua';
    let currentDivisionFilter = 'semua';
    let currentSearchQuery = '';

    function getConfig() {
        return window.HADIR_ADMIN_CONFIG || {
            updateLokasiUrl: '/admin/lokasi/update',
            csrfToken: '',
            qrToken: 'LOC-PST-24D5',
            officeName: 'Restu Guru Promosindo Cabang Banjar Baru',
            latitude: -3.4424391,
            longitude: 114.8328872,
            radiusMeters: 10
        };
    }

    function parseCoord(val, fallback) {
        if (val === null || val === undefined || val === '') return fallback;
        const normalized = String(val).replace(',', '.').trim();
        const num = parseFloat(normalized);
        return isNaN(num) ? fallback : num;
    }

    // =========================================================
    // TABLE FILTERING & SEARCH
    // =========================================================
    function applyAdminTableFilters() {
        const rows = document.querySelectorAll('.admin-log-row');
        let visibleCount = 0;

        rows.forEach(row => {
            const rowStatus = row.getAttribute('data-status') || '';
            const rowDivision = row.getAttribute('data-division') || '';
            const rowSearch = (row.getAttribute('data-search') || row.textContent || '').toLowerCase();

            const matchStatus = (currentStatusFilter === 'semua') || (rowStatus === currentStatusFilter);
            const matchDivision = (currentDivisionFilter === 'semua') || (rowDivision === currentDivisionFilter);
            const matchSearch = !currentSearchQuery || rowSearch.includes(currentSearchQuery);

            if (matchStatus && matchDivision && matchSearch) {
                row.classList.remove('hidden');
                row.style.display = '';
                visibleCount++;
            } else {
                row.classList.add('hidden');
                row.style.display = 'none';
            }
        });

        const countEl = document.getElementById('adminRowCount');
        if (countEl) {
            countEl.textContent = `${visibleCount} dari ${rows.length} catatan`;
        }

        const emptyState = document.getElementById('adminEmptyState');
        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }
    }

    function filterAdminLogs(status, btn) {
        currentStatusFilter = status;
        document.querySelectorAll('.filter-pill-status').forEach(el => {
            el.classList.remove('active');
            el.setAttribute('aria-pressed', 'false');
        });
        if (btn) {
            btn.classList.add('active');
            btn.setAttribute('aria-pressed', 'true');
        }
        applyAdminTableFilters();
    }

    function filterAdminDivision(division, btn) {
        currentDivisionFilter = division;
        document.querySelectorAll('.filter-pill-division').forEach(el => {
            el.classList.remove('active');
            el.setAttribute('aria-pressed', 'false');
        });
        if (btn) {
            btn.classList.add('active');
            btn.setAttribute('aria-pressed', 'true');
        }
        applyAdminTableFilters();
    }

    function searchAdminLogs(query) {
        currentSearchQuery = (query || '').toLowerCase().trim();
        applyAdminTableFilters();
    }

    function updateLeaveCounters(pending, outcome) {
        const navBadge = document.getElementById('navLeaveBadge');
        if (navBadge) {
            if (pending > 0) {
                navBadge.textContent = pending;
            } else {
                navBadge.remove();
            }
        }

        const mobileText = document.getElementById('mobileLeaveText');
        if (mobileText) {
            mobileText.textContent = pending > 0 ? `Izin (${pending})` : 'Izin';
        }

        const mobileDot = document.getElementById('mobileLeaveDot');
        if (mobileDot) {
            if (pending > 0) {
                mobileDot.style.display = '';
            } else {
                mobileDot.remove();
            }
        }

        const sitiPill = document.getElementById('rowSitiStatusPill');
        if (sitiPill) {
            sitiPill.textContent = outcome ? 'Disetujui' : 'Ditolak';
            sitiPill.className = 'badge-pill ' + (outcome ? 'badge-teal' : 'badge-papaya-alert');
        }

        const queueBadge = document.getElementById('approvalQueueBadge');
        if (queueBadge) {
            queueBadge.textContent = pending > 0 ? pending + ' Menunggu' : 'Semua Selesai';
            queueBadge.className = 'badge-pill ' + (pending > 0 ? 'badge-papaya' : 'badge-teal');
        }

        const kpiSub = document.getElementById('kpiLeaveSub');
        if (kpiSub) {
            kpiSub.textContent = pending + ' Menunggu Keputusan';
            kpiSub.className = 'text-[11px] font-semibold ' + (pending > 0 ? 'text-papaya-text' : 'text-teal');
        }

        const hero = document.getElementById('heroPendingLeave');
        if (hero) hero.textContent = pending > 0 ? pending + ' Berkas Izin Menunggu' : '0 Berkas Izin Menunggu';

        const list = document.getElementById('approvalList');
        if (list && pending === 0 && !document.getElementById('approvalEmpty')) {
            const empty = document.createElement('div');
            empty.id = 'approvalEmpty';
            empty.className = 'sub-tray p-4 text-xs font-semibold ' + (outcome ? 'text-teal-deep' : 'text-papaya-strong');
            empty.textContent = 'Tidak ada pengajuan izin yang menunggu keputusan.';
            list.appendChild(empty);
        }
    }

    async function decideLeave(id, isApproved) {
        const card = document.getElementById('leaveCard-' + id);
        if (!card) return;

        let note = '';
        if (!isApproved) {
            const answer = window.prompt('Alasan penolakan (opsional):', '');
            if (answer === null) return;
            note = answer.trim();
        }

        const buttons = card.querySelectorAll('.leave-actions button');
        buttons.forEach(btn => { btn.disabled = true; });

        try {
            const cfg = getConfig();
            const res = await fetch(cfg.leaveDecideUrl.replace('__ID__', id), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': cfg.csrfToken
                },
                body: JSON.stringify({
                    status: isApproved ? 'disetujui' : 'ditolak',
                    catatan_admin: note
                })
            });
            const data = await res.json();

            if (!res.ok || !data.success) {
                buttons.forEach(btn => { btn.disabled = false; });
                if (typeof window.showToast === 'function') {
                    window.showToast('Gagal Menyimpan Keputusan', data.message || 'Terjadi kesalahan pada server.', false);
                }
                return;
            }

            card.style.transition = 'all 0.3s ease';
            card.style.opacity = '0';
            card.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                card.remove();
                updateLeaveCounters(data.pending_count, isApproved);
            }, 300);

            if (typeof window.showToast === 'function') {
                window.showToast(isApproved ? 'Izin Disetujui' : 'Izin Ditolak', data.message, isApproved);
            }
        } catch (err) {
            buttons.forEach(btn => { btn.disabled = false; });
            if (typeof window.showToast === 'function') {
                window.showToast('Kesalahan Jaringan', 'Tidak dapat menghubungi server.', false);
            }
        }
    }

    // =========================================================
    // QR CODE MODAL, GENERATION & ROTATION
    // =========================================================
    function renderModalQr(token) {
        const container = document.getElementById('modalQrCodeContainer');
        if (!container) return;
        container.innerHTML = '';
        const safeToken = String(token || getConfig().qrToken || 'LOC-PST-24D5').trim();

        let rendered = false;
        if (typeof QRCode !== 'undefined') {
            try {
                qrGeneratorInstance = new QRCode(container, {
                    text: safeToken,
                    width: 176,
                    height: 176,
                    colorDark: '#093C3F',
                    colorLight: '#F4F6F7',
                    correctLevel: QRCode.CorrectLevel.M
                });
                rendered = true;
            } catch (err) {
                console.warn('[RGP Portal] QRCode JS fallback:', err);
                container.innerHTML = '';
            }
        }

        if (!rendered || !container.children.length) {
            const img = document.createElement('img');
            img.src = 'https://api.qrserver.com/v1/create-qr-code/?size=176x176&data=' + encodeURIComponent(safeToken);
            img.alt = 'QR Code ' + safeToken;
            img.className = 'w-[176px] h-[176px] mx-auto rounded-lg shadow-sm';
            container.appendChild(img);
        }
    }

    function openQrModal() {
        const modal = document.getElementById('modalQr');
        if (modal) {
            modal.classList.remove('hidden');
            modal.style.display = 'flex';
        }

        const tokenInput = document.getElementById('lokasiQrTokenInput');
        const token = tokenInput ? (tokenInput.value || getConfig().qrToken) : getConfig().qrToken;
        const tokenEl = document.getElementById('activeQrTokenText');
        if (tokenEl) {
            tokenEl.textContent = 'Token: ' + token;
        }

        renderModalQr(token);
    }

    function closeQrModal() {
        const modal = document.getElementById('modalQr');
        if (modal) {
            modal.classList.add('hidden');
            modal.style.display = 'none';
        }
    }

    function generateNewQrTokenField() {
        const cfg = getConfig();
        const prefix = cfg.kodeCabang || 'CBG';
        const randomHex = Math.floor(4096 + Math.random() * 61440).toString(16).toUpperCase();
        const newToken = 'LOC-' + prefix + '-' + randomHex;
        const qrInput = document.getElementById('lokasiQrTokenInput');
        if (qrInput) {
            qrInput.value = newToken;
        }
        return newToken;
    }

    async function rotateQrToken() {
        const cfg = getConfig();
        const rotateUrl = cfg.rotateQrUrl;

        if (!rotateUrl) {
            return;
        }

        try {
            const res = await fetch(rotateUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': cfg.csrfToken
                },
                body: JSON.stringify({})
            });
            const data = await res.json();
            if (res.ok && data.success) {
                const newToken = data.qr_token;
                const qrInput = document.getElementById('lokasiQrTokenInput');
                if (qrInput) qrInput.value = newToken;
                const tokenEl = document.getElementById('activeQrTokenText');
                if (tokenEl) tokenEl.textContent = 'Token: ' + newToken;
                renderModalQr(newToken);
                if (typeof window.showToast === 'function') {
                    window.showToast('Token QR Diperbarui', 'Token aktif ' + newToken + ' tersimpan di server.', true);
                }
            } else if (typeof window.showToast === 'function') {
                window.showToast('Gagal Rotasi QR', data.message || 'Tidak dapat memperbarui token QR.', false);
            }
        } catch (err) {
            if (typeof window.showToast === 'function') {
                window.showToast('Kesalahan Jaringan', 'Tidak dapat menghubungi server.', false);
            }
        }
    }

    function downloadQrImage() {
        const container = document.getElementById('modalQrCodeContainer');
        let qrSource = container ? (container.querySelector('canvas') || container.querySelector('img')) : null;
        if (!qrSource && typeof QRCode === 'undefined') {
            if (typeof window.showToast === 'function') {
                window.showToast('QR Belum Siap', 'Buka modal QR terlebih dahulu sebelum mengunduh.', false);
            }
            return;
        }

        const cfg = getConfig();
        const officeName = document.getElementById('modalQrOfficeName')?.textContent || cfg.officeName || 'Cabang';
        const token = document.getElementById('lokasiQrTokenInput')?.value || cfg.qrToken || 'QR';
        const code = cfg.kodeCabang || 'CBG';

        let tempContainer = null;
        if (typeof QRCode !== 'undefined') {
            tempContainer = document.createElement('div');
            tempContainer.style.position = 'fixed';
            tempContainer.style.left = '-9999px';
            tempContainer.style.top = '0';
            document.body.appendChild(tempContainer);
            new QRCode(tempContainer, {
                text: token,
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
        ctx.fillText(officeName, out.width / 2, 52);

        ctx.fillStyle = '#3D5754';
        ctx.font = '600 13px "Plus Jakarta Sans", system-ui, sans-serif';
        ctx.fillText('RGP Portal · QR Presensi Resmi Cabang', out.width / 2, 76);

        ctx.fillStyle = '#FFFFFF';
        ctx.fillRect(60, 100, 400, 400);
        ctx.imageSmoothingEnabled = false;
        ctx.drawImage(qrSource, 92, 132, 336, 336);

        if (tempContainer) {
            tempContainer.remove();
        }

        ctx.fillStyle = '#0F2E2B';
        ctx.font = 'bold 20px "JetBrains Mono", monospace';
        ctx.fillText(token, out.width / 2, 548);

        ctx.fillStyle = '#3D5754';
        ctx.font = '500 12px "Plus Jakarta Sans", system-ui, sans-serif';
        ctx.fillText('Kode Cabang: ' + code, out.width / 2, 574);

        const link = document.createElement('a');
        link.href = out.toDataURL('image/png');
        link.download = 'QR_' + code + '_' + token + '.png';
        document.body.appendChild(link);
        link.click();
        link.remove();

        if (typeof window.showToast === 'function') {
            window.showToast('QR Diunduh', 'Gambar QR_' + code + '_' + token + '.png berhasil diunduh.', true);
        }
    }

    function printQrSheet() {
        const imgEl = document.querySelector('#modalQrCodeContainer img') || document.querySelector('#modalQrCodeContainer canvas');
        const qrSrc = imgEl ? (imgEl.src || (imgEl.toDataURL ? imgEl.toDataURL() : '')) : '';
        const officeName = document.getElementById('modalQrOfficeName')?.textContent || getConfig().officeName;
        const token = document.getElementById('lokasiQrTokenInput')?.value || getConfig().qrToken;

        const printWin = window.open('', '_blank', 'width=650,height=750');
        if (!printWin) {
            if (typeof window.showToast === 'function') {
                window.showToast('Popup Diblokir', 'Izinkan popup di browser untuk mencetak lembar QR.', false);
            } else {
                alert('Izinkan popup di browser untuk mencetak lembar QR.');
            }
            return;
        }

        const htmlContent = '<!DOCTYPE html>' +
            '<html lang="id">' +
            '<head>' +
            '<meta charset="UTF-8">' +
            '<title>Lembar QR Presensi - ' + officeName + '</title>' +
            '<style>' +
            'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 95vh; margin: 0; padding: 24px; background: #E6EAEB; color: #093C3F; }' +
            '.card { border: 2px solid #0E6E73; border-radius: 24px; padding: 44px 38px; max-width: 440px; text-align: center; background: #F4F6F7; }' +
            '.brand { font-size: 30px; font-weight: 800; letter-spacing: -0.04em; color: #0E6E73; margin-bottom: 4px; }' +
            '.badge { display: inline-block; font-size: 11px; font-weight: 700; letter-spacing: 0.04em; background: #FF9459; color: #082F32; padding: 4px 14px; border-radius: 9999px; margin-bottom: 16px; }' +
            '.title { font-size: 16px; font-weight: 700; color: #093C3F; margin: 0 0 4px; }' +
            '.subtitle { font-size: 13.5px; color: #3B5558; margin: 0 0 24px; font-weight: 500; }' +
            '.qr-wrap { display: inline-flex; align-items: center; justify-content: center; padding: 16px; border: 1.5px solid #D7DCDF; border-radius: 18px; background: #FFFFFF; margin-bottom: 20px; }' +
            '.qr-wrap img { display: block; width: 220px; height: 220px; }' +
            '.token-box { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 14px; font-weight: 700; background: #D7DCDF; color: #093C3F; padding: 8px 18px; border-radius: 9999px; display: inline-block; letter-spacing: 0.05em; }' +
            '.instructions { margin-top: 24px; font-size: 11.5px; color: #3B5558; line-height: 1.6; border-top: 1px solid #D7DCDF; padding-top: 18px; }' +
            '</style>' +
            '</head>' +
            '<body>' +
            '<div class="card">' +
            '<div class="brand">RGP Portal</div>' +
            '<div class="badge">LEMBAR PRESENSI QR RESMI</div>' +
            '<div class="title">' + officeName + '</div>' +
            '<div class="subtitle">Validasi Multi-Faktor Geofence & Jaringan</div>' +
            '<div class="qr-wrap">' +
            (qrSrc ? '<img src="' + qrSrc + '" alt="QR Presensi" />' : '<div style="width:220px;height:220px;display:flex;align-items:center;justify-content:center;">QR Code</div>') +
            '</div>' +
            '<div>' +
            '<div class="token-box">TOKEN: ' + token + '</div>' +
            '</div>' +
            '<div class="instructions">' +
            'Buka aplikasi <b>RGP Portal</b> &rarr; arahkan kamera presensi ke lembar ini.<br>' +
            'Server memverifikasi token QR statis, radius GPS Haversine, dan subnet IP Wi-Fi kantor secara serentak.' +
            '</div>' +
            '</div>' +
            '</body>' +
            '</html>';

        printWin.document.open();
        printWin.document.write(htmlContent);
        printWin.document.close();

        setTimeout(() => {
            try {
                printWin.focus();
                printWin.print();
            } catch (e) {
                console.warn('Gagal mencetak otomatis:', e);
            }
        }, 500);
    }

    function appendCurrentClientIp(ip) {
        const ipInput = document.getElementById('lokasiAllowedIpsInput');
        if (!ipInput || !ip) return;
        const list = ipInput.value.split(',').map(item => item.trim()).filter(Boolean);
        if (!list.includes(ip)) {
            list.push(ip);
            ipInput.value = list.join(', ');
        }
    }

    // =========================================================
    // INTERACTIVE GEOFENCE MAP (LEAFLET + GOJEK PIN + NOMINATIM)
    // =========================================================
    function initGeofenceMap() {
        const mapContainer = document.getElementById('adminGeofenceMap');
        if (!mapContainer) return;

        if (typeof L === 'undefined') {
            console.log('[RGP Portal] Menunggu modul Leaflet dimuat...');
            if (!window._leafletFallbackAttempted) {
                window._leafletFallbackAttempted = true;
                const cdnScript = document.createElement('script');
                cdnScript.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                cdnScript.onload = function () {
                    console.log('[RGP Portal] CDN Leaflet berhasil dimuat.');
                    setTimeout(initGeofenceMap, 100);
                };
                document.head.appendChild(cdnScript);
            }
            setTimeout(initGeofenceMap, 250);
            return;
        }

        if (geofenceMap) {
            geofenceMap.invalidateSize();
            return;
        }

        try {
            const cfg = getConfig();
            const latInput = document.getElementById('lokasiLatInput');
            const lngInput = document.getElementById('lokasiLngInput');
            const radiusInput = document.getElementById('lokasiRadiusInput');
            const radiusSlider = document.getElementById('lokasiRadiusSlider');

            const initialLat = parseCoord(latInput ? latInput.value : null, cfg.latitude);
            const initialLng = parseCoord(lngInput ? lngInput.value : null, cfg.longitude);
            const initialRadius = parseInt(radiusInput ? radiusInput.value : cfg.radiusMeters, 10) || 10;

            streetLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            });

            satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                attribution: '&copy; Esri World Imagery'
            });

            geofenceMap = L.map('adminGeofenceMap', {
                center: [initialLat, initialLng],
                zoom: 17,
                layers: [streetLayer],
                zoomControl: true
            });

            // Remove loading indicator
            const statusEl = document.getElementById('mapStatusIndicator');
            if (statusEl) {
                statusEl.classList.add('hidden');
                statusEl.remove();
            }

            const pinIcon = L.divIcon({
                className: 'gojek-pin-marker',
                html: '<div class="gojek-pin-core"><div class="gojek-pin-dot"></div></div>',
                iconSize: [36, 36],
                iconAnchor: [18, 34]
            });

            officeMarker = L.marker([initialLat, initialLng], {
                draggable: true,
                icon: pinIcon
            }).addTo(geofenceMap);

            geofenceCircle = L.circle([initialLat, initialLng], {
                radius: initialRadius,
                color: '#0E6E73',
                weight: 2,
                fillColor: '#0E6E73',
                fillOpacity: 0.16
            }).addTo(geofenceMap);

            updateReverseGeocode(initialLat, initialLng);

            // Dragging Gojek pin
            officeMarker.on('drag', function (e) {
                const pos = e.target.getLatLng();
                geofenceCircle.setLatLng(pos);
                syncCoordInputs(pos.lat, pos.lng, false);
            });

            officeMarker.on('dragend', function (e) {
                const pos = e.target.getLatLng();
                syncCoordInputs(pos.lat, pos.lng, true);
            });

            // Clicking map moves pin
            geofenceMap.on('click', function (e) {
                setMapPinPosition(e.latlng.lat, e.latlng.lng, false);
            });

            // Typing coordinates manually
            function onManualCoordInput() {
                const lat = parseCoord(latInput ? latInput.value : null, null);
                const lng = parseCoord(lngInput ? lngInput.value : null, null);
                if (lat !== null && lng !== null && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
                    officeMarker.setLatLng([lat, lng]);
                    geofenceCircle.setLatLng([lat, lng]);
                    geofenceMap.panTo([lat, lng]);
                    const badge = document.getElementById('liveCoordBadgeText');
                    if (badge) badge.textContent = lat.toFixed(6) + ', ' + lng.toFixed(6);
                    scheduleReverseGeocode(lat, lng);
                }
            }
            if (latInput) latInput.addEventListener('input', onManualCoordInput);
            if (lngInput) lngInput.addEventListener('input', onManualCoordInput);

            setTimeout(() => {
                if (geofenceMap) geofenceMap.invalidateSize();
            }, 300);

            // Slider & number sync
            if (radiusSlider && radiusInput) {
                radiusSlider.addEventListener('input', function () {
                    radiusInput.value = this.value;
                    applyRadiusToCircle(parseInt(this.value, 10));
                });

                radiusInput.addEventListener('input', function () {
                    const val = Math.max(10, Math.min(5000, parseInt(this.value, 10) || 100));
                    radiusSlider.value = Math.min(1000, val);
                    applyRadiusToCircle(val);
                });
            }

            // Center pin button
            const btnCenter = document.getElementById('btnCenterPin');
            if (btnCenter) {
                btnCenter.addEventListener('click', function () {
                    const pos = officeMarker.getLatLng();
                    geofenceMap.flyTo(pos, 17, { duration: 0.6 });
                });
            }

            // Layer switcher
            const btnToggleLayer = document.getElementById('btnToggleMapLayer');
            if (btnToggleLayer) {
                btnToggleLayer.addEventListener('click', function () {
                    isSatellite = !isSatellite;
                    if (isSatellite) {
                        geofenceMap.removeLayer(streetLayer);
                        geofenceMap.addLayer(satelliteLayer);
                        const lbl = document.getElementById('mapLayerLabel');
                        if (lbl) lbl.textContent = 'Peta Jalan';
                    } else {
                        geofenceMap.removeLayer(satelliteLayer);
                        geofenceMap.addLayer(streetLayer);
                        const lbl = document.getElementById('mapLayerLabel');
                        if (lbl) lbl.textContent = 'Satelit';
                    }
                });
            }

            // GPS button handled globally via bindCurrentLocationButtons()

            // Search place
            const searchInput = document.getElementById('mapSearchInput');
            const btnSearch = document.getElementById('btnSearchPlace');
            if (btnSearch && searchInput) {
                btnSearch.addEventListener('click', function () {
                    searchMapLocation(searchInput.value);
                });
                searchInput.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        searchMapLocation(this.value);
                    }
                });
            }
        } catch (err) {
            console.error('[RGP Portal] Error saat inisialisasi peta Leaflet:', err);
            const statusEl = document.getElementById('mapStatusIndicator');
            if (statusEl) {
                statusEl.classList.remove('hidden');
                statusEl.innerHTML = '<div class="p-6 text-center text-xs text-papaya-strong font-mono"><b>Gagal memuat peta:</b> ' + (err.message || err) + '</div>';
            }
        }
    }

    function applyRadiusToCircle(radiusMeters) {
        if (geofenceCircle) {
            geofenceCircle.setRadius(radiusMeters);
        }
        const pill = document.getElementById('liveRadiusPill');
        if (pill) {
            pill.textContent = 'Radius: ' + radiusMeters + ' m';
        }
    }

    function syncCoordInputs(lat, lng, triggerGeocode = true) {
        const roundedLat = Number(lat.toFixed(7));
        const roundedLng = Number(lng.toFixed(7));
        const latInput = document.getElementById('lokasiLatInput');
        const lngInput = document.getElementById('lokasiLngInput');
        if (latInput) latInput.value = roundedLat;
        if (lngInput) lngInput.value = roundedLng;

        const badge = document.getElementById('liveCoordBadgeText');
        if (badge) badge.textContent = lat.toFixed(6) + ', ' + lng.toFixed(6);

        if (triggerGeocode) {
            scheduleReverseGeocode(roundedLat, roundedLng);
        }
    }

    function setMapPinPosition(lat, lng, fly = true) {
        if (!geofenceMap || !officeMarker || !geofenceCircle) return;
        officeMarker.setLatLng([lat, lng]);
        geofenceCircle.setLatLng([lat, lng]);
        if (fly) {
            geofenceMap.flyTo([lat, lng], 17, { duration: 0.7 });
        } else {
            geofenceMap.panTo([lat, lng]);
        }
        syncCoordInputs(lat, lng, true);
    }

    function scheduleReverseGeocode(lat, lng) {
        if (reverseGeocodeTimer) clearTimeout(reverseGeocodeTimer);
        reverseGeocodeTimer = setTimeout(() => updateReverseGeocode(lat, lng), 350);
    }

    async function updateReverseGeocode(lat, lng) {
        const label = document.getElementById('reverseGeocodeText');
        if (!label) return;
        label.textContent = 'Memuat alamat lokasi...';
        try {
            const res = await fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=' + encodeURIComponent(lat) + '&lon=' + encodeURIComponent(lng), {
                headers: { 'Accept-Language': 'id' }
            });
            const data = await res.json();
            if (data && data.display_name) {
                label.textContent = data.display_name;
            } else {
                label.textContent = 'Titik Koordinat (' + lat.toFixed(6) + ', ' + lng.toFixed(6) + ')';
            }
        } catch (e) {
            label.textContent = 'Titik Koordinat (' + lat.toFixed(6) + ', ' + lng.toFixed(6) + ')';
        }
    }

    async function searchMapLocation(query) {
        const q = (query || '').trim();
        const resultsBox = document.getElementById('mapSearchResults');
        if (!q || !resultsBox) return;

        resultsBox.innerHTML = '<div class="p-3 text-xs text-muted">Mencari lokasi...</div>';
        resultsBox.classList.remove('hidden');

        try {
            const res = await fetch('https://nominatim.openstreetmap.org/search?format=jsonv2&q=' + encodeURIComponent(q) + '&limit=5', {
                headers: { 'Accept-Language': 'id' }
            });
            const items = await res.json();

            if (!Array.isArray(items) || items.length === 0) {
                resultsBox.innerHTML = '<div class="p-3 text-xs text-papaya-strong font-semibold">Lokasi tidak ditemukan. Coba kata kunci lain.</div>';
                return;
            }

            resultsBox.innerHTML = items.map(item => {
                const safeName = (item.name || item.display_name || '').replace(/"/g, '&quot;');
                return '<button type="button" class="w-full text-left px-3.5 py-2.5 hover:bg-teal-soft transition-colors flex items-start gap-2.5" ' +
                    'data-lat="' + item.lat + '" data-lng="' + item.lon + '" data-name="' + safeName + '">' +
                    '<i class="ph-fill ph-map-pin text-teal text-sm mt-0.5 shrink-0"></i>' +
                    '<span class="text-xs text-ink font-semibold leading-snug line-clamp-2">' + item.display_name + '</span>' +
                    '</button>';
            }).join('');

            resultsBox.querySelectorAll('button[data-lat]').forEach(btn => {
                btn.addEventListener('click', function () {
                    const lat = parseFloat(this.getAttribute('data-lat'));
                    const lng = parseFloat(this.getAttribute('data-lng'));
                    setMapPinPosition(lat, lng, true);
                    resultsBox.classList.add('hidden');
                });
            });
        } catch (e) {
            resultsBox.innerHTML = '<div class="p-3 text-xs text-papaya-strong">Gagal menghubungi layanan pencarian peta.</div>';
        }
    }

    function useCurrentLocation(triggerBtn) {
        if (!('geolocation' in navigator)) {
            if (typeof window.showToast === 'function') {
                window.showToast('GPS Tidak Didukung', 'Browser Anda tidak mendukung fitur lokasi GPS.', false);
            }
            return;
        }
        if (!window.isSecureContext) {
            if (typeof window.showToast === 'function') {
                window.showToast('Lokasi Diblokir', 'Akses GPS memerlukan HTTPS atau localhost.', false);
            }
            return;
        }

        const labelSpan = triggerBtn ? triggerBtn.querySelector('span') : null;
        const originalText = labelSpan ? labelSpan.textContent : null;
        if (triggerBtn) triggerBtn.disabled = true;
        if (labelSpan) labelSpan.textContent = 'Mengambil GPS...';

        if (typeof window.showToast === 'function') {
            window.showToast('Mencari Lokasi Saat Ini', 'Mengambil koordinat GPS perangkat Anda...', true);
        }

        let bestPos = null;
        let settled = false;
        let watchId = null;

        function finish(pos, err) {
            if (settled) return;
            settled = true;
            if (watchId !== null) {
                navigator.geolocation.clearWatch(watchId);
                watchId = null;
            }
            clearTimeout(lockTimer);
            if (triggerBtn) triggerBtn.disabled = false;
            if (labelSpan && originalText) labelSpan.textContent = originalText;

            if (pos) {
                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;
                if (geofenceMap && officeMarker && geofenceCircle) {
                    setMapPinPosition(lat, lng, true);
                } else {
                    syncCoordInputs(lat, lng, true);
                }

                if (typeof window.showToast === 'function') {
                    window.showToast('Lokasi Saat Ini Diambil', 'Koordinat terisi (akurasi ±' + Math.round(pos.coords.accuracy) + ' m). Klik Simpan Pengaturan untuk menyimpan.', true);
                }
                return;
            }

            const reasons = {
                1: 'Izin lokasi ditolak browser.',
                2: 'Sinyal GPS/lokasi tidak tersedia.',
                3: 'Waktu pencarian lokasi habis.'
            };
            if (typeof window.showToast === 'function') {
                window.showToast('Gagal Mengambil Lokasi', (err && reasons[err.code]) || 'Pastikan izin lokasi browser diaktifkan.', false);
            }
        }

        const lockTimer = setTimeout(function () {
            finish(bestPos, bestPos ? null : { code: 3 });
        }, 7000);

        watchId = navigator.geolocation.watchPosition(
            function (pos) {
                if (!bestPos || pos.coords.accuracy < bestPos.coords.accuracy) {
                    bestPos = pos;
                    if (labelSpan) {
                        labelSpan.textContent = 'GPS ±' + Math.round(pos.coords.accuracy) + 'm...';
                    }
                }
                if (bestPos.coords.accuracy <= 20) {
                    finish(bestPos, null);
                }
            },
            function (err) {
                if (err && err.code === 1) {
                    finish(null, err);
                } else if (bestPos) {
                    finish(bestPos, null);
                }
            },
            { enableHighAccuracy: true, timeout: 12000, maximumAge: 0 }
        );
    }

    function applyHistoryLocation(lat, lng, radius, nama) {
        const namaInput = document.getElementById('lokasiNamaInput');
        if (namaInput && nama) {
            namaInput.value = nama;
        }

        const parsedRadius = parseInt(radius, 10) || 100;
        const radiusInput = document.getElementById('lokasiRadiusInput');
        const radiusSlider = document.getElementById('lokasiRadiusSlider');
        if (radiusInput) radiusInput.value = parsedRadius;
        if (radiusSlider) radiusSlider.value = Math.min(1000, Math.max(10, parsedRadius));
        applyRadiusToCircle(parsedRadius);

        if (geofenceMap && officeMarker && geofenceCircle) {
            setMapPinPosition(lat, lng, true);
        } else {
            syncCoordInputs(lat, lng, true);
        }

        if (typeof window.showToast === 'function') {
            window.showToast('Koordinat Riwayat Dimuat', 'Klik Simpan Konfigurasi Cabang untuk mengaktifkan titik ini.', true);
        }
    }

    function renderLocationHistory(items) {
        const list = document.getElementById('locationHistoryList');
        const countEl = document.getElementById('locationHistoryCount');
        if (!list) return;

        const entries = Array.isArray(items) ? items : [];
        if (countEl) {
            countEl.textContent = entries.length + ' riwayat';
        }

        list.innerHTML = '';

        if (entries.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'md:col-span-2 lg:col-span-3 sage-subcard p-4 text-xs text-muted text-center';
            empty.textContent = 'Belum ada riwayat perubahan koordinat untuk cabang ini. Riwayat tersimpan otomatis saat Anda menekan Simpan Konfigurasi Cabang.';
            list.appendChild(empty);
            return;
        }

        entries.forEach((item, index) => {
            const lat = Number(item.latitude || 0);
            const lng = Number(item.longitude || 0);
            const rad = parseInt(item.radius_meters || 100, 10);
            const nama = String(item.nama_lokasi || '');

            const card = document.createElement('div');
            card.className = 'sage-subcard p-4 flex flex-col justify-between gap-3';

            const top = document.createElement('div');
            top.className = 'space-y-1.5 min-w-0';

            const head = document.createElement('div');
            head.className = 'flex items-start justify-between gap-2';

            const title = document.createElement('span');
            title.className = 'text-xs font-bold text-ink truncate';
            title.textContent = nama;

            const radPill = document.createElement('span');
            radPill.className = 'badge-pill badge-neutral font-mono !text-[11px] shrink-0';
            radPill.textContent = rad + 'm';

            head.appendChild(title);
            head.appendChild(radPill);
            top.appendChild(head);

            const coords = document.createElement('div');
            coords.className = 'font-mono text-xs font-semibold text-teal tabular-nums';
            coords.textContent = lat.toFixed(6) + ', ' + lng.toFixed(6);
            top.appendChild(coords);

            if (item.address) {
                const addr = document.createElement('p');
                addr.className = 'text-[11px] text-muted truncate';
                addr.title = String(item.address);
                addr.textContent = String(item.address);
                top.appendChild(addr);
            }

            const footer = document.createElement('div');
            footer.className = 'flex items-center justify-between gap-2 pt-2.5 border-t border-sage-recessedBorder';

            const meta = document.createElement('span');
            meta.className = 'font-mono text-[11px] text-muted truncate';
            meta.textContent = (item.saved_at || '-') + (item.updated_by ? ' · ' + item.updated_by : '');

            const actionGroup = document.createElement('div');
            actionGroup.className = 'flex items-center gap-1.5 shrink-0';

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn-cta-secondary !min-h-[32px] !py-1 !px-3 text-[11px] shrink-0';
            const btnLabel = document.createElement('span');
            btnLabel.textContent = 'Gunakan Lagi';
            btn.appendChild(btnLabel);
            btn.addEventListener('click', () => applyHistoryLocation(lat, lng, rad, nama));

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'inline-flex items-center justify-center w-8 h-8 rounded-full bg-[#F7D8D8] text-[#8A1C24] border border-[#DF9EA3] hover:bg-[#F2C5C5] transition-colors duration-200 shrink-0 cursor-pointer';
            delBtn.title = 'Hapus riwayat lokasi';
            delBtn.setAttribute('aria-label', 'Hapus riwayat lokasi');
            delBtn.innerHTML = '<svg viewBox="0 0 24 24" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>';
            delBtn.addEventListener('click', () => deleteHistoryLocation(index, delBtn));

            actionGroup.appendChild(btn);
            actionGroup.appendChild(delBtn);

            footer.appendChild(meta);
            footer.appendChild(actionGroup);

            card.appendChild(top);
            card.appendChild(footer);
            list.appendChild(card);
        });
    }

    async function deleteHistoryLocation(index, triggerBtn) {
        const cfg = getConfig();
        if (!cfg.deleteLokasiHistoryUrl) return;

        if (triggerBtn) triggerBtn.disabled = true;

        try {
            const url = cfg.deleteLokasiHistoryUrl.replace('__INDEX__', String(index));
            const res = await fetch(url, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': cfg.csrfToken
                }
            });
            const data = await res.json();

            if (res.ok && data.success) {
                renderLocationHistory(data.location_history || []);
                if (typeof window.showToast === 'function') {
                    window.showToast('Riwayat Dihapus', data.message, true);
                }
            } else {
                if (triggerBtn) triggerBtn.disabled = false;
                if (typeof window.showToast === 'function') {
                    window.showToast('Gagal Menghapus', data.message || 'Tidak dapat menghapus riwayat lokasi.', false);
                }
            }
        } catch (err) {
            if (triggerBtn) triggerBtn.disabled = false;
            if (typeof window.showToast === 'function') {
                window.showToast('Kesalahan Jaringan', 'Tidak dapat menghubungi server.', false);
            }
        }
    }

    async function saveLokasiConfig(e) {
        if (e && typeof e.preventDefault === 'function') {
            e.preventDefault();
        }

        const btnLabel = document.getElementById('btnSaveLokasiLabel');
        const originalText = btnLabel ? btnLabel.textContent : 'Simpan Titik Lokasi & Geofence';
        if (btnLabel) btnLabel.textContent = 'Menyimpan ke Server...';

        const cfg = getConfig();
        const lokasiIdVal = document.getElementById('lokasiIdInput') ? document.getElementById('lokasiIdInput').value : cfg.lokasiId;
        const latVal = document.getElementById('lokasiLatInput') ? document.getElementById('lokasiLatInput').value : null;
        const lngVal = document.getElementById('lokasiLngInput') ? document.getElementById('lokasiLngInput').value : null;
        const radVal = document.getElementById('lokasiRadiusInput') ? document.getElementById('lokasiRadiusInput').value : null;
        const tokenVal = document.getElementById('lokasiQrTokenInput') ? document.getElementById('lokasiQrTokenInput').value : cfg.qrToken;
        const nameVal = document.getElementById('lokasiNamaInput') ? document.getElementById('lokasiNamaInput').value : cfg.officeName;
        const ipVal = document.getElementById('lokasiAllowedIpsInput') ? document.getElementById('lokasiAllowedIpsInput').value : '';
        const rotVal = document.getElementById('lokasiRotateIntervalInput') ? document.getElementById('lokasiRotateIntervalInput').value : 0;
        const addrEl = document.getElementById('reverseGeocodeText');
        const rawAddr = addrEl ? addrEl.textContent.trim() : '';
        const addressVal = rawAddr && !rawAddr.startsWith('Memuat') && !rawAddr.startsWith('Geser pin') ? rawAddr : '';

        const payload = {
            lokasi_id: parseInt(lokasiIdVal, 10) || cfg.lokasiId,
            nama_lokasi: nameVal,
            latitude: parseCoord(latVal, cfg.latitude),
            longitude: parseCoord(lngVal, cfg.longitude),
            radius_meters: parseInt(radVal, 10) || 10,
            qr_token: tokenVal,
            allowed_ips: ipVal,
            qr_auto_rotate_minutes: parseInt(rotVal, 10) || 0,
            address: addressVal
        };

        try {
            const response = await fetch(cfg.updateLokasiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': cfg.csrfToken
                },
                body: JSON.stringify(payload)
            });

            const data = await response.json();

            if (response.ok && data.success) {
                const lok = data.lokasi;
                const banner = document.getElementById('bannerOfficeLabel');
                if (banner) banner.textContent = 'Manajemen · ' + lok.nama_lokasi + ' (' + lok.radius_meters + 'm)';
                const modalOffice = document.getElementById('modalQrOfficeName');
                if (modalOffice) modalOffice.textContent = lok.nama_lokasi;
                const activeToken = document.getElementById('activeQrTokenText');
                if (activeToken) activeToken.textContent = 'Token: ' + lok.qr_token;
                renderLocationHistory(lok.location_history || []);
                if (typeof window.showToast === 'function') {
                    window.showToast('Lokasi Diperbarui', data.message, true);
                }
            } else {
                if (typeof window.showToast === 'function') {
                    window.showToast('Gagal Menyimpan', data.message || 'Periksa kembali input koordinat dan radius.', false);
                }
            }
        } catch (err) {
            if (typeof window.showToast === 'function') {
                window.showToast('Kesalahan Jaringan', 'Tidak dapat menghubungi server.', false);
            }
        } finally {
            if (btnLabel) btnLabel.textContent = originalText;
        }
    }

    // =========================================================
    // EXPORT GLOBALS TO WINDOW
    // =========================================================
    window.openQrModal = openQrModal;
    window.closeQrModal = closeQrModal;
    window.renderModalQr = renderModalQr;
    window.rotateQrToken = rotateQrToken;
    window.downloadQrImage = downloadQrImage;
    window.printQrSheet = printQrSheet;
    window.generateNewQrTokenField = generateNewQrTokenField;
    window.appendCurrentClientIp = appendCurrentClientIp;

    window.filterAdminLogs = filterAdminLogs;
    window.filterAdminDivision = filterAdminDivision;
    window.searchAdminLogs = searchAdminLogs;
    window.decideLeave = decideLeave;

    window.initGeofenceMap = initGeofenceMap;
    window.setMapPinPosition = setMapPinPosition;
    window.searchMapLocation = searchMapLocation;
    window.saveLokasiConfig = saveLokasiConfig;
    window.applyRadiusToCircle = applyRadiusToCircle;
    window.syncCoordInputs = syncCoordInputs;
    window.useCurrentLocation = useCurrentLocation;
    window.applyHistoryLocation = applyHistoryLocation;
    window.deleteHistoryLocation = deleteHistoryLocation;

    function initManagementLeaveForm() {
        const form = document.getElementById('formInputCuti');
        if (!form) return;

        const startInput = document.getElementById('cutiTglMulai');
        const endInput = document.getElementById('cutiTglSelesai');
        if (startInput && endInput) {
            const syncMinEnd = () => {
                endInput.min = startInput.value;
                if (endInput.value && endInput.value < startInput.value) {
                    endInput.value = startInput.value;
                }
            };
            startInput.addEventListener('change', syncMinEnd);
            syncMinEnd();
        }

        // Keep aria-invalid and polite error links synchronized after user interaction
        const flagged = new WeakSet();
        const linkError = (field, show) => {
            const errorId = field.dataset?.error;
            if (!errorId) return;
            const errEl = document.getElementById(errorId);
            if (errEl) errEl.classList.toggle('hidden', !show);
            const ids = (field.getAttribute('aria-describedby') || '').split(/\s+/).filter((id) => id && id !== errorId);
            if (show) ids.push(errorId);
            if (ids.length) field.setAttribute('aria-describedby', ids.join(' '));
            else field.removeAttribute('aria-describedby');
        };
        const syncAria = (field) => {
            if (!field.matches?.('input, select, textarea')) return;
            const invalid = field.matches(':user-invalid');
            if (invalid) {
                field.setAttribute('aria-invalid', 'true');
                linkError(field, true);
                flagged.add(field);
            } else if (flagged.has(field) || field.getAttribute('aria-invalid') !== 'true') {
                field.setAttribute('aria-invalid', 'false');
                linkError(field, false);
                flagged.delete(field);
            }
        };
        form.querySelectorAll('input, select, textarea').forEach((field) => {
            field.setAttribute('aria-invalid', 'false');
        });
        form.addEventListener('blur', (e) => syncAria(e.target), true);
        form.addEventListener('change', (e) => syncAria(e.target), true);
        form.addEventListener('input', (e) => {
            if (e.target.hasAttribute('aria-invalid')) syncAria(e.target);
        });
        form.addEventListener('invalid', (e) => syncAria(e.target), true);

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            if (!form.checkValidity()) {
                const firstInvalid = form.querySelector(':invalid');
                if (firstInvalid) firstInvalid.focus();
                return;
            }

            const btn = document.getElementById('btnSubmitCuti');
            const label = document.getElementById('btnSubmitCutiLabel');
            const defaultLabel = label ? label.textContent : 'Simpan Cuti & Tandai Presensi';
            if (btn) btn.disabled = true;
            if (label) label.textContent = 'Menyimpan Cuti...';

            try {
                const cfg = getConfig();
                const res = await fetch(cfg.managementLeaveUrl || form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': cfg.csrfToken
                    },
                    body: new FormData(form)
                });
                const data = await res.json();

                if (res.ok && data.success) {
                    if (typeof window.showToast === 'function') {
                        window.showToast('Cuti Disimpan', data.message, true);
                    }
                    setTimeout(() => window.location.reload(), 900);
                } else {
                    const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                    if (typeof window.showToast === 'function') {
                        window.showToast('Gagal Menyimpan Cuti', firstErr || data.message || 'Periksa kembali isian form.', false);
                    }
                    if (btn) btn.disabled = false;
                    if (label) label.textContent = defaultLabel;
                }
            } catch (err) {
                if (typeof window.showToast === 'function') {
                    window.showToast('Kesalahan Jaringan', 'Tidak dapat menghubungi server.', false);
                }
                if (btn) btn.disabled = false;
                if (label) label.textContent = defaultLabel;
            }
        });
    }

    // Boot on load
    function boot() {
        const btnGps = document.getElementById('btnUseMyGps');
        if (btnGps) {
            btnGps.addEventListener('click', () => useCurrentLocation(btnGps));
        }
        initGeofenceMap();
        initManagementLeaveForm();
        if (window.location.hash === '#modalQr') {
            setTimeout(openQrModal, 250);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }

    window.addEventListener('resize', () => {
        if (geofenceMap) geofenceMap.invalidateSize();
    });

    window.addEventListener('hashchange', () => {
        setTimeout(() => {
            if (geofenceMap) geofenceMap.invalidateSize();
        }, 150);
    });

    document.addEventListener('click', function (e) {
        const resultsBox = document.getElementById('mapSearchResults');
        const searchInput = document.getElementById('mapSearchInput');
        if (resultsBox && !resultsBox.contains(e.target) && e.target !== searchInput) {
            resultsBox.classList.add('hidden');
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeQrModal();
        }
    });

})(window, document);
