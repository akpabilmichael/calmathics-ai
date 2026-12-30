@extends('layouts.admin')

@section('title', 'Teacher Assessment '.$participant->participant_code)

@php
    $pre = $participant->preAssessment;
    $post = $participant->postAssessment;
    $agreement = $teacher['agreement_scale'];
    $familiarity = $teacher['familiarity_scale'];
@endphp

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Teacher assessment</div>
            <h1 class="admin-title">{{ $participant->participant_code }}</h1>
            <p class="admin-subtitle">{{ $participant->school?->name ?? '—' }} · {{ $participant->training?->title ?? 'No training session linked' }}</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.teachers.index', ['school' => $participant->school_id]) }}" class="admin-btn admin-btn--outline">Back to responses</a>
            <a href="{{ route('admin.time.teachers.edit', $participant) }}" class="admin-btn admin-btn--primary">Edit response</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-label">Match status</div>
            <div class="admin-stat-value" style="font-size:20px;">{{ $participant->matchLabel() }}</div>
            <div class="admin-stat-note">{{ $participant->isMatched() ? 'Pre and post linked by code' : 'Not a matched pair' }}</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Pre-training</div>
            <div class="admin-stat-value">{{ $pre?->submitted_at?->format('j M') ?? '—' }}</div>
            <div class="admin-stat-note">{{ $pre?->submitted_at?->format('Y, g:ia') ?? 'Not submitted' }}</div>
        </div>
        <div class="admin-stat admin-stat--gold">
            <div class="admin-stat-label">Post-training</div>
            <div class="admin-stat-value admin-stat-value--gold">{{ $post?->submitted_at?->format('j M') ?? '—' }}</div>
            <div class="admin-stat-note">{{ $post?->submitted_at?->format('Y, g:ia') ?? 'Not submitted' }}</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Sex / experience</div>
            <div class="admin-stat-value" style="font-size:18px;">{{ $teacher['sex'][$participant->sex] ?? '—' }}</div>
            <div class="admin-stat-note">{{ $teacher['experience_bands'][$participant->experience_band] ?? '—' }}</div>
        </div>
    </div>

    <section class="admin-card">
        <div class="admin-card-head"><h2 class="admin-card-title">Teacher information and calculator use</h2></div>
        <div class="admin-card-body">
            <div class="admin-detail-grid">
                <div class="admin-detail"><div class="admin-detail-label">School</div><div class="admin-detail-value">{{ $participant->school?->name ?? '—' }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">District / region</div><div class="admin-detail-value">{{ $participant->school?->locationLabel() ?: '—' }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">Previous calculator training</div><div class="admin-detail-value">{{ $participant->previous_training === null ? '—' : ($participant->previous_training ? 'Yes' : 'No') }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">Previous training details</div><div class="admin-detail-value">{{ $participant->previous_training_details ?: '—' }}</div></div>
            </div>

            @if($pre)
                <div style="margin-top:16px;">
                    <div class="admin-mini-title">Calculator models used</div>
                    <div style="display:flex;flex-wrap:wrap;gap:6px;">
                        @forelse(($pre->calculator_models ?? []) as $model)
                            <span class="admin-badge admin-badge--info">{{ $calculatorModels[$model] ?? $model }}</span>
                        @empty
                            <span class="admin-muted">No models recorded.</span>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Eleven competency areas</h2>
            <span class="admin-muted">Self-reported familiarity (1–5)</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Competency area</th>
                        <th>Pre</th>
                        <th>Post</th>
                        <th>Change</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teacher['competencies'] as $number => $competency)
                        @php
                            $before = $pre?->{$competency['key']};
                            $after = $post?->{$competency['key']};
                            $delta = ($before !== null && $after !== null) ? ((int) $after - (int) $before) : null;
                        @endphp
                        <tr>
                            <td>{{ $number }}</td>
                            <td>{{ $competency['label'] }}</td>
                            <td>{{ $before !== null ? $before.' — '.$familiarity[(int) $before] : '—' }}</td>
                            <td>{{ $after !== null ? $after.' — '.$familiarity[(int) $after] : '—' }}</td>
                            <td>
                                @if($delta === null)
                                    <span class="admin-muted">—</span>
                                @elseif($delta > 0)
                                    <span class="admin-badge admin-badge--success">+{{ $delta }}</span>
                                @elseif($delta < 0)
                                    <span class="admin-badge admin-badge--danger">{{ $delta }}</span>
                                @else
                                    <span class="admin-badge admin-badge--neutral">0</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="admin-two-col">
        <section class="admin-card" style="margin-top:0;">
            <div class="admin-card-head"><h2 class="admin-card-title">Pre-training perceptions</h2></div>
            <div class="admin-card-body">
                @if($pre)
                    <div class="admin-detail-grid">
                        <div class="admin-detail"><div class="admin-detail-label">Students with calculator access</div><div class="admin-detail-value">{{ $teacher['access_bands'][$pre->student_access_band] ?? '—' }}</div></div>
                        <div class="admin-detail"><div class="admin-detail-label">Contribution to WASSCE</div><div class="admin-detail-value">{{ $teacher['access_bands'][$pre->wassce_contribution_band] ?? '—' }}</div></div>
                        <div class="admin-detail"><div class="admin-detail-label">WASSCE section</div><div class="admin-detail-value">{{ $teacher['wassce_sections'][$pre->wassce_section] ?? '—' }}</div></div>
                        <div class="admin-detail"><div class="admin-detail-label">Textbook awareness</div><div class="admin-detail-value">{{ $teacher['textbook_awareness'][$pre->textbook_awareness] ?? '—' }}</div></div>
                        <div class="admin-detail"><div class="admin-detail-label">Dependence attitude</div><div class="admin-detail-value">{{ $agreement[$pre->dependence_attitude] ?? '—' }}</div></div>
                        <div class="admin-detail"><div class="admin-detail-label">Cheating attitude</div><div class="admin-detail-value">{{ $agreement[$pre->cheating_attitude] ?? '—' }}</div></div>
                    </div>
                @else
                    <p class="admin-muted">No pre-training questionnaire.</p>
                @endif
            </div>
        </section>

        <section class="admin-card" style="margin-top:0;">
            <div class="admin-card-head"><h2 class="admin-card-title">Post-training evaluation</h2></div>
            <div class="admin-card-body">
                @if($post)
                    <div class="admin-detail-grid">
                        <div class="admin-detail"><div class="admin-detail-label">Contribution to WASSCE</div><div class="admin-detail-value">{{ $teacher['access_bands'][$post->wassce_contribution_band] ?? '—' }}</div></div>
                        <div class="admin-detail"><div class="admin-detail-label">WASSCE section</div><div class="admin-detail-value">{{ $teacher['wassce_sections'][$post->wassce_section] ?? '—' }}</div></div>
                        <div class="admin-detail"><div class="admin-detail-label">Training relevance</div><div class="admin-detail-value">{{ $teacher['training_relevance_scale'][$post->training_relevance] ?? '—' }}</div></div>
                        <div class="admin-detail"><div class="admin-detail-label">Practical demonstrations</div><div class="admin-detail-value">{{ $teacher['training_practical_scale'][$post->training_practical] ?? '—' }}</div></div>
                        <div class="admin-detail"><div class="admin-detail-label">Dependence attitude</div><div class="admin-detail-value">{{ $agreement[$post->dependence_attitude] ?? '—' }}</div></div>
                        <div class="admin-detail"><div class="admin-detail-label">Cheating attitude</div><div class="admin-detail-value">{{ $agreement[$post->cheating_attitude] ?? '—' }}</div></div>
                    </div>

                    <div style="margin-top:14px;">
                        <div class="admin-mini-title">Most useful calculator applications</div>
                        <p style="font-size:13px;">{{ $post->training_useful_apps ?: '—' }}</p>
                        <div class="admin-mini-title" style="margin-top:12px;">Additional support requested</div>
                        <p style="font-size:13px;">{{ $post->training_support ?: '—' }}</p>
                    </div>
                @else
                    <p class="admin-muted">No post-training questionnaire.</p>
                @endif
            </div>
        </section>
    </div>
</div>
@endsection
