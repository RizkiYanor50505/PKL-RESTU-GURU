@extends('pemeliharaanalat.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-head">
        <div>
            <h1>Halo, {{ explode(' ', (string) (session('auth_user.name') ?: auth()->user()?->name ?: 'Pengguna'))[0] }} 👋</h1>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            @if($isBranchLocked && $selectedBranch)
                <span class="btn btn-filter-dropdown" style="cursor: default;">
                    <i class="bi bi-buildings text-teal"></i>
                    <span>{{ $selectedBranch->name }} ({{ $selectedBranch->city }})</span>
                </span>
            @else
                {{-- Filter Pilih Cabang (Dropdown Elegan Sesuai Tema) --}}
                <div class="dropdown">
                    <button class="btn btn-filter-dropdown dropdown-toggle" type="button" id="branchDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="d-inline-flex align-items-center gap-2 text-truncate">
                            <i class="bi bi-buildings text-teal flex-shrink-0"></i>
                            <span class="text-truncate">{{ $selectedBranch ? ($selectedBranch->name . ' (' . $selectedBranch->city . ')') : 'Semua Cabang (Konsolidasi)' }}</span>
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow w-100" aria-labelledby="branchDropdown" style="min-width: 270px;">
                        <li class="dropdown-header text-uppercase small fw-bold px-3 py-1" style="color: var(--teal); letter-spacing: .05em;">Pilih Cabang</li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center justify-content-between {{ !$selectedBranchId ? 'active' : '' }}"
                               href="{{ route('pemeliharaanalat.dashboard') }}">
                                <span>Semua Cabang (Konsolidasi)</span>
                                @if(!$selectedBranchId)<i class="bi bi-check2"></i>@endif
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1" style="border-color: var(--sage-border);"></li>
                        @foreach($branches as $b)
                            <li>
                                <a class="dropdown-item d-flex align-items-center justify-content-between {{ $selectedBranchId === $b->id ? 'active' : '' }}"
                                   href="{{ route('pemeliharaanalat.dashboard', ['branch_id' => $b->id]) }}">
                                    <span>{{ $b->name }} <span class="small opacity-75">({{ $b->city }})</span></span>
                                    @if($selectedBranchId === $b->id)<i class="bi bi-check2"></i>@endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                @if($selectedBranchId)
                    <a href="{{ route('pemeliharaanalat.dashboard') }}" class="btn btn-sm btn-outline-secondary" title="Kembali ke Semua Cabang">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            @endif

            <a href="{{ route('pemeliharaanalat.reports.create') }}" class="btn btn-primary" id="btn-new-report">
                <i class="bi bi-plus-lg me-1"></i> Lapor Kendala
            </a>
        </div>
    </div>

    @php
        $showCostBanner = (bool) auth()->user()?->isPemeliharaanManager();
    @endphp

    @if($showCostBanner)
        <section class="cost-banner cost-banner-top mb-4">
            <i class="bi bi-cash-stack deco" aria-hidden="true"></i>
            <div class="cost-banner-inner">
                <div>
                    <div class="cost-banner-eyebrow">
                        {{ $selectedBranch ? 'Biaya ' . $selectedBranch->name : 'Total Biaya Seluruh Cabang' }} (Bulan Ini)
                    </div>
                    <div class="d-flex align-items-baseline flex-wrap gap-2 gap-sm-3 mt-1">
                        <div class="amount" id="monthly-cost">{{ rupiah($monthlyCost) }}</div>
                        <div class="cost-banner-meta">
                            <span>{{ $monthlyServices }} servis selesai</span>
                            <span class="opacity-50">·</span>
                            <span>{{ now()->locale('id')->translatedFormat('F Y') }}</span>
                            @if(!$selectedBranchId)
                                <span class="opacity-50">·</span>
                                <span>{{ $branches->count() }} cabang digabung</span>
                            @endif
                        </div>
                    </div>
                </div>
                <a href="{{ route('pemeliharaanalat.maintenance.index', array_filter(['branch_id' => $selectedBranchId, 'date_from' => now()->startOfMonth()->toDateString(), 'date_to' => now()->endOfMonth()->toDateString()])) }}"
                   class="btn btn-gold fw-semibold cost-banner-cta">
                    Lihat rincian servis <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </section>
    @endif

    {{-- Kartu metrik --}}
    <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-xl-5 mb-4">
        <div class="col">
            <div class="metric tone-primary">
                <div class="icon"><i class="bi bi-hdd-rack"></i></div>
                <div class="value">{{ $stats['total_assets'] }}</div>
                <div class="label">{{ $selectedBranch ? 'Alat Cabang' : 'Total Aset' }}</div>
            </div>
        </div>
        <div class="col">
            <div class="metric tone-success">
                <div class="icon"><i class="bi bi-check-circle"></i></div>
                <div class="value">{{ $stats['normal_assets'] }}</div>
                <div class="label">Beroperasi Normal</div>
            </div>
        </div>
        <div class="col">
            <div class="metric tone-danger">
                <div class="icon"><i class="bi bi-exclamation-triangle"></i></div>
                <div class="value">{{ $stats['problem_assets'] }}</div>
                <div class="label">Sedang Diperbaiki / Kendala</div>
            </div>
        </div>
        <div class="col">
            <div class="metric tone-warning">
                <div class="icon"><i class="bi bi-hourglass-split"></i></div>
                <div class="value">{{ $stats['waiting_reports'] }}</div>
                <div class="label">Laporan Menunggu</div>
            </div>
        </div>
        <div class="col">
            <div class="metric tone-info">
                <div class="icon"><i class="bi bi-check2-circle"></i></div>
                <div class="value">{{ $stats['completed_reports'] }}</div>
                <div class="label">Laporan Selesai</div>
            </div>
        </div>
    </div>

    {{-- Rekap Biaya Per Cabang Bulan Ini (Jika Mode Semua Cabang) --}}
    @if(!$selectedBranchId && (auth()->user()?->isPemeliharaanManager() ?? false) && $branchBreakdowns->isNotEmpty())
        <section class="card-panel mb-4">
            <div class="panel-head">
                <div>
                    <h2><i class="bi bi-diagram-3-fill text-primary me-2"></i>Rekap Biaya Perbaikan Per Cabang (Bulan Ini)</h2>
                </div>
                <a href="{{ route('pemeliharaanalat.branches.index') }}" class="btn btn-sm btn-outline-primary">Kelola Data Cabang</a>
            </div>

            {{-- Tampilan Desktop: Tabel --}}
            <div class="table-responsive d-none d-md-block">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Cabang</th>
                            <th>Kota &amp; Alamat</th>
                            <th class="text-center">Alat / Mesin</th>
                            <th class="text-center">Kendala Aktif</th>
                            <th class="text-center">Servis Selesai Bulan Ini</th>
                            <th class="text-end">Biaya Bulan Ini</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($branchBreakdowns as $row)
                            @php $b = $row['branch']; @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="bdg bdg-primary mono">{{ $b->code }}</span>
                                        <a href="{{ route('pemeliharaanalat.branches.show', $b) }}" class="cell-title text-decoration-none">
                                            {{ $b->name }}
                                        </a>
                                    </div>
                                </td>
                                <td>
                                    <div>{{ $b->city }}</div>
                                    <div class="cell-sub">{{ \Illuminate\Support\Str::limit($b->address ?? '—', 35) }}</div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-2 py-1">{{ $row['assets_count'] }} unit</span>
                                </td>
                                <td class="text-center">
                                    @if($row['active_reports'] > 0)
                                        <span class="bdg bdg-warning">{{ $row['active_reports'] }} kendala</span>
                                    @else
                                        <span class="bdg bdg-success">Aman</span>
                                    @endif
                                </td>
                                <td class="text-center fw-medium">{{ $row['services_count'] }} servis</td>
                                <td class="text-end fw-bold text-dark fs-6 mono">{{ rupiah($row['monthly_cost']) }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('pemeliharaanalat.branches.show', $b) }}" class="btn btn-sm btn-detail py-1 px-3">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <td colspan="2" class="fw-bold text-uppercase" style="letter-spacing:.05em">
                                <i class="bi bi-calculator-fill text-primary me-1"></i> Total Keseluruhan (Semua Cabang Dijadikan 1)
                            </td>
                            <td class="text-center fw-bold">{{ $stats['total_assets'] }} unit</td>
                            <td class="text-center fw-bold">{{ $activeReports->count() }} kendala</td>
                            <td class="text-center fw-bold">{{ $grandTotalMonthlyServices }} servis</td>
                            <td class="text-end fw-extrabold text-dark fs-6 mono">{{ rupiah($grandTotalMonthlyCost) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Tampilan Mobile: Kartu Rapi Tanpa Geser Kiri-Kanan --}}
            <div class="mobile-card-list d-md-none">
                @foreach($branchBreakdowns as $row)
                    @php $b = $row['branch']; @endphp
                    <div class="mobile-data-card">
                        <div class="mobile-card-top">
                            <div class="min-w-0">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="bdg bdg-primary mono">{{ $b->code }}</span>
                                    <a href="{{ route('pemeliharaanalat.branches.show', $b) }}" class="mobile-card-title">{{ $b->name }}</a>
                                </div>
                                <div class="mobile-card-sub mt-1">
                                    <i class="bi bi-geo-alt me-1"></i>{{ $b->city }}@if($b->address) · {{ \Illuminate\Support\Str::limit($b->address, 42) }}@endif
                                </div>
                            </div>
                            @if($row['active_reports'] > 0)
                                <span class="bdg bdg-warning flex-shrink-0">{{ $row['active_reports'] }} kendala</span>
                            @else
                                <span class="bdg bdg-success flex-shrink-0">Aman</span>
                            @endif
                        </div>

                        <div class="mobile-stat-grid cols-3">
                            <div class="mobile-stat-box">
                                <div class="mobile-stat-label">Alat</div>
                                <div class="mobile-stat-val mono">{{ $row['assets_count'] }} unit</div>
                            </div>
                            <div class="mobile-stat-box">
                                <div class="mobile-stat-label">Servis</div>
                                <div class="mobile-stat-val mono">{{ $row['services_count'] }}x</div>
                            </div>
                            <div class="mobile-stat-box">
                                <div class="mobile-stat-label">Biaya</div>
                                <div class="mobile-stat-val mono text-teal">{{ rupiah($row['monthly_cost']) }}</div>
                            </div>
                        </div>

                        <div class="mobile-card-actions">
                            <a href="{{ route('pemeliharaanalat.branches.show', $b) }}" class="btn btn-sm btn-detail w-100">
                                <i class="bi bi-eye"></i> Lihat Detail Cabang
                            </a>
                        </div>
                    </div>
                @endforeach

                <div class="mobile-summary-card">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="small fw-bold text-uppercase" style="color: var(--teal); letter-spacing: .04em;">
                            <i class="bi bi-calculator-fill me-1"></i>Total Semua Cabang
                        </span>
                        <span class="fw-bold mono fs-6" style="color: var(--teal);">{{ rupiah($grandTotalMonthlyCost) }}</span>
                    </div>
                    <div class="d-flex flex-wrap gap-3 small text-muted">
                        <span><strong class="text-dark mono">{{ $stats['total_assets'] }}</strong> unit</span>
                        <span><strong class="text-dark mono">{{ $activeReports->count() }}</strong> kendala</span>
                        <span><strong class="text-dark mono">{{ $grandTotalMonthlyServices }}</strong> servis</span>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="card-panel">
        <div class="panel-head">
            <h2><i class="bi bi-lightning-charge-fill text-warning me-1"></i> Kendala Aktif Terkini {{ $selectedBranch ? '· ' . $selectedBranch->name : '' }}</h2>
            <a href="{{ route('pemeliharaanalat.reports.index', array_filter(['branch_id' => $selectedBranchId])) }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
        </div>

        @if($activeReports->isEmpty())
            <div class="empty-state">
                <div class="empty-state-illustration" aria-hidden="true">
                    <svg width="72" height="72" viewBox="0 0 72 72" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="36" cy="36" r="32" fill="#DCEAE6"/>
                        <circle cx="36" cy="36" r="24" fill="#EAF3F0" stroke="#B7CEC8" stroke-width="1.5"/>
                        {{-- Ikon kunci pas & obeng / alat mesin --}}
                        <path d="M44.8 25.2a7.5 7.5 0 0 0-9.6 9.5l-9.9 9.9a2.8 2.8 0 0 0 4 4l9.9-9.9a7.5 7.5 0 0 0 9.5-9.6l-3.9 3.9-3.9-3.9 3.9-3.9Z"
                              fill="#0F766E" fill-opacity="0.16" stroke="#0F766E" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M25.5 27.5l5.5 5.5m8.5 8.5 6 6" stroke="#0F766E" stroke-width="2.1" stroke-linecap="round"/>
                        <path d="M24 26l3-2 3.5 3.5-2 3L25 27l-1-1Z" fill="#0F766E"/>
                        {{-- Lencana centang kondisi normal --}}
                        <circle cx="52" cy="52" r="11" fill="#14B8A6" stroke="#EAF0EE" stroke-width="3"/>
                        <path d="M47.5 52l3 3 6-6" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="fw-semibold text-dark mt-2">Tidak ada kendala aktif{{ $selectedBranch ? ' di ' . $selectedBranch->name : '' }}</div>
                <div class="small text-muted mt-1">Semua mesin dan alat berjalan lancar.</div>
            </div>
        @else
            <div class="table-responsive d-none d-md-block">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Laporan</th>
                            <th>Mesin &amp; Cabang</th>
                            <th>Status</th>
                            <th>Dilaporkan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activeReports as $report)
                            <tr>
                                <td>
                                    <a href="{{ route('pemeliharaanalat.reports.show', $report) }}" class="cell-title text-decoration-none">{{ $report->report_number }}</a>
                                    <div class="cell-sub">{{ \Illuminate\Support\Str::limit($report->issue_description, 55) }}</div>
                                </td>
                                <td>
                                    <div class="cell-title">{{ $report->asset?->name ?? 'Aset tidak ditemukan' }}</div>
                                    <div class="cell-sub">
                                        <span class="bdg bdg-primary mono" style="font-size:.65rem;padding:.1rem .4rem;">{{ $report->asset?->branch?->code ?? '—' }}</span>
                                        {{ $report->asset?->branch?->name ?? '—' }} · {{ $report->asset?->location ?? '—' }}
                                    </div>
                                </td>
                                <td><x-badge :enum="$report->status" /></td>
                                <td>
                                    <div>{{ $report->reported_at?->diffForHumans() ?? '—' }}</div>
                                    <div class="cell-sub">oleh {{ $report->reporter_name }}</div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mobile-card-list d-md-none">
                @foreach($activeReports as $report)
                    <a href="{{ route('pemeliharaanalat.reports.show', $report) }}" class="mobile-data-card text-decoration-none d-block">
                        <div class="mobile-card-top">
                            <span class="mono fw-bold small" style="color: var(--teal);">{{ $report->report_number }}</span>
                            <x-badge :enum="$report->status" />
                        </div>
                        <div class="mobile-card-title">{{ $report->asset?->name ?? 'Aset tidak ditemukan' }}</div>
                        <div class="mobile-card-sub mt-1">{{ \Illuminate\Support\Str::limit($report->issue_description, 85) }}</div>
                        <div class="mobile-card-meta">
                            <span><i class="bi bi-buildings me-1"></i>{{ $report->asset?->branch?->name ?? '—' }}</span>
                            <span><i class="bi bi-person me-1"></i>{{ $report->reporter_name }}</span>
                            <span><i class="bi bi-clock me-1"></i>{{ $report->reported_at?->diffForHumans() ?? '—' }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endsection
