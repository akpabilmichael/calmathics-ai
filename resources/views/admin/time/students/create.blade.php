@extends('layouts.admin')

@section('title', 'Add Student Response')

@php
    $assessment = new \App\Models\Time\TimeStudentAssessment();
@endphp

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME programme</div>
            <h1 class="admin-title">Add student response</h1>
            <p class="admin-subtitle">Enter one completed paper questionnaire. A unique anonymous response code is generated on save.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.students.index') }}" class="admin-btn admin-btn--outline">Back to responses</a>
            <a href="{{ route('admin.time.students.import') }}" class="admin-btn admin-btn--gold">Bulk import instead</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if($errors->any())
        <div class="admin-alert admin-alert--danger">Please check the form. Some fields need attention.</div>
    @endif

    <form method="POST" action="{{ route('admin.time.students.store') }}">
        @csrf

        @include('admin.time.students.partials.form')

        <div class="admin-actions-row">
            <button type="submit" name="action" value="save" class="admin-btn admin-btn--primary">Save response</button>
            <button type="submit" name="action" value="add_another" class="admin-btn admin-btn--gold">Save and add another</button>
            <a href="{{ route('admin.time.students.index') }}" class="admin-btn admin-btn--outline">Cancel</a>
        </div>
    </form>
</div>
@endsection
