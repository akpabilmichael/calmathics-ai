@extends('layouts.admin')

@section('title', 'TiME Partner Logos')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME programme</div>
            <h1 class="admin-title">Partner logos</h1>
            <p class="admin-subtitle">Upload partner logos once, then choose which partners appear on each school or programme report.</p>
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

    <section class="admin-card">
        <div class="admin-card-head"><h2 class="admin-card-title">Upload a partner logo</h2></div>
        <div class="admin-card-body">
            <form method="POST" action="{{ route('admin.time.partners.store') }}" enctype="multipart/form-data">
                @csrf
                <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;">
                    <div class="admin-field">
                        <label for="name">Partner name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                    </div>
                    <div class="admin-field">
                        <label for="logo">Logo file</label>
                        <input type="file" id="logo" name="logo" accept=".png,.jpg,.jpeg,.webp" required>
                    </div>
                    <div class="admin-field">
                        <label for="website_url">Website</label>
                        <input type="url" id="website_url" name="website_url" value="{{ old('website_url') }}" placeholder="https://">
                    </div>
                    <div class="admin-field">
                        <label for="sort_order">Sort order</label>
                        <input type="number" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', 0) }}">
                    </div>
                </div>
                <label class="admin-check"><input type="checkbox" name="is_active" value="1" checked> Active and available for reports</label>
                <div class="admin-actions-row">
                    <button type="submit" class="admin-btn admin-btn--primary">Upload partner logo</button>
                </div>
            </form>
            <div class="time-note" style="margin-top:12px;">PNG, JPG or WebP, up to 2 MB. SVG uploads are not accepted. A transparent PNG or a white background works best on the report cover.</div>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Partner library</h2>
            <span class="admin-muted">{{ $partners->count() }} partner(s)</span>
        </div>
        <div class="admin-card-body">
            @if($partners->isEmpty())
                <div class="admin-empty">No partner logos uploaded yet.</div>
            @else
                <div class="time-partner-grid">
                    @foreach($partners as $partner)
                        <div class="time-partner-card">
                            @if($partner->logoUrl())
                                <img src="{{ $partner->logoUrl() }}" alt="{{ $partner->name }} logo">
                            @endif
                            <strong>{{ $partner->name }}</strong>
                            <small>{{ $partner->is_active ? 'Active' : 'Inactive' }} · Order {{ $partner->sort_order }}</small>

                            <details style="margin-top:10px;">
                                <summary style="cursor:pointer;color:var(--blue-600);font-size:11.5px;font-weight:800;">Edit</summary>
                                <form method="POST" action="{{ route('admin.time.partners.update', $partner) }}" enctype="multipart/form-data" style="margin-top:9px;">
                                    @csrf
                                    <div class="admin-field" style="margin-bottom:7px;">
                                        <label for="partner_name_{{ $partner->id }}">Name</label>
                                        <input type="text" id="partner_name_{{ $partner->id }}" name="name" value="{{ $partner->name }}" required>
                                    </div>
                                    <div class="admin-field" style="margin-bottom:7px;">
                                        <label for="partner_logo_{{ $partner->id }}">Replace logo</label>
                                        <input type="file" id="partner_logo_{{ $partner->id }}" name="logo" accept=".png,.jpg,.jpeg,.webp">
                                    </div>
                                    <div class="admin-field" style="margin-bottom:7px;">
                                        <label for="partner_website_{{ $partner->id }}">Website</label>
                                        <input type="url" id="partner_website_{{ $partner->id }}" name="website_url" value="{{ $partner->website_url }}">
                                    </div>
                                    <div class="admin-field" style="margin-bottom:7px;">
                                        <label for="partner_sort_{{ $partner->id }}">Sort order</label>
                                        <input type="number" id="partner_sort_{{ $partner->id }}" name="sort_order" min="0" value="{{ $partner->sort_order }}">
                                    </div>
                                    <label class="admin-check" style="padding-top:0;"><input type="checkbox" name="is_active" value="1" @checked($partner->is_active)> Active</label>
                                    <button type="submit" class="admin-btn admin-btn--outline admin-btn--small" style="margin-top:8px;">Save</button>
                                </form>

                                <form method="POST" action="{{ route('admin.time.partners.destroy', $partner) }}" style="margin-top:7px;" onsubmit="return confirm('Remove this partner logo?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-btn admin-btn--danger admin-btn--small">Delete</button>
                                </form>
                            </details>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
