@props(['name', 'label', 'id' => null, 'bantu' => null, 'bag' => 'default', 'opsional' => false])

@php
    $idKontrol = $id ?? $name;
    $galat = $errors->getBag($bag)->first($name) ?: $errors->getBag($bag)->first($name.'.*');
@endphp

<div {{ $attributes }}>
    <label for="{{ $idKontrol }}" class="mb-1.5 block text-[0.9375rem] font-semibold text-netral-800">
        {{ $label }}
        @if ($opsional)
            <span class="font-normal text-netral-600">(opsional)</span>
        @endif
    </label>

    {{ $slot }}

    @if ($bantu)
        <p id="{{ $idKontrol }}-bantu" class="mt-1.5 text-sm text-netral-600">{{ $bantu }}</p>
    @endif

    @if ($galat)
        <p id="{{ $idKontrol }}-galat" class="mt-1.5 flex items-start gap-1.5 text-sm font-medium text-bahaya">
            <x-ui.icon name="exclamation-triangle" size="16" class="mt-0.5" />
            {{ $galat }}
        </p>
    @endif
</div>
