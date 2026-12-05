@if ($paginator->hasPages())
    <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2 w-100">
        <div class="text-muted small tabular-nums sipadu-pagination-info text-center text-sm-start">
            Menampilkan
            <strong class="text-dark">{{ $paginator->firstItem() }}</strong>
            sampai
            <strong class="text-dark">{{ $paginator->lastItem() }}</strong>
            dari
            <strong class="text-dark">{{ $paginator->total() }}</strong>
            dokumen
        </div>

        <nav aria-label="Navigasi halaman laporan">
            {{-- Tampilan Mobile (< 576px) --}}
            <ul class="pagination pagination-sm mb-0 d-flex d-sm-none align-items-center">
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">Sebelumnya</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
                    </li>
                @endif

                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link text-muted tabular-nums">
                        {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
                    </span>
                </li>

                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">Berikutnya</span>
                    </li>
                @endif
            </ul>

            {{-- Tampilan Tablet & Desktop (>= 576px) --}}
            <ul class="pagination pagination-sm mb-0 d-none d-sm-flex">
                {{-- Tombol Halaman Sebelumnya --}}
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true" aria-label="Sebelumnya">
                        <span class="page-link" aria-hidden="true">&lsaquo;</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link"
                           href="{{ $paginator->previousPageUrl() }}"
                           rel="prev"
                           aria-label="Sebelumnya"
                           title="Sebelumnya">&lsaquo;</a>
                    </li>
                @endif

                {{-- Nomor Halaman --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="page-item disabled" aria-disabled="true">
                            <span class="page-link">{{ $element }}</span>
                        </li>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Tombol Halaman Berikutnya --}}
                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link"
                           href="{{ $paginator->nextPageUrl() }}"
                           rel="next"
                           aria-label="Berikutnya"
                           title="Berikutnya">&rsaquo;</a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true" aria-label="Berikutnya">
                        <span class="page-link" aria-hidden="true">&rsaquo;</span>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
@endif
