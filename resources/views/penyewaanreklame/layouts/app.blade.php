<!DOCTYPE html>
<html lang="id" class="h-full antialiased selection:bg-teal selection:text-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Penyewaan Reklame') &middot; Restu Guru Promosindo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/regular/style.css">
    <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/fill/style.css">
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
                    },
                },
            },
        };
    </script>
    <style>
        html {
            scrollbar-gutter: stable;
        }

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
        }

        .tabular-nums { font-variant-numeric: tabular-nums; }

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

        .stat-icon-box-orange {
            background: var(--orange);
        }

        .sipr-input {
            background-color: var(--sage-recessed);
            border: 1px solid var(--sage-input-border);
            color: var(--ink);
            border-radius: 0.75rem;
            min-height: 44px;
            padding: 0.5rem 0.875rem;
            font-size: 14px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        textarea.sipr-input {
            min-height: 76px;
            padding-top: 0.625rem;
            padding-bottom: 0.625rem;
        }

        .sipr-input:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.16);
            outline: none;
        }

        @media (max-width: 767px) {
            .sipr-input {
                font-size: 16px;
            }
        }

        .btn-cta {
            background: var(--orange);
            color: #FFFFFF;
            border-radius: 9999px;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            transition: background-color 0.15s ease;
        }
        .btn-cta:hover { background: var(--orange-hover); }

        .btn-teal {
            background: var(--teal);
            color: #FFFFFF;
            border-radius: 9999px;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            transition: background-color 0.15s ease;
        }
        .btn-teal:hover { background: var(--teal-deep); }

        .btn-secondary {
            background: var(--sage-soft);
            border: 1px solid var(--teal);
            color: var(--teal);
            border-radius: 9999px;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            transition: background-color 0.15s ease;
        }
        .btn-secondary:hover { background: var(--sage-recessed); }

        .sage-thead {
            background-color: #E2ECE9;
            color: #0F766E;
            border-bottom: 1px solid #D2DFDB;
        }

        .sage-tr {
            background-color: #F3F7F6;
            transition: background-color 0.15s ease;
        }
        .sage-tr:hover { background-color: #FAFDFC; }
    </style>
    @stack('styles')
</head>
<body class="flex min-h-screen flex-col bg-canvas font-sans text-ink antialiased">
    @php
        $isLoggedIn = is_string(session('auth_role')) && session('auth_role') !== '';
        $isPublicView = request()->routeIs('penyewaanreklame.katalog*');
        $canManageReklame = $isLoggedIn && \App\Support\PenyewaanReklame\ReklameAccess::canManage(request());
        $canViewTitikReklame = $isLoggedIn && \App\Support\PenyewaanReklame\ReklameAccess::canViewTitik(request());
        $canViewLaporanReklame = $isLoggedIn && \App\Support\PenyewaanReklame\ReklameAccess::canViewLaporan(request());
        $isReadOnlyReklame = $isLoggedIn && \App\Support\PenyewaanReklame\ReklameAccess::isReadOnly(request());
        $navItems = [
            [
                'label' => 'Beranda',
                'route' => 'penyewaanreklame.dashboard',
                'active' => request()->routeIs('penyewaanreklame.dashboard'),
                'visible' => true,
                'icon' => '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>',
            ],
            [
                'label' => 'Titik Reklame',
                'route' => 'penyewaanreklame.titik-reklame.index',
                'active' => request()->routeIs('penyewaanreklame.titik-reklame.*'),
                'visible' => $canViewTitikReklame,
                'icon' => '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.33-6-10a6 6 0 1112 0c0 4.67-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/></svg>',
            ],
            [
                'label' => 'Klien',
                'route' => 'penyewaanreklame.klien.index',
                'active' => request()->routeIs('penyewaanreklame.klien.*'),
                'visible' => $canManageReklame,
                'icon' => '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 00-3-3.87"/><path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 010 7.75"/></svg>',
            ],
            [
                'label' => 'Kontrak',
                'route' => 'penyewaanreklame.kontrak.index',
                'active' => request()->routeIs('penyewaanreklame.kontrak.*'),
                'visible' => $canManageReklame,
                'icon' => '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
            ],
            [
                'label' => 'Laporan',
                'route' => 'penyewaanreklame.laporan.index',
                'active' => request()->routeIs('penyewaanreklame.laporan.*'),
                'visible' => $canViewLaporanReklame,
                'icon' => '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19h16M7 15v-4m5 4V7m5 8v-6"/></svg>',
            ],
        ];
        $navItems = array_values(array_filter(
            $navItems,
            fn (array $item): bool => (bool) $item['visible']
        ));

        $dueAlerts = collect();
        if ($isLoggedIn && ! $isPublicView && \Illuminate\Support\Facades\Schema::hasTable('adv_kontrak_sewa')) {
            $dueAlerts = \App\Models\KontrakSewa::query()
                ->with(['titikReklame', 'klien'])
                ->where('status_kontrak', 'aktif')
                ->whereNotNull('tgl_berakhir')
                ->whereDate('tgl_berakhir', '<=', now()->addDays(14)->toDateString())
                ->orderBy('tgl_berakhir')
                ->limit(8)
                ->get();
        }
    @endphp

    @include('penyewaanreklame.partials.due_alert', ['dueAlerts' => $dueAlerts])

    {{-- Header 3 Kapsul Mengambang Sesuai DESIGN.md --}}
    <header class="sticky top-0 z-[1050] pt-3 pb-2">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 sm:px-6">
            {{-- Kapsul 1: Brand --}}
            <a href="{{ $isLoggedIn ? route('penyewaanreklame.dashboard') : route('penyewaanreklame.katalog') }}"
               class="nav-pill inline-flex items-center gap-2.5 pr-4 transition hover:bg-teal-deep">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/15 text-white">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                    </svg>
                </span>
                <div class="leading-tight">
                    <span class="block text-xs font-extrabold tracking-tight text-[#F8FAFC] sm:text-sm">SIPR &middot; Reklame</span>
                    <span class="block text-[10px] font-medium text-[#CCFBF1]">Restu Guru Promosindo</span>
                </div>
            </a>

            {{-- Kapsul 2: Menu Navigasi Desktop --}}
            @if ($isLoggedIn)
                <nav class="nav-pill hidden items-center gap-1 lg:flex">
                    @foreach ($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $item['active'] ? 'bg-teal-active text-white shadow-sm' : 'text-[#CCFBF1] hover:bg-white/10 hover:text-white' }}">
                            {!! $item['icon'] !!}
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                    <a href="{{ route('penyewaanreklame.katalog') }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $isPublicView ? 'bg-teal-active text-white shadow-sm' : 'text-[#CCFBF1] hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M3.6 9h16.8M3.6 15h16.8M12 3a14.5 14.5 0 000 18M12 3a14.5 14.5 0 010 18"/>
                        </svg>
                        <span>Katalog</span>
                    </a>
                </nav>
            @endif

            {{-- Kapsul 3: User, Pengingat & CTA Keluar / Login --}}
            <div class="nav-pill inline-flex items-center gap-2 pl-2 sm:pl-3">
                @if ($isLoggedIn)
                    @if ($dueAlerts->isNotEmpty())
                        <button type="button" onclick="window.siprShowDueToast(true)"
                                title="Pengingat jatuh tempo"
                                class="inline-flex h-8 items-center gap-1.5 rounded-full bg-orange px-2.5 text-xs font-bold text-white transition hover:bg-orange-hover">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            <span class="font-mono tabular-nums">{{ $dueAlerts->count() }}</span>
                        </button>
                    @endif

                    <div class="hidden text-right leading-tight md:block">
                        <div class="text-xs font-semibold text-[#F8FAFC]">{{ session('auth_user.name', 'Admin') }}</div>
                        <div class="font-mono text-[10px] uppercase text-[#CCFBF1]">
                            {{ str_replace('_', ' ', \App\Support\PenyewaanReklame\ReklameAccess::resolveRole(request()) ?? session('auth_role')) }}@if ($isReadOnlyReklame) &middot; LIHAT SAJA @endif
                        </div>
                    </div>

                    <form method="POST" action="{{ session('reklame_login') ? route('penyewaanreklame.logout') : route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex h-8 items-center gap-1.5 rounded-full bg-orange px-3.5 text-xs font-bold text-white transition hover:bg-orange-hover">
                            <span>Keluar</span>
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/>
                            </svg>
                        </button>
                    </form>
                @else
                    @if ($isPublicView)
                        <span class="hidden px-2 font-mono text-[11px] font-medium text-[#CCFBF1] sm:inline">Kalimantan Selatan</span>
                    @endif
                    <a href="{{ route('login', ['module' => 'penyewaanreklame']) }}"
                       class="inline-flex h-8 items-center gap-1.5 rounded-full bg-orange px-4 text-xs font-bold text-white transition hover:bg-orange-hover">
                        Login Admin
                    </a>
                @endif
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 pt-4 {{ $isLoggedIn ? 'pb-24 lg:pb-8' : 'pb-8' }} sm:px-6">
        @yield('content')
    </main>

    {{-- Bottom Dock Mobile Mengambang (< lg) Sesuai DESIGN.md --}}
    @if ($isLoggedIn)
        <nav class="fixed inset-x-3 bottom-3 z-[1060] lg:hidden">
            <div class="nav-pill mx-auto flex max-w-md items-center justify-around gap-1 px-2 py-1.5">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="flex min-h-[48px] flex-1 flex-col items-center justify-center gap-0.5 rounded-full px-1.5 text-[10px] font-semibold transition {{ $item['active'] ? 'bg-teal-active text-white' : 'text-[#CCFBF1]' }}">
                        {!! $item['icon'] !!}
                        <span class="truncate">{{ $item['label'] }}</span>
                    </a>
                @endforeach
                <a href="{{ route('penyewaanreklame.katalog') }}" target="_blank" rel="noopener"
                   class="flex min-h-[48px] flex-1 flex-col items-center justify-center gap-0.5 rounded-full px-1.5 text-[10px] font-semibold {{ $isPublicView ? 'bg-teal-active text-white' : 'text-[#CCFBF1]' }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M3.6 9h16.8M3.6 15h16.8M12 3a14.5 14.5 0 000 18M12 3a14.5 14.5 0 010 18"/>
                    </svg>
                    <span class="truncate">Katalog</span>
                </a>
            </div>
        </nav>
    @endif

    <footer class="border-t border-sage-border/70 bg-sage/60 py-4 {{ $isLoggedIn ? 'mb-20 lg:mb-0' : '' }}">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 text-xs text-muted sm:flex-row sm:px-6">
            <span>&copy; {{ date('Y') }} Restu Guru Promosindo &middot; Divisi Advertising</span>
            <span class="font-mono text-[11px] tabular-nums">SIPR &middot; Sistem Informasi Penyewaan Reklame</span>
        </div>
    </footer>

    @include('penyewaanreklame.partials.confirm_modal')
    @stack('scripts')
</body>
</html>
