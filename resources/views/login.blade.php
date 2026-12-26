@php
    $selected = $selectedModule ?? 'absensi';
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
    <title>Masuk · RGP Portal</title>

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
            scrollbar-color: #0F766E #E6EAEB;
        }
        ::selection {
            background-color: #0F766E;
            color: #FFFFFF;
        }
        @keyframes rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
        .rise { animation: rise 0.65s cubic-bezier(0.32, 0.72, 0, 1) both; }
        @media (prefers-reduced-motion: reduce) { .rise { animation: none; } }
        @media (forced-colors: active) {
            button, input, label > span { border: 1px solid CanvasText; }
            :focus-visible { outline: 2px solid Highlight; outline-offset: 2px; }
        }
    </style>
</head>
<body class="min-h-[100dvh] bg-canvas font-sans text-ink">

<form method="POST" action="{{ route('login.submit') }}" id="loginForm" class="grid min-h-[100dvh] lg:h-[100dvh] lg:grid-cols-2 lg:overflow-hidden">
    @csrf
    <input type="hidden" name="role" id="roleInput" value="">

    <section class="flex flex-col justify-between gap-10 bg-teal-deep px-6 py-8 text-surface sm:px-10 lg:min-h-0 lg:gap-[2vh] lg:px-14 lg:py-[clamp(1rem,4.5vh,3.5rem)]">
        <div class="rise flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-papaya text-papaya-ink">
                <i class="ph-fill ph-fingerprint text-xl" aria-hidden="true"></i>
            </span>
            <span class="text-lg font-extrabold tracking-tight text-surface">RGP Portal</span>
        </div>

        <div class="space-y-8 lg:space-y-[3vh]">
            <div class="rise space-y-4 lg:space-y-[1.5vh]" style="animation-delay: 80ms">
                <h1 class="text-5xl font-extrabold leading-[1.04] tracking-[-0.04em] text-surface sm:text-6xl lg:text-[clamp(2rem,7.2vh,4.25rem)]">
                    Satu portal,<br>empat layanan.
                </h1>
                <div class="h-1.5 w-24 rounded-full bg-papaya" aria-hidden="true"></div>
                <p class="max-w-md text-base leading-relaxed text-cloud [@media(max-height:640px)]:hidden">
                    Pilih layanan yang ingin dibuka. Setelah masuk, Anda langsung tiba di halamannya.
                </p>
            </div>

            <fieldset class="space-y-3 lg:space-y-[1vh]">
                <legend class="sr-only">Pilih layanan</legend>
                @foreach ($modules as $key => [$name, $description])
                    <label class="rise group block cursor-pointer" style="animation-delay: {{ 160 + $loop->index * 70 }}ms">
                        <input type="radio" name="module" value="{{ $key }}" class="peer sr-only" @checked($selected === $key)>
                        <span class="flex items-center justify-between gap-4 rounded-2xl border border-cloud/20 bg-teal/55 px-5 py-3 lg:py-[clamp(0.5rem,1.8vh,1rem)] transition-all duration-500 ease-spring hover:bg-teal/85 active:scale-[0.99] peer-checked:border-papaya peer-checked:bg-teal peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-papaya peer-checked:[&_.dot]:bg-papaya peer-checked:[&_.dot]:text-papaya-ink">
                            <span class="block">
                                <span class="block text-base font-bold leading-tight text-surface lg:text-[clamp(0.9rem,2.2vh,1.125rem)]">{{ $name }}</span>
                                <span class="mt-0.5 block text-xs leading-snug text-surface sm:text-sm">{{ $description }}</span>
                            </span>
                            <span class="dot flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-surface/15 text-transparent transition-all duration-500 ease-spring">
                                <svg viewBox="0 0 16 16" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 8.5l3 3 6-7"/></svg>
                            </span>
                        </span>
                    </label>
                @endforeach
            </fieldset>
        </div>
    </section>

    <section class="flex items-center bg-canvas px-6 py-12 sm:px-10 lg:min-h-0 lg:px-14 lg:py-[3vh]">
        <div class="rise mx-auto w-full max-w-md space-y-7 lg:space-y-[3vh]" style="animation-delay: 200ms">
            <div class="space-y-2">
                <h2 class="text-4xl font-extrabold tracking-[-0.03em] text-teal">Masuk</h2>
                <p class="text-base text-muted">Masukkan email dan kata sandi akun Anda.</p>
            </div>

            @if ($errors->any())
                <p role="alert" class="rounded-2xl border border-papaya-text/40 bg-papaya-soft px-4 py-3 text-sm font-semibold text-papaya-text">{{ $errors->first() }}</p>
            @endif

            <div class="space-y-5 lg:space-y-[2vh]">
                <div class="space-y-2">
                    <label for="loginEmail" class="block text-sm font-semibold text-ink">Email</label>
                    <input type="email" name="email" id="loginEmail" required autocomplete="username"
                           value="{{ old('email', 'ahmad.fauzi@perusahaan.co.id') }}" placeholder="nama@perusahaan.co.id"
                           class="h-14 w-full rounded-2xl lg:h-[clamp(2.75rem,6.5vh,3.5rem)] border border-[#6E8285] bg-surface px-5 text-base text-ink placeholder:text-muted/75 transition-all duration-500 ease-spring focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">
                </div>

                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label for="loginPassword" class="block text-sm font-semibold text-ink">Kata sandi</label>
                        <button type="button" id="togglePwd" class="rounded px-1 text-sm font-semibold text-teal underline-offset-4 hover:text-teal-deep hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">Tampilkan</button>
                    </div>
                    <input type="password" name="password" id="loginPassword" required autocomplete="current-password" value="password123"
                           class="h-14 w-full rounded-2xl lg:h-[clamp(2.75rem,6.5vh,3.5rem)] border border-[#6E8285] bg-surface px-5 text-base text-ink transition-all duration-500 ease-spring focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">
                </div>
            </div>

            <button type="submit" class="group flex h-14 w-full lg:h-[clamp(2.75rem,6.5vh,3.5rem)] items-center justify-between rounded-full bg-papaya py-1.5 pl-7 pr-1.5 text-base font-bold text-papaya-ink transition-all duration-500 ease-spring hover:bg-papaya-hover active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">
                <span>Masuk</span>
                <span class="flex aspect-square h-full items-center justify-center rounded-full bg-teal-deep text-surface transition-transform duration-500 ease-spring group-hover:translate-x-0.5 group-hover:-translate-y-px group-hover:scale-105">
                    <svg viewBox="0 0 16 16" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12L12 4M5.5 4H12v6.5"/></svg>
                </span>
            </button>

            <div data-module-demo="absensi" class="space-y-3">
                <p class="text-sm text-muted">Akun demo Absensi, langsung masuk sebagai:</p>
                <div class="grid grid-cols-3 gap-2.5">
                    <button type="button" data-demo-role="karyawan" data-demo-email="ahmad.fauzi@perusahaan.co.id"
                            class="h-12 rounded-2xl lg:h-[clamp(2.25rem,5.5vh,3rem)] border border-teal/20 bg-cloud text-xs sm:text-sm font-bold text-ink transition-all duration-500 ease-spring hover:bg-surface active:scale-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">Karyawan</button>
                    <button type="button" data-demo-role="manajer" data-demo-email="manajemen.banjarmasin@perusahaan.co.id"
                            class="h-12 rounded-2xl lg:h-[clamp(2.25rem,5.5vh,3rem)] border border-teal/20 bg-cloud text-xs sm:text-sm font-bold text-ink transition-all duration-500 ease-spring hover:bg-surface active:scale-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">Manajemen</button>
                    <button type="button" data-demo-role="super_admin" data-demo-email="superadmin@perusahaan.co.id"
                            class="h-12 rounded-2xl lg:h-[clamp(2.25rem,5.5vh,3rem)] border border-teal/35 bg-teal-soft text-xs sm:text-sm font-bold text-teal-deep transition-all duration-500 ease-spring hover:bg-surface active:scale-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">Super Admin</button>
                </div>
                <div class="space-y-1.5">
                    <label for="branchDemoSelect" class="block text-xs font-semibold text-muted">Atau pilih akun cabang:</label>
                    <select id="branchDemoSelect" class="h-11 w-full rounded-2xl border border-teal/20 bg-cloud px-4 text-xs font-semibold text-ink focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">
                        <option value="">-- Pilih Akun Cabang --</option>
                        <option value="super_admin|superadmin@perusahaan.co.id">Super Admin (Semua 4 Cabang)</option>
                        <option value="manajer|manajemen.banjarmasin@perusahaan.co.id">Manajemen Cabang Banjarmasin</option>
                        <option value="manajer|manajemen.martapura@perusahaan.co.id">Manajemen Cabang Martapura</option>
                        <option value="manajer|manajemen.banjarbaru@perusahaan.co.id">Manajemen Cabang Banjarbaru</option>
                        <option value="manajer|manajemen.pelaihari@perusahaan.co.id">Manajemen Cabang Pelaihari</option>
                        <option value="karyawan|ahmad.fauzi@perusahaan.co.id">Karyawan Banjarmasin · Ahmad Fauzi</option>
                        <option value="karyawan|nadya.putri@perusahaan.co.id">Karyawan Martapura · Nadya Putri</option>
                        <option value="karyawan|fajar.nugroho@perusahaan.co.id">Karyawan Banjarbaru · Fajar Nugroho</option>
                        <option value="karyawan|nadia.lestari@perusahaan.co.id">Karyawan Pelaihari · Nadia Lestari</option>
                    </select>
                </div>
            </div>

            <div data-module-demo="chatbotwa" class="hidden space-y-3">
                <p class="text-sm text-muted">Akun demo Chatbot WA, langsung masuk sebagai:</p>
                <button type="button" data-demo-role="admin" data-demo-email="manajemen.banjarmasin@perusahaan.co.id"
                        class="h-12 w-full rounded-2xl lg:h-[clamp(2.25rem,5.5vh,3rem)] border border-teal/35 bg-teal-soft text-xs sm:text-sm font-bold text-teal-deep transition-all duration-500 ease-spring hover:bg-surface active:scale-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">Admin Chatbot WA</button>
            </div>

            <div data-module-demo="penyewaanreklame" class="hidden space-y-3">
                <p class="text-sm text-muted">Akses Penyewaan Reklame:</p>
                <div class="grid grid-cols-2 gap-2.5">
                    <button type="button" data-demo-role="admin" data-demo-email="manajemen.banjarmasin@perusahaan.co.id"
                            class="h-12 rounded-2xl lg:h-[clamp(2.25rem,5.5vh,3rem)] border border-teal/35 bg-teal-soft text-xs sm:text-sm font-bold text-teal-deep transition-all duration-500 ease-spring hover:bg-surface active:scale-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">Admin Reklame</button>
                    <a href="{{ route('penyewaanreklame.katalog') }}"
                       class="flex items-center justify-center h-12 rounded-2xl lg:h-[clamp(2.25rem,5.5vh,3rem)] border border-teal/20 bg-cloud text-xs sm:text-sm font-bold text-ink transition-all duration-500 ease-spring hover:bg-surface active:scale-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">Katalog Publik</a>
                </div>
            </div>

            <div data-module-demo="pemeliharaanalat" class="hidden space-y-3">
                <p class="text-sm text-muted">Akun demo Pemeliharaan Alat, langsung masuk sebagai:</p>
                <div class="grid grid-cols-3 gap-2.5">
                    <button type="button" data-demo-role="pegawai" data-demo-email="ahmad.fauzi@perusahaan.co.id"
                            class="h-12 rounded-2xl lg:h-[clamp(2.25rem,5.5vh,3rem)] border border-teal/20 bg-cloud text-xs sm:text-sm font-bold text-ink transition-all duration-500 ease-spring hover:bg-surface active:scale-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">Pegawai</button>
                    <button type="button" data-demo-role="teknisi" data-demo-email="teknisi.martapura@perusahaan.co.id"
                            class="h-12 rounded-2xl lg:h-[clamp(2.25rem,5.5vh,3rem)] border border-teal/20 bg-cloud text-xs sm:text-sm font-bold text-ink transition-all duration-500 ease-spring hover:bg-surface active:scale-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">Teknisi</button>
                    <button type="button" data-demo-role="admin" data-demo-email="superadmin@perusahaan.co.id"
                            class="h-12 rounded-2xl lg:h-[clamp(2.25rem,5.5vh,3rem)] border border-teal/35 bg-teal-soft text-xs sm:text-sm font-bold text-teal-deep transition-all duration-500 ease-spring hover:bg-surface active:scale-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">Admin</button>
                </div>
                <div class="space-y-1.5">
                    <label for="techBranchDemoSelect" class="block text-xs font-semibold text-muted">Atau pilih teknisi per cabang:</label>
                    <select id="techBranchDemoSelect" class="h-11 w-full rounded-2xl border border-teal/20 bg-cloud px-4 text-xs font-semibold text-ink focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal">
                        <option value="">-- Pilih Teknisi Cabang --</option>
                        <option value="teknisi|teknisi.banjarbaru@perusahaan.co.id">Teknisi Cabang Banjarbaru</option>
                        <option value="teknisi|teknisi.banjarmasin@perusahaan.co.id">Teknisi Cabang Banjarmasin</option>
                        <option value="teknisi|teknisi.martapura@perusahaan.co.id">Teknisi Cabang Martapura</option>
                        <option value="teknisi|teknisi.lianganggang@perusahaan.co.id">Teknisi Cabang Liang Anggang</option>
                    </select>
                </div>
            </div>
        </div>
    </section>
