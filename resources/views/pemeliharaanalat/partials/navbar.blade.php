@php
    $sessionUser = session('auth_user', []);
    $sessionRole = session('auth_role', 'karyawan');
    $userName = $sessionUser['name'] ?? auth()->user()?->name ?? 'Staf Operasional';
    $userFirstName = explode(' ', trim($userName))[0] ?? 'User';
    $userEmail = $sessionUser['email'] ?? auth()->user()?->email ?? 'staf@restuguru.id';
    $userJabatan = $sessionUser['division'] ?? auth()->user()?->jabatan ?? (in_array($sessionRole, ['manajement', 'supervisor'], true) ? 'Manajer Operasional' : 'Operator');
    $authUser = auth()->user();
    $isPemeliharaanManager = $authUser?->isPemeliharaanManager() ?? false;
    $canViewMasterMenus = $authUser?->canAccessPemeliharaanAlat() ?? false;
    $roleChipLabel = $authUser?->pemeliharaanRoleLabel() ?? 'Admin';
    $scopedBranchId = $authUser?->pemeliharaanScopedBranchId();
    $waitingCount = \App\Models\Report::where('status', \App\Enums\ReportStatus::Menunggu->value)
        ->when($scopedBranchId, fn ($q) => $q->where('branch_id', $scopedBranchId))
        ->count();
    $unreadNotificationsCount = 0;
    $recentNotifications = collect();
    if ($authUser) {
        try {
            $reportService = app(\App\Services\ReportService::class);
            if (method_exists($reportService, 'pruneOldNotificationsPeriodically')) {
                $reportService->pruneOldNotificationsPeriodically(90);
            }
            if (\Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                $unreadNotificationsCount = $authUser->unreadNotifications()->count();
                $recentNotifications = $authUser->notifications()->latest()->limit(10)->get();
            }
        } catch (\Throwable) {
            $unreadNotificationsCount = 0;
            $recentNotifications = collect();
        }
    }
@endphp

<header class="capsule-header">
    <div class="capsule-container">
        {{-- Kapsul 1 (Kiri): Logo Brand & Modul --}}
        <div class="nav-capsule brand-capsule">
            <a href="{{ route('pemeliharaanalat.dashboard') }}" class="capsule-brand-link">
                <span class="capsule-brand-icon">
                    <i class="bi bi-tools"></i>
                </span>
                <span class="capsule-brand-text">Pemeliharaan Alat</span>
            </a>
        </div>

        {{-- Kapsul 2 (Tengah): Menu Navigasi Utama (Desktop) --}}
        <nav class="nav-capsule menu-capsule d-none d-lg-flex" aria-label="Menu Navigasi Utama">
            <a href="{{ route('pemeliharaanalat.dashboard') }}"
               class="capsule-nav-item {{ request()->routeIs('pemeliharaanalat.dashboard') ? 'active' : '' }}"
               id="nav-dashboard">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('pemeliharaanalat.reports.create') }}"
               class="capsule-nav-item {{ request()->routeIs('pemeliharaanalat.reports.create') ? 'active' : '' }}"
               id="nav-report-create">
                <i class="bi bi-plus-circle"></i>
                <span>Lapor Kendala</span>
            </a>

            <a href="{{ route('pemeliharaanalat.reports.index') }}"
               class="capsule-nav-item {{ request()->routeIs('pemeliharaanalat.reports.index', 'pemeliharaanalat.reports.show') ? 'active' : '' }}"
               id="nav-reports">
                <i class="bi bi-clipboard2-pulse"></i>
                <span>Laporan</span>
                @if($waitingCount > 0)
                    <span class="capsule-badge">{{ $waitingCount }}</span>
                @endif
            </a>

            @if($canViewMasterMenus)
                <a href="{{ route('pemeliharaanalat.branches.index') }}"
                   class="capsule-nav-item {{ request()->routeIs('pemeliharaanalat.branches.*') ? 'active' : '' }}"
                   id="nav-branches">
                    <i class="bi bi-buildings"></i>
                    <span>Cabang</span>
                </a>

                <a href="{{ route('pemeliharaanalat.assets.index') }}"
                   class="capsule-nav-item {{ request()->routeIs('pemeliharaanalat.assets.*') ? 'active' : '' }}"
                   id="nav-assets">
                    <i class="bi bi-hdd-rack"></i>
                    <span>Aset</span>
                </a>

                <a href="{{ route('pemeliharaanalat.maintenance.index') }}"
                   class="capsule-nav-item {{ request()->routeIs('pemeliharaanalat.maintenance.*') ? 'active' : '' }}"
                   id="nav-maintenance">
                    <i class="bi bi-tools"></i>
                    <span>Riwayat</span>
                </a>
            @endif
        </nav>

        {{-- Kapsul 3 (Kanan): Lonceng Notifikasi, Info Pengguna & Tombol Keluar Oranye --}}
        <div class="nav-capsule user-capsule">
            {{-- Lonceng Notifikasi Dalam Web --}}
            <div class="dropdown">
                <button class="capsule-notif-btn" type="button" id="capsuleNotifDropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Notifikasi" title="Notifikasi">
                    <i class="bi bi-bell-fill"></i>
                    @if($unreadNotificationsCount > 0)
                        <span class="capsule-notif-badge" id="notif-unread-count">{{ $unreadNotificationsCount > 9 ? '9+' : $unreadNotificationsCount }}</span>
                    @endif
                </button>
                <div class="dropdown-menu dropdown-menu-end shadow notif-dropdown" aria-labelledby="capsuleNotifDropdown">
                    <div class="notif-dropdown-header">
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold text-dark" style="font-size: .88rem;">Notifikasi</span>
                            @if($unreadNotificationsCount > 0)
                                <span class="badge rounded-pill" style="background: var(--orange); font-size: .7rem;">{{ $unreadNotificationsCount }} baru</span>
                            @endif
                        </div>
                        @if($unreadNotificationsCount > 0)
                            <form action="{{ route('pemeliharaanalat.notifications.read-all') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-link p-0 text-decoration-none fw-semibold" style="font-size: .76rem; color: var(--teal);">
                                    Tandai semua dibaca
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="notif-list">
                        @forelse($recentNotifications as $notif)
                            @php
                                $data = $notif->data;
                                $isUnread = $notif->read_at === null;
                                $tone = $data['tone'] ?? 'info';
                            @endphp
                            <div class="notif-item {{ $isUnread ? 'unread' : '' }}">
                                <a href="{{ route('pemeliharaanalat.notifications.read', $notif->id) }}"
                                   class="notif-item-link">
                                    <span class="notif-icon tone-{{ $tone }}">
                                        <i class="bi {{ $data['icon'] ?? 'bi-bell-fill' }}"></i>
                                    </span>
                                    <span class="notif-body">
                                        <span class="notif-title">{{ $data['title'] ?? 'Pembaruan Laporan' }}</span>
                                        <span class="notif-msg">{{ $data['message'] ?? '' }}</span>
                                        <span class="notif-time">{{ $notif->created_at?->diffForHumans() ?? 'Baru saja' }}</span>
                                    </span>
                                </a>
                                <div class="notif-item-actions">
                                    @if($isUnread)
                                        <span class="notif-unread-dot" aria-label="Belum dibaca"></span>
                                    @endif
                                    <form action="{{ route('pemeliharaanalat.notifications.destroy', $notif->id) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="notif-delete-btn" title="Hapus notifikasi" aria-label="Hapus notifikasi">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="notif-empty">
                                <i class="bi bi-bell-slash"></i>
                                <span>Belum ada notifikasi.</span>
                            </div>
                        @endforelse
                    </div>

                    <div class="notif-dropdown-footer">
                        <span class="notif-retention-note">
                            <i class="bi bi-clock-history"></i> Otomatis terhapus setelah 90 hari
                        </span>
                        @if($recentNotifications->isNotEmpty())
                            <form action="{{ route('pemeliharaanalat.notifications.destroy-all') }}" method="POST" class="m-0" onsubmit="return confirm('Hapus semua notifikasi Anda?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="notif-clear-all-btn">
                                    <i class="bi bi-trash3"></i> Hapus semua
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <div class="dropdown">
                <button class="capsule-user-btn" type="button" id="capsuleUserDropdown" data-bs-toggle="dropdown" aria-expanded="false" title="{{ $userName }} ({{ $userEmail }})">
                    <span class="user-status-dot"></span>
                    <span class="user-name-text">{{ $userFirstName }}</span>
                    <span class="user-role-chip d-none d-sm-inline-flex">{{ $roleChipLabel }}</span>
                    <i class="bi bi-chevron-down ms-1" style="font-size: .7rem; opacity: .8;"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="capsuleUserDropdown" style="min-width: 230px;">
                    <li class="px-3 py-2">
                        <div class="fw-bold text-dark">{{ $userName }}</div>
                        <div class="text-muted small">{{ $userEmail }}</div>
                        @if($userJabatan)
                            <div class="badge bg-light text-dark border mt-1">{{ $userJabatan }}</div>
                        @endif
                        <div class="text-muted small mt-1">
                            <i class="bi bi-geo-alt"></i> {{ $isPemeliharaanManager ? 'Pusat & Semua Cabang' : ($authUser?->branch ? $authUser->branch->name : 'Pusat & Semua Cabang') }}
                        </div>
                    </li>
                </ul>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                @csrf
                <button type="submit" class="capsule-btn-logout" id="btn-capsule-logout">
                    <i class="bi bi-box-arrow-right"></i> <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</header>

