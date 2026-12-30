<?php

namespace App\Http\Controllers\Peer;

use App\Enums\Peer\ParticipationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Peer\StoreGuardianConsentRequest;
use App\Http\Requests\Peer\StoreOnboardingRequest;
use App\Http\Requests\Peer\StoreSchoolRequest;
use App\Models\AcademicProgramme;
use App\Models\CurriculumSubject;
use App\Models\Region;
use App\Models\School;
use App\Services\Peer\GuardianConsentService;
use App\Services\Peer\PeerEnrollmentService;
use App\Services\Peer\PeerProfileService;
use App\Services\Peer\PeerSettings;
use App\Support\Peer\PeerIdentity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        abort_if($request->user()->role === 'admin', 403, 'Administrators manage Peer Learning from the admin area.');

        $profile = $request->user()->peerProfile;

        if ($profile) {
            if ($profile->participation_status === ParticipationStatus::PendingConsent) {
                return redirect()->route('peer.consent.show');
            }

            return redirect()->route('peer.overview');
        }

        $user = $request->user();
        $identity = app(PeerIdentity::class);

        return view('peer.onboarding', [
            'regions' => Region::query()->active()->ordered()->get(),
            'schools' => School::query()->active()->with('region')->orderBy('name')->get(),
            'programmes' => AcademicProgramme::query()->active()->ordered()->get(),
            'subjects' => CurriculumSubject::query()->active()->ordered()->get(),
            'isTeacher' => $user->role === 'teacher',
            'suggestedDisplayName' => $identity->displayName($user->name),
            'suggestedHandle' => $identity->suggestHandle($user->name),
            'guardianConsentAge' => app(PeerSettings::class)->guardianConsentAge(),
        ]);
    }

    public function store(StoreOnboardingRequest $request, PeerEnrollmentService $enrollment): RedirectResponse
    {
        $profile = $enrollment->enroll($request->user(), $request->validated());

        return redirect()
            ->route('peer.overview')
            ->with('status', 'Welcome to Peer Learning, '.$profile->display_name.'. Learn together. Lift others.');
    }

    public function showConsent(Request $request): View|RedirectResponse
    {
        $profile = $request->user()->peerProfile;

        if (! $profile) {
            return redirect()->route('peer.join');
        }

        if (! $profile->isMinor()) {
            return redirect()->route('peer.overview');
        }

        return view('peer.consent', [
            'profile' => $profile,
            'activeConsent' => $profile->activeGuardianConsent()->first(),
        ]);
    }

    public function storeConsent(
        StoreGuardianConsentRequest $request,
        GuardianConsentService $consents
    ): RedirectResponse {
        $profile = $request->user()->peerProfile;

        if (! $profile) {
            return redirect()->route('peer.join');
        }

        if (! $profile->isMinor()) {
            return redirect()->route('peer.overview');
        }

        $consents->record($profile, $request->validated());

        return redirect()
            ->route('peer.overview')
            ->with('status', 'Guardian consent recorded. You can now take part in Peer Learning.');
    }

    public function requestSchool(
        StoreSchoolRequest $request,
        PeerProfileService $profiles
    ): RedirectResponse {
        $profile = $request->user()->peerProfile;

        if (! $profile) {
            return redirect()->route('peer.join');
        }

        $profiles->requestSchool($profile, $request->validated());

        return redirect()
            ->route('peer.profile')
            ->with('status', 'Your school request has been sent to CalMathics for review.');
    }
}
