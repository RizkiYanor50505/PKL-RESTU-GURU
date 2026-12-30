<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengingat Jatuh Tempo Penyewaan Reklame</title>
</head>
<body style="margin:0;padding:24px;background:#EAF0EE;font-family:'Segoe UI',Arial,sans-serif;color:#0F2E2B;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:680px;margin:0 auto;background:#FFFFFF;border-radius:16px;overflow:hidden;border:1px solid #D2DFDB;">
        <tr>
            <td style="background:#0F766E;padding:20px 24px;color:#FFFFFF;">
                <div style="font-size:12px;letter-spacing:0.06em;text-transform:uppercase;color:#CCFBF1;font-weight:700;">
                    Restu Guru Promosindo &middot; Divisi Advertising
                </div>
                <h1 style="margin:6px 0 0;font-size:20px;font-weight:800;line-height:1.3;">
                    Pengingat Jatuh Tempo Penyewaan Reklame
                </h1>
                <div style="margin-top:4px;font-size:13px;color:#E6EFEA;">
                    Ringkasan otomatis per {{ $reportDate }} (batas pengingat &le; {{ $days }} hari)
                </div>
            </td>
        </tr>

        <tr>
            <td style="padding:24px;">
                <p style="margin:0 0 16px;font-size:14px;line-height:1.5;color:#3D5754;">
                    Berikut ringkasan kontrak penyewaan reklame yang sudah melewati masa sewa, akan berakhir dalam
                    <strong>{{ $days }} hari</strong>, atau sedang menunggu pencopotan materi oleh tim lapangan.
                </p>

                @if ($dueContracts->isNotEmpty())
                    <h2 style="margin:0 0 10px;font-size:13px;text-transform:uppercase;letter-spacing:0.04em;color:#0F766E;">
                        Kontrak Jatuh Tempo / Akan Berakhir ({{ $dueContracts->count() }})
                    </h2>
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;margin-bottom:22px;font-size:12px;">
                        <thead>
                            <tr style="background:#E2ECE9;color:#0F766E;text-align:left;">
                                <th style="padding:9px 10px;border:1px solid #D2DFDB;">Kode Titik</th>
                                <th style="padding:9px 10px;border:1px solid #D2DFDB;">Wilayah</th>
                                <th style="padding:9px 10px;border:1px solid #D2DFDB;">Klien</th>
                                <th style="padding:9px 10px;border:1px solid #D2DFDB;">Berakhir</th>
                                <th style="padding:9px 10px;border:1px solid #D2DFDB;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dueContracts as $kontrak)
                                @php
                                    $sisaHari = $kontrak->tgl_berakhir
                                        ? (int) now()->startOfDay()->diffInDays($kontrak->tgl_berakhir, false)
                                        : null;
                                    $statusText = $sisaHari === null
                                        ? '-'
                                        : ($sisaHari < 0 ? 'Lewat ' . abs($sisaHari) . ' hr' : ($sisaHari === 0 ? 'Hari ini' : "Sisa {$sisaHari} hr"));
                                    $isOverdue = $sisaHari !== null && $sisaHari <= 0;
                                @endphp
                                <tr>
                                    <td style="padding:8px 10px;border:1px solid #D2DFDB;font-family:monospace;font-weight:700;">
                                        {{ $kontrak->titikReklame->kode_titik ?? '-' }}
                                    </td>
                                    <td style="padding:8px 10px;border:1px solid #D2DFDB;">
                                        {{ $kontrak->titikReklame->wilayah ?? '-' }}
                                    </td>
                                    <td style="padding:8px 10px;border:1px solid #D2DFDB;">
                                        {{ $kontrak->klien->nama_klien ?? '-' }}
                                    </td>
                                    <td style="padding:8px 10px;border:1px solid #D2DFDB;font-family:monospace;">
                                        {{ optional($kontrak->tgl_berakhir)->format('d/m/Y') ?? '-' }}
                                    </td>
                                    <td style="padding:8px 10px;border:1px solid #D2DFDB;font-weight:700;color:{{ $isOverdue ? '#9A3412' : '#0F766E' }};">
                                        {{ $statusText }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

                @if ($perluDicopotContracts->isNotEmpty())
                    <h2 style="margin:0 0 10px;font-size:13px;text-transform:uppercase;letter-spacing:0.04em;color:#9A3412;">
                        Materi Menunggu Pencopotan ({{ $perluDicopotContracts->count() }})
                    </h2>
                    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;margin-bottom:22px;font-size:12px;">
                        <thead>
                            <tr style="background:#FFEDD5;color:#9A3412;text-align:left;">
                                <th style="padding:9px 10px;border:1px solid #FED7AA;">Kode Titik</th>
                                <th style="padding:9px 10px;border:1px solid #FED7AA;">Wilayah</th>
                                <th style="padding:9px 10px;border:1px solid #FED7AA;">Klien</th>
                                <th style="padding:9px 10px;border:1px solid #FED7AA;">Berakhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($perluDicopotContracts as $kontrak)
                                <tr>
                                    <td style="padding:8px 10px;border:1px solid #FED7AA;font-family:monospace;font-weight:700;">
                                        {{ $kontrak->titikReklame->kode_titik ?? '-' }}
                                    </td>
                                    <td style="padding:8px 10px;border:1px solid #FED7AA;">
                                        {{ $kontrak->titikReklame->wilayah ?? '-' }}
                                    </td>
                                    <td style="padding:8px 10px;border:1px solid #FED7AA;">
                                        {{ $kontrak->klien->nama_klien ?? '-' }}
                                    </td>
                                    <td style="padding:8px 10px;border:1px solid #FED7AA;font-family:monospace;">
                                        {{ optional($kontrak->tgl_berakhir)->format('d/m/Y') ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

                <div style="margin-top:20px;text-align:center;">
                    <a href="{{ route('penyewaanreklame.dashboard') }}"
                       style="display:inline-block;background:#F97316;color:#FFFFFF;text-decoration:none;font-weight:700;font-size:13px;padding:12px 24px;border-radius:999px;">
                        Buka Dashboard Penyewaan Reklame
                    </a>
                </div>
            </td>
        </tr>

        <tr>
            <td style="background:#F3F7F6;border-top:1px solid #D2DFDB;padding:14px 24px;font-size:11px;color:#3D5754;text-align:center;">
                Email ini dikirim otomatis oleh SIPR &middot; Sistem Informasi Penyewaan Reklame Restu Guru Promosindo.
            </td>
        </tr>
    </table>
</body>
</html>
