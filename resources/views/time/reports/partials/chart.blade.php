@php
    $source = isset($path) && $path ? ($branding->dataUri($path) ?? null) : null;
@endphp

@if($source)
    <div class="rp-chart-block">
        <img class="rp-chart" src="{{ $source }}" alt="{{ $alt ?? 'TiME assessment chart' }}">
        @if(! empty($caption))
            <p class="rp-caption">{{ $caption }}</p>
        @endif
    </div>
@endif
