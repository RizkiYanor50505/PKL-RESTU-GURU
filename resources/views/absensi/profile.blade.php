@extends('absensi.layouts.app')

@section('title', 'Profil Akun')

@section('content')
@php
    $roleBadge = match ($user->role) {
        'manajement' => 'Management',
        'supervisor', 'manajemen' => 'Supervisor',
        default => 'Karyawan',
    };
    $branchLabel = $user->isSuperAdmin()
        ? 'Semua Cabang (Pusat)'
        : ($user->lokasi?->nama_lokasi ?? 'Belum Ditentukan');
@endphp

<div class="space-y-5">

    <!-- Header -->
    <div class="flex items-center justify-between gap-3">
        <h1 class="text-2xl font-extrabold text-teal tracking-tight">Profil Akun</h1>
        <a href="{{ $backRoute }}" class="btn-cta-secondary !min-h-[38px] !py-1.5 !px-4 text-xs">
            <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
            <span>Kembali</span>
        </a>
    </div>

    @if(session('profile_success'))
        <div role="status" class="sage-subcard !border-teal px-4 py-3 flex items-center gap-2.5 text-sm font-semibold text-teal">
            <svg viewBox="0 0 24 24" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9 12l2 2 4-4"/></svg>
            <span>{{ session('profile_success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        <!-- Left (5 cols): Foto Profil & Identitas -->
        <section class="lg:col-span-5 sage-card p-6 space-y-5">
            <div class="pb-3.5 border-b border-sage-border flex items-center justify-between gap-2">
                <h2 class="text-lg font-extrabold text-teal tracking-tight">Foto Profil</h2>
                <span class="badge-pill badge-teal-solid">{{ $roleBadge }}</span>
            </div>

            <div class="flex items-center gap-4">
                <div class="relative shrink-0">
                    @if($photoUrl)
                        <img id="profilePhotoPreview"
                             src="{{ $photoUrl }}"
                             alt="Foto profil {{ $user->name }}"
                             class="w-24 h-24 rounded-full object-cover border-2 border-teal bg-sage-recessed">
                        <div id="profileInitialsFallback"
                             class="hidden w-24 h-24 rounded-full bg-teal text-white text-2xl font-extrabold items-center justify-center border-2 border-teal">
                            {{ $user->initials() ?: 'U' }}
                        </div>
                    @else
                        <img id="profilePhotoPreview"
                             src=""
                             alt="Pratinjau foto profil"
                             class="hidden w-24 h-24 rounded-full object-cover border-2 border-teal bg-sage-recessed">
                        <div id="profileInitialsFallback"
                             class="w-24 h-24 rounded-full bg-teal text-white text-2xl font-extrabold flex items-center justify-center border-2 border-teal">
                            {{ $user->initials() ?: 'U' }}
                        </div>
                    @endif
                </div>

                <div class="min-w-0 space-y-1">
                    <p class="text-base font-extrabold text-ink truncate">{{ $user->name }}</p>
                    <p class="font-mono text-xs text-muted tabular-nums">{{ $user->nik ?? '-' }}</p>
                    <p class="text-xs text-muted truncate">{{ $user->email }}</p>
                    <p class="text-xs font-semibold text-teal truncate">{{ $branchLabel }}</p>
                </div>
            </div>

            <form method="POST" action="{{ $updatePhotoRoute }}" enctype="multipart/form-data" class="space-y-3.5 pt-1">
                @csrf
                <div class="space-y-1.5">
                    <label for="profilePhotoInput" class="block text-xs font-bold text-ink">Pilih Foto Baru (JPG, PNG, WEBP · maks 2 MB)</label>
                    <input type="file"
                           id="profilePhotoInput"
                           name="photo"
                           accept=".jpg,.jpeg,.png,.webp"
                           required
                           onchange="previewProfilePhoto(event)"
                           class="w-full text-xs text-muted file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border file:border-teal file:bg-sage-soft file:text-xs file:font-bold file:text-teal hover:file:bg-sage cursor-pointer">
                    @error('photo')
                        <p class="text-xs font-semibold text-orange-strong">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <button type="submit" class="btn-cta-teal flex-1 !min-h-[42px] !py-2 text-xs sm:text-sm">
                        <span>Simpan Foto</span>
                    </button>
                </div>
            </form>

            @if($user->profile_photo)
                <form method="POST" action="{{ $deletePhotoRoute }}" onsubmit="return confirm('Hapus foto profil saat ini?');" class="pt-0.5">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-cta-secondary w-full !min-h-[40px] !py-2 text-xs">
                        <span>Hapus Foto</span>
                    </button>
                </form>
            @endif
        </section>

        <!-- Right (7 cols): Ubah Kata Sandi -->
        <section class="lg:col-span-7 sage-card p-6 space-y-5">
            <div class="pb-3.5 border-b border-sage-border">
                <h2 class="text-lg font-extrabold text-teal tracking-tight">Ubah Kata Sandi</h2>
            </div>

            <form method="POST" action="{{ $updatePasswordRoute }}" class="space-y-4">
                @csrf

                <div class="space-y-1.5">
                    <label for="current_password" class="block text-xs font-bold text-ink">Kata Sandi Saat Ini</label>
                    <div class="relative">
                        <input type="password"
                               id="current_password"
                               name="current_password"
                               required
                               autocomplete="current-password"
                               placeholder="Masukkan kata sandi saat ini"
                               class="haptic-input pr-12 text-sm">
                        <button type="button"
                                onclick="togglePasswordVisibility('current_password', this)"
                                aria-label="Tampilkan atau sembunyikan kata sandi saat ini"
                                class="absolute inset-y-0 right-0 px-3.5 flex items-center text-muted hover:text-teal transition-colors">
                            <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    @error('current_password')
                        <p class="text-xs font-semibold text-orange-strong">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="new_password" class="block text-xs font-bold text-ink">Kata Sandi Baru</label>
                        <div class="relative">
                            <input type="password"
                                   id="new_password"
                                   name="password"
                                   required
                                   minlength="6"
                                   autocomplete="new-password"
                                   placeholder="Minimal 6 karakter"
                                   class="haptic-input pr-12 text-sm">
                            <button type="button"
                                    onclick="togglePasswordVisibility('new_password', this)"
                                    aria-label="Tampilkan atau sembunyikan kata sandi baru"
                                    class="absolute inset-y-0 right-0 px-3.5 flex items-center text-muted hover:text-teal transition-colors">
                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-xs font-semibold text-orange-strong">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="password_confirmation" class="block text-xs font-bold text-ink">Konfirmasi Kata Sandi Baru</label>
                        <div class="relative">
                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   required
                                   minlength="6"
                                   autocomplete="new-password"
                                   placeholder="Ulangi kata sandi baru"
                                   class="haptic-input pr-12 text-sm">
                            <button type="button"
                                    onclick="togglePasswordVisibility('password_confirmation', this)"
                                    aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi baru"
                                    class="absolute inset-y-0 right-0 px-3.5 flex items-center text-muted hover:text-teal transition-colors">
                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-cta-orange w-full sm:w-auto sm:min-w-[200px] text-sm">
                        <span>Simpan Kata Sandi</span>
                    </button>
                </div>
            </form>
        </section>

    </div>

</div>
@endsection

@push('scripts')
<script>
    function previewProfilePhoto(event) {
        const file = event.target.files[0];
        if (!file || !file.type.startsWith('image/')) {
            return;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
            const img = document.getElementById('profilePhotoPreview');
            const fallback = document.getElementById('profileInitialsFallback');
            img.src = e.target.result;
            img.classList.remove('hidden');
            if (fallback) {
                fallback.classList.add('hidden');
                fallback.classList.remove('flex');
            }
        };
        reader.readAsDataURL(file);
    }

    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) {
            return;
        }
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        btn.classList.toggle('text-teal', isHidden);
        btn.classList.toggle('text-muted', !isHidden);
    }

    @if(session('profile_success'))
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof showToast === 'function') {
                showToast('Berhasil', @json(session('profile_success')), true);
            }
        });
    @endif
</script>
@endpush
