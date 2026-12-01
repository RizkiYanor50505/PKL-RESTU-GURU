<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#E6EAEB">
    <title>@yield('title', 'Pelaporan & Pemeliharaan Alat') · Pelaporan & Pemeliharaan Alat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/regular/style.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
                    colors: {
                        canvas: '#E6EAEB',
                        cloud: '#D7DCDF',
                        surface: '#F4F6F7',
                        teal: { DEFAULT: '#0E6E73', deep: '#0A4D51', soft: '#DFECEC' },
                        papaya: { DEFAULT: '#FF9459', hover: '#F28244', ink: '#082F32', soft: '#FCECE3', text: '#8C360C' },
                        ink: '#093C3F',
                        muted: '#3B5558',
                    },
                },
            },
        };
    </script>
    <style>
        :root { color-scheme: light; accent-color: #0E6E73; scrollbar-color: #5C777A #E6EAEB; }
        ::selection { background-color: #0E6E73; color: #F4F6F7; }
        :where(a, button):focus-visible { outline: 2px solid #0E6E73; outline-offset: 2px; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased">
    <header class="border-b border-teal/15 bg-surface">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
            <a href="{{ route('pemeliharaanalat.dashboard') }}" class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-teal text-surface">
                    <i class="ph ph-wrench text-lg" aria-hidden="true"></i>
                </span>
                <span class="text-sm font-bold leading-tight text-teal">Pelaporan &amp; Pemeliharaan Alat</span>
            </a>
            <div class="flex items-center gap-2">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-full bg-papaya px-4 py-1.5 text-xs font-bold text-papaya-ink transition-colors hover:bg-papaya-hover">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
