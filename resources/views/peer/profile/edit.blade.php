@php
    $availability = $profile->availability_preferences ?? [];
    $selectedDays = old('availability_days', $availability['days'] ?? []);
    $selectedTimes = old('availability_times', $availability['times'] ?? []);
@endphp

<x-peer-layout
    title="Edit Profile"
    description="Keep your academic profile accurate so peers can understand what you need and what you can offer."
    active="profile"
>
    <x-slot name="actions">
        <a href="{{ route('peer.profile') }}" class="peer-btn peer-btn--outline peer-btn--small">Cancel</a>
        <a href="{{ route('peer.overview') }}" class="peer-btn peer-btn--primary peer-btn--small">Peer Learning home</a>
    </x-slot>

    <div class="peer-grid peer-grid--sidebar">
        <div class="peer-stack">
            <form method="POST" action="{{ route('peer.profile.update') }}">
                @csrf
                @method('PATCH')

                <section class="peer-card">
                    <div class="peer-card-head">
                        <div>
                            <h2 class="peer-card-title">Public profile</h2>
                            <p class="peer-card-sub">Your display name, school and academic details.</p>
                        </div>
                    </div>
                    <div class="peer-card-body">
                        <div class="peer-form-grid">
                            <div class="peer-field">
                                <label for="display_name">Display name</label>
                                <input type="text" id="display_name" name="display_name" value="{{ old('display_name', $profile->display_name) }}" maxlength="60" required class="@error('display_name') is-invalid @enderror">
                                <span class="peer-help">Shown to other students. Do not include contact details.</span>
                                @error('display_name') <span class="peer-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="peer-field">
                                <label for="handle_readonly">Handle</label>
                                <input type="text" id="handle_readonly" value="{{ $profile->handle }}" readonly disabled>
                                <span class="peer-help">Handles are stable to protect your identity. Contact CalMathics if it must change.</span>
                            </div>
                        </div>

                        <div class="peer-field">
                            <label for="bio">Short introduction <span class="peer-label-note">(optional)</span></label>
                            <textarea id="bio" name="bio" maxlength="{{ config('peer.bio_max', 500) }}" class="@error('bio') is-invalid @enderror" placeholder="What are you studying? What would you like help with? What do you enjoy explaining?">{{ old('bio', $profile->bio) }}</textarea>
                            <span class="peer-help">No phone numbers, emails, social handles or non-CalMathics links.</span>
                            @error('bio') <span class="peer-error">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </section>

                <section class="peer-card">
                    <div class="peer-card-head">
                        <div>
                            <h2 class="peer-card-title">School and level</h2>
                            <p class="peer-card-sub">Changing your school resets its verification status.</p>
                        </div>
                    </div>
                    <div class="peer-card-body">
                        <div class="peer-field">
                            <label for="school_id">School</label>
                            <select id="school_id" name="school_id" class="@error('school_id') is-invalid @enderror">
                                <option value="">Not linked</option>
                                @foreach($schools->groupBy(fn ($school) => $school->region?->name ?? 'Other regions') as $regionName => $group)
                                    <optgroup label="{{ $regionName }}">
                                        @foreach($group as $school)
                                            <option
                                                value="{{ $school->id }}"
                                                data-region-id="{{ $school->region_id }}"
                                                @selected((string) old('school_id', $profile->school_id) === (string) $school->id)
                                            >
                                                {{ $school->name }}{{ $school->district ? ' — '.$school->district : '' }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('school_id') <span class="peer-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="peer-form-grid" style="margin-top:14px;">
                            <div class="peer-field">
                                <label for="region_id">Region</label>
                                <select id="region_id" name="region_id" class="@error('region_id') is-invalid @enderror">
                                    <option value="">Select region</option>
                                    @foreach($regions as $region)
                                        <option value="{{ $region->id }}" @selected((string) old('region_id', $profile->region_id) === (string) $region->id)>{{ $region->name }}</option>
                                    @endforeach
                                </select>
                                @error('region_id') <span class="peer-error">{{ $message }}</span> @enderror
                            </div>

                            @if(! $isTeacher)
                                <div class="peer-field">
                                    <label for="shs_level">SHS level</label>
                                    <select id="shs_level" name="shs_level" required class="@error('shs_level') is-invalid @enderror">
                                        @foreach(\App\Enums\Peer\ShsLevel::cases() as $level)
                                            <option value="{{ $level->value }}" @selected(old('shs_level', $profile->shs_level?->value) === $level->value)>{{ $level->label() }}</option>
                                        @endforeach
                                    </select>
                                    @error('shs_level') <span class="peer-error">{{ $message }}</span> @enderror
                                </div>

                                <div class="peer-field peer-span-2">
                                    <label for="academic_programme_id">Academic programme</label>
                                    <select id="academic_programme_id" name="academic_programme_id" class="@error('academic_programme_id') is-invalid @enderror">
                                        <option value="">Select programme</option>
                                        @foreach($programmes as $programme)
                                            <option value="{{ $programme->id }}" @selected((string) old('academic_programme_id', $profile->academic_programme_id) === (string) $programme->id)>{{ $programme->name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="peer-help">Not required for Pre-SHS.</span>
                                    @error('academic_programme_id') <span class="peer-error">{{ $message }}</span> @enderror
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

                <section class="peer-card">
                    <div class="peer-card-head">
                        <div>
                            <h2 class="peer-card-title">Availability</h2>
                            <p class="peer-card-sub">When are you usually free to study or support a peer?</p>
                        </div>
                    </div>
                    <div class="peer-card-body">
                        <div class="peer-field">
                            <label>Days</label>
                            <div class="peer-check-grid">
                                @foreach(config('peer.availability.days') as $value => $label)
                                    <label class="peer-check">
                                        <input type="checkbox" name="availability_days[]" value="{{ $value }}" @checked(in_array($value, $selectedDays))>
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="peer-field">
                            <label>Times</label>
                            <div class="peer-check-grid">
                                @foreach(config('peer.availability.times') as $value => $label)
                                    <label class="peer-check">
                                        <input type="checkbox" name="availability_times[]" value="{{ $value }}" @checked(in_array($value, $selectedTimes))>
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="peer-form-actions">
                            <button type="submit" class="peer-btn peer-btn--primary">Save profile</button>
                            <a href="{{ route('peer.profile') }}" class="peer-btn peer-btn--quiet">Cancel</a>
                        </div>
                    </div>
                </section>
            </form>

            <form method="POST" action="{{ route('peer.profile.subjects') }}">
                @csrf
                @method('PATCH')

                <section class="peer-card">
                    <div class="peer-card-head">
                        <div>
                            <h2 class="peer-card-title">Subjects</h2>
                            <p class="peer-card-sub">Choose what you want to learn and where you need help.</p>
                        </div>
                    </div>
                    <div class="peer-card-body">
                        <div class="peer-field">
                            <label>Subjects of interest <span class="peer-label-note">(1–6)</span></label>
                            <div class="peer-subject-grid">
                                @foreach($subjects as $subject)
                                    <label class="peer-check">
                                        <input type="checkbox" name="subject_interests[]" value="{{ $subject->id }}" @checked(in_array($subject->id, old('subject_interests', $interestIds)))>
                                        <span>{{ $subject->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('subject_interests') <span class="peer-error">{{ $message }}</span> @enderror
                        </div>

                        @if(! $isTeacher)
                            <div class="peer-divider"></div>
                            <div class="peer-field">
                                <label>Subjects where you need help <span class="peer-label-note">(optional)</span></label>
                                <div class="peer-subject-grid">
                                    @foreach($subjects as $subject)
                                        <label class="peer-check">
                                            <input type="checkbox" name="learning_needs[]" value="{{ $subject->id }}" @checked(in_array($subject->id, old('learning_needs', $needIds)))>
                                            <span>{{ $subject->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="peer-form-actions">
                            <button type="submit" class="peer-btn peer-btn--primary">Save subjects</button>
                        </div>
                    </div>
                </section>
            </form>
        </div>

        <aside class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-body">
                    <div class="peer-profile-head">
                        <span class="peer-avatar-large" aria-hidden="true">{{ $profile->initials }}</span>
                        <div>
                            <h2>{{ $profile->display_name }}</h2>
                            <div class="peer-profile-handle">&#64;{{ $profile->handle }}</div>
                        </div>
                    </div>
                    <div class="peer-divider"></div>
                    <dl class="peer-kv">
                        <div class="peer-kv-row">
                            <dt>Participation</dt>
                            <dd><span class="peer-pill peer-pill--{{ $profile->participation_status->tone() }}">{{ $profile->participation_status->label() }}</span></dd>
                        </div>
                        <div class="peer-kv-row">
                            <dt>School status</dt>
                            <dd><span class="peer-pill peer-pill--{{ $profile->school_verification_status->tone() }}">{{ $profile->school_verification_status->label() }}</span></dd>
                        </div>
                        @if(! $isTeacher && $profile->date_of_birth)
                            <div class="peer-kv-row">
                                <dt>Date of birth</dt>
                                <dd>{{ $profile->date_of_birth->format('M j, Y') }}</dd>
                            </div>
                        @endif
                    </dl>
                    <p class="peer-help" style="margin-top:10px;">Date of birth and handle are locked to protect age-based safeguarding and identity. Contact CalMathics to correct them.</p>
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">School verification</h2>
                </div>
                <div class="peer-card-body">
                    <p class="peer-muted">Upload a school document from your profile page. Verification is independent of any teacher's approval.</p>
                    <a href="{{ route('peer.profile') }}#verification" class="peer-btn peer-btn--outline peer-btn--small peer-btn--block" style="margin-top:10px;">Go to verification</a>
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Privacy reminder</h2>
                </div>
                <div class="peer-card-body">
                    <p class="peer-muted">Do not add phone numbers, emails, social handles or home addresses to your profile. CalMathics blocks contact details to keep students safe.</p>
                    <a href="{{ route('peer.guidelines') }}" class="peer-btn peer-btn--quiet peer-btn--small peer-btn--block" style="margin-top:10px;">Safety &amp; conduct</a>
                </div>
            </section>
        </aside>
    </div>

    @push('scripts')
        <script>
            (function () {
                var school = document.getElementById('school_id');
                var region = document.getElementById('region_id');

                if (! school || ! region) {
                    return;
                }

                school.addEventListener('change', function () {
                    var option = school.options[school.selectedIndex];

                    if (option && option.dataset.regionId) {
                        region.value = option.dataset.regionId;
                    }
                });
            })();
        </script>
    @endpush
</x-peer-layout>