</form>

<script>
    const form = document.getElementById('loginForm');
    const pwd = document.getElementById('loginPassword');
    const toggle = document.getElementById('togglePwd');

    toggle.addEventListener('click', () => {
        const hidden = pwd.type === 'password';
        pwd.type = hidden ? 'text' : 'password';
        toggle.textContent = hidden ? 'Sembunyikan' : 'Tampilkan';
    });

    document.querySelectorAll('[data-demo-role]').forEach((button) => {
        button.addEventListener('click', () => {
            document.getElementById('roleInput').value = button.dataset.demoRole;
            document.getElementById('loginEmail').value = button.dataset.demoEmail;
            form.requestSubmit();
        });
    });

    [document.getElementById('branchDemoSelect'), document.getElementById('techBranchDemoSelect')].forEach((selectEl) => {
        if (!selectEl) return;
        selectEl.addEventListener('change', () => {
            if (!selectEl.value) return;
            const [role, email] = selectEl.value.split('|');
            document.getElementById('roleInput').value = role;
            document.getElementById('loginEmail').value = email;
            form.requestSubmit();
        });
    });

    const moduleDemoSections = document.querySelectorAll('[data-module-demo]');
    function syncDemoSectionByModule() {
        const selectedModule = document.querySelector('input[name="module"]:checked')?.value || 'absensi';
        moduleDemoSections.forEach((section) => {
            section.classList.toggle('hidden', section.dataset.moduleDemo !== selectedModule);
        });
    }
    document.querySelectorAll('input[name="module"]').forEach((radio) => {
        radio.addEventListener('change', syncDemoSectionByModule);
    });
    syncDemoSectionByModule();
</script>
</body>
</html>
