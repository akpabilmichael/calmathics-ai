@extends('layouts.admin')

@section('title', 'Peer Learning Settings')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Settings</div>
            <h1 class="admin-title">Platform settings</h1>
            <p class="admin-subtitle">Configure participation policy, mentor defaults, moderation thresholds and feature availability.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <div class="admin-note admin-note--gold" style="margin-bottom:20px;">
        Changes apply immediately to new onboarding and future workflows. Existing profiles are not rewritten. Review safeguarding and data-protection implications before changing age or consent rules.
    </div>

    <form method="POST" action="{{ route('admin.peer.settings.update') }}">
        @csrf
        @method('PATCH')

        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Participation and consent</h2>
            </div>
            <div class="admin-card-body">
                <div class="admin-detail-grid">
                    <div class="admin-field">
                        <label for="minimum_age">Minimum age</label>
                        <input type="number" id="minimum_age" name="minimum_age" value="{{ old('minimum_age', $values['minimum_age']) }}" min="10" max="25" required>
                        @error('minimum_age') <div class="admin-alert admin-alert--danger" style="margin:8px 0 0;padding:8px 10px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="admin-field">
                        <label for="guardian_consent_age">Guardian consent age</label>
                        <input type="number" id="guardian_consent_age" name="guardian_consent_age" value="{{ old('guardian_consent_age', $values['guardian_consent_age']) }}" min="12" max="21" required>
                        <div class="admin-muted" style="margin-top:5px;">Students below this age need guardian consent.</div>
                        @error('guardian_consent_age') <div class="admin-alert admin-alert--danger" style="margin:8px 0 0;padding:8px 10px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="admin-field">
                        <label for="conduct_policy_version">Conduct policy version</label>
                        <input type="text" id="conduct_policy_version" name="conduct_policy_version" value="{{ old('conduct_policy_version', $values['conduct_policy_version']) }}" maxlength="40" required>
                        <div class="admin-muted" style="margin-top:5px;">Stored with consent records for audit.</div>
                    </div>
                    <div class="admin-field">
                        <label for="request_expiry_days">Mentoring request expiry (days)</label>
                        <input type="number" id="request_expiry_days" name="request_expiry_days" value="{{ old('request_expiry_days', $values['request_expiry_days']) }}" min="1" max="30" required>
                        <div class="admin-muted" style="margin-top:5px;">Used when mentoring requests are enabled.</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Mentor and moderation defaults</h2>
            </div>
            <div class="admin-card-body">
                <div class="admin-detail-grid">
                    <div class="admin-field">
                        <label for="default_max_mentees">Default maximum mentees per mentor</label>
                        <input type="number" id="default_max_mentees" name="default_max_mentees" value="{{ old('default_max_mentees', $values['default_max_mentees']) }}" min="1" max="20" required>
                    </div>
                    <div class="admin-field">
                        <label for="auto_hide_report_threshold">Auto-hide after reports</label>
                        <input type="number" id="auto_hide_report_threshold" name="auto_hide_report_threshold" value="{{ old('auto_hide_report_threshold', $values['auto_hide_report_threshold']) }}" min="1" max="10" required>
                        <div class="admin-muted" style="margin-top:5px;">Used by the moderation queue in a later phase.</div>
                    </div>
                    <label class="admin-check">
                        <input type="checkbox" name="school_verification_required_for_mentors" value="1" @checked(old('school_verification_required_for_mentors', $values['school_verification_required_for_mentors']))>
                        Require verified school affiliation before mentor approval
                    </label>
                </div>
            </div>
        </section>

        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Feature availability</h2>
            </div>
            <div class="admin-card-body">
                <p class="admin-muted" style="margin-bottom:12px;">Choose which Peer Learning modules are available.</p>
                <div class="admin-two-col">
                    <label class="admin-check">
                        <input type="checkbox" name="feature_mentor_applications" value="1" @checked(old('feature_mentor_applications', $values['feature_mentor_applications']))>
                        Mentor applications and discovery
                    </label>
                    <label class="admin-check">
                        <input type="checkbox" name="feature_public_discussions" value="1" @checked(old('feature_public_discussions', $values['feature_public_discussions']))>
                        Public discussions
                    </label>
                </div>
            </div>
        </section>

        <div class="admin-actions-row">
            <button type="submit" class="admin-btn admin-btn--primary">Save settings</button>
            <a href="{{ route('admin.peer.dashboard') }}" class="admin-btn admin-btn--outline">Cancel</a>
        </div>
    </form>
</div>
@endsection
