@extends('layouts.admin')

@section('title', 'Edit TiME Training Session')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME programme</div>
            <h1 class="admin-title">Edit training session</h1>
            <p class="admin-subtitle">{{ $training->title }}</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.trainings.show', $training) }}" class="admin-btn admin-btn--outline">Back to session</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if($errors->any())
        <div class="admin-alert admin-alert--danger">Please check the form. Some required fields are missing.</div>
    @endif

    <form method="POST" action="{{ route('admin.time.trainings.update', $training) }}">
        @csrf
        @method('PUT')

        <section class="admin-card">
            <div class="admin-card-head"><h2 class="admin-card-title">Session details</h2></div>
            <div class="admin-card-body">
                <div class="admin-field">
                    <label for="school_id">School</label>
                    <select id="school_id" name="school_id" required>
                        @foreach($schools as $school)
                            <option value="{{ $school->id }}" @selected((string) old('school_id', $training->school_id) === (string) $school->id)>{{ $school->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="admin-field">
                    <label for="title">Session title</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $training->title) }}" required>
                </div>

                <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;">
                    <div class="admin-field">
                        <label for="type">Session type</label>
                        <select id="type" name="type" required>
                            <option value="combined" @selected(old('type', $training->type) === 'combined')>Combined training</option>
                            <option value="pre" @selected(old('type', $training->type) === 'pre')>Pre-training</option>
                            <option value="post" @selected(old('type', $training->type) === 'post')>Post-training</option>
                        </select>
                    </div>
                    <div class="admin-field">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="planned" @selected(old('status', $training->status) === 'planned')>Planned</option>
                            <option value="in_progress" @selected(old('status', $training->status) === 'in_progress')>In progress</option>
                            <option value="completed" @selected(old('status', $training->status) === 'completed')>Completed</option>
                            <option value="cancelled" @selected(old('status', $training->status) === 'cancelled')>Cancelled</option>
                        </select>
                    </div>
                    <div class="admin-field">
                        <label for="facilitator">Facilitator</label>
                        <input type="text" id="facilitator" name="facilitator" value="{{ old('facilitator', $training->facilitator) }}">
                    </div>
                </div>

                <div class="time-field-grid">
                    <div class="admin-field">
                        <label for="starts_at">Starts at</label>
                        <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at', $training->starts_at?->format('Y-m-d\TH:i')) }}">
                    </div>
                    <div class="admin-field">
                        <label for="ends_at">Ends at</label>
                        <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at', $training->ends_at?->format('Y-m-d\TH:i')) }}">
                    </div>
                </div>

                <div class="admin-field">
                    <label for="venue">Venue</label>
                    <input type="text" id="venue" name="venue" value="{{ old('venue', $training->venue) }}">
                </div>
            </div>
        </section>

        <section class="admin-card">
            <div class="admin-card-head"><h2 class="admin-card-title">Implementation monitoring</h2></div>
            <div class="admin-card-body">
                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">
                    <div class="admin-field">
                        <label for="teachers_expected">Teachers expected</label>
                        <input type="number" id="teachers_expected" name="teachers_expected" min="0" value="{{ old('teachers_expected', $training->teachers_expected) }}">
                    </div>
                    <div class="admin-field">
                        <label for="students_target">Student sample target</label>
                        <input type="number" id="students_target" name="students_target" min="0" value="{{ old('students_target', $training->students_target) }}">
                    </div>
                </div>
                <div class="time-note" style="margin-top:12px;">
                    “Teachers who fully participated” is calculated automatically from teachers who submitted both the
                    pre-training and post-training questionnaires.
                </div>

                <div class="admin-field">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="3" style="width:100%;padding:10px 12px;border:1px solid #CFD8E8;border-radius:9px;background:#FBFCFE;font:inherit;font-size:13.5px;">{{ old('notes', $training->notes) }}</textarea>
                </div>
            </div>
        </section>

        <div class="admin-actions-row">
            <button type="submit" class="admin-btn admin-btn--primary">Save changes</button>
            <a href="{{ route('admin.time.trainings.show', $training) }}" class="admin-btn admin-btn--outline">Cancel</a>
        </div>
    </form>
</div>
@endsection
