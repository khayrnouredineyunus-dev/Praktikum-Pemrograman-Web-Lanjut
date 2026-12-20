@props(['item' => [], 'kini'])

<nav aria-label="Jejak halaman" {{ $attributes->class('text-[0.9375rem]') }}>
    <ol class="flex flex-wrap items-center gap-x-2">
        @foreach ($item as $label => $url)
            <li class="flex items-center gap-2">
                <a href="{{ $url }}" class="inline-flex min-h-11 items-center text-netral-600 underline-offset-4 hover:text-aksen-700 hover:underline">{{ $label }}</a>
                <x-ui.icon name="chevron-right" size="16" class="text-netral-500" />
            </li>
        @endforeach
        <li aria-current="page" class="min-w-0 break-words font-medium text-netral-900">{{ $kini }}</li>
    </ol>
</nav>
