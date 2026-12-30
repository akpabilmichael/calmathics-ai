@php
    $items = $competencies ?? [];
@endphp

@if(! empty($items))
    <div class="rp-block">
        <h4>Matched pre-training and post-training comparison</h4>
        <table class="rp-table">
            <thead>
                <tr>
                    <th class="rp-num">#</th>
                    <th>Competency area</th>
                    <th class="rp-num">Before</th>
                    <th class="rp-num">After</th>
                    <th class="rp-num">Change</th>
                    <th class="rp-num">Improved</th>
                    <th class="rp-num">N</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $number => $item)
                    <tr>
                        <td class="rp-num">{{ $number }}</td>
                        <td>{{ $item['label'] ?? '' }}</td>
                        <td class="rp-num">{{ $item['pre_mean'] === null ? '—' : number_format((float) $item['pre_mean'], 2) }}</td>
                        <td class="rp-num">{{ $item['post_mean'] === null ? '—' : number_format((float) $item['post_mean'], 2) }}</td>
                        <td class="rp-num {{ ($item['delta'] ?? 0) > 0 ? 'rp-positive' : (($item['delta'] ?? 0) < 0 ? 'rp-negative' : '') }}">
                            {{ $item['delta'] === null ? '—' : (($item['delta'] > 0 ? '+' : '').number_format((float) $item['delta'], 2)) }}
                        </td>
                        <td class="rp-num">{{ number_format((float) ($item['improved_pct'] ?? 0), 1) }}%</td>
                        <td class="rp-num">{{ number_format((int) ($item['n'] ?? 0)) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="rp-muted">Only teachers with both questionnaires contribute to matched comparisons.</p>
    </div>
@endif
