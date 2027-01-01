@extends('penyewaanreklame.layouts.app')

@section('title', 'Login Penyewaan Reklame')

@section('content')
    <div class="mx-auto my-6 grid max-w-4xl gap-5 lg:grid-cols-12">
        {{-- Kartu Form Login --}}
        <section class="sage-card p-6 sm:p-8 {{ ! empty($demoAccounts) ? 'lg:col-span-6' : 'lg:col-span-8 lg:col-start-3' }}">
            <span class="inline-flex items-center gap-2 rounded-full border border-sage-border bg-sage-recessed px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-teal">
                <span class="h-2 w-2 rounded-full bg-teal"></span>
                SIPR &middot; Divisi Advertising
            </span>
            <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-ink">Masuk Akun Reklame</h1>
            <p class="mt-1 text-sm text-muted">
                Masukkan email dan kata sandi akun Anda untuk membuka modul Penyewaan Reklame sesuai hak akses.
            </p>

            @if ($errors->any())
                <div class="mt-4 rounded-2xl border border-orange/40 bg-orange/15 px-4 py-3 text-xs font-semibold text-orange-text">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('penyewaanreklame.login.submit') }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="reklameEmail" class="block text-xs font-semibold uppercase tracking-wide text-muted">Email</label>
                    <input id="reklameEmail" name="email" type="email" required autocomplete="username"
                           value="{{ old('email') }}" placeholder="nama@restuguru.co.id"
                           class="sipr-input mt-1 w-full">
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="reklamePassword" class="block text-xs font-semibold uppercase tracking-wide text-muted">Kata Sandi</label>
                        <button type="button" id="toggleReklamePwd"
                                class="text-xs font-semibold text-teal hover:underline">Tampilkan</button>
                    </div>
                    <input id="reklamePassword" name="password" type="password" required autocomplete="current-password"
                           placeholder="Masukkan kata sandi"
                           class="sipr-input mt-1 w-full">
                </div>

                <button type="submit" class="btn-cta w-full text-sm">
                    Masuk ke Sistem
                </button>
            </form>

            <div class="mt-4 text-center">
                <a href="{{ route('penyewaanreklame.katalog') }}"
                   class="text-xs font-semibold text-teal hover:underline">
                    Lihat Katalog Publik (Tanpa Login)
                </a>
            </div>
        </section>

        {{-- Kartu Referensi Akun Demo (hanya tampil di APP_ENV=local) --}}
        @if (! empty($demoAccounts))
            <aside class="sage-card p-6 lg:col-span-6">
                <div class="flex items-center justify-between gap-2 border-b border-sage-border pb-3">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wide text-teal">Mode Demo Lokal</div>
                        <h2 class="mt-0.5 text-base font-extrabold text-ink">Akun Uji Hak Akses (6 User)</h2>
                    </div>
                    <span class="rounded-full bg-orange px-2.5 py-0.5 font-mono text-[10px] font-bold text-white">
                        pwd: password
                    </span>
                </div>
                <p class="mt-2.5 text-xs text-muted">
                    Klik salah satu akun di bawah untuk mengisi email &amp; password secara otomatis:
                </p>

                <div class="mt-3 space-y-2">
                    @foreach ($demoAccounts as $acc)
                        @php
                            $roleDesc = match ($acc->role) {
                                'supervisor' => 'Akses penuh semua menu',
                                'admin' => 'Lihat saja: Dashboard & Titik',
                                'manajer', 'owner' => 'Lihat saja: Dashboard & Laporan',
                                default => 'Akses modul',
                            };
                            $roleBadge = match ($acc->role) {
                                'supervisor' => 'bg-teal text-white',
                                'manajer', 'owner' => 'bg-orange text-white',
                                default => 'bg-sage text-ink border border-sage-border',
                            };
                        @endphp
                        <button type="button"
                                data-fill-email="{{ $acc->email }}"
                                class="flex w-full items-center justify-between gap-2 rounded-xl border border-sage-border bg-sage-recessed px-3.5 py-2.5 text-left transition hover:border-teal hover:bg-sage-soft">
                            <div class="min-w-0">
                                <div class="truncate text-xs font-bold text-ink">{{ $acc->name }}</div>
                                <div class="truncate font-mono text-[11px] text-teal">{{ $acc->email }}</div>
                                <div class="text-[10px] text-muted">{{ $roleDesc }}</div>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-0.5 font-mono text-[10px] font-bold uppercase {{ $roleBadge }}">
                                {{ $acc->role }}
                            </span>
                        </button>
                    @endforeach
                </div>
            </aside>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const emailInput = document.getElementById('reklameEmail');
            const pwdInput = document.getElementById('reklamePassword');
            const toggleBtn = document.getElementById('toggleReklamePwd');

            toggleBtn?.addEventListener('click', () => {
                const isHidden = pwdInput.type === 'password';
                pwdInput.type = isHidden ? 'text' : 'password';
                toggleBtn.textContent = isHidden ? 'Sembunyikan' : 'Tampilkan';
            });

            document.querySelectorAll('[data-fill-email]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    emailInput.value = btn.dataset.fillEmail || '';
                    pwdInput.value = 'password';
                    emailInput.focus();
                });
            });
        })();
    </script>
@endpush
