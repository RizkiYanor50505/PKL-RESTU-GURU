<section class="sage-card px-5 py-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-3 min-w-0">
        <div class="text-sm font-extrabold text-teal">{{ $lokasi->nama_lokasi }}</div>
        <span class="font-mono text-xs font-semibold text-muted">{{ $lokasi->kode_cabang ?? 'CBG' }}</span>
        @if($isSuperAdmin && $branches->count() > 1)
            <div class="w-full min-w-0 overflow-x-auto no-scrollbar scroll-smooth py-0.5 sm:w-auto">
                <div class="inline-flex items-center gap-1 whitespace-nowrap min-w-max filter-pill-group" role="navigation" aria-label="Pilih cabang">
                    @foreach($branches as $branch)
                        <a href="{{ route($routeName, array_merge(['lokasi_id' => $branch->id], $extraParams ?? [])) }}"
                           class="island-link shrink-0 {{ $branch->id === $lokasi->id ? 'active' : '' }}"
                           @if($branch->id === $lokasi->id) aria-current="page" @endif>
                            <span>{{ $branch->nama_lokasi }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    @if(isset($slot) && trim($slot) !== '')
        <div class="shrink-0">{{ $slot }}</div>
    @endif
</section>
