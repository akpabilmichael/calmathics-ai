@extends('layouts.admin')

@section('title', 'Peer Learning Catalog')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Catalog</div>
            <h1 class="admin-title">Subjects, programmes and regions</h1>
            <p class="admin-subtitle">These lists drive onboarding, mentor matching and discovery. Deactivating an item hides it from new selections without deleting existing profile data.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <div class="admin-note" style="margin-bottom:20px;">
        <strong>Subject note:</strong> Peer Learning reuses the CalMathics curriculum subject table. The existing game question generator filters by curriculum levels, so adding a subject here does not create game content. Deactivating a subject only affects Peer Learning selection lists.
    </div>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Subjects</h2>
            <span class="admin-muted">{{ $subjects->count() }} subject(s)</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Slug</th>
                        <th>Active</th>
                        <th>Sort</th>
                        <th>Save</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subjects as $subject)
                        <tr>
                            <td><strong>{{ $subject->name }}</strong></td>
                            <td><span class="admin-muted">{{ $subject->slug }}</span></td>
                            <td colspan="3">
                                <form method="POST" action="{{ route('admin.peer.catalog.subjects.update', $subject) }}" class="admin-inline-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="name" value="{{ $subject->name }}">
                                    <label class="admin-check">
                                        <input type="checkbox" name="is_active" value="1" @checked($subject->is_active)>
                                        Active
                                    </label>
                                    <div class="admin-field" style="max-width:110px;">
                                        <label for="subject_sort_{{ $subject->id }}">Sort order</label>
                                        <input type="number" id="subject_sort_{{ $subject->id }}" name="sort_order" value="{{ $subject->sort_order }}" min="0" max="999">
                                    </div>
                                    <button type="submit" class="admin-btn admin-btn--outline admin-btn--small">Save</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="admin-card-body">
            <div class="admin-mini-title">Add a subject</div>
            <form method="POST" action="{{ route('admin.peer.catalog.subjects.store') }}" class="admin-inline-form">
                @csrf
                <div class="admin-field">
                    <label for="subject_name">Name</label>
                    <input type="text" id="subject_name" name="name" value="{{ old('name') }}" maxlength="100" required>
                </div>
                <div class="admin-field">
                    <label for="subject_slug">Slug</label>
                    <input type="text" id="subject_slug" name="slug" value="{{ old('slug') }}" maxlength="100" required placeholder="e.g. additional_mathematics">
                </div>
                <label class="admin-check">
                    <input type="checkbox" name="is_active" value="1" checked>
                    Active
                </label>
                <div class="admin-field" style="max-width:110px;">
                    <label for="subject_sort">Sort</label>
                    <input type="number" id="subject_sort" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" max="999">
                </div>
                <button type="submit" class="admin-btn admin-btn--primary admin-btn--small">Add subject</button>
            </form>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Academic programmes</h2>
            <span class="admin-muted">{{ $programmes->count() }} programme(s)</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Programme</th>
                        <th>Slug</th>
                        <th>Active</th>
                        <th>Sort</th>
                        <th>Save</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($programmes as $programme)
                        <tr>
                            <td><strong>{{ $programme->name }}</strong></td>
                            <td><span class="admin-muted">{{ $programme->slug }}</span></td>
                            <td colspan="3">
                                <form method="POST" action="{{ route('admin.peer.catalog.programmes.update', $programme) }}" class="admin-inline-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="name" value="{{ $programme->name }}">
                                    <label class="admin-check">
                                        <input type="checkbox" name="is_active" value="1" @checked($programme->is_active)>
                                        Active
                                    </label>
                                    <div class="admin-field" style="max-width:110px;">
                                        <label for="programme_sort_{{ $programme->id }}">Sort order</label>
                                        <input type="number" id="programme_sort_{{ $programme->id }}" name="sort_order" value="{{ $programme->sort_order }}" min="0" max="999">
                                    </div>
                                    <button type="submit" class="admin-btn admin-btn--outline admin-btn--small">Save</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="admin-card-body">
            <div class="admin-mini-title">Add a programme</div>
            <form method="POST" action="{{ route('admin.peer.catalog.programmes.store') }}" class="admin-inline-form">
                @csrf
                <div class="admin-field">
                    <label for="programme_name">Name</label>
                    <input type="text" id="programme_name" name="name" value="{{ old('name') }}" maxlength="100" required>
                </div>
                <div class="admin-field">
                    <label for="programme_slug">Slug</label>
                    <input type="text" id="programme_slug" name="slug" value="{{ old('slug') }}" maxlength="100" required placeholder="e.g. general_science">
                </div>
                <label class="admin-check">
                    <input type="checkbox" name="is_active" value="1" checked>
                    Active
                </label>
                <div class="admin-field" style="max-width:110px;">
                    <label for="programme_sort">Sort</label>
                    <input type="number" id="programme_sort" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" max="999">
                </div>
                <button type="submit" class="admin-btn admin-btn--primary admin-btn--small">Add programme</button>
            </form>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Regions</h2>
            <span class="admin-muted">{{ $regions->count() }} region(s)</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Region</th>
                        <th>Code</th>
                        <th>Active</th>
                        <th>Sort</th>
                        <th>Save</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($regions as $region)
                        <tr>
                            <td><strong>{{ $region->name }}</strong></td>
                            <td><span class="admin-muted">{{ $region->code }}</span></td>
                            <td colspan="3">
                                <form method="POST" action="{{ route('admin.peer.catalog.regions.update', $region) }}" class="admin-inline-form">
                                    @csrf
                                    @method('PATCH')
                                    <label class="admin-check">
                                        <input type="checkbox" name="is_active" value="1" @checked($region->is_active)>
                                        Active
                                    </label>
                                    <div class="admin-field" style="max-width:110px;">
                                        <label for="region_sort_{{ $region->id }}">Sort order</label>
                                        <input type="number" id="region_sort_{{ $region->id }}" name="sort_order" value="{{ $region->sort_order }}" min="0" max="999">
                                    </div>
                                    <button type="submit" class="admin-btn admin-btn--outline admin-btn--small">Save</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
