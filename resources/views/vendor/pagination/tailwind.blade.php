@if ($paginator->hasPages())
    @php
        $kotak = 'inline-flex h-11 min-w-11 items-center justify-center gap-1.5 rounded-kontrol px-3 text-[0.9375rem] font-medium';
        $tautan = $kotak.' border border-netral-300 bg-permukaan text-netral-800 transition-colors hover:border-netral-900';
        $mati = $kotak.' border border-netral-200 text-netral-500';
    @endphp

    <nav aria-label="Navigasi halaman" class="mt-10 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-netral-600">Menampilkan {{ $paginator->firstItem() }}-{{ $paginator->lastItem() }} dari {{ $paginator->total() }}</p>

        <ul class="flex flex-wrap items-center gap-1.5">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="{{ $mati }}" aria-disabled="true" aria-label="Halaman sebelumnya"><x-ui.icon name="chevron-left" size="16" /></span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $tautan }}" aria-label="Halaman sebelumnya"><x-ui.icon name="chevron-left" size="16" /></a>
                @endif
            </li>

            <li class="px-2 text-sm text-netral-700 sm:hidden">{{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="hidden px-1 text-netral-600 sm:block" aria-hidden="true">{{ $element }}</li>
                @else
                    @foreach ($element as $page => $url)
                        <li class="hidden sm:block">
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="{{ $kotak }} bg-netral-900 text-latar"><span class="sr-only">Halaman </span>{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="{{ $tautan }}"><span class="sr-only">Halaman </span>{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $tautan }}" aria-label="Halaman berikutnya"><x-ui.icon name="chevron-right" size="16" /></a>
                @else
                    <span class="{{ $mati }}" aria-disabled="true" aria-label="Halaman berikutnya"><x-ui.icon name="chevron-right" size="16" /></span>
                @endif
            </li>
        </ul>
    </nav>
@endif
