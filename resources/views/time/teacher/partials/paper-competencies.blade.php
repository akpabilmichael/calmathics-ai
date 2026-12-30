<table class="likert">
    <thead>
        <tr>
            <th>Competency area</th>
            @foreach($scale as $value => $label)
                <th>{{ $value }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($competencies as $number => $competency)
            <tr>
                <td><strong>{{ $number }}.</strong> {{ $competency['label'] }}</td>
                @foreach($scale as $value => $label)
                    <td class="center"><span class="circle"></span></td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>
