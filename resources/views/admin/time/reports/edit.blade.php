@extends('layouts.admin')

@section('title', 'Edit TiME Report')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME programme</div>
            <h1 class="admin-title">Edit report settings</h1>
            <p class="admin-subtitle">{{ $report->title }}</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.reports.show', $report) }}" class="admin-btn admin-btn--outline">Back to report</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if($errors->any())
        <div class="admin-alert admin-alert--danger">Please check the form. Some required fields are missing.</div>
    @endif

    <div class="time-note time-note--gold" style="margin-bottom:16px;">
        Saving changes resets the data snapshot, AI interpretation and generated files. Generate a fresh snapshot afterwards.
    </div>

    <form method="POST" action="{{ route('admin.time.reports.update', $report) }}">
        @csrf
        @method('PUT')
        @include('admin.time.reports.partials.form', ['report' => $report])

        <div class="admin-actions-row">
            <button type="submit" class="admin-btn admin-btn--primary">Save settings</button>
            <a href="{{ route('admin.time.reports.show', $report) }}" class="admin-btn admin-btn--outline">Cancel</a>
        </div>
    </form>
</div>
@endsection
