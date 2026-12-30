@extends('layouts.admin')

@section('title', 'Edit Student Response')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME programme</div>
            <h1 class="admin-title">Edit student response</h1>
            <p class="admin-subtitle">{{ $assessment->response_code }} · {{ $assessment->school?->name }}</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.students.show', $assessment) }}" class="admin-btn admin-btn--outline">Back to response</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if($errors->any())
        <div class="admin-alert admin-alert--danger">Please check the form. Some fields need attention.</div>
    @endif

    <form method="POST" action="{{ route('admin.time.students.update', $assessment) }}">
        @csrf
        @method('PUT')

        @include('admin.time.students.partials.form', ['assessment' => $assessment])

        <div class="admin-actions-row">
            <button type="submit" class="admin-btn admin-btn--primary">Save changes</button>
            <a href="{{ route('admin.time.students.show', $assessment) }}" class="admin-btn admin-btn--outline">Cancel</a>
        </div>
    </form>
</div>
@endsection
