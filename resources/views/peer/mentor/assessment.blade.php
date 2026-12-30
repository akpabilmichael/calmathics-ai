<x-peer-layout
    title="Subject Assessment"
    description="Answer the questions carefully. This assessment helps CalMathics decide whether you are ready to mentor in this subject."
    active="mentor-apply"
>
    <x-slot name="actions">
        <a href="{{ route('peer.mentor.application') }}" class="peer-btn peer-btn--outline peer-btn--small">Back to application</a>
    </x-slot>

    <div class="peer-alert peer-alert--info">
        <strong>{{ $applicationSubject->subject?->name }} assessment.</strong>
        {{ $questions->count() }} questions. The pass mark is 70%. Complete it in one sitting; the assessment expires after 30 minutes. No phone numbers, external links or other apps are needed.
    </div>

    <form method="POST" action="{{ route('peer.mentor.assessment.store', $applicationSubject) }}">
        @csrf

        <div class="peer-stack">
            @foreach($questions as $index => $question)
                @php
                    $options = $question->options;
                    if (is_string($options)) {
                        $options = json_decode($options, true) ?? [];
                    }
                @endphp

                <section class="peer-card">
                    <div class="peer-card-body">
                        <div class="peer-list-title" style="display:flex;justify-content:space-between;gap:12px;">
                            <span>Question {{ $index + 1 }}</span>
                            <span class="peer-pill">{{ $question->difficulty ? ucfirst($question->difficulty) : 'Practice' }}</span>
                        </div>
                        <p style="margin-top:9px;font-size:14px;color:var(--ink);line-height:1.7;">{{ $question->question }}</p>

                        @if(is_array($options) && count($options) > 0)
                            <div class="peer-stack" style="margin-top:12px;gap:7px;">
                                @foreach($options as $optionIndex => $option)
                                    <label class="peer-check">
                                        <input type="radio" name="answers[{{ $question->id }}]" value="{{ $optionIndex }}" @checked((string) old('answers.'.$question->id) === (string) $optionIndex)>
                                        <span>{{ $option }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <p class="peer-note peer-note--danger" style="margin-top:10px;">This question has no options. Skip it and tell CalMathics support.</p>
                        @endif

                        @error('answers.'.$question->id) <span class="peer-error">{{ $message }}</span> @enderror
                    </div>
                </section>
            @endforeach
        </div>

        <div class="peer-form-actions">
            <button type="submit" class="peer-btn peer-btn--gold">Submit assessment</button>
            <a href="{{ route('peer.mentor.application') }}" class="peer-btn peer-btn--quiet">Cancel</a>
        </div>
    </form>
</x-peer-layout>
