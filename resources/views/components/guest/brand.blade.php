@props([
    'variant' => 'default',
    'href' => null,
])

@php
    $tag = $href ? 'a' : 'span';
    $logo = $variant === 'light'
        ? asset('home-assets/assets/img/forex-logo.png')
        : asset('home-assets/assets/img/logodarkmode.png');
    $logoWidth = $variant === 'light' ? 896 : 812;
    $logoHeight = $variant === 'light' ? 249 : 226;
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @endif
    {{ $attributes->class(['brand', 'brand--light' => $variant === 'light']) }}
    aria-label="{{ config('app.name') }} home">
    <img class="brand__image" src="{{ $logo }}" alt="{{ config('app.name') }}" width="{{ $logoWidth }}" height="{{ $logoHeight }}">
</{{ $tag }}>
