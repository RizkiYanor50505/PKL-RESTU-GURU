@extends('pemeliharaanalat.layouts.app')

@section('title', 'Riwayat Pemeliharaan')

@section('content')
    <div class="page-head">
        <div>
            <h1>Riwayat Pemeliharaan &amp; Biaya</h1>
        </div>
        @if(auth()->user()?->isPemeliharaanManager())
            <a href="{{ route('pemeliharaanalat.maintenance.export', request()->query()) }}" class="btn btn-gold" id="btn-export">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Ekspor CSV
            </a>
        @endif
    </div>

    <div class="row g-3 mb-4">
        @foreach($branchSummaries as $summary)
            <div class="col-sm-6 col-lg-4">
                <div class="metric tone-info">
                    <div class="icon"><i class="bi bi-buildings"></i></div>
                    <div class="value" style="font-size: 1.35rem">{{ rupiah($summary['cost']) }}</div>
                    <div class="label fw-semibold text-dark">{{ $summary['branch']->name }}</div>
                    <div class="small text-muted">{{ $summary['count'] }} kali servis selesai · {{ $summary['branch']->city }}</div>
                </div>
            </div>
        @endforeach
        <div class="col-12">
            <div class="p-3 shadow-sm" style="background: linear-gradient(135deg, var(--forest-900) 0%, var(--forest-800) 55%, var(--accent) 100%); color: #fff; border-radius: 12px; border: 1px solid rgba(20, 188, 173, .35);">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div class="text-uppercase small opacity-75 fw-bold" style="letter-spacing: .05em">Grand Total Biaya Pemeliharaan (Gabungan Seluruh Cabang)</div>
                        <div class="h2 mb-0 fw-bold" style="color: #14bcad; text-shadow: 0 2px 6px rgba(0,0,0,.3);">{{ rupiah($totalCost) }}</div>
                    </div>
                    <div class="text-md-end">
                        <span class="bdg bdg-gold bdg-wrap fs-6 px-3 py-2 fw-semibold">
                            <i class="bi bi-check-circle-fill me-1" style="color: var(--gold-dark);"></i> Total {{ $totalServices }} kali perbaikan dari {{ $branches->count() }} cabang
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="card-panel">
        <div class="panel-head">
            <form method="GET" class="row g-2 w-100 align-items-end" id="form-maintenance-filter">
                @if($filters['branch_id'])<input type="hidden" name="branch_id" value="{{ $filters['branch_id'] }}">@endif
                @if($filters['asset_id'])<input type="hidden" name="asset_id" value="{{ $filters['asset_id'] }}">@endif
                {{-- Filter Cabang --}}
                <div class="col-lg-3 col-md-6">
                    <label class="form-label">Cabang</label>
                    @php $selBranch = $branches->firstWhere('id', (int) $filters['branch_id']); @endphp
                    @if(!empty($isBranchLocked) && $selBranch)
                        <div class="btn btn-filter-dropdown w-100 justify-content-start text-truncate" style="cursor: default;">
                            <i class="bi bi-buildings text-teal"></i>
                            <span class="text-truncate">{{ $selBranch->name }}</span>
                        </div>
                    @else
                        <div class="dropdown">
                            <button class="btn btn-filter-dropdown dropdown-toggle w-100 justify-content-between text-truncate" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="d-inline-flex align-items-center gap-2 text-truncate">
                                    <i class="bi bi-buildings text-teal"></i>
                                    <span class="text-truncate">{{ $selBranch ? $selBranch->name : 'Semua Cabang (Gabungan)' }}</span>
                                </span>
                            </button>
                            <ul class="dropdown-menu shadow w-100" style="min-width: 240px; max-height: 280px; overflow-y: auto;">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center justify-content-between {{ !$filters['branch_id'] ? 'active' : '' }}"
                                       href="{{ route('pemeliharaanalat.maintenance.index', array_filter(['date_from' => $filters['date_from'], 'date_to' => $filters['date_to'], 'asset_id' => $filters['asset_id']])) }}">
                                        <span>Semua Cabang (Gabungan)</span>
                                        @if(!$filters['branch_id'])<i class="bi bi-check2"></i>@endif
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider my-1"></li>
                                @foreach($branches as $b)
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center justify-content-between {{ (int) $filters['branch_id'] === $b->id ? 'active' : '' }}"
                                           href="{{ route('pemeliharaanalat.maintenance.index', array_filter(['branch_id' => $b->id, 'date_from' => $filters['date_from'], 'date_to' => $filters['date_to'], 'asset_id' => $filters['asset_id']])) }}">
                                            <span>{{ $b->name }} <span class="small opacity-75">({{ $b->city }})</span></span>
                                            @if((int) $filters['branch_id'] === $b->id)<i class="bi bi-check2"></i>@endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                {{-- Tanggal Dari --}}
                <div class="col-lg-2 col-md-3">
                    <label class="form-label" for="date_from">Dari tanggal</label>
                    <input type="date" name="date_from" id="date_from" value="{{ $filters['date_from'] }}" class="form-control rounded-pill @error('date_from') is-invalid @enderror">
                </div>

                {{-- Tanggal Sampai --}}
                <div class="col-lg-2 col-md-3">
                    <label class="form-label" for="date_to">Sampai tanggal</label>
                    <input type="date" name="date_to" id="date_to" value="{{ $filters['date_to'] }}" class="form-control rounded-pill @error('date_to') is-invalid @enderror">
                    @error('date_to')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Filter Mesin --}}
                <div class="col-lg-3 col-md-8">
                    <label class="form-label">Mesin</label>
                    @php $selAsset = $assets->firstWhere('id', (int) $filters['asset_id']); @endphp
                    <div class="dropdown">
                        <button class="btn btn-filter-dropdown dropdown-toggle w-100 justify-content-between text-truncate" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="d-inline-flex align-items-center gap-2 text-truncate">
                                <i class="bi bi-tools text-teal"></i>
                                <span class="text-truncate">{{ $selAsset ? ($selAsset->code . ' — ' . $selAsset->name) : 'Semua mesin' }}</span>
                            </span>
                        </button>
                        <ul class="dropdown-menu shadow w-100" style="min-width: 260px; max-height: 280px; overflow-y: auto;">
                            <li>
                                <a class="dropdown-item d-flex align-items-center justify-content-between {{ !$filters['asset_id'] ? 'active' : '' }}"
                                   href="{{ route('pemeliharaanalat.maintenance.index', array_filter(['branch_id' => $filters['branch_id'], 'date_from' => $filters['date_from'], 'date_to' => $filters['date_to']])) }}">
                                    <span>Semua mesin</span>
                                    @if(!$filters['asset_id'])<i class="bi bi-check2"></i>@endif
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            @foreach($assets as $asset)
                                <li>
                                    <a class="dropdown-item d-flex align-items-center justify-content-between gap-2 {{ (int) $filters['asset_id'] === $asset->id ? 'active' : '' }}"
                                       href="{{ route('pemeliharaanalat.maintenance.index', array_filter(['branch_id' => $filters['branch_id'], 'date_from' => $filters['date_from'], 'date_to' => $filters['date_to'], 'asset_id' => $asset->id])) }}">
                                        <span>{{ $asset->code }} — {{ $asset->name }}</span>
                                        @if((int) $filters['asset_id'] === $asset->id)<i class="bi bi-check2 flex-shrink-0"></i>@endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="col-lg-2 col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-funnel me-1"></i>Filter</button>
                    @if(array_filter($filters))
                        <a href="{{ route('pemeliharaanalat.maintenance.index') }}" class="btn btn-outline-secondary" title="Reset filter"><i class="bi bi-x-lg"></i></a>
                    @endif
                </div>
            </form>
        </div>

        @if($records->isEmpty())
            <div class="empty-state"><i class="bi bi-clipboard-check"></i>Belum ada riwayat servis pada filter ini.</div>
        @else
            <div class="table-responsive d-none d-md-block">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Tanggal Servis</th>
                            <th>Cabang</th>
                            <th>Mesin</th>
                            <th>Komponen Diganti</th>
                            <th>Manajer</th>
                            <th class="text-end">Biaya</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($records as $record)
                            <tr>
                                <td class="text-nowrap">
                                    <div class="cell-title">{{ $record->resolved_at->translatedFormat('d M Y') }}</div>
                                    <div class="cell-sub mono">{{ $record->report_number }}</div>
                                </td>
                                <td>
                                    <span class="badge text-bg-light border text-dark fw-medium">
                                        <i class="bi bi-buildings text-primary me-1"></i>{{ $record->branch?->name ?? $record->asset->branch?->name ?? '—' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="cell-title">{{ $record->asset->name }}</div>
                                    <div class="cell-sub">{{ $record->asset->location }}</div>
                                </td>
                                <td style="max-width:260px">
                                    @forelse($record->partsList() as $part)
                                        <span class="bdg bdg-secondary mb-1">{{ $part }}</span>
                                    @empty
                                        <span class="text-muted">—</span>
                                    @endforelse
                                </td>
                                <td>{{ $record->technician?->name ?? '—' }}</td>
                                <td class="text-end fw-semibold text-nowrap mono">{{ $record->repair_cost !== null ? rupiah($record->repair_cost) : '—' }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('pemeliharaanalat.reports.show', $record) }}" class="btn btn-sm btn-outline-primary" title="Detail"><i class="bi bi-eye"></i></a>
                                    @if(auth()->user()?->isPemeliharaanManager())
                                        <a href="{{ route('pemeliharaanalat.reports.print', $record) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak SPK"><i class="bi bi-printer"></i></a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-end fw-bold">Grand Total Biaya (Seluruh Cabang)</td>
                            <td class="text-end fw-bold text-dark fs-6 mono">{{ rupiah($totalCost) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="mobile-card-list d-md-none">
                @foreach($records as $record)
                    <div class="mobile-data-card">
                        <div class="mobile-card-top">
                            <div>
                                <div class="mono fw-bold small" style="color: var(--teal);">{{ $record->report_number }}</div>
                                <div class="mobile-card-sub">{{ $record->resolved_at->translatedFormat('d M Y') }}</div>
                            </div>
                            <span class="mono fw-bold" style="color: var(--teal);">
                                {{ $record->repair_cost !== null ? rupiah($record->repair_cost) : '—' }}
                            </span>
                        </div>
                        <div class="mobile-card-title">{{ $record->asset->name }}</div>
                        <div class="mobile-card-meta">
                            <span><i class="bi bi-buildings me-1"></i>{{ $record->branch?->name ?? $record->asset->branch?->name ?? '—' }}</span>
                            <span><i class="bi bi-geo-alt me-1"></i>{{ $record->asset->location }}</span>
                            <span><i class="bi bi-wrench me-1"></i>{{ $record->technician?->name ?? '—' }}</span>
                        </div>
                        @if(count($record->partsList()) > 0)
                            <div class="d-flex flex-wrap gap-1 mt-2">
                                @foreach($record->partsList() as $part)
                                    <span class="bdg bdg-secondary">{{ $part }}</span>
                                @endforeach
                            </div>
                        @endif
                        <div class="mobile-card-actions">
                            <a href="{{ route('pemeliharaanalat.reports.show', $record) }}" class="btn btn-sm btn-detail flex-fill">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            @if(auth()->user()?->isPemeliharaanManager())
                                <a href="{{ route('pemeliharaanalat.reports.print', $record) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak SPK">
                                    <i class="bi bi-printer"></i> Cetak
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach

                <div class="mobile-summary-card d-flex align-items-center justify-content-between gap-2">
                    <span class="small fw-bold text-uppercase" style="color: var(--teal);">Grand Total Biaya</span>
                    <span class="fw-bold mono fs-6" style="color: var(--teal);">{{ rupiah($totalCost) }}</span>
                </div>
            </div>

            @if($records->hasPages())
                <div class="p-3 d-flex justify-content-between align-items-center flex-wrap gap-2 pagination-bar">
                    <div class="small text-muted">Menampilkan {{ $records->firstItem() }}–{{ $records->lastItem() }} dari {{ $records->total() }} servis</div>
                    {{ $records->links('pemeliharaanalat.partials.pagination') }}
                </div>
            @endif
        @endif
    </section>
@endsection
