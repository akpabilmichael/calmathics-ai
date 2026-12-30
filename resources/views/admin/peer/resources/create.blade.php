@extends('layouts.admin')

@section('title', 'Add Peer Learning Resource')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Resources</div>
            <h1 class="admin-title">Add a learning resource</h1>
            <p class="admin-subtitle">Add a CalMathics textbook section, calculator guide, AI prompt, game link or approved external link.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.resources.index') }}" class="admin-btn admin-btn--outline">Back to resources</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Resource details</h2>
        </div>
        <div class="admin-card-body">
            <form method="POST" action="{{ route('admin.peer.resources.store') }}">
                @csrf

                <div class="admin-detail-grid">
                    <div class="admin-field">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" maxlength="160" required>
                        @error('title') <div class="admin-alert admin-alert--danger" style="margin:8px 0 0;padding:8px 10px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="admin-field">
                        <label for="type">Type</label>
                        <select id="type" name="type" required>
                            @foreach(\App\Enums\Peer\ResourceType::cases() as $type)
                                <option value="{{ $type->value }}" @selected(old('type') === $type->value)>{{ $type->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="admin-field peer-span-2">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" maxlength="2000" style="min-height:90px;">{{ old('description') }}</textarea>
                    </div>
                    <div class="admin-field peer-span-2">
                        <label for="url">URL</label>
                        <input type="text" id="url" name="url" value="{{ old('url') }}" maxlength="500" placeholder="https://calmathics.com/toolkit or /toolkit">
                        <div class="admin-muted" style="margin-top:5px;">Use an http(s) link or an internal path beginning with /. External links are opened in a new tab.</div>
                        @error('url') <div class="admin-alert admin-alert--danger" style="margin:8px 0 0;padding:8px 10px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="admin-field">
                        <label for="curriculum_subject_id">Subject</label>
                        <select id="curriculum_subject_id" name="curriculum_subject_id">
                            <option value="">All subjects</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" @selected((string) old('curriculum_subject_id') === (string) $subject->id)>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="admin-form-row" style="margin-top:18px;">
                    <label class="admin-check"><input type="checkbox" name="is_approved" value="1" @checked(old('is_approved'))> Approved for students</label>
                    <label class="admin-check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> Active</label>
                </div>

                <div class="admin-actions-row">
                    <button type="submit" class="admin-btn admin-btn--primary">Add resource</button>
                    <a href="{{ route('admin.peer.resources.index') }}" class="admin-btn admin-btn--outline">Cancel</a>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection
