<x-peer-layout
    title="Create a Study Group"
    description="Start a subject-based group, set clear learning objectives and invite students from other schools."
    active="groups"
>
    <x-slot name="actions">
        <a href="{{ route('peer.groups.index') }}" class="peer-btn peer-btn--outline peer-btn--small">Back to groups</a>
    </x-slot>

    <div class="peer-grid peer-grid--sidebar">
        <form method="POST" action="{{ route('peer.groups.store') }}" class="peer-stack">
            @csrf

            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Group details</h2>
                        <p class="peer-card-sub">Keep the purpose focused on one subject and a clear learning goal.</p>
                    </div>
                </div>
                <div class="peer-card-body">
                    <div class="peer-field">
                        <label for="name">Group name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="120" required class="@error('name') is-invalid @enderror" placeholder="e.g. Physics Problem Solvers">
                        @error('name') <span class="peer-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="peer-field">
                        <label for="subject_id">Subject</label>
                        <select id="subject_id" name="subject_id" required class="@error('subject_id') is-invalid @enderror">
                            <option value="">Choose subject</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" @selected((string) old('subject_id') === (string) $subject->id)>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                        @error('subject_id') <span class="peer-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="peer-field">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" maxlength="2000" required class="@error('description') is-invalid @enderror" placeholder="What will the group study? Who should join?">{{ old('description') }}</textarea>
                        @error('description') <span class="peer-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="peer-field">
                        <label for="objectives">Learning objectives <span class="peer-label-note">(optional)</span></label>
                        <textarea id="objectives" name="objectives" maxlength="2000" class="@error('objectives') is-invalid @enderror" placeholder="e.g. Solve projectile motion questions confidently by the end of the term.">{{ old('objectives') }}</textarea>
                        @error('objectives') <span class="peer-error">{{ $message }}</span> @enderror
                    </div>
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Access and size</h2>
                </div>
                <div class="peer-card-body">
                    <div class="peer-form-grid">
                        <div class="peer-field">
                            <label for="visibility">Visibility</label>
                            <select id="visibility" name="visibility">
                                <option value="public" @selected(old('visibility', 'public') === 'public')>Public — anyone can find and join</option>
                                <option value="invite_only" @selected(old('visibility') === 'invite_only')>Invite only — join by invitation link</option>
                            </select>
                        </div>

                        <div class="peer-field">
                            <label for="max_members">Maximum members</label>
                            <input type="number" id="max_members" name="max_members" value="{{ old('max_members', 30) }}" min="5" max="50">
                            @error('max_members') <span class="peer-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="peer-field peer-span-2">
                            <label for="meeting_schedule">Meeting schedule <span class="peer-label-note">(optional)</span></label>
                            <input type="text" id="meeting_schedule" name="meeting_schedule" value="{{ old('meeting_schedule') }}" maxlength="255" placeholder="e.g. Saturdays, 10:00 - 11:30">
                            @error('meeting_schedule') <span class="peer-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="peer-note" style="margin-top:12px;">
                        Groups are moderated. Owners can pin posts, generate invitation links and archive the group. CalMathics administrators can suspend a group if needed.
                    </div>

                    <div class="peer-form-actions">
                        <button type="submit" class="peer-btn peer-btn--gold">Create group</button>
                        <a href="{{ route('peer.groups.index') }}" class="peer-btn peer-btn--quiet">Cancel</a>
                    </div>
                </div>
            </section>
        </form>

        <aside class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Good group habits</h2>
                </div>
                <div class="peer-card-body">
                    <div class="peer-list">
                        <div class="peer-list-item"><div><div class="peer-list-title">One subject</div><div class="peer-list-meta">Keep the group focused so members know what to expect.</div></div></div>
                        <div class="peer-list-item"><div><div class="peer-list-title">Clear objectives</div><div class="peer-list-meta">Write what the group wants to achieve, not just a topic name.</div></div></div>
                        <div class="peer-list-item"><div><div class="peer-list-title">Other schools</div><div class="peer-list-meta">Cross-school groups expose students to different explanations and contexts.</div></div></div>
                        <div class="peer-list-item"><div><div class="peer-list-title">Respect and safety</div><div class="peer-list-meta">No personal contact details, harassment or off-platform arrangements.</div></div></div>
                    </div>
                </div>
            </section>

            <section class="peer-card peer-soon-card">
                <div class="peer-card-body">
                    <span class="peer-soon-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    </span>
                    <div>
                        <h3 style="font-size:13px;">Safety reminder</h3>
                        <p class="peer-muted" style="margin-top:4px;">Every group post and comment is reportable. CalMathics can hide content and suspend groups.</p>
                    </div>
                </div>
            </section>
        </aside>
    </div>
</x-peer-layout>
