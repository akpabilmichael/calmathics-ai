@php
    $block = $ai ?? [];
@endphp

@if(! empty($block))
    <div class="rp-ai">
        @if(! empty($block['key_findings']))
            <div class="rp-ai-label">Key findings</div>
            <ul>
                @foreach($block['key_findings'] as $finding)
                    <li>{{ $finding }}</li>
                @endforeach
            </ul>
        @endif

        @if(! empty($block['interpretation']))
            <div class="rp-ai-label">Interpretation</div>
            <p>{{ $block['interpretation'] }}</p>
        @endif

        @if(! empty($block['implications']))
            <div class="rp-ai-label">Implications</div>
            <ul>
                @foreach($block['implications'] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        @endif

        @if(! empty($block['recommendations']))
            <div class="rp-ai-label">Recommendations</div>
            <ul>
                @foreach($block['recommendations'] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        @endif
    </div>
@else
    <div class="rp-note">
        AI-assisted interpretation has not been generated for this section. The verified figures above remain available for coordinator review.
    </div>
@endif
