@php
    $selected = $selectedModule ?? 'absensi';
    $moduleNames = [
        'absensi' => 'Absensi',
        'chatbotwa' => 'Chatbot WA',
        'penyewaanreklame' => 'Penyewaan Reklame',
        'pemeliharaanalat' => 'Pelaporan & Pemeliharaan Alat',
    ];
    $moduleName = $moduleNames[$selected] ?? 'Absensi';
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0F766E">
    <title>Masuk · {{ $moduleName }} · RGP Portal</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/fill/style.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
                    colors: {
                        canvas: '#E6EAEB',
                        cloud: '#D7DCDF',
                        surface: '#FFFFFF',
                        teal: {
                            DEFAULT: '#0F766E',
                            deep: '#115E59',
                            soft: '#E3F2F0',
                        },
                        papaya: {
                            DEFAULT: '#F97316',
                            hover: '#EA580C',
                            ink: '#0B2422',
                            soft: '#FFF1E6',
                            text: '#9A3412',
                        },
                        ink: '#0B2E2B',
                        muted: '#3B5654',
                    },
                    transitionTimingFunction: { spring: 'cubic-bezier(0.32, 0.72, 0, 1)' },
                },
            },
        };
    </script>
    <style>
        :root {
            color-scheme: light;
            accent-color: #0F766E;
        }
        @keyframes rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
        .rise { animation: rise 0.6s cubic-bezier(0.32, 0.72, 0, 1) both; }
        @media (prefers-reduced-motion: reduce) { .rise { animation: none; } }
    </style>
</head>
<body class="min-h-[100dvh] bg-canvas font-sans text-ink flex items-center justify-center px-6 py-10 sm:px-10">

<form method="POST" action="{{ route('login.submit') }}" id="loginForm" class="rise w-full max-w-md space-y-6">
    @csrf
    <input type="hidden" name="role" id="roleInput" value="">
    <input type="hidden" name="module" value="{{ $selected }}">

    <div class="flex items-center justify-between gap-3">
        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-teal hover:text-teal-deep transition-colors">
            <svg viewBox="0 0 16 16" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 12L6 8l4-4"/></svg>
            <span>Pilih layanan lain</span>
        </a>
        <span class="inline-flex items-center gap-2 rounded-full bg-teal-soft px-3.5 py-1.5 text-xs font-bold text-teal-deep">
            <i class="ph-fill ph-fingerprint text-sm" aria-hidden="true"></i>
            <span>{{ $moduleName }}</span>
        </span>
    </div>

    <div class="space-y-2">
        <h1 class="text-4xl font-extrabold tracking-[-0.03em] text-teal">Masuk</h1>
        <p class="text-base text-muted">Masukkan email dan kata sandi akun Anda untuk membuka <strong>{{ $moduleName }}</strong>.</p>
    </div>

    @if ($errors->any())
        <p role="alert" class="rounded-2xl border border-papaya-text/40 bg-papaya-soft px-4 py-3 text-sm font-semibold text-papaya-text">{{ $errors->first() }}</p>
    @endif

    <div class="space-y-5">
        <div class="space-y-2">
            <label for="loginEmail" class="block text-sm font-semibold text-ink">Email</label>
            <input type="email" name="email" id="loginEmail" required autocomplete="username"
                   value="{{ old('email') }}" placeholder="nama@restuguru.co.id"
                   class="h-14 w-full rounded-2xl border border-[#6E8285] bg-surface px-5 text-base text-ink placeholder:text-muted/75 transition-all duration-500 ease-spring focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">
        </div>

        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <label for="loginPassword" class="block text-sm font-semibold text-ink">Kata sandi</label>
                <button type="button" id="togglePwd" class="rounded px-1 text-sm font-semibold text-teal underline-offset-4 hover:text-teal-deep hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">Tampilkan</button>
            </div>
            <input type="password" name="password" id="loginPassword" required autocomplete="current-password"
                   placeholder="Masukkan kata sandi"
                   class="h-14 w-full rounded-2xl border border-[#6E8285] bg-surface px-5 text-base text-ink transition-all duration-500 ease-spring focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">
        </div>
    </div>

    <button type="submit" class="group flex h-14 w-full items-center justify-between rounded-full bg-papaya py-1.5 pl-7 pr-1.5 text-base font-bold text-papaya-ink transition-all duration-500 ease-spring hover:bg-papaya-hover active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">
        <span>Masuk</span>
        <span class="flex aspect-square h-full items-center justify-center rounded-full bg-teal-deep text-surface transition-transform duration-500 ease-spring group-hover:translate-x-0.5 group-hover:-translate-y-px group-hover:scale-105">
            <svg viewBox="0 0 16 16" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12L12 4M5.5 4H12v6.5"/></svg>
        </span>
    </button>

    @if ($selected === 'penyewaanreklame')
        <a href="{{ route('penyewaanreklame.katalog') }}"
           class="flex items-center justify-center h-12 w-full rounded-2xl border border-teal/20 bg-cloud text-sm font-bold text-ink transition-all duration-500 ease-spring hover:bg-surface active:scale-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">Lihat Katalog Publik</a>
    @endif
</form>

<script>
    const pwd = document.getElementById('loginPassword');
    const toggle = document.getElementById('togglePwd');

    toggle.addEventListener('click', () => {
        const hidden = pwd.type === 'password';
        pwd.type = hidden ? 'text' : 'password';
        toggle.textContent = hidden ? 'Sembunyikan' : 'Tampilkan';
    });
</script>
</body>
</html>
