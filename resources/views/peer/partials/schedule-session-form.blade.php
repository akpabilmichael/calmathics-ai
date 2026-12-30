@php($formId = 'schedule_'.$relationship->id)

<form method="POST" action="{{ route('peer.sessions.store', $relationship) }}" style="margin-top:10px;">
    @csrf

    <div class="peer-field">
        <label for="title_{{ $formId }}">Session title</label>
        <input type="text" id="title_{{ $formId }}" name="title" value="{{ old('title') }}" maxlength="160" required placeholder="e.g. Motion and forces review">
        @error('title') <span class="peer-error">{{ $message }}</span> @enderror
    </div>

    <div class="peer-field">
        <label for="agenda_{{ $formId }}">Agenda <span class="peer-label-note">(optional)</span></label>
        <textarea id="agenda_{{ $formId }}" name="agenda" maxlength="2000" style="min-height:80px;" placeholder="What will you cover?">{{ old('agenda') }}</textarea>
        @error('agenda') <span class="peer-error">{{ $message }}</span> @enderror
    </div>

    <div class="peer-form-grid">
        <div class="peer-field">
            <label for="start_{{ $formId }}">Date and time</label>
            <input type="datetime-local" id="start_{{ $formId }}" name="scheduled_start_at" value="{{ old('scheduled_start_at') }}" min="{{ now()->addMinutes(15)->format('Y-m-d\TH:i') }}" required>
            @error('scheduled_start_at') <span class="peer-error">{{ $message }}</span> @enderror
        </div>

        <div class="peer-field">
            <label for="duration_{{ $formId }}">Duration</label>
            <select id="duration_{{ $formId }}" name="duration_minutes" required>
                @foreach(\App\Services\Peer\MentoringSessionService::DURATIONS as $duration)
                    <option value="{{ $duration }}" @selected((string) old('duration_minutes', 60) === (string) $duration)>{{ $duration }} minutes</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="peer-field">
        <label for="format_{{ $formId }}">Format</label>
        <select id="format_{{ $formId }}" name="format">
            <option value="one_to_one" @selected(old('format', 'one_to_one') === 'one_to_one')>One-to-one</option>
            <option value="group" @selected(old('format') === 'group')>Group</option>
        </select>
    </div>

    <div class="peer-form-actions">
        <button type="submit" class="peer-btn peer-btn--primary peer-btn--small">Schedule session</button>
    </div>
</form>
