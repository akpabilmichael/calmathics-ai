@extends('layouts.admin')

@section('title', 'Create TiME Report')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME programme</div>
            <h1 class="admin-title">Create report</h1>
            <p class="admin-subtitle">Choose the report scope and partners. After saving, generate a frozen data snapshot before adding interpretations.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.reports.index') }}" class="admin-btn admin-btn--outline">Back to reports</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if($errors->any())
        <div class="admin-alert admin-alert--danger">Please check the form. Some required fields are missing.</div>
    @endif

    <form method="POST" action="{{ route('admin.time.reports.store') }}">
        @csrf
        @include('admin.time.reports.partials.form')

        <div class="admin-actions-row">
            <button type="submit" class="admin-btn admin-btn--primary">Create report</button>
            <a href="{{ route('admin.time.reports.index') }}" class="admin-btn admin-btn--outline">Cancel</a>
        </div>
    </form>
</div>
@endsection
