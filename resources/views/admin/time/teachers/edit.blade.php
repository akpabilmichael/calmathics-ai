@extends('layouts.admin')

@section('title', 'Edit Teacher Response')

@php
    $pre = $participant->preAssessment;
    $post = $participant->postAssessment;
    $preModels = old('pre_calculator_models', $pre?->calculator_models ?? []);
@endphp

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Teacher assessment</div>
            <h1 class="admin-title">Edit {{ $participant->participant_code }}</h1>
            <p class="admin-subtitle">{{ $participant->school?->name ?? '—' }} · {{ $participant->training?->title ?? 'No training session linked' }}</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.teachers.show', $participant) }}" class="admin-btn admin-btn--outline">Back to response</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if($errors->any())
        <div class="admin-alert admin-alert--danger">
            <strong>An important question has not been answered.</strong>
            <ul style="margin:8px 0 0;padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.time.teachers.update', $participant) }}">
        @csrf
        @method('PUT')

        <section class="admin-card">
            <div class="admin-card-head"><h2 class="admin-card-title">Teacher information</h2></div>
            <div class="admin-card-body">
                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">
                    <div class="admin-field">
                        <label for="sex">Sex</label>
                        <select id="sex" name="sex" required>
                            @foreach($teacher['sex'] as $key => $label)
                                <option value="{{ $key }}" @selected(old('sex', $participant->sex) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="admin-field">
                        <label for="experience_band">Years of Mathematics teaching experience</label>
                        <select id="experience_band" name="experience_band" required>
                            @foreach($teacher['experience_bands'] as $key => $label)
                                <option value="{{ $key }}" @selected(old('experience_band', $participant->experience_band) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="admin-field">
                    <label for="previous_training">Previous in-service training on scientific calculator use</label>
                    <select id="previous_training" name="previous_training" required>
                        <option value="1" @selected((string) old('previous_training', $participant->previous_training === null ? '' : (int) $participant->previous_training) === '1')>Yes</option>
                        <option value="0" @selected((string) old('previous_training', $participant->previous_training === null ? '' : (int) $participant->previous_training) === '0')>No</option>
                    </select>
                </div>

                <div class="admin-field">
                    <label for="previous_training_details">If yes, provide details</label>
                    <textarea id="previous_training_details" name="previous_training_details" rows="2" style="width:100%;padding:10px 12px;border:1px solid #CFD8E8;border-radius:9px;background:#FBFCFE;font:inherit;font-size:13.5px;">{{ old('previous_training_details', $participant->previous_training_details) }}</textarea>
                </div>
            </div>
        </section>

        @if($pre)
            <section class="admin-card">
                <div class="admin-card-head">
                    <h2 class="admin-card-title">Pre-training questionnaire</h2>
                    <span class="admin-muted">Submitted {{ $pre->submitted_at?->format('j M Y, g:ia') ?? '—' }}</span>
                </div>
                <div class="admin-card-body">
                    <div class="admin-field">
                        <label>Calculator models used</label>
                        <div class="time-options time-options--2">
                            @foreach($calculatorModels as $key => $label)
                                <label class="time-option">
                                    <input type="checkbox" name="pre_calculator_models[]" value="{{ $key }}" @checked(in_array($key, $preModels, true))>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">
                        <div class="admin-field">
                            <label for="pre_student_access_band">Students with calculator access</label>
                            <select id="pre_student_access_band" name="pre_student_access_band" required>
                                @foreach($teacher['access_bands'] as $key => $label)
                                    <option value="{{ $key }}" @selected(old('pre_student_access_band', $pre->student_access_band) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="admin-field">
                            <label for="pre_wassce_contribution_band">Contribution to WASSCE performance</label>
                            <select id="pre_wassce_contribution_band" name="pre_wassce_contribution_band" required>
                                @foreach($teacher['access_bands'] as $key => $label)
                                    <option value="{{ $key }}" @selected(old('pre_wassce_contribution_band', $pre->wassce_contribution_band) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;">
                        <div class="admin-field">
                            <label for="pre_wassce_section">WASSCE section</label>
                            <select id="pre_wassce_section" name="pre_wassce_section" required>
                                @foreach($teacher['wassce_sections'] as $key => $label)
                                    <option value="{{ $key }}" @selected(old('pre_wassce_section', $pre->wassce_section) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="admin-field">
                            <label for="pre_dependence_attitude">Dependence attitude</label>
                            <select id="pre_dependence_attitude" name="pre_dependence_attitude" required>
                                @foreach($teacher['agreement_scale'] as $value => $label)
                                    <option value="{{ $value }}" @selected((int) old('pre_dependence_attitude', $pre->dependence_attitude) === (int) $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="admin-field">
                            <label for="pre_cheating_attitude">Cheating attitude</label>
                            <select id="pre_cheating_attitude" name="pre_cheating_attitude" required>
                                @foreach($teacher['agreement_scale'] as $value => $label)
                                    <option value="{{ $value }}" @selected((int) old('pre_cheating_attitude', $pre->cheating_attitude) === (int) $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="admin-field">
                        <label for="pre_textbook_awareness">CalMathics textbook awareness</label>
                        <select id="pre_textbook_awareness" name="pre_textbook_awareness" required>
                            @foreach($teacher['textbook_awareness'] as $key => $label)
                                <option value="{{ $key }}" @selected(old('pre_textbook_awareness', $pre->textbook_awareness) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="admin-mini-title">Eleven competency areas</div>
                    @include('admin.time.teachers.partials.competency-grid', [
                        'assessment' => $pre,
                        'prefix' => 'pre_',
                        'competencies' => $teacher['competencies'],
                        'scale' => $teacher['familiarity_scale'],
                    ])
                </div>
            </section>
        @endif

        @if($post)
            <section class="admin-card">
                <div class="admin-card-head">
                    <h2 class="admin-card-title">Post-training questionnaire</h2>
                    <span class="admin-muted">Submitted {{ $post->submitted_at?->format('j M Y, g:ia') ?? '—' }}</span>
                </div>
                <div class="admin-card-body">
                    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">
                        <div class="admin-field">
                            <label for="post_wassce_contribution_band">Contribution to WASSCE performance</label>
                            <select id="post_wassce_contribution_band" name="post_wassce_contribution_band" required>
                                @foreach($teacher['access_bands'] as $key => $label)
                                    <option value="{{ $key }}" @selected(old('post_wassce_contribution_band', $post->wassce_contribution_band) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="admin-field">
                            <label for="post_wassce_section">WASSCE section</label>
                            <select id="post_wassce_section" name="post_wassce_section" required>
                                @foreach($teacher['wassce_sections'] as $key => $label)
                                    <option value="{{ $key }}" @selected(old('post_wassce_section', $post->wassce_section) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">
                        <div class="admin-field">
                            <label for="post_dependence_attitude">Dependence attitude</label>
                            <select id="post_dependence_attitude" name="post_dependence_attitude" required>
                                @foreach($teacher['agreement_scale'] as $value => $label)
                                    <option value="{{ $value }}" @selected((int) old('post_dependence_attitude', $post->dependence_attitude) === (int) $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="admin-field">
                            <label for="post_cheating_attitude">Cheating attitude</label>
                            <select id="post_cheating_attitude" name="post_cheating_attitude" required>
                                @foreach($teacher['agreement_scale'] as $value => $label)
                                    <option value="{{ $value }}" @selected((int) old('post_cheating_attitude', $post->cheating_attitude) === (int) $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="admin-mini-title">Eleven competency areas</div>
                    @include('admin.time.teachers.partials.competency-grid', [
                        'assessment' => $post,
                        'prefix' => 'post_',
                        'competencies' => $teacher['competencies'],
                        'scale' => $teacher['familiarity_scale'],
                    ])

                    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin-top:14px;">
                        <div class="admin-field">
                            <label for="post_training_relevance">Relevance of the training</label>
                            <select id="post_training_relevance" name="post_training_relevance" required>
                                @foreach($teacher['training_relevance_scale'] as $value => $label)
                                    <option value="{{ $value }}" @selected((int) old('post_training_relevance', $post->training_relevance) === (int) $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="admin-field">
                            <label for="post_training_practical">Usefulness of practical demonstrations</label>
                            <select id="post_training_practical" name="post_training_practical" required>
                                @foreach($teacher['training_practical_scale'] as $value => $label)
                                    <option value="{{ $value }}" @selected((int) old('post_training_practical', $post->training_practical) === (int) $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="admin-field">
                        <label for="post_training_useful_apps">Which calculator applications were most useful? <span style="color:var(--muted);font-weight:500;">(optional)</span></label>
                        <textarea id="post_training_useful_apps" name="post_training_useful_apps" rows="2" style="width:100%;padding:10px 12px;border:1px solid #CFD8E8;border-radius:9px;background:#FBFCFE;font:inherit;font-size:13.5px;">{{ old('post_training_useful_apps', $post->training_useful_apps) }}</textarea>
                    </div>

                    <div class="admin-field">
                        <label for="post_training_support">Additional support requested <span style="color:var(--muted);font-weight:500;">(optional)</span></label>
                        <textarea id="post_training_support" name="post_training_support" rows="2" style="width:100%;padding:10px 12px;border:1px solid #CFD8E8;border-radius:9px;background:#FBFCFE;font:inherit;font-size:13.5px;">{{ old('post_training_support', $post->training_support) }}</textarea>
                    </div>
                </div>
            </section>
        @endif

        @if(! $pre && ! $post)
            <div class="admin-alert admin-alert--danger">This participant has no submitted questionnaire to edit.</div>
        @endif

        <div class="admin-actions-row">
            <button type="submit" class="admin-btn admin-btn--primary">Save changes</button>
            <a href="{{ route('admin.time.teachers.show', $participant) }}" class="admin-btn admin-btn--outline">Cancel</a>
        </div>
    </form>
</div>
@endsection
