@php
    $dist = $distribution ?? [];
    $rows = $dist['rows'] ?? [];
@endphp

@if(! empty($rows))
    <div class="rp-block">
        <h4>{{ $title }}</h4>
        <table class="rp-table">
            <thead>
                <tr>
                    <th>Response</th>
                    <th class="rp-num">Count</th>
                    <th class="rp-num">Valid %</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        <td>{{ $row['label'] }}</td>
                        <td class="rp-num">{{ number_format((int) ($row['count'] ?? 0)) }}</td>
                        <td class="rp-num">{{ number_format((float) ($row['percentage'] ?? 0), 1) }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="rp-muted">
            Valid responses: {{ number_format((int) ($dist['n'] ?? 0)) }}
            · Missing: {{ number_format((int) ($dist['missing'] ?? 0)) }}
            @if(isset($dist['mean']) && $dist['mean'] !== null)
                · Mean: {{ number_format((float) $dist['mean'], 2) }}
                · Median: {{ number_format((float) ($dist['median'] ?? 0), 2) }}
            @endif
        </p>
    </div>
@endif
