@extends('penyewaanreklame.layouts.app')

@section('title', 'Katalog Titik Reklame Publik')

@section('content')
    @php
        $filteredCount = $titikReklames->count();
        $mappedPoints = $titikReklames
            ->filter(fn ($t) => $t->latitude && $t->longitude)
            ->map(fn ($t) => [
                'kode' => $t->kode_titik,
                'wilayah' => $t->wilayah,
                'alamat' => $t->alamat_lokasi,
                'ukuran' => $t->ukuran,
                'status' => $t->status_titik,
                'lat' => (float) $t->latitude,
                'lng' => (float) $t->longitude,
                'url' => route('penyewaanreklame.katalog.show', $t),
            ])
            ->values();

        $shareParams = array_filter([
            'q' => request('q'),
            'wilayah' => request('wilayah'),
            'kategori_space' => request('kategori_space'),
            'status_titik' => $activeStatus,
            'mode' => 'klien',
        ], fn ($v) => is_string($v) && $v !== '');
        $shareUrl = route('penyewaanreklame.katalog', $shareParams);
        $waSummary = 'Halo, berikut daftar titik reklame '
            . ($activeStatus === 'semua' ? '' : strtolower($activeStatus) . ' ')
            . (request('wilayah') ? 'di ' . request('wilayah') . ' ' : '')
            . "Restu Guru Promosindo ({$filteredCount} lokasi): {$shareUrl}";
    @endphp

    {{-- Header Katalog Publik Sesuai DESIGN.md --}}
    <div class="sage-card p-6 sm:p-8">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-sage-border bg-sage-recessed px-3 py-1 text-xs font-semibold text-teal">
                    <span class="h-2 w-2 rounded-full bg-teal"></span>
                    <span>RESTU GURU PROMOSINDO &middot; DIVISI ADVERTISING</span>
                </span>
                <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                    @if ($isClientShareMode && request('wilayah'))
                        Titik Reklame {{ request('wilayah') }} ({{ $activeStatus === 'semua' ? 'Semua Status' : $activeStatus }})
                    @else
                        Katalog Lokasi Titik Reklame Kalimantan Selatan
                    @endif
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Daftar lokasi billboard &amp; baliho (Internal &amp; Mitra) lengkap dengan ukuran papan, foto lokasi, dan peta Google Maps.
                    @if ($activeStatus === 'Tersedia')
                        Saat ini menampilkan seluruh titik yang <strong class="text-teal">tersedia siap tayang</strong> lintas wilayah.
                    @endif
                </p>
            </div>

            <div class="grid grid-cols-3 gap-2.5 sm:flex sm:flex-wrap sm:gap-3">
                <div class="sage-subcard px-3.5 py-2.5 sm:px-4 sm:py-3">
                    <div class="text-[10px] font-semibold uppercase tracking-wide text-muted sm:text-[11px]">Sesuai Filter</div>
                    <div class="mt-0.5 font-mono text-xl font-extrabold text-teal tabular-nums sm:text-2xl">{{ $filteredCount }}</div>
                </div>
                <div class="sage-subcard px-3.5 py-2.5 sm:px-4 sm:py-3">
                    <div class="text-[10px] font-semibold uppercase tracking-wide text-teal sm:text-[11px]">Tersedia</div>
                    <div class="mt-0.5 font-mono text-xl font-extrabold text-teal tabular-nums sm:text-2xl">{{ $globalStats['tersedia'] }}</div>
                </div>
                <div class="sage-subcard px-3.5 py-2.5 sm:px-4 sm:py-3">
                    <div class="text-[10px] font-semibold uppercase tracking-wide text-muted sm:text-[11px]">Total Titik</div>
                    <div class="mt-0.5 font-mono text-xl font-extrabold text-ink tabular-nums sm:text-2xl">{{ $globalStats['total'] }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Pencarian Global + Tombol Share Konsumen --}}
    <div class="sage-card mt-6 space-y-3 p-4 sm:p-5">
        <form method="GET" action="{{ route('penyewaanreklame.katalog') }}"
              class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            @if ($isClientShareMode)
                <input type="hidden" name="mode" value="klien">
            @endif
            <div class="relative">
                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-teal">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/>
                    </svg>
                </span>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari jalan, wilayah, ukuran..."
                       class="sipr-input w-full pl-10">
            </div>

            <select name="wilayah" class="sipr-input">
                <option value="">Semua Wilayah</option>
                @foreach ($daftarWilayah as $wilayah)
                    <option value="{{ $wilayah }}" @selected(request('wilayah') === $wilayah)>{{ $wilayah }}</option>
                @endforeach
            </select>

            <select name="kategori_space" class="sipr-input">
                <option value="">Internal &amp; Mitra</option>
                <option value="internal" @selected(request('kategori_space') === 'internal')>Space Internal RGP</option>
                <option value="mitra" @selected(request('kategori_space') === 'mitra')>Space Mitra RGP</option>
            </select>

            <select name="status_titik" class="sipr-input">
                <option value="Tersedia" @selected($activeStatus === 'Tersedia')>Tersedia (Available)</option>
                <option value="semua" @selected($activeStatus === 'semua')>Semua Status</option>
                <option value="Tersewa" @selected($activeStatus === 'Tersewa')>Tersewa</option>
                <option value="Maintenance" @selected($activeStatus === 'Maintenance')>Maintenance</option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="btn-cta flex-1 px-4 text-sm">
                    Cari Titik
                </button>
                <a href="{{ route('penyewaanreklame.katalog') }}" class="btn-secondary px-4 text-sm">
                    Reset
                </a>
            </div>
        </form>

        <div class="flex flex-col gap-2 border-t border-sage-border pt-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="text-xs text-muted">
                Menampilkan <strong class="text-ink tabular-nums">{{ $filteredCount }} titik</strong>
                @if (request('wilayah'))
                    di <strong class="text-ink">{{ request('wilayah') }}</strong>
                @else
                    lintas semua wilayah
                @endif
                &middot; Status: <strong class="text-teal">{{ $activeStatus === 'semua' ? 'Semua' : $activeStatus }}</strong>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" id="sipr-copy-share-btn"
                        onclick="window.siprCopyShareLink()"
                        class="btn-secondary gap-1.5 px-4 text-xs" style="min-height: 36px;">
                    <i class="ph ph-link text-sm"></i>
                    <span id="sipr-copy-share-label">Salin Link Hasil Filter ({{ $filteredCount }} Titik)</span>
                </button>
                <a href="https://wa.me/?text={{ urlencode($waSummary) }}" target="_blank" rel="noopener"
                   class="btn-teal gap-1.5 px-4 text-xs" style="min-height: 36px;">
                    <i class="ph ph-whatsapp-logo text-sm"></i>
                    Share ke WhatsApp
                </a>
            </div>
        </div>
    </div>

    {{-- Peta Sebaran Gabungan (jika ada koordinat di hasil filter) --}}
    @if ($mappedPoints->isNotEmpty())
        <div class="sage-card mt-6 overflow-hidden">
            <div class="flex items-center justify-between border-b border-sage-border px-4 py-3 text-xs">
                <span class="font-bold uppercase tracking-wide text-ink">
                    Peta Sebaran Lokasi ({{ $mappedPoints->count() }} titik terpetakan)
                </span>
                <span class="text-muted">Klik pin untuk melihat detail &amp; arah lokasi</span>
            </div>
            <div id="sipr-katalog-map" class="relative z-0 isolate h-72 w-full sm:h-80"></div>
        </div>
    @endif

    {{-- Grid Katalog Titik Reklame --}}
    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($titikReklames as $titik)
            @php
                $badgeColor = match ($titik->status_titik) {
                    'Tersedia' => 'bg-teal text-white',
                    'Tersewa' => 'bg-orange text-white',
                    default => 'bg-sage-recessed text-ink border border-sage-border',
                };
                $mapsUrl = $titik->google_maps_url
                    ?? ($titik->latitude && $titik->longitude
                        ? "https://maps.google.com/?q={$titik->latitude},{$titik->longitude}"
                        : null);
                $kontrak = $titik->kontrakAktif;
                $rev = $kontrak?->revisualTerbaru;
                $fotoTampil = ($titik->status_titik === 'Tersewa' && $rev?->foto_terpasang)
                    ? $rev->foto_terpasang
                    : $titik->foto_papan;
                $tayangMulai = $rev?->tgl_tayang_mulai ?? $kontrak?->tgl_tayang_mulai ?? $kontrak?->tgl_mulai;
                $tayangBerakhir = $rev?->tgl_tayang_berakhir ?? $kontrak?->tgl_tayang_berakhir ?? $kontrak?->tgl_berakhir;
            @endphp
            <article class="sage-card flex flex-col overflow-hidden transition hover:border-teal/40">
                <a href="{{ route('penyewaanreklame.katalog.show', $titik) }}" class="relative block aspect-video overflow-hidden bg-sage-recessed">
                    @if ($fotoTampil)
                        <img src="{{ asset('storage/' . $fotoTampil) }}" alt="{{ $titik->kode_titik }}"
                             class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full w-full flex-col items-center justify-center text-muted">
                            <svg class="h-9 w-9 text-teal/55" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                <rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 15l-5-5L5 20"/>
                            </svg>
                            <span class="mt-1 text-xs">Foto fisik belum diunggah</span>
                        </div>
                    @endif
                    <span class="absolute right-3 top-3 rounded-full px-3 py-1 text-[11px] font-semibold {{ $badgeColor }}">
                        {{ $titik->status_titik }}
                    </span>
                    <span class="absolute left-3 top-3 rounded-full border border-sage-border bg-sage/95 px-2.5 py-0.5 font-mono text-[11px] font-bold text-ink tabular-nums">
                        {{ $titik->kode_titik }}
                    </span>
                </a>

                <div class="flex flex-1 flex-col p-5">
                    <div class="text-[11px] font-semibold uppercase tracking-wide text-teal">
                        {{ $titik->kategori_space === 'internal' ? 'Space Restu Guru' : 'Space Mitra RGP' }}
                    </div>

                    <h2 class="mt-1 text-base font-bold text-ink">{{ $titik->wilayah }}</h2>
                    <p class="mt-1 text-xs leading-relaxed text-muted">{{ $titik->alamat_lokasi }}</p>

                    <dl class="sage-subcard mt-4 grid grid-cols-2 gap-2.5 p-3 text-xs">
                        <div>
                            <dt class="text-[11px] text-muted">Ukuran</dt>
                            <dd class="mt-0.5 font-semibold text-ink tabular-nums">{{ $titik->ukuran }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] text-muted">Penerangan</dt>
                            <dd class="mt-0.5 font-semibold text-ink">{{ $titik->spesifikasi_lampu ?? '-' }}</dd>
                        </div>
                    </dl>

                    @if (! $isClientShareMode && $titik->status_titik === 'Tersewa' && $kontrak)
                        <div class="sage-subcard mt-3 p-3 text-xs">
                            <div class="font-semibold text-ink">
                                Penyewa: {{ $kontrak->klien->nama_klien ?? '-' }}
                            </div>
                            <div class="mt-0.5 font-mono text-[11px] text-teal tabular-nums">
                                Tayang: {{ optional($tayangMulai)->format('d M Y') ?? '-' }}
                                &ndash; {{ optional($tayangBerakhir)->format('d M Y') ?? '-' }}
                            </div>
                        </div>
                    @endif

                    <div class="mt-auto flex gap-2 pt-4">
                        <a href="{{ route('penyewaanreklame.katalog.show', $titik) }}"
                           class="btn-teal flex-1 gap-1.5 px-4 text-xs">
                            Detail &amp; Peta
                        </a>
                        @if ($mapsUrl)
                            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener"
                               class="btn-secondary gap-1.5 px-4 text-xs"
                               title="Buka Google Maps">
                                <i class="ph ph-map-pin text-sm"></i>
                                Maps
                            </a>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="sage-card col-span-full p-10 text-center text-sm text-muted">
                Belum ada titik reklame yang sesuai filter ini.
            </div>
        @endforelse
    </div>

    <script>
        window.siprCopyShareLink = function () {
            const url = @json($shareUrl);
            const label = document.getElementById('sipr-copy-share-label');
            const finish = () => {
                if (!label) return;
                const oldText = label.textContent;
                label.textContent = 'Link Tersalin!';
                setTimeout(() => { label.textContent = oldText; }, 2200);
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(finish).catch(() => {
                    prompt('Salin link berikut untuk klien:', url);
                });
            } else {
                prompt('Salin link berikut untuk klien:', url);
            }
        };
    </script>

    @if ($mappedPoints->isNotEmpty())
        @push('styles')
            <link rel="stylesheet" href="{{ asset('vendor/leaflet/leaflet.css') }}">
        @endpush

        @push('scripts')
            <script src="{{ asset('vendor/leaflet/leaflet.js') }}"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const points = @json($mappedPoints);
                    if (!points.length) return;
                    const map = L.map('sipr-katalog-map');
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap'
                    }).addTo(map);

                    const bounds = [];
                    points.forEach((pt) => {
                        const pinColor = pt.status === 'Tersedia' ? '#0F766E' : '#F97316';
                        const icon = L.divIcon({
                            className: 'custom-reklame-pin',
                            html: `<div style="width:24px;height:24px;border-radius:9999px;background:${pinColor};border:3px solid #F5F9F8;box-shadow:0 3px 8px rgba(15,46,43,0.28);"></div>`,
                            iconSize: [24, 24],
                            iconAnchor: [12, 12]
                        });
                        const marker = L.marker([pt.lat, pt.lng], { icon }).addTo(map);
                        marker.bindPopup(
                            `<div style="font-size:12px;"><strong>${pt.kode}</strong> (${pt.status})<br>${pt.wilayah} &middot; ${pt.ukuran}<br><a href="${pt.url}" style="color:#0F766E;font-weight:600;">Lihat Detail &rarr;</a></div>`
                        );
                        bounds.push([pt.lat, pt.lng]);
                    });

                    if (bounds.length === 1) {
                        map.setView(bounds[0], 15);
                    } else {
                        map.fitBounds(bounds, { padding: [30, 30] });
                    }
                });
            </script>
        @endpush
    @endif
@endsection
