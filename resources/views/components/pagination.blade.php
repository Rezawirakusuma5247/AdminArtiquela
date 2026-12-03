{{-- Tampilan pagination default (didaftarkan di AppServiceProvider). --}}
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex flex-col items-center justify-between gap-3 sm:flex-row">
        <p class="text-xs text-gray-500 dark:text-gray-400">
            Menampilkan <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $paginator->firstItem() }}</span>
            - <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $paginator->lastItem() }}</span>
            dari <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $paginator->total() }}</span> data
        </p>

        @php
            $base = 'inline-flex h-8 min-w-[2rem] items-center justify-center rounded-lg px-2 text-xs font-semibold transition';
            $idle = 'text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-700';
            $disabled = 'cursor-not-allowed text-gray-300 dark:text-gray-600';
        @endphp

        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="{{ $base }} {{ $disabled }}"><x-icon name="chevron-left" class="h-4 w-4" /></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $base }} {{ $idle }}" aria-label="Sebelumnya"><x-icon name="chevron-left" class="h-4 w-4" /></a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="{{ $base }} {{ $disabled }}">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="{{ $base }} bg-primary-500 text-white shadow-sm shadow-primary-500/30">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="{{ $base }} {{ $idle }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $base }} {{ $idle }}" aria-label="Berikutnya"><x-icon name="chevron-right" class="h-4 w-4" /></a>
            @else
                <span class="{{ $base }} {{ $disabled }}"><x-icon name="chevron-right" class="h-4 w-4" /></span>
            @endif
        </div>
    </nav>
@endif