{{-- Mobile Bottom Dock (< 992px) Mengambang & Rapi Sesuai Layar HP --}}
@php
    $hasMoreMenu = $canViewMasterMenus;
    $isMoreActive = request()->routeIs(
        'pemeliharaanalat.branches.*',
        'pemeliharaanalat.assets.*',
        'pemeliharaanalat.maintenance.*'
    );
@endphp

@if($hasMoreMenu)
    <div class="mobile-more-backdrop d-lg-none" id="mobileMoreBackdrop"></div>
    <div class="mobile-more-sheet d-lg-none" id="mobileMoreSheet" aria-hidden="true">
        <div class="mobile-more-header">
            <span>Menu Lainnya</span>
            <button type="button" class="mobile-more-close" id="mobileMoreClose" aria-label="Tutup menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="mobile-more-grid">
            @if($canViewMasterMenus)
                <a href="{{ route('pemeliharaanalat.branches.index') }}"
                   class="mobile-more-item {{ request()->routeIs('pemeliharaanalat.branches.*') ? 'active' : '' }}">
                    <span class="mobile-more-icon"><i class="bi bi-buildings"></i></span>
                    <span>Data Cabang</span>
                </a>

                <a href="{{ route('pemeliharaanalat.assets.index') }}"
                   class="mobile-more-item {{ request()->routeIs('pemeliharaanalat.assets.*') ? 'active' : '' }}">
                    <span class="mobile-more-icon"><i class="bi bi-hdd-rack"></i></span>
                    <span>Data Aset</span>
                </a>

                <a href="{{ route('pemeliharaanalat.maintenance.index') }}"
                   class="mobile-more-item {{ request()->routeIs('pemeliharaanalat.maintenance.*') ? 'active' : '' }}">
                    <span class="mobile-more-icon"><i class="bi bi-tools"></i></span>
                    <span>Riwayat</span>
                </a>
            @endif
        </div>
    </div>
@endif

<nav class="mobile-bottom-dock d-lg-none" aria-label="Navigasi Bawah Mobile">
    <div class="mobile-dock-capsule">
        <a href="{{ route('pemeliharaanalat.dashboard') }}"
           class="dock-item {{ request()->routeIs('pemeliharaanalat.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('pemeliharaanalat.reports.create') }}"
           class="dock-item {{ request()->routeIs('pemeliharaanalat.reports.create') ? 'active' : '' }}">
            <i class="bi bi-plus-circle"></i>
            <span>Lapor</span>
        </a>

        <a href="{{ route('pemeliharaanalat.reports.index') }}"
           class="dock-item {{ request()->routeIs('pemeliharaanalat.reports.index', 'pemeliharaanalat.reports.show') ? 'active' : '' }}">
            <i class="bi bi-clipboard2-pulse"></i>
            <span>Laporan</span>
            @if($waitingCount > 0)
                <span class="dock-badge">{{ $waitingCount }}</span>
            @endif
        </a>

        @if($hasMoreMenu)
            <button type="button"
                    class="dock-item dock-item-btn {{ $isMoreActive ? 'active' : '' }}"
                    id="mobileMoreToggle"
                    aria-expanded="false"
                    aria-controls="mobileMoreSheet">
                <i class="bi bi-grid"></i>
                <span>Lainnya</span>
            </button>
        @endif
    </div>
</nav>

@if($hasMoreMenu)
    <script>
        (function () {
            const toggle = document.getElementById('mobileMoreToggle');
            const sheet = document.getElementById('mobileMoreSheet');
            const backdrop = document.getElementById('mobileMoreBackdrop');
            const closeBtn = document.getElementById('mobileMoreClose');
            if (!toggle || !sheet || !backdrop) return;

            function setOpen(open) {
                sheet.classList.toggle('open', open);
                backdrop.classList.toggle('open', open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                sheet.setAttribute('aria-hidden', open ? 'false' : 'true');
            }

            toggle.addEventListener('click', () => setOpen(!sheet.classList.contains('open')));
            backdrop.addEventListener('click', () => setOpen(false));
            closeBtn?.addEventListener('click', () => setOpen(false));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') setOpen(false);
            });
        })();
    </script>
@endif
