@php
    $isMentor = $viewer->mentor_status === \App\Enums\Peer\MentorStatus::Approved;
    $subjectId = $filters['subject_id'] ?? '';
@endphp

<x-peer-layout
    title="Find a Mentor"
    description="Search approved peer mentors across schools by subject, level, region and availability."
    active="mentors"
>
    <x-slot name="actions">
        <a href="{{ route('peer.mentoring.index') }}" class="peer-btn peer-btn--outline peer-btn--small">My mentoring</a>
        @if(! $isMentor)
            <a href="{{ route('peer.mentor.apply') }}" class="peer-btn peer-btn--gold peer-btn--small">Become a mentor</a>
        @endif
    </x-slot>

    <div class="peer-note" style="margin-bottom:16px;">
        <strong>Cross-school learning is encouraged.</strong> Results prioritise mentors from other schools, but you can still view mentors from your own school. All mentors are approved by CalMathics in the subjects shown.
    </div>

    <section class="peer-card">
        <div class="peer-card-head">
            <div>
                <h2 class="peer-card-title">Filter mentors</h2>
                <p class="peer-card-sub">{{ $selectedSubject?->name ? 'Showing mentors for '.$selectedSubject->name : 'Showing approved mentors across subjects' }}</p>
            </div>
            <span class="peer-muted">{{ $mentors->total() }} mentor(s)</span>
        </div>
        <div class="peer-card-body">
            <form method="GET" action="{{ route('peer.mentors.index') }}">
                <div class="peer-form-grid peer-form-grid--3">
                    <div class="peer-field">
                        <label for="subject_id">Subject</label>
                        <select id="subject_id" name="subject_id">
                            <option value="">All approved subjects</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" @selected((string) $subjectId === (string) $subject->id)>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="peer-field">
                        <label for="region_id">Region</label>
                        <select id="region_id" name="region_id">
                            <option value="">All regions</option>
                            @foreach($regions as $region)
                                <option value="{{ $region->id }}" @selected((string) ($filters['region_id'] ?? '') === (string) $region->id)>{{ $region->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="peer-field">
                        <label for="school_id">School</label>
                        <select id="school_id" name="school_id">
                            <option value="">All schools</option>
                            @foreach($schools as $school)
                                <option value="{{ $school->id }}" @selected((string) ($filters['school_id'] ?? '') === (string) $school->id)>{{ $school->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="peer-field">
                        <label for="programme_id">Programme</label>
                        <select id="programme_id" name="programme_id">
                            <option value="">All programmes</option>
                            @foreach($programmes as $programme)
                                <option value="{{ $programme->id }}" @selected((string) ($filters['programme_id'] ?? '') === (string) $programme->id)>{{ $programme->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="peer-field">
                        <label for="shs_level">SHS level</label>
                        <select id="shs_level" name="shs_level">
                            <option value="">Any level</option>
                            @foreach(\App\Enums\Peer\ShsLevel::cases() as $level)
                                <option value="{{ $level->value }}" @selected(($filters['shs_level'] ?? '') === $level->value)>{{ $level->label() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="peer-field">
                        <label for="search">Search</label>
                        <input type="text" id="search" name="search" value="{{ $filters['search'] ?? '' }}" maxlength="100" placeholder="Name, handle or school">
                    </div>

                    <div class="peer-field">
                        <label for="day">Available day</label>
                        <select id="day" name="day">
                            <option value="">Any day</option>
                            @foreach(config('peer.availability.days') as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['day'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="peer-field">
                        <label for="time">Available time</label>
                        <select id="time" name="time">
                            <option value="">Any time</option>
                            @foreach(config('peer.availability.times') as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['time'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="peer-field" style="align-content:end;">
                        <label class="peer-check" for="cross_school">
                            <input type="checkbox" id="cross_school" name="cross_school" value="1" @checked($filters['cross_school'] ?? false)>
                            <span>Only mentors from other schools</span>
                        </label>
                    </div>
                </div>

                <div class="peer-form-actions">
                    <button type="submit" class="peer-btn peer-btn--primary">Find mentors</button>
                    <a href="{{ route('peer.mentors.index') }}" class="peer-btn peer-btn--quiet">Reset filters</a>
                </div>
            </form>
        </div>
    </section>

    @if(! $canRequest)
        <div class="peer-alert peer-alert--info">
            Teacher supporter accounts can browse the mentor directory but cannot send mentoring requests.
        </div>
    @endif

    @if($mentors->isEmpty())
        <section class="peer-card">
            <div class="peer-card-body">
                <div class="peer-empty">
                    <strong>No mentors match those filters</strong>
                    Try a different subject, remove the cross-school filter, or check back as more mentors are approved.
                    <div style="margin-top:12px;">
                        <a href="{{ route('peer.mentors.index') }}" class="peer-btn peer-btn--outline peer-btn--small">Clear filters</a>
                    </div>
                </div>
            </div>
        </section>
    @else
        <div class="peer-grid peer-grid--2">
            @foreach($mentors as $mentor)
                @php
                    $mentorSubjects = $mentor->mentorSubjects->map(fn ($item) => $item->subject?->name)->filter();
                    $sameSchool = $viewer->school_id && $mentor->school_id && (int) $viewer->school_id === (int) $mentor->school_id;
                @endphp

                <article class="peer-card">
                    <div class="peer-card-body">
                        <div class="peer-profile-head">
                            <span class="peer-avatar-large" aria-hidden="true">{{ $mentor->initials }}</span>
                            <div style="min-width:0;">
                                <h2 style="font-size:17px;">{{ $mentor->display_name }}</h2>
                                <div class="peer-profile-handle">&#64;{{ $mentor->handle }}</div>
                                <div class="peer-rating" style="margin-top:5px;">
                                    @if($mentor->rating_count > 0)
                                        <span class="peer-stars">★★★★★</span>
                                        <span>{{ number_format((float) $mentor->rating_avg, 1) }} ({{ $mentor->rating_count }})</span>
                                    @else
                                        <span>New mentor</span>
                                    @endif
                                </div>
                            </div>
                            <span class="peer-pill peer-pill--gold" style="margin-left:auto;">Match {{ $mentor->match_score }}</span>
                        </div>

                        <div class="peer-tag-row" style="margin-top:12px;">
                            @foreach($mentorSubjects as $subjectName)
                                <span class="peer-tag">{{ $subjectName }}</span>
                            @endforeach
                            @if($sameSchool)
                                <span class="peer-pill">Same school</span>
                            @endif
                            @if($mentor->school_verification_status->isVerified())
                                <span class="peer-pill peer-pill--success">School verified</span>
                            @endif
                        </div>

                        <dl class="peer-kv" style="margin-top:12px;">
                            <div class="peer-kv-row">
                                <dt>School</dt>
                                <dd>{{ $mentor->school?->name ?? 'Not linked' }}</dd>
                            </div>
                            <div class="peer-kv-row">
                                <dt>Region</dt>
                                <dd>{{ $mentor->region?->name ?? '—' }}</dd>
                            </div>
                            <div class="peer-kv-row">
                                <dt>Level</dt>
                                <dd>{{ $mentor->shs_level?->label() ?? '—' }}</dd>
                            </div>
                            <div class="peer-kv-row">
                                <dt>Sessions completed</dt>
                                <dd>{{ $mentor->sessions_completed }}</dd>
                            </div>
                        </dl>

                        @if($mentor->availabilitySlots->isNotEmpty())
                            <div class="peer-tag-row" style="margin-top:10px;">
                                @foreach($mentor->availabilitySlots->take(3) as $slot)
                                    <span class="peer-pill">{{ substr($slot->dayLabel(), 0, 3) }} {{ $slot->timeLabel() }}</span>
                                @endforeach
                            </div>
                        @endif

                        <div class="peer-form-actions">
                            <a href="{{ route('peer.mentors.show', $mentor->handle) }}" class="peer-btn peer-btn--primary peer-btn--small">View profile</a>
                            @if($mentor->active_mentees_count >= $mentor->max_mentees)
                                <span class="peer-pill peer-pill--warning">At mentee limit</span>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{ $mentors->links('peer.partials.pagination') }}
    @endif
</x-peer-layout>
