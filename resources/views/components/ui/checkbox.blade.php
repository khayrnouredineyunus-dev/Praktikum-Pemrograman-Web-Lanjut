@props(['name', 'value' => '1', 'id' => null])

<label class="inline-flex min-h-11 cursor-pointer items-center gap-2.5 text-[0.9375rem] text-netral-800">
    <input type="checkbox" id="{{ $id ?? $name }}" name="{{ $name }}" value="{{ $value }}" {{ $attributes->class('h-5 w-5 rounded border-netral-400 bg-permukaan text-utama focus:ring-aksen-600') }}>
    <span>{{ $slot }}</span>
</label>
