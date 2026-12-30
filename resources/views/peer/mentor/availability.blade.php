<x-peer-layout
    title="Mentor Availability"
    description="Set the days and times when you can support another student. Mentees use this when searching for a mentor."
    active="mentor-apply"
>
    <x-slot name="actions">
        <a href="{{ route('peer.mentor.application') }}" class="peer-btn peer-btn--outline peer-btn--small">Application</a>
        <a href="{{ route('peer.mentoring.index') }}" class="peer-btn peer-btn--primary peer-btn--small">My mentoring</a>
    </x-slot>

    <div class="peer-grid peer-grid--sidebar">
        <form method="POST" action="{{ route('peer.mentor.availability.update') }}" class="peer-stack">
            @csrf
            @method('PUT')

            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Weekly availability</h2>
                        <p class="peer-card-sub">Choose the windows when you are usually free.</p>
                    </div>
                </div>
                <div class="peer-card-body">
                    <div class="peer-field">
                        <label>Days</label>
                        <div class="peer-check-grid">
                            @foreach(config('peer.availability.days') as $value => $label)
                                <label class="peer-check">
                                    <input type="checkbox" name="availability_days[]" value="{{ $value }}" @checked(in_array($value, old('availability_days', $selectedDays)))>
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
                                    <input type="checkbox" name="availability_times[]" value="{{ $value }}" @checked(in_array($value, old('availability_times', $selectedTimes)))>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="peer-note" style="margin-top:12px;">
                        These are preferences, not bookings. A mentee still sends a request and you agree on a specific session time.
                    </div>

                    <div class="peer-form-actions">
                        <button type="submit" class="peer-btn peer-btn--primary">Save availability</button>
                        <a href="{{ route('peer.mentoring.index') }}" class="peer-btn peer-btn--quiet">Cancel</a>
                    </div>
                </div>
            </section>
        </form>

        <aside class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Current slots</h2>
                    <span class="peer-muted">{{ $slots->count() }} slot(s)</span>
                </div>
                <div class="peer-card-body">
                    @if($slots->isEmpty())
                        <p class="peer-muted">No availability slots yet. Choose days and times and save.</p>
                    @else
                        <div class="peer-list">
                            @foreach($slots as $slot)
                                <div class="peer-list-item">
                                    <div>
                                        <div class="peer-list-title">{{ $slot->dayLabel() }}</div>
                                        <div class="peer-list-meta">{{ $slot->timeLabel() }}</div>
                                    </div>
                                    <span class="peer-pill peer-pill--success">Open</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Mentee limit</h2>
                </div>
                <div class="peer-card-body">
                    <p class="peer-muted">You can support up to {{ $profile->max_mentees }} active mentees at a time. You can pause new requests from My Mentoring.</p>
                    <a href="{{ route('peer.mentoring.index') }}" class="peer-btn peer-btn--outline peer-btn--small peer-btn--block" style="margin-top:10px;">Manage requests</a>
                </div>
            </section>
        </aside>
    </div>
</x-peer-layout>
