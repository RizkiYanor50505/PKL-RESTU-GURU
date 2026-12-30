@php
    $modules = [
        'absensi' => ['Absensi', 'Presensi GPS, pengajuan izin, dan persetujuan manajemen.'],
        'chatbotwa' => ['Chatbot WA', 'Balasan otomatis untuk pesan WhatsApp.'],
        'penyewaanreklame' => ['Penyewaan Reklame', 'Titik reklame, jadwal tayang, dan transaksi sewa.'],
        'pemeliharaanalat' => ['Pelaporan & Pemeliharaan Alat', 'Laporan kerusakan dan jadwal perawatan alat.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0F766E">
    <title>Pilih Layanan · RGP Portal</title>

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
                        cloud: '#D7DCDF',
                        surface: '#FFFFFF',
                        teal: {
                            DEFAULT: '#0F766E',
                            deep: '#115E59',
                        },
                        papaya: {
                            DEFAULT: '#F97316',
                            ink: '#0B2422',
                        },
                    },
                    transitionTimingFunction: { spring: 'cubic-bezier(0.32, 0.72, 0, 1)' },
                },
            },
        };
    </script>
    <style>
        @keyframes rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
        .rise { animation: rise 0.65s cubic-bezier(0.32, 0.72, 0, 1) both; }
        @media (prefers-reduced-motion: reduce) { .rise { animation: none; } }
    </style>
</head>
<body class="min-h-[100dvh] bg-teal-deep font-sans text-surface flex items-center justify-center px-6 py-6 sm:px-10">
    <main class="w-full max-w-2xl space-y-5">
        <div class="rise flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-papaya text-papaya-ink">
                <i class="ph-fill ph-fingerprint text-lg" aria-hidden="true"></i>
            </span>
            <span class="text-base font-extrabold tracking-tight text-surface">RGP Portal</span>
        </div>

        <div class="rise space-y-2.5" style="animation-delay: 80ms">
            <h1 class="text-4xl font-extrabold leading-[1.06] tracking-[-0.04em] text-surface sm:text-[clamp(2.5rem,7vh,3.5rem)]">
                Satu portal,<br>empat layanan.
            </h1>
            <div class="h-1.5 w-20 rounded-full bg-papaya" aria-hidden="true"></div>
            <p class="max-w-lg text-sm leading-relaxed text-cloud sm:text-base">
                Pilih layanan yang ingin dibuka untuk melanjutkan ke halaman masuk.
            </p>
        </div>

        <nav aria-label="Pilih layanan" class="space-y-2.5">
            @foreach ($modules as $key => [$name, $description])
                <a href="{{ route('login', ['module' => $key]) }}"
                   style="animation-delay: {{ 160 + $loop->index * 70 }}ms"
                   class="rise group flex items-center justify-between gap-4 rounded-2xl border border-cloud/20 bg-teal/55 px-5 py-3 transition-all duration-500 ease-spring hover:border-papaya hover:bg-teal active:scale-[0.99] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-papaya">
                    <span class="block">
                        <span class="block text-base font-bold leading-tight text-surface sm:text-lg">{{ $name }}</span>
                        <span class="mt-0.5 block text-xs leading-snug text-cloud sm:text-sm">{{ $description }}</span>
                    </span>
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-surface/15 text-surface transition-all duration-500 ease-spring group-hover:bg-papaya group-hover:text-papaya-ink group-hover:translate-x-0.5">
                        <svg viewBox="0 0 16 16" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12L12 4M5.5 4H12v6.5"/></svg>
                    </span>
                </a>
            @endforeach
        </nav>
    </main>
</body>
</html>
