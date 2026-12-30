@props(['button'])

@php
    $image = \App\Support\CalculatorButtons::get($button);
@endphp

@if ($image)
    <img
        src="{{ asset(ltrim($image, '/')) }}"
        alt="{{ $button }}"
        style="
            display: inline-block;
            width: 48px;
            height: 48px;
            object-fit: contain;
            vertical-align: middle;
            margin: 2px 3px;
        "
    >
@endif