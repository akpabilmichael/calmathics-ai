<?php

namespace App\Http\Controllers\Peer;

use App\Enums\Peer\MentorStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Peer\UpdateMentorAvailabilityRequest;
use App\Services\Peer\MentorAvailabilityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MentorAvailabilityController extends Controller
{
    public function edit(Request $request): View|RedirectResponse
    {
        $profile = $request->user()->peerProfile()
            ->with(['availabilitySlots', 'mentorApplication'])
            ->firstOrFail();

        if (! in_array($profile->mentor_status, [
            MentorStatus::Applicant,
            MentorStatus::Assessment,
            MentorStatus::Approved,
        ], true)) {
            return redirect()
                ->route('peer.mentor.apply')
                ->with('info', 'Submit a mentor application before setting mentor availability.');
        }

        $preferences = $profile->availability_preferences
            ?? $profile->mentorApplication?->availability
            ?? [];

        return view('peer.mentor.availability', [
            'profile' => $profile,
            'selectedDays' => $preferences['days'] ?? [],
            'selectedTimes' => $preferences['times'] ?? [],
            'slots' => $profile->availabilitySlots->sortBy(['day_of_week', 'start_time']),
        ]);
    }

    public function update(
        UpdateMentorAvailabilityRequest $request,
        MentorAvailabilityService $availability
    ): RedirectResponse {
        $profile = $request->user()->peerProfile()->firstOrFail();

        abort_unless(in_array($profile->mentor_status, [
            MentorStatus::Applicant,
            MentorStatus::Assessment,
            MentorStatus::Approved,
        ], true), 403);

        $data = $request->validated();

        $availability->sync(
            $profile,
            $data['availability_days'] ?? [],
            $data['availability_times'] ?? []
        );

        return redirect()
            ->route('peer.mentor.availability')
            ->with('status', 'Your mentoring availability has been updated.');
    }
}
