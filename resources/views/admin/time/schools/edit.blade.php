@extends('layouts.admin')

@section('title', 'Edit TiME School')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME programme</div>
            <h1 class="admin-title">Edit school</h1>
            <p class="admin-subtitle">{{ $profile->school?->name }}</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.schools.index') }}" class="admin-btn admin-btn--outline">Back to schools</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if($errors->any())
        <div class="admin-alert admin-alert--danger">Please check the form. Some required fields are missing.</div>
    @endif

    <form method="POST" action="{{ route('admin.time.schools.update', $profile) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">School record</h2>
            </div>
            <div class="admin-card-body">
                <div class="admin-field">
                    <label for="name">School name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $profile->school?->name) }}" required>
                    @error('name') <p class="t-error">{{ $message }}</p> @enderror
                </div>

                <div class="time-field-grid">
                    <div class="admin-field">
                        <label for="region_id">Region</label>
                        <select id="region_id" name="region_id">
                            <option value="">Select region</option>
                            @foreach($regions as $region)
                                <option value="{{ $region->id }}" @selected((string) old('region_id', $profile->school?->region_id) === (string) $region->id)>{{ $region->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="admin-field">
                        <label for="district">District</label>
                        <input type="text" id="district" name="district" value="{{ old('district', $profile->school?->district) }}">
                    </div>
                </div>

                <div class="admin-field">
                    <label for="logo">School logo <span style="color:var(--muted);font-weight:500;">(optional)</span></label>
                    @if($profile->logoUrl())
                        <div style="margin-bottom:8px;"><img src="{{ $profile->logoUrl() }}" alt="{{ $profile->school?->name }} logo" style="max-height:54px;max-width:160px;"></div>
                    @endif
                    <input type="file" id="logo" name="logo" accept=".png,.jpg,.jpeg,.webp">
                    <p class="admin-muted" style="margin-top:5px;">PNG, JPG or WebP, up to 2 MB. The logo appears on that school's report cover.</p>
                    @error('logo') <p class="t-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Assessment availability</h2>
                <span class="admin-muted">Teachers cannot submit while an assessment is closed.</span>
            </div>
            <div class="admin-card-body">
                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">
                    <label class="admin-check"><input type="checkbox" name="pre_assessment_open" value="1" @checked(old('pre_assessment_open', $profile->pre_assessment_open))> Open pre-training assessment</label>
                    <label class="admin-check"><input type="checkbox" name="post_assessment_open" value="1" @checked(old('post_assessment_open', $profile->post_assessment_open))> Open post-training assessment</label>
                </div>
            </div>
        </section>

        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">TiME participation</h2>
            </div>
            <div class="admin-card-body">
                <div class="time-field-grid">
                    <div class="admin-field">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="active" @selected(old('status', $profile->status) === 'active')>Active</option>
                            <option value="paused" @selected(old('status', $profile->status) === 'paused')>Paused</option>
                            <option value="completed" @selected(old('status', $profile->status) === 'completed')>Completed</option>
                        </select>
                    </div>
                    <div class="admin-field">
                        <label for="enrolled_on">Enrolled on</label>
                        <input type="date" id="enrolled_on" name="enrolled_on" value="{{ old('enrolled_on', $profile->enrolled_on?->toDateString()) }}">
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;">
                    <div class="admin-field">
                        <label for="coordinator_name">Coordinator name</label>
                        <input type="text" id="coordinator_name" name="coordinator_name" value="{{ old('coordinator_name', $profile->coordinator_name) }}">
                    </div>
                    <div class="admin-field">
                        <label for="coordinator_phone">Coordinator phone</label>
                        <input type="text" id="coordinator_phone" name="coordinator_phone" value="{{ old('coordinator_phone', $profile->coordinator_phone) }}">
                    </div>
                    <div class="admin-field">
                        <label for="coordinator_email">Coordinator email</label>
                        <input type="email" id="coordinator_email" name="coordinator_email" value="{{ old('coordinator_email', $profile->coordinator_email) }}">
                    </div>
                </div>

                <div class="admin-field">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="3" style="width:100%;padding:10px 12px;border:1px solid #CFD8E8;border-radius:9px;background:#FBFCFE;font:inherit;font-size:13.5px;">{{ old('notes', $profile->notes) }}</textarea>
                </div>
            </div>
        </section>

        <div class="admin-actions-row">
            <button type="submit" class="admin-btn admin-btn--primary">Save changes</button>
            <a href="{{ route('admin.time.schools.index') }}" class="admin-btn admin-btn--outline">Cancel</a>
        </div>
    </form>
</div>
@endsection
