@extends('layouts.admin')

@section('title', 'TiME Report')

@php
    $snapshot = $report->data_snapshot ?? [];
    $overview = $snapshot['overview'] ?? [];
    $teacher = $snapshot['teacher'] ?? [];
    $student = $snapshot['student'] ?? [];
    $comparison = $teacher['comparison'] ?? [];
    $monitoring = $snapshot['monitoring'] ?? [];
    $sectionLabels = [
        'executive_summary' => 'Executive summary',
        'teacher_findings' => 'Teacher findings',
        'student_findings' => 'Student findings',
        'comparison' => 'Matched pre/post comparison',
        'implementation' => 'Implementation monitoring',
        'conclusion' => 'Conclusion',
    ];
@endphp

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME report</div>
            <h1 class="admin-title">{{ $report->title }}</h1>
            <p class="admin-subtitle">
                {{ $report->typeLabel() }} · {{ $report->styleLabel() }}
                @if($report->school) · {{ $report->school->name }} ({{ $report->school->locationLabel() }}) @endif
                · {{ $report->periodLabel() }}
            </p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.reports.index') }}" class="admin-btn admin-btn--outline">Back to reports</a>
            @if(! $report->isFinalised())
                <a href="{{ route('admin.time.reports.edit', $report) }}" class="admin-btn admin-btn--outline">Edit settings</a>
            @endif
            @if($report->data_snapshot)
                <a href="{{ route('admin.time.reports.preview', $report) }}" target="_blank" rel="noopener" class="admin-btn admin-btn--primary">Preview report</a>
            @endif
            <form method="POST" action="{{ route('admin.time.reports.destroy', $report) }}" onsubmit="return confirm('Delete this report and its generated PDF/DOCX files? This cannot be undone.');" style="margin:0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="admin-btn admin-btn--danger">Delete report</button>
            </form>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if(session('status'))
        <div class="admin-alert admin-alert--success">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="admin-alert admin-alert--danger">{{ $errors->first() }}</div>
    @endif

    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-label">Report status</div>
            <div class="admin-stat-value" style="font-size:20px;">{{ $report->statusLabel() }}</div>
            <div class="admin-stat-note">{{ $report->finalised_at?->format('j M Y, g:ia') ?? 'Not finalised' }}</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">AI interpretation</div>
            <div class="admin-stat-value" style="font-size:20px;">{{ ucfirst(str_replace('_', ' ', $report->ai_status)) }}</div>
            <div class="admin-stat-note">{{ $report->ai_generated_at?->format('j M Y, g:ia') ?? 'Not generated' }}</div>
        </div>
        <div class="admin-stat admin-stat--gold">
            <div class="admin-stat-label">Teachers reached</div>
            <div class="admin-stat-value admin-stat-value--gold">{{ number_format($overview['teachers'] ?? 0) }}</div>
            <div class="admin-stat-note">{{ number_format($overview['matched'] ?? 0) }} matched pairs</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Students assessed</div>
            <div class="admin-stat-value">{{ number_format($overview['students'] ?? 0) }}</div>
            <div class="admin-stat-note">{{ number_format($overview['student_batches'] ?? 0) }} sample batches</div>
        </div>
    </div>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Report workflow</h2>
            <span class="admin-muted">Laravel calculates the statistics; AI explains them.</span>
        </div>
        <div class="admin-card-body">
            <div class="time-report-actions">
                <form method="POST" action="{{ route('admin.time.reports.snapshot', $report) }}">
                    @csrf
                    <button type="submit" class="time-report-action" style="width:100%;text-align:left;cursor:pointer;border:1px solid var(--line);" @disabled($report->isFinalised())>
                        <strong>1. {{ $report->data_snapshot ? 'Refresh' : 'Generate' }} data snapshot</strong>
                        <span>Freezes the verified counts, percentages, averages and matched comparisons.</span>
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.time.reports.ai', $report) }}">
                    @csrf
                    <button type="submit" class="time-report-action" style="width:100%;text-align:left;cursor:pointer;border:1px solid var(--line);" @disabled($report->isFinalised() || ! $report->data_snapshot)>
                        <strong>2. Generate AI interpretation</strong>
                        <span>Uses the existing CalMathics Anthropic integration to explain the verified figures.</span>
                    </button>
                </form>

                @if($report->data_snapshot)
                    <a href="{{ route('admin.time.reports.preview', $report) }}" target="_blank" rel="noopener" class="time-report-action">
                        <strong>3. Preview report</strong>
                        <span>Review the cover, tables, charts and interpretation before finalising.</span>
                    </a>

                    <a href="{{ route('admin.time.reports.pdf', $report) }}" class="time-report-action time-report-action--pdf">
                        <strong>Download PDF</strong>
                        <span>CalMathics blue and gold A4 report with page numbers.</span>
                    </a>

                    <a href="{{ route('admin.time.reports.docx', $report) }}" class="time-report-action time-report-action--docx">
                        <strong>Download DOCX</strong>
                        <span>Editable Word report with the same sections and charts.</span>
                    </a>
                @endif

                @if(! $report->isFinalised())
                    <form method="POST" action="{{ route('admin.time.reports.finalise', $report) }}" onsubmit="return confirm('Finalise this report and lock editing?');">
                        @csrf
                        <button type="submit" class="time-report-action" style="width:100%;text-align:left;cursor:pointer;border:1px solid var(--line);" @disabled(! $report->data_snapshot || empty($aiSections))>
                            <strong>Finalise report</strong>
                            <span>{{ empty($aiSections) ? 'Generate or add the interpretation first.' : 'Locks the interpretation and marks the report as approved.' }}</span>
                        </button>
                    </form>
                @endif
            </div>

            @if($report->status === 'finalised')
                <div class="time-note time-note--gold" style="margin-top:14px;">
                    This report is finalised and locked. The preview and downloads remain available.
                </div>
            @endif
        </div>
    </section>

    @if($report->data_snapshot)
        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Verified figures in this snapshot</h2>
                <span class="admin-muted">Generated {{ $report->updated_at?->format('j M Y, g:ia') }}</span>
            </div>
            <div class="admin-card-body">
                <div class="time-mini-stats">
                    <div class="time-mini-stat"><small>Schools</small><strong>{{ number_format($overview['schools'] ?? 0) }}</strong></div>
                    <div class="time-mini-stat"><small>Teachers</small><strong>{{ number_format($overview['teachers'] ?? 0) }}</strong></div>
                    <div class="time-mini-stat"><small>Pre-training</small><strong>{{ number_format($overview['pre'] ?? 0) }}</strong></div>
                    <div class="time-mini-stat"><small>Post-training</small><strong>{{ number_format($overview['post'] ?? 0) }}</strong></div>
                    <div class="time-mini-stat"><small>Matched</small><strong>{{ number_format($overview['matched'] ?? 0) }}</strong></div>
                    <div class="time-mini-stat"><small>Pre only</small><strong>{{ number_format($overview['pre_only'] ?? 0) }}</strong></div>
                    <div class="time-mini-stat"><small>Post only</small><strong>{{ number_format($overview['post_only'] ?? 0) }}</strong></div>
                    <div class="time-mini-stat"><small>Students</small><strong>{{ number_format($overview['students'] ?? 0) }}</strong></div>
                </div>

                @if(($comparison['pairs'] ?? 0) > 0)
                    <div class="time-note" style="margin-top:14px;">
                        Overall matched familiarity moved from {{ number_format((float) $comparison['overall_pre_mean'], 2) }}
                        to {{ number_format((float) $comparison['overall_post_mean'], 2) }}
                        (change {{ number_format((float) $comparison['overall_delta'], 2) }} points) across
                        {{ number_format($comparison['pairs']) }} matched teacher(s).
                    </div>
                @else
                    <div class="time-note" style="margin-top:14px;">
                        No matched pre/post pairs were found for this period. Unmatched responses are still included in the separate pre and post totals.
                    </div>
                @endif
            </div>
        </section>

        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Interpretation review</h2>
                <span class="admin-muted">Coordinators can edit AI-assisted wording before finalising.</span>
            </div>
            <div class="admin-card-body">
                @if(empty($aiSections))
                    <div class="admin-empty">No interpretation generated yet. Use step 2 above to generate AI-assisted wording, or add wording manually.</div>
                @endif

                @if($report->isFinalised())
                    @foreach($sectionLabels as $key => $label)
                        @php $section = $aiSections[$key] ?? []; @endphp
                        @if($section !== [])
                            <div class="time-ai-section" style="margin-bottom:12px;">
                                <h3>{{ $label }}</h3>
                                @if(! empty($section['key_findings']))
                                    <div class="admin-mini-title">Key findings</div>
                                    <ul style="margin:0 0 10px;padding-left:18px;font-size:12.5px;line-height:1.65;">
                                        @foreach($section['key_findings'] as $finding)<li>{{ $finding }}</li>@endforeach
                                    </ul>
                                @endif
                                @if(! empty($section['interpretation']))
                                    <div class="admin-mini-title">Interpretation</div>
                                    <p style="font-size:12.5px;line-height:1.65;">{{ $section['interpretation'] }}</p>
                                @endif
                                @if(! empty($section['implications']))
                                    <div class="admin-mini-title">Implications</div>
                                    <ul style="margin:0 0 10px;padding-left:18px;font-size:12.5px;line-height:1.65;">
                                        @foreach($section['implications'] as $item)<li>{{ $item }}</li>@endforeach
                                    </ul>
                                @endif
                                @if(! empty($section['recommendations']))
                                    <div class="admin-mini-title">Recommendations</div>
                                    <ul style="margin:0;padding-left:18px;font-size:12.5px;line-height:1.65;">
                                        @foreach($section['recommendations'] as $item)<li>{{ $item }}</li>@endforeach
                                    </ul>
                                @endif
                            </div>
                        @endif
                    @endforeach
                @else
                    <form method="POST" action="{{ route('admin.time.reports.ai.save', $report) }}">
                        @csrf
                        <div class="time-ai-editor">
                            @foreach($sectionLabels as $key => $label)
                                @php $section = $aiSections[$key] ?? []; @endphp
                                <div class="time-ai-section">
                                    <h3>{{ $label }}</h3>
                                    <div class="time-ai-field">
                                        <label for="findings_{{ $key }}">Key findings (one per line)</label>
                                        <textarea id="findings_{{ $key }}" name="sections[{{ $key }}][key_findings]">{{ implode("\n", $section['key_findings'] ?? []) }}</textarea>
                                    </div>
                                    <div class="time-ai-field">
                                        <label for="interpretation_{{ $key }}">Interpretation</label>
                                        <textarea id="interpretation_{{ $key }}" name="sections[{{ $key }}][interpretation]">{{ $section['interpretation'] ?? '' }}</textarea>
                                    </div>
                                    <div class="time-ai-field">
                                        <label for="implications_{{ $key }}">Implications (one per line)</label>
                                        <textarea id="implications_{{ $key }}" name="sections[{{ $key }}][implications]">{{ implode("\n", $section['implications'] ?? []) }}</textarea>
                                    </div>
                                    <div class="time-ai-field">
                                        <label for="recommendations_{{ $key }}">Recommendations (one per line)</label>
                                        <textarea id="recommendations_{{ $key }}" name="sections[{{ $key }}][recommendations]">{{ implode("\n", $section['recommendations'] ?? []) }}</textarea>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="admin-actions-row">
                            <button type="submit" class="admin-btn admin-btn--primary">Save reviewed interpretation</button>
                        </div>
                    </form>
                @endif
            </div>
        </section>
    @else
        <section class="admin-card">
            <div class="admin-card-body">
                <div class="admin-empty">No data snapshot yet. Use step 1 above to calculate and freeze the report statistics.</div>
            </div>
        </section>
    @endif

    <section class="admin-card">
        <div class="admin-card-head"><h2 class="admin-card-title">Report information</h2></div>
        <div class="admin-card-body">
            <div class="admin-detail-grid">
                <div class="admin-detail"><div class="admin-detail-label">Type</div><div class="admin-detail-value">{{ $report->typeLabel() }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">Report style</div><div class="admin-detail-value">{{ $report->styleLabel() }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">Report basis</div><div class="admin-detail-value">{{ $report->basisLabel() }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">School</div><div class="admin-detail-value">{{ $report->school?->name ?? 'Programme-wide' }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">Period</div><div class="admin-detail-value">{{ $report->periodLabel() }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">Include teacher findings</div><div class="admin-detail-value">{{ $report->include_teachers ? 'Yes' : 'No' }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">Include student findings</div><div class="admin-detail-value">{{ $report->include_students ? 'Yes' : 'No' }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">Created by</div><div class="admin-detail-value">{{ $report->creator?->name ?? '—' }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">AI reviewed by</div><div class="admin-detail-value">{{ $report->reviewer?->name ?? '—' }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">AI model</div><div class="admin-detail-value">{{ $report->ai_model ?: '—' }}</div></div>
            </div>
        </div>
    </section>
</div>
@endsection
