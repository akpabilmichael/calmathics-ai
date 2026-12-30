@extends('layouts.admin')

@section('title', 'TiME Coordinators')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME programme</div>
            <h1 class="admin-title">Programme coordinators</h1>
            <p class="admin-subtitle">Coordinators can manage schools, training sessions, assessments and draft reports. Only administrators can manage partners, coordinators and finalised reports.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if(session('status'))
        <div class="admin-alert admin-alert--success">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="admin-alert admin-alert--danger">{{ $errors->first() }}</div>
    @endif

    <div class="admin-two-col">
        <section class="admin-card" style="margin-top:0;">
            <div class="admin-card-head"><h2 class="admin-card-title">Create a coordinator account</h2></div>
            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.time.coordinators.store') }}">
                    @csrf

                    <div class="admin-field">
                        <label for="name">Full name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                    </div>
                    <div class="admin-field">
                        <label for="email">Email address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    </div>
                    <div class="admin-field">
                        <label for="phone">Phone <span style="color:var(--muted);font-weight:500;">(optional)</span></label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}">
                    </div>
                    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;">
                        <div class="admin-field">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required minlength="8">
                        </div>
                        <div class="admin-field">
                            <label for="password_confirmation">Confirm password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8">
                        </div>
                    </div>

                    <button type="submit" class="admin-btn admin-btn--primary">Create coordinator</button>
                </form>

                <div class="time-note" style="margin-top:12px;">
                    Coordinators sign in through the staff login page with their email and password.
                </div>
            </div>
        </section>

        <section class="admin-card" style="margin-top:0;">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Current coordinators</h2>
                <span class="admin-muted">{{ $coordinators->count() }}</span>
            </div>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>Name</th><th>Email</th><th>Created</th><th>Actions</th></tr></thead>
                    <tbody>
                        @forelse($coordinators as $coordinator)
                            <tr>
                                <td>{{ $coordinator->name }}</td>
                                <td>{{ $coordinator->email }}</td>
                                <td>{{ $coordinator->created_at?->format('j M Y') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.time.coordinators.revoke', $coordinator) }}" onsubmit="return confirm('Revoke TiME access for this coordinator?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="admin-btn admin-btn--danger admin-btn--small">Revoke</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="admin-empty">No coordinator accounts yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection
