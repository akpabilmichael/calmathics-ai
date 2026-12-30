@extends('layouts.admin')

@section('title', 'Add Peer Learning School')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Schools</div>
            <h1 class="admin-title">Add a school</h1>
            <p class="admin-subtitle">Add a Senior High School to the managed directory. Students can then select it during onboarding.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.schools.index') }}" class="admin-btn admin-btn--outline">Back to schools</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">School details</h2>
        </div>
        <div class="admin-card-body">
            <form method="POST" action="{{ route('admin.peer.schools.store') }}">
                @csrf

                <div class="admin-detail-grid">
                    <div class="admin-field">
                        <label for="name">School name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="255" required>
                        @error('name') <div class="admin-alert admin-alert--danger" style="margin:8px 0 0;padding:8px 10px;">{{ $message }}</div> @enderror
                    </div>

                    <div class="admin-field">
                        <label for="region_id">Region</label>
                        <select id="region_id" name="region_id" required>
                            <option value="">Select region</option>
                            @foreach($regions as $region)
                                <option value="{{ $region->id }}" @selected((string) old('region_id') === (string) $region->id)>{{ $region->name }}</option>
                            @endforeach
                        </select>
                        @error('region_id') <div class="admin-alert admin-alert--danger" style="margin:8px 0 0;padding:8px 10px;">{{ $message }}</div> @enderror
                    </div>

                    <div class="admin-field">
                        <label for="district">District</label>
                        <input type="text" id="district" name="district" value="{{ old('district') }}" maxlength="255">
                    </div>

                    <div class="admin-field">
                        <label for="ownership">Ownership</label>
                        <select id="ownership" name="ownership">
                            <option value="">Not specified</option>
                            @foreach(\App\Enums\Peer\SchoolOwnership::cases() as $ownership)
                                <option value="{{ $ownership->value }}" @selected(old('ownership') === $ownership->value)>{{ $ownership->label() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="admin-field">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender">
                            <option value="">Not specified</option>
                            @foreach(\App\Enums\Peer\SchoolGender::cases() as $gender)
                                <option value="{{ $gender->value }}" @selected(old('gender') === $gender->value)>{{ $gender->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="admin-form-row" style="margin-top:18px;">
                    <label class="admin-check">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                        Active in the school directory
                    </label>
                    <label class="admin-check">
                        <input type="checkbox" name="is_verified" value="1" @checked(old('is_verified'))>
                        Mark this directory entry as verified
                    </label>
                </div>

                <p class="admin-note" style="margin-top:16px;">
                    Directory verification means CalMathics has confirmed the school exists. It does <strong>not</strong> verify an individual student's affiliation; students upload their own school document for that.
                </p>

                <div class="admin-actions-row">
                    <button type="submit" class="admin-btn admin-btn--primary">Add school</button>
                    <a href="{{ route('admin.peer.schools.index') }}" class="admin-btn admin-btn--outline">Cancel</a>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection
