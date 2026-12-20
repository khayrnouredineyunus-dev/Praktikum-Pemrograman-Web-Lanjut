@aware(['name' => null, 'id' => null, 'bantu' => null, 'bag' => 'default'])
@props(['name' => null, 'id' => null, 'rows' => 5])

@php
    $idKontrol = $id ?? rtrim($name, '[]');
    $kunci = rtrim($name, '[]');
    $galat = $errors->getBag($bag)->has($kunci) || $errors->getBag($bag)->has($kunci.'.*');
    $ket = trim(($bantu ? $idKontrol.'-bantu ' : '').($galat ? $idKontrol.'-galat' : ''));
    $atribut = array_filter([
        'id'               => $idKontrol,
        'name'             => $name,
        'aria-invalid'     => $galat ? 'true' : null,
        'aria-describedby' => $ket ?: null,
    ]);
@endphp

<textarea rows="{{ $rows }}" {{ $attributes->class('kontrol resize-y')->merge($atribut) }}>{{ $slot }}</textarea>
