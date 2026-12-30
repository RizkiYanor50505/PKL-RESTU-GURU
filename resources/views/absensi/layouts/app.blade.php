<!DOCTYPE html>
<html lang="id" class="h-full antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#CBD5D1">
    <title>@yield('title', 'Presensi Karyawan') · RGP Portal</title>

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Phosphor Icons (Light, Regular, Bold, Fill) -->
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/light/style.css" />
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/regular/style.css" />
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/bold/style.css" />
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/fill/style.css" />

    <!-- Tailwind CSS via CDN -->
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
                            soft: '#CFE3DE',
                            bar: '#0F766E',
                        },
                        orange: {
                            DEFAULT: '#F97316',
                            hover: '#EA580C',
                            text: '#9A3412',
                            strong: '#7C2D12',
                            soft: '#F7DFCE',
                        },
                        papaya: {
                            DEFAULT: '#F97316',
                            hover: '#EA580C',
                            ink: '#FFFFFF',
                            soft: '#F7DFCE',
                            alert: '#F5D0B8',
                            text: '#9A3412',
                            strong: '#7C2D12',
                        },
                        ink: '#0F2E2B',
                        muted: '#3D5754',
                        accent: '#0F766E',
                    },
                    boxShadow: {
                        'xs': '0 1px 2px rgba(15, 46, 43, 0.05)',
                        'pill': '0 6px 18px -6px rgba(15, 118, 110, 0.34)',
                    },
                    transitionTimingFunction: {
                        'spring': 'cubic-bezier(0.32, 0.72, 0, 1)',
                    }
                }
            }
        }
    </script>
    <script>
        window.addEventListener('error', function (e) {
            console.error('JS ERROR:', e);
            let b = document.getElementById('debugJsErrorBanner');
            if (!b) {
                b = document.createElement('div');
                b.id = 'debugJsErrorBanner';
                b.style.cssText = 'position:fixed;bottom:16px;left:16px;z-index:999999;background:#0F766E;color:#F8FAFC;padding:10px 16px;border-radius:12px;font-family:monospace;font-size:11px;max-width:85vw;border:1px solid #F97316;display:flex;align-items:flex-start;gap:12px;';
                document.body ? document.body.appendChild(b) : document.addEventListener('DOMContentLoaded', () => document.body.appendChild(b));
            }
            b.innerHTML = '<div style="flex:1;"><strong>JavaScript Error:</strong> ' + (e.message || 'Error') + '<br><small>' + (e.filename ? e.filename.split('/').pop() : '') + ' (baris ' + (e.lineno || '?') + ')</small></div>' +
                '<button type="button" onclick="this.parentElement.remove()" style="background:transparent;border:none;color:#F8FAFC;font-size:16px;cursor:pointer;line-height:1;padding:0 4px;">&times;</button>';
        });
    </script>

    <style>
        :root {
            color-scheme: light;
            accent-color: #0F766E;
            scrollbar-color: #0F766E #CBD5D1;
            --ease-spring: cubic-bezier(0.32, 0.72, 0, 1);

            /* Depth Hierarchy: Canvas #CBD5D1 -> Main Card #EAF0EE -> Lifted Sub-Card #F3F7F6 */
            --canvas: #CBD5D1;
            --sage: #EAF0EE;
            --sage-card-border: #F5F9F8;
            --sage-border: #D2DFDB;
            --sage-recessed: #F3F7F6;
            --sage-recessed-border: #D2DFDB;
            --sage-soft: #E6EFEA;
            --sage-input-border: #B7C9C3;
            --teal: #0F766E;
            --teal-deep: #115E59;
            --teal-active: #14B8A6;
            --orange: #F97316;
            --orange-hover: #EA580C;
            --orange-text: #9A3412;
            --orange-strong: #7C2D12;
            --ink: #0F2E2B;
            --muted: #3D5754;
            --nav-text: #F8FAFC;
        }

        ::selection {
            background-color: var(--teal);
            color: #F8FAFC;
        }

        :where(a, button, input, select, textarea, [tabindex]):focus-visible {
            outline: 2px solid var(--teal);
            outline-offset: 2px;
        }

        html {
            scroll-behavior: smooth;
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
        }

        section[id],
        div[id] {
            scroll-margin-top: 6rem;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--canvas);
            color: var(--ink);
            min-height: 100dvh;
            -webkit-tap-highlight-color: transparent;
            overflow-x: hidden;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        /* =========================================================
           ELEVATED SOFT MIST SAGE SURFACE SYSTEM (NO PURE WHITE)
           ========================================================= */
        .sage-card {
            background: var(--sage);
            border: 1px solid var(--sage-card-border);
            border-radius: 1.25rem;
            box-shadow: 0 1px 3px rgba(15, 46, 43, 0.08), 0 6px 16px -6px rgba(15, 46, 43, 0.07);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .sage-subcard {
            background: var(--sage-recessed);
            border: 1px solid var(--sage-recessed-border);
            border-radius: 1rem;
            box-shadow: 0 1px 2px rgba(15, 46, 43, 0.035);
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }

        /* Legacy class aliases mapped cleanly to Elevated Soft Mist Sage */
        .saas-card,
        .bezel-core {
            background: var(--sage);
            border: 1px solid var(--sage-card-border);
            border-radius: 1.25rem;
            box-shadow: 0 1px 3px rgba(15, 46, 43, 0.08), 0 6px 16px -6px rgba(15, 46, 43, 0.07);
        }

        .bezel-shell {
            border-radius: 1.25rem;
        }

        .sub-tray,
        .sub-tray-soft {
            background: var(--sage-recessed);
            border: 1px solid var(--sage-recessed-border);
            border-radius: 1rem;
            box-shadow: 0 1px 2px rgba(15, 46, 43, 0.035);
            transition: border-color 0.2s ease, background-color 0.2s ease;
        }

        /* Deep Teal Surface (Optical Scanner & Toast) */
        .teal-panel {
            background: var(--teal);
            border: 1px solid var(--teal-deep);
            border-radius: 1.25rem;
            box-shadow: 0 1px 2px rgba(15, 46, 43, 0.08);
            color: var(--nav-text);
        }

        .teal-subpanel {
            background: rgba(15, 46, 43, 0.24);
            border: 1px solid rgba(248, 250, 252, 0.18);
            border-radius: 1rem;
        }

        /* =========================================================
           FLOATING TEAL NAVBAR PILLS (3 SEPARATE CAPSULES)
           ========================================================= */
        .nav-pill {
            background: var(--teal);
            color: var(--nav-text);
            border: 1px solid rgba(248, 250, 252, 0.12);
            box-shadow: 0 6px 18px -6px rgba(15, 118, 110, 0.34);
            border-radius: 9999px;
            padding: 6px 8px;
        }

        .nav-link-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 13px;
            border-radius: 9999px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            flex-shrink: 0;
            color: rgba(248, 250, 252, 0.9);
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .nav-link-pill:hover {
            color: #FFFFFF;
            background: rgba(248, 250, 252, 0.14);
        }

        .nav-link-pill.active {
            background: var(--teal-active);
            color: #FFFFFF;
            font-weight: 700;
        }

        /* Filter Pill Bar (inside Soft Mist Sage cards) */
        .filter-pill-group {
            background: #DCE6E3;
            border: 1px solid var(--sage-border);
            border-radius: 9999px;
            padding: 4px;
        }

        .island-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 14px;
            border-radius: 9999px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--muted);
            transition: all 0.2s ease;
        }

        .island-link:hover {
            color: var(--teal);
            background: var(--sage-soft);
        }

        .island-link.active {
            background: var(--teal);
            color: #FFFFFF;
        }

        /* =========================================================
           BUTTONS (ORANGE #F97316 CTA, SOFT-SAGE SECONDARY #E6EFEA, TEAL PRIMARY)
           ========================================================= */
        .btn-cta-orange {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 44px;
            padding: 10px 20px;
            border-radius: 9999px;
            background: var(--orange);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            letter-spacing: -0.01em;
            transition: background-color 0.2s ease, transform 0.2s ease;
            cursor: pointer;
        }

        .btn-cta-orange:hover {
            background: var(--orange-hover);
        }

        .btn-cta-orange:active {
            transform: scale(0.98);
        }

        .btn-cta-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 44px;
            padding: 10px 20px;
            border-radius: 9999px;
            background: var(--sage-soft);
            color: var(--teal);
            font-size: 13.5px;
            font-weight: 700;
            letter-spacing: -0.01em;
            border: 1px solid var(--teal);
            transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
            cursor: pointer;
        }

        .btn-cta-secondary:hover {
            background: var(--sage-recessed);
            color: var(--teal-deep);
        }

        .btn-cta-secondary:active {
            transform: scale(0.98);
        }

        .btn-cta-teal {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 44px;
            padding: 10px 20px;
            border-radius: 9999px;
            background: var(--teal);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            letter-spacing: -0.01em;
            transition: background-color 0.2s ease, transform 0.2s ease;
            cursor: pointer;
        }

        .btn-cta-teal:hover {
            background: var(--teal-deep);
        }

        .btn-cta-teal:active {
            transform: scale(0.98);
        }

        /* =========================================================
           STAT ICON BOX (#0F766E ROUNDED SQUARE + WHITE INLINE SVG)
           ========================================================= */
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

        /* =========================================================
           UNIFORM STATUS BADGES
           ========================================================= */
        .badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 11px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: -0.01em;
            line-height: 1.2;
            white-space: nowrap;
        }

        .badge-teal-solid {
            background: var(--teal);
            color: #FFFFFF;
        }

        .badge-orange-solid {
            background: var(--orange);
            color: #FFFFFF;
        }

        .badge-emerald,
        .badge-teal {
            background: var(--sage-soft);
            color: var(--teal);
            border: 1px solid rgba(15, 118, 110, 0.3);
        }

        .badge-amber,
        .badge-papaya {
            background: #F7DFCE;
            color: var(--orange-text);
            border: 1px solid rgba(249, 115, 22, 0.42);
        }

        .badge-rose,
        .badge-papaya-alert {
            background: #F5D0B8;
            color: var(--orange-strong);
            border: 1px solid var(--orange-text);
        }

        .badge-recap-hijau {
            background: #D8EFE5;
            color: #0F5132;
            border: 1px solid #9CD3BA;
        }

        .badge-recap-kuning {
            background: #F6ECCB;
            color: #784B00;
            border: 1px solid #DFC46F;
        }

        .badge-recap-merah {
            background: #F7D8D8;
            color: #8A1C24;
            border: 1px solid #DF9EA3;
        }

        .badge-neutral {
            background: var(--sage-recessed);
            color: var(--ink);
            border: 1px solid var(--sage-recessed-border);
        }

        .eyebrow-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 10px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            background: var(--sage-recessed);
            color: var(--teal);
            border: 1px solid var(--sage-recessed-border);
        }

        .eyebrow-tag-dark {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            background: rgba(248, 250, 252, 0.14);
            color: #F8FAFC;
            border: 1px solid rgba(248, 250, 252, 0.24);
        }

        /* =========================================================
           FORM CONTROLS (LIFTED #F3F7F6 SURFACE + CLEAN BORDER)
           ========================================================= */
        .haptic-input {
            width: 100%;
            height: 44px;
            padding: 0 14px;
            border-radius: 0.75rem;
            background: var(--sage-recessed);
            border: 1px solid var(--sage-input-border);
            color: var(--ink);
            font-size: 16px;
            font-weight: 500;
            box-shadow: 0 1px 2px rgba(15, 46, 43, 0.03);
            transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .haptic-textarea {
            width: 100%;
            padding: 12px 14px;
            border-radius: 0.75rem;
            background: var(--sage-recessed);
            border: 1px solid var(--sage-input-border);
            color: var(--ink);
            font-size: 16px;
            font-weight: 500;
            resize: vertical;
            box-shadow: 0 1px 2px rgba(15, 46, 43, 0.03);
            transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .haptic-input::placeholder,
        .haptic-textarea::placeholder {
            color: var(--muted);
            opacity: 0.78;
        }

        .haptic-input:hover,
        .haptic-textarea:hover {
            border-color: var(--teal);
        }

        .haptic-input:focus-visible,
        .haptic-textarea:focus-visible {
            background: #F8FBFA;
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.16);
            outline: 2px solid transparent;
        }

        .haptic-input:not([type="range"]):user-invalid,
        .haptic-textarea:user-invalid {
            border-color: var(--orange-hover);
            background: #FDF3ED;
        }

        .visually-hidden:where(:not(:focus-within, :active)) {
            position: absolute !important;
            clip-path: inset(50%) !important;
            overflow: hidden !important;
            width: 1px !important;
            height: 1px !important;
            margin: -1px !important;
            padding: 0 !important;
            border: 0 !important;
            white-space: nowrap !important;
        }

        @media (min-width: 768px) {
            .haptic-input,
            .haptic-textarea {
                font-size: 14px;
            }
        }

        /* =========================================================
           MODERN DATA TABLE (LIFTED #F3F7F6 ROWS + #E2ECE9 HEADER)
           ========================================================= */
        .sage-table-wrap {
            background: var(--sage-recessed);
            border: 1px solid var(--sage-border);
            border-radius: 1rem;
            overflow: auto;
            max-inline-size: 100%;
            max-block-size: min(560px, 78vh);
            container-type: inline-size;
            box-shadow: 0 1px 2px rgba(15, 46, 43, 0.035);
        }

        .sage-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            text-align: left;
        }

        .sage-table thead {
            position: sticky;
            inset-block-start: 0;
            z-index: 2;
        }

        .sage-table thead th {
            padding: 13px 18px;
            font-size: 12px;
            font-weight: 700;
            color: var(--teal);
            background: #E2ECE9;
            border-bottom: 1px solid var(--sage-border);
            white-space: nowrap;
        }

        .sage-table tbody th {
            position: sticky;
            inset-inline-start: 0;
            z-index: 1;
            background: var(--sage-recessed);
            padding: 15px 18px;
            border-bottom: 1px solid #DFEAE7;
            vertical-align: middle;
        }

        .sage-table tbody td {
            padding: 15px 18px;
            font-size: 13px;
            color: var(--ink);
            border-bottom: 1px solid #DFEAE7;
            vertical-align: middle;
        }

        .sage-table tbody tr:last-child th,
        .sage-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .sage-table tbody tr {
            transition: background-color 0.2s ease;
        }

        .sage-table tbody tr:hover,
        .sage-table tbody tr:hover th {
            background-color: #FAFDFC;
        }

        @container (width < 600px) {
            .sage-table-wrap {
                max-block-size: none;
                background: transparent;
                border: 0;
                box-shadow: none;
            }

            .sage-table.responsive-cards,
            .sage-table.responsive-cards tbody,
            .sage-table.responsive-cards tr,
            .sage-table.responsive-cards th,
            .sage-table.responsive-cards td {
                display: block;
                width: 100%;
                min-width: 0;
            }

            .sage-table.responsive-cards thead {
                display: none;
            }

            .sage-table.responsive-cards tbody tr {
                margin-block-end: 0.75rem;
                background: var(--sage-recessed);
                border: 1px solid var(--sage-border);
                border-radius: 0.875rem;
                overflow: hidden;
            }

            .sage-table.responsive-cards tbody th {
                position: sticky;
                inset-block-start: 0;
                z-index: 2;
                background: #E2ECE9;
                padding: 12px 14px;
                border-bottom: 1px solid var(--sage-border);
            }

            .sage-table.responsive-cards tbody td {
                padding: 10px 14px;
                border-bottom: 1px solid #DFEAE7;
                text-align: left;
            }

            .sage-table.responsive-cards tbody td[data-label] {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.75rem;
                text-align: right;
            }

            .sage-table.responsive-cards tbody td[data-label]::before {
                content: attr(data-label);
                font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
                font-weight: 600;
                font-size: 12px;
                color: var(--muted);
                white-space: nowrap;
                flex-shrink: 0;
                text-align: left;
            }
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        @media (forced-colors: active) {
            .sage-card, .sage-subcard, .nav-pill, .badge-pill, .sage-table-wrap {
                border: 1px solid CanvasText;
            }
            .nav-link-pill.active, .btn-cta-orange, .btn-cta-teal {
                border: 2px solid Highlight;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="relative flex flex-col justify-between bg-canvas text-ink">

    @php
        $authRole = session('auth_role');
        $authUser = session('auth_user', []);
        $isSuperAdmin = $authRole === 'manajement';
        $isManager = in_array($authRole, ['manajement', 'supervisor'], true);
        $isEmployee = $authRole === 'karyawan';
        $isAuthPage = request()->routeIs('login');
        $homeRoute = $isManager ? route('admin.dashboard') : ($isEmployee ? route('karyawan.dashboard') : route('login'));
        $profileRoute = $isManager ? route('admin.profil') : route('karyawan.profil');
        $profilePhotoRoute = $isManager ? route('admin.profil.photo.show') : route('karyawan.profil.photo.show');
        $hasProfilePhoto = ! empty($authUser['profile_photo']);
        $profileName = (string) ($authUser['name'] ?? ($isManager ? 'Budi Santoso' : 'Ahmad Fauzi'));
        $profileInitials = collect(explode(' ', trim($profileName)))->filter()->take(2)->map(fn (string $w) => strtoupper(substr($w, 0, 1)))->implode('') ?: 'U';
        $isProfilePage = request()->routeIs('karyawan.profil', 'admin.profil');
    @endphp

    @if(!$isAuthPage && $authRole)
        <!-- 3 Separate Floating Teal Pills Navigation -->
        <header class="sticky top-3 sm:top-4 z-30 px-4 md:px-8 pt-1.5">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-2 sm:gap-3 min-w-0">

                <!-- Left Floating Pill: Brand RGP Portal -->
                <a href="{{ $homeRoute }}" class="nav-pill inline-flex items-center gap-2.5 pl-2 pr-3.5 py-1.5 min-w-0 flex-1 md:flex-initial md:max-w-[215px] group">
                    <span class="w-8 h-8 rounded-full bg-teal-active text-white flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-105">
                        <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"/>
                            <path d="M14 13.12c0 2.38 0 6.38-1 8.88"/>
                            <path d="M17.29 21.02c.12-.6.43-2.3.5-3.02"/>
                            <path d="M2 12a10 10 0 0 1 18-6"/>
                            <path d="M2 16h.01"/>
                            <path d="M21.8 16c.2-2 .131-5.354 0-6"/>
                            <path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2"/>
                            <path d="M8.65 22c.21-.66.45-1.32.57-2"/>
                            <path d="M9 6.8a6 6 0 0 1 9 5.2v2"/>
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <span class="block text-sm font-extrabold tracking-tight text-[#F8FAFC] leading-none">RGP Portal</span>
                        <span class="block font-mono text-[10.5px] text-[#CCFBF1] mt-0.5 leading-tight truncate">
                            {{ $isSuperAdmin ? 'Management · Pusat' : ($isManager ? 'Supervisor · '.($authUser['branch_name'] ?? 'Cabang') : ($authUser['branch_name'] ?? 'Cabang Aktif')) }}
                        </span>
                    </div>
                </a>

                <!-- Center Floating Pill: Main Navigation Menu -->
                <nav class="hidden md:flex items-center gap-1 nav-pill" aria-label="Utama">
                    @if($isEmployee)
                        <a href="{{ route('karyawan.dashboard') }}"
                           class="nav-link-pill {{ request()->routeIs('karyawan.dashboard') ? 'active' : '' }}"
                           @if(request()->routeIs('karyawan.dashboard')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                            <span>Beranda</span>
                        </a>
                        <a href="{{ route('karyawan.scan') }}"
                           class="nav-link-pill {{ request()->routeIs('karyawan.scan') ? 'active' : '' }}"
                           @if(request()->routeIs('karyawan.scan')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="6" height="6" rx="1"/><rect x="15" y="3" width="6" height="6" rx="1"/><rect x="3" y="15" width="6" height="6" rx="1"/><path d="M15 15h2v2h-2zM19 19h2v2h-2zM15 21h2M21 15v2"/></svg>
                            <span>Scan Presensi</span>
                        </a>
                        <a href="{{ route('karyawan.izin') }}"
                           class="nav-link-pill {{ request()->routeIs('karyawan.izin') ? 'active' : '' }}"
                           @if(request()->routeIs('karyawan.izin')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg>
                            <span>Pengajuan Izin</span>
                        </a>
                        <a href="{{ route('karyawan.riwayat') }}"
                           class="nav-link-pill {{ request()->routeIs('karyawan.riwayat') ? 'active' : '' }}"
                           @if(request()->routeIs('karyawan.riwayat')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                            <span>Riwayat Log</span>
                        </a>
                    @elseif($isManager)
                        <a href="{{ route('admin.dashboard') }}"
                           class="nav-link-pill {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                           @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                            <span>Ringkasan</span>
                        </a>
                        <a href="{{ route('admin.rekap') }}"
                           class="nav-link-pill {{ request()->routeIs('admin.rekap', 'admin.karyawan.show') ? 'active' : '' }}"
                           @if(request()->routeIs('admin.rekap', 'admin.karyawan.show')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><rect x="7" y="10" width="3" height="7" rx="1"/><rect x="12" y="6" width="3" height="11" rx="1"/><rect x="17" y="13" width="3" height="4" rx="1"/></svg>
                            <span>Rekap</span>
                        </a>
                        <a href="{{ route('admin.izin') }}"
                           class="nav-link-pill {{ request()->routeIs('admin.izin') ? 'active' : '' }}"
                           @if(request()->routeIs('admin.izin')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2 4-4"/></svg>
                            <span>Izin &amp; Cuti</span>
                            @if(($pendingLeaveCount ?? 0) > 0)
                                <span id="navLeaveBadge" class="px-1.5 py-0.5 rounded-full text-[11px] font-bold bg-orange text-white tabular-nums">{{ $pendingLeaveCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('admin.pengaturan') }}"
                           class="nav-link-pill {{ request()->routeIs('admin.pengaturan') ? 'active' : '' }}"
                           @if(request()->routeIs('admin.pengaturan')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/></svg>
                            <span>Pengaturan</span>
                        </a>
                        <a href="{{ route('admin.qr.display') }}"
                           class="nav-link-pill {{ request()->routeIs('admin.qr.display') ? 'active' : '' }}"
                           @if(request()->routeIs('admin.qr.display')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="6" height="6" rx="1"/><rect x="15" y="3" width="6" height="6" rx="1"/><rect x="3" y="15" width="6" height="6" rx="1"/><path d="M15 15h2v2h-2zM19 19h2v2h-2z"/></svg>
                            <span>Monitor QR</span>
                        </a>
                    @endif
                </nav>

                <!-- Right Floating Pill: IP, User Info, Orange Keluar Button -->
                <div class="nav-pill flex items-center gap-2 p-1.5 xl:pl-3.5 xl:pr-1.5 shrink-0 min-w-0">
                    <div class="hidden xl:flex items-center gap-2 pr-2 border-r border-white/20 min-w-0">
                        <span class="inline-flex rounded-full h-2 w-2 bg-teal-active shrink-0" aria-hidden="true"></span>
                        <span class="font-mono text-xs font-medium text-[#F8FAFC] tabular-nums max-w-[100px] truncate" title="{{ request()->ip() }}">{{ request()->ip() }}</span>
                    </div>

                    <a href="{{ $profileRoute }}"
                       title="{{ $profileName }} · Profil Akun"
                       aria-label="Profil Akun"
                       @if($isProfilePage) aria-current="page" @endif
                       class="flex items-center gap-2 rounded-full py-0.5 pl-0.5 pr-0.5 xl:pr-1.5 transition-colors duration-200 hover:bg-white/10 min-w-0 {{ $isProfilePage ? 'ring-2 ring-teal-active bg-white/10' : '' }}">
                        <span class="hidden xl:block text-right min-w-0 max-w-[135px]">
                            <span class="block text-xs font-bold text-[#F8FAFC] leading-tight truncate">
                                {{ $profileName }}
                            </span>
                            <span class="block font-mono text-[10.5px] text-[#CCFBF1] tabular-nums truncate">
                                {{ $authUser['nik'] ?? ($isManager ? 'MGR-2026-014' : 'PKL-2026-081') }}
                            </span>
                        </span>
                        @if($hasProfilePhoto)
                            <img src="{{ $profilePhotoRoute }}?v={{ $authUser['profile_photo_v'] ?? 1 }}"
                                 alt="{{ $profileName }}"
                                 class="w-8 h-8 rounded-full object-cover ring-2 ring-white/30 shrink-0">
                        @else
                            <span class="w-8 h-8 rounded-full bg-teal-active text-white text-xs font-extrabold flex items-center justify-center ring-2 ring-white/30 shrink-0">
                                {{ $profileInitials }}
                            </span>
                        @endif
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="inline shrink-0">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-3 sm:px-3.5 py-2 rounded-full bg-orange hover:bg-orange-hover text-white text-xs font-bold whitespace-nowrap transition-colors duration-200 active:scale-95"
                                title="Keluar Sesi">
                            <span>Keluar</span>
                            <svg viewBox="0 0 24 24" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        </button>
                    </form>
                </div>

            </div>
        </header>
    @endif

    <!-- Main Workspace Canvas -->
    <main class="flex-1 w-full max-w-7xl mx-auto px-4 md:px-8 {{ $isAuthPage ? 'py-8 md:py-16 flex items-center justify-center' : 'pt-6 pb-28 md:pb-14' }}">
        @yield('content')
    </main>

    <!-- Mobile Floating Bottom Dock (Role-Isolated) -->
    @if($authRole && !$isAuthPage)
        @include('absensi.layouts.bottom-nav')
    @endif

    <!-- Floating Toast Notification -->
    <div id="toastNotification" role="status" aria-live="polite" class="fixed bottom-24 md:bottom-8 right-4 md:right-8 z-50 hidden w-full max-w-sm px-4 md:px-0">
        <div class="teal-panel p-4 flex items-start justify-between gap-3.5">
            <div class="flex items-start gap-3">
                <span id="toastIconWrap" class="w-8 h-8 rounded-full bg-teal-active text-white flex items-center justify-center shrink-0 mt-0.5">
                    <i id="toastIconGlyph" class="ph-fill ph-check-circle text-lg" aria-hidden="true"></i>
                </span>
                <div>
                    <p id="toastTitle" class="text-sm font-bold text-[#F8FAFC] tracking-tight">Pemberitahuan Sistem</p>
                    <p id="toastMessage" class="text-xs text-[#CCFBF1] mt-0.5 leading-relaxed">Operasi berhasil diverifikasi.</p>
                </div>
            </div>
            <button type="button" onclick="hideToast()" class="w-7 h-7 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center shrink-0 transition-colors duration-200" aria-label="Tutup">
                <svg viewBox="0 0 24 24" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    <script>
        let toastTimer = null;
        function showToast(title, message, isSuccess = true) {
            const toast = document.getElementById('toastNotification');
            const toastTitle = document.getElementById('toastTitle');
            const toastMessage = document.getElementById('toastMessage');
            const toastIconWrap = document.getElementById('toastIconWrap');
            const toastIconGlyph = document.getElementById('toastIconGlyph');

            if (!toast) return;
            toastTitle.textContent = title;
            toastMessage.textContent = message;

            if (isSuccess) {
                toastIconWrap.className = 'w-8 h-8 rounded-full bg-teal-active text-white flex items-center justify-center shrink-0 mt-0.5';
                toastIconGlyph.className = 'ph-fill ph-check-circle text-lg';
            } else {
                toastIconWrap.className = 'w-8 h-8 rounded-full bg-orange text-white flex items-center justify-center shrink-0 mt-0.5';
                toastIconGlyph.className = 'ph-fill ph-warning-octagon text-lg';
            }

            toast.classList.remove('hidden');
            if (toastTimer) clearTimeout(toastTimer);
            toastTimer = setTimeout(hideToast, 3600);
        }

        function hideToast() {
            const toast = document.getElementById('toastNotification');
            if (toast) toast.classList.add('hidden');
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                hideToast();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
