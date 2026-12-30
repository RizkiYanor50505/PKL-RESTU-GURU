@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();

        // Compact mobile items (maksimal 7 tombol total termasuk ‹ dan › agar selalu muat 1 baris di HP)
        $mobileItems = [];
        if ($last <= 5) {
            $mobileItems = range(1, $last);
        } elseif ($current <= 2) {
            $mobileItems = [1, 2, 3, '...', $last];
        } elseif ($current >= $last - 1) {
            $mobileItems = [1, '...', $last - 2, $last - 1, $last];
        } else {
            $mobileItems = [1, '...', $current, '...', $last];
        }

        // Compact desktop items (tetap ringkas dan simetris)
        $desktopItems = [];
        if ($last <= 7) {
            $desktopItems = range(1, $last);
        } else {
            $desktopItems[] = 1;
            $start = max(2, $current - 1);
            $end = min($last - 1, $current + 1);

            if ($current <= 3) {
                $start = 2;
                $end = 4;
            } elseif ($current >= $last - 2) {
                $start = $last - 3;
                $end = $last - 1;
            }

            if ($start > 2) {
                $desktopItems[] = '...';
            }

            for ($p = $start; $p <= $end; $p++) {
                $desktopItems[] = $p;
            }

            if ($end < $last - 1) {
                $desktopItems[] = '...';
            }

            $desktopItems[] = $last;
        }
    @endphp

    <nav aria-label="Navigasi halaman">
        {{-- Tampilan Mobile (< 576px): selalu 1 baris rapi --}}
        <ul class="pagination rgp-pagination d-flex d-sm-none">
            <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
                @if ($paginator->onFirstPage())
                    <span class="page-link" aria-hidden="true"><i class="bi bi-chevron-left"></i></span>
                @else
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                @endif
            </li>

            @foreach ($mobileItems as $item)
                @if ($item === '...')
                    <li class="page-item disabled page-ellipsis" aria-disabled="true">
                        <span class="page-link">&hellip;</span>
                    </li>
                @elseif ($item === $current)
                    <li class="page-item active" aria-current="page">
                        <span class="page-link">{{ $item }}</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->url($item) }}">{{ $item }}</a>
                    </li>
                @endif
            @endforeach

            <li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}">
                @if ($paginator->hasMorePages())
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                @else
                    <span class="page-link" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                @endif
            </li>
        </ul>

        {{-- Tampilan Desktop / Tablet (>= 576px) --}}
        <ul class="pagination rgp-pagination d-none d-sm-flex">
            <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
                @if ($paginator->onFirstPage())
                    <span class="page-link" aria-hidden="true"><i class="bi bi-chevron-left"></i></span>
                @else
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                @endif
            </li>

            @foreach ($desktopItems as $item)
                @if ($item === '...')
                    <li class="page-item disabled page-ellipsis" aria-disabled="true">
                        <span class="page-link">&hellip;</span>
                    </li>
                @elseif ($item === $current)
                    <li class="page-item active" aria-current="page">
                        <span class="page-link">{{ $item }}</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->url($item) }}">{{ $item }}</a>
                    </li>
                @endif
            @endforeach

            <li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}">
                @if ($paginator->hasMorePages())
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                @else
                    <span class="page-link" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                @endif
            </li>
        </ul>
    </nav>
@endif
