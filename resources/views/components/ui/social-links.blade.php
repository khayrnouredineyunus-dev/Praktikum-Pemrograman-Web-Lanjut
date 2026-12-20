@php
    $label = ['github' => 'GitHub', 'linkedin' => 'LinkedIn', 'instagram' => 'Instagram'];
    $email = config('portfolio.email');
@endphp

<ul {{ $attributes->class('flex flex-wrap gap-x-6') }}>
    @foreach (array_filter(config('portfolio.sosial', [])) as $nama => $url)
        <li>
            <a href="{{ $url }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center gap-1.5 font-medium text-netral-700 underline-offset-4 hover:text-aksen-700 hover:underline">
                {{ $label[$nama] ?? ucfirst($nama) }}
                <x-ui.icon name="arrow-top-right-on-square" size="16" />
                <span class="sr-only">(membuka tab baru)</span>
            </a>
        </li>
    @endforeach

    @if ($email)
        <li>
            <a href="mailto:{{ $email }}" class="inline-flex min-h-11 items-center gap-1.5 font-medium text-netral-700 underline-offset-4 hover:text-aksen-700 hover:underline">
                <x-ui.icon name="envelope" size="16" />
                {{ $email }}
            </a>
        </li>
    @endif
</ul>
