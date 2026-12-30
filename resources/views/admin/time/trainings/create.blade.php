@extends('layouts.admin')

@section('title', 'Add TiME Training Session')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME programme</div>
            <h1 class="admin-title">Add training session</h1>
            <p class="admin-subtitle">Each session gets a public link for teachers to complete the pre-training or post-training questionnaire.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.trainings.index') }}" class="admin-btn admin-btn--outline">Back to sessions</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if($errors->any())
        <div class="admin-alert admin-alert--danger">Please check the form. Some required fields are missing.</div>
    @endif

    <form method="POST" action="{{ route('admin.time.trainings.store') }}">
        @csrf

        <section class="admin-card">
            <div class="admin-card-head"><h2 class="admin-card-title">Session details</h2></div>
            <div class="admin-card-body">
                @if($selectedSchool)
                    <input type="hidden" name="school_id" value="{{ $selectedSchool->id }}">

                    <div class="time-note" style="margin-bottom: 14px;">
                        <strong>{{ $selectedSchool->name }}</strong><br>
                        {{ $selectedSchool->locationLabel() ?: 'Location not recorded' }}
                        <br><a href="{{ route('admin.time.trainings.create') }}" class="admin-card-link">Choose a different school</a>
                    </div>
                @else
                    <div class="admin-field">
                        <label for="school_id">School</label>
                        <select id="school_id" name="school_id" required>
                            <option value="">Select school</option>
                            @foreach($schools as $school)
                                <option value="{{ $school->id }}" @selected((string) old('school_id') === (string) $school->id)>{{ $school->name }}</option>
                            @endforeach
                        </select>
                        @error('school_id') <p class="t-error">{{ $message }}</p> @enderror
                    </div>
                @endif

                <div class="admin-field">
                    <label for="title">Session title</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $selectedSchool ? 'TiME teacher training — '.$selectedSchool->name : 'TiME teacher training') }}" required>
                    @error('title') <p class="t-error">{{ $message }}</p> @enderror
                </div>

                <div class="time-field-grid--3" style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;">
                    <div class="admin-field">
                        <label for="type">Session type</label>
                        <select id="type" name="type" required>
                            <option value="combined" @selected(old('type', 'combined') === 'combined')>Combined training</option>
                            <option value="pre" @selected(old('type') === 'pre')>Pre-training</option>
                            <option value="post" @selected(old('type') === 'post')>Post-training</option>
                        </select>
                    </div>
                    <div class="admin-field">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="planned" @selected(old('status', 'planned') === 'planned')>Planned</option>
                            <option value="in_progress" @selected(old('status') === 'in_progress')>In progress</option>
                            <option value="completed" @selected(old('status') === 'completed')>Completed</option>
                            <option value="cancelled" @selected(old('status') === 'cancelled')>Cancelled</option>
                        </select>
                    </div>
                    <div class="admin-field">
                        <label for="facilitator">Facilitator</label>
                        <input type="text" id="facilitator" name="facilitator" value="{{ old('facilitator') }}">
                    </div>
                </div>

                <div class="time-field-grid">
                    <div class="admin-field">
                        <label for="starts_at">Starts at</label>
                        <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at') }}">
                        @error('starts_at') <p class="t-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="admin-field">
                        <label for="ends_at">Ends at</label>
                        <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at') }}">
                        @error('ends_at') <p class="t-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="admin-field">
                    <label for="venue">Venue</label>
                    <input type="text" id="venue" name="venue" value="{{ old('venue', $selectedSchool?->name) }}">
                </div>
            </div>
        </section>

        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Implementation monitoring</h2>
                <span class="admin-muted">Used in the report monitoring section</span>
            </div>
            <div class="admin-card-body">
                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">
                    <div class="admin-field">
                        <label for="teachers_expected">Teachers expected</label>
                        <input type="number" id="teachers_expected" name="teachers_expected" min="0" value="{{ old('teachers_expected', 0) }}">
                    </div>
                    <div class="admin-field">
                        <label for="students_target">Student sample target</label>
                        <input type="number" id="students_target" name="students_target" min="0" value="{{ old('students_target', 0) }}">
                    </div>
                </div>
                <div class="time-note" style="margin-top:12px;">
                    “Teachers who fully participated” is calculated automatically from teachers who submitted both the
                    pre-training and post-training questionnaires.
                </div>

                <div class="admin-field">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="3" style="width:100%;padding:10px 12px;border:1px solid #CFD8E8;border-radius:9px;background:#FBFCFE;font:inherit;font-size:13.5px;">{{ old('notes') }}</textarea>
                </div>

                <div class="time-note">
                    A public attendance link is generated automatically after the session is saved. Share it with teachers or display it during the session.
                </div>
            </div>
        </section>

        <div class="admin-actions-row">
            <button type="submit" class="admin-btn admin-btn--primary">Create session</button>
            <a href="{{ route('admin.time.trainings.index') }}" class="admin-btn admin-btn--outline">Cancel</a>
        </div>
    </form>
</div>
@endsection
