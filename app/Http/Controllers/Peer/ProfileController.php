<?php

namespace App\Http\Controllers\Peer;

use App\Enums\Peer\MentorSubjectStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Peer\StoreSchoolRequest;
use App\Http\Requests\Peer\StoreSchoolVerificationRequest;
use App\Http\Requests\Peer\UpdatePeerProfileRequest;
use App\Http\Requests\Peer\UpdatePeerSubjectsRequest;
use App\Models\AcademicProgramme;
use App\Models\CurriculumSubject;
use App\Models\Region;
use App\Models\School;
use App\Services\Peer\PeerProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $profile = $this->profile($request);
        Gate::authorize('view', $profile);

        $profile->load([
            'school',
            'region',
            'programme',
            'subjectInterests.subject',
            'learningNeeds.subject',
            'mentorApplication.subjects.subject',
            'mentorSubjects.subject',
            'availabilitySlots',
            'schoolVerifications' => fn ($query) => $query->latest(),
            'schoolRequests' => fn ($query) => $query->latest(),
            'activeGuardianConsent',
        ]);

        return view('peer.profile.show', [
            'profile' => $profile,
            'latestVerification' => $profile->schoolVerifications->first(),
            'latestSchoolRequest' => $profile->schoolRequests->first(),
            'mentorApplication' => $profile->mentorApplication,
            'approvedMentorSubjects' => $profile->mentorSubjects
                ->where('status', MentorSubjectStatus::Approved),
            'availabilitySlots' => $profile->availabilitySlots->sortBy(['day_of_week', 'start_time']),
            'regions' => Region::query()->active()->ordered()->get(),
        ]);
    }

    public function edit(Request $request): View
    {
        $profile = $this->profile($request);
        Gate::authorize('update', $profile);

        return view('peer.profile.edit', [
            'profile' => $profile->load(['school', 'region', 'programme', 'subjectInterests', 'learningNeeds']),
            'regions' => Region::query()->active()->ordered()->get(),
            'schools' => School::query()->active()->with('region')->orderBy('name')->get(),
            'programmes' => AcademicProgramme::query()->active()->ordered()->get(),
            'subjects' => CurriculumSubject::query()->active()->ordered()->get(),
            'interestIds' => $profile->subjectInterests->pluck('curriculum_subject_id')->all(),
            'needIds' => $profile->learningNeeds->pluck('curriculum_subject_id')->all(),
            'isTeacher' => $profile->isTeacherSupporter(),
        ]);
    }

    public function update(
        UpdatePeerProfileRequest $request,
        PeerProfileService $profiles
    ): RedirectResponse {
        $profile = $this->profile($request);
        Gate::authorize('update', $profile);

        $profiles->update($profile, $request->validated());

        return redirect()
            ->route('peer.profile')
            ->with('status', 'Your Peer Learning profile has been updated.');
    }

    public function updateSubjects(
        UpdatePeerSubjectsRequest $request,
        PeerProfileService $profiles
    ): RedirectResponse {
        $profile = $this->profile($request);
        Gate::authorize('update', $profile);

        $data = $request->validated();

        $profiles->syncSubjects(
            $profile,
            $data['subject_interests'] ?? [],
            $data['learning_needs'] ?? []
        );

        return redirect()
            ->route('peer.profile')
            ->with('status', 'Your subjects have been updated.');
    }

    public function requestSchool(
        StoreSchoolRequest $request,
        PeerProfileService $profiles
    ): RedirectResponse {
        $profile = $this->profile($request);
        Gate::authorize('update', $profile);

        $profiles->requestSchool($profile, $request->validated());

        return redirect()
            ->route('peer.profile')
            ->with('status', 'Your school request has been sent to CalMathics for review.');
    }

    public function submitVerification(
        StoreSchoolVerificationRequest $request,
        PeerProfileService $profiles
    ): RedirectResponse {
        $profile = $this->profile($request);
        Gate::authorize('update', $profile);

        $profiles->submitVerification(
            $profile,
            $request->file('evidence'),
            $request->input('method', 'document')
        );

        return redirect()
            ->route('peer.profile')
            ->with('status', 'Your school document was uploaded. CalMathics will review it.');
    }

    protected function profile(Request $request)
    {
        return $request->user()->peerProfile()->firstOrFail();
    }
}
