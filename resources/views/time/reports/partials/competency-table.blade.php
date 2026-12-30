@php
    $items = $competencies ?? [];
    $positiveLabel = $positiveLabel ?? 'Familiar';
@endphp

@if(! empty($items))
    <div class="rp-block">
        <h4>{{ $title ?? 'Competency areas' }}</h4>
        <table class="rp-table">
            <thead>
                <tr>
                    <th class="rp-num">#</th>
                    <th>Competency area</th>
                    <th class="rp-num">Mean (1–5)</th>
                    <th class="rp-num">{{ $positiveLabel }} (4–5)</th>
                    <th class="rp-num">N</th>
                    <th class="rp-num">Missing</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $number => $item)
                    <tr>
                        <td class="rp-num">{{ $number }}</td>
                        <td>{{ $item['label'] ?? '' }}</td>
                        <td class="rp-num">{{ $item['mean'] === null ? '—' : number_format((float) $item['mean'], 2) }}</td>
                        <td class="rp-num">{{ number_format((float) ($item['familiar_pct'] ?? 0), 1) }}%</td>
                        <td class="rp-num">{{ number_format((int) ($item['n'] ?? 0)) }}</td>
                        <td class="rp-num">{{ number_format((int) ($item['missing'] ?? 0)) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="rp-muted">Percentages use valid responses for each area. Missing responses are not imputed.</p>
    </div>
@endif
