@props(['enum'])

@php
    $resolved = $enum;
    $customBadge = null;

    if (is_string($resolved)) {
        $lower = strtolower($resolved);
        $customRoleMap = [
            'manajement' => ['tone' => 'primary', 'icon' => 'bi-shield-lock-fill', 'label' => 'Super Admin'],
            'superadmin' => ['tone' => 'primary', 'icon' => 'bi-shield-lock-fill', 'label' => 'Super Admin'],
            'supervisor' => ['tone' => 'gold', 'icon' => 'bi-person-badge-fill', 'label' => 'Manajer'],
            'manajemen' => ['tone' => 'gold', 'icon' => 'bi-person-badge-fill', 'label' => 'Manajer'],
            'teknisi' => ['tone' => 'info', 'icon' => 'bi-wrench-adjustable', 'label' => 'Teknisi'],
            'karyawan' => ['tone' => 'secondary', 'icon' => 'bi-person', 'label' => 'Karyawan'],
        ];

        if (isset($customRoleMap[$lower])) {
            $customBadge = $customRoleMap[$lower];
        } else {
            $legacyRoleMap = [
                'admin' => \App\Enums\Role::Admin,
                'pegawai' => \App\Enums\Role::Pegawai,
            ];

            $legacyStatusMap = [
                '1' => \App\Enums\UserStatus::Aktif,
                '0' => \App\Enums\UserStatus::Nonaktif,
                'aktif' => \App\Enums\UserStatus::Aktif,
                'nonaktif' => \App\Enums\UserStatus::Nonaktif,
            ];

            $resolved = $legacyRoleMap[$lower]
                ?? $legacyStatusMap[$lower]
                ?? \App\Enums\Role::tryFrom($resolved)
                ?? \App\Enums\UserStatus::tryFrom($resolved)
                ?? \App\Enums\ReportStatus::tryFrom($resolved)
                ?? \App\Enums\AssetStatus::tryFrom($resolved)
                ?? null;
        }
    }
@endphp

@if($customBadge)
    <span {{ $attributes->class(['bdg', 'bdg-'.$customBadge['tone']]) }}>
        <i class="bi {{ $customBadge['icon'] }}"></i>{{ $customBadge['label'] }}
    </span>
@elseif($resolved && is_object($resolved) && method_exists($resolved, 'tone'))
    <span {{ $attributes->class(['bdg', 'bdg-'.$resolved->tone()]) }}>
        <i class="bi {{ $resolved->icon() }}"></i>{{ $resolved->label() }}
    </span>
@else
    <span {{ $attributes->class(['bdg', 'bdg-secondary']) }}>
        {{ is_object($resolved) && method_exists($resolved, 'label') ? $resolved->label() : ($resolved->value ?? (string) ($enum ?? '—')) }}
    </span>
@endif

