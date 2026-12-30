<?php

namespace App\Http\Controllers\Peer;

use App\Enums\Peer\MentoringRelationshipStatus;
use App\Http\Controllers\Controller;
use App\Models\Peer\MentoringRequest;
use App\Services\Peer\MentoringSessionService;
use App\Services\Peer\PeerSettings;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, PeerSettings $settings, MentoringSessionService $sessions): View
    {
        $profile = $request->user()->peerProfile()
            ->with([
                'school',
                'region',
                'programme',
                'subjectInterests.subject',
                'learningNeeds.subject',
                'mentorApplication.subjects.subject',
                'mentorSubjects.subject',
                'availabilitySlots',
                'pendingSchoolVerification',
                'schoolRequests' => fn ($query) => $query->latest(),
            ])
            ->firstOrFail();

        $pendingIncoming = MentoringRequest::query()
            ->where('mentor_id', $profile->user_id)
            ->pending()
            ->count();

        $pendingSent = MentoringRequest::query()
            ->where('mentee_id', $profile->user_id)
            ->pending()
            ->count();

        $activeMentees = $profile->mentoringRelationshipsAsMentor()
            ->where('status', MentoringRelationshipStatus::Active->value)
            ->count();

        $activeMentors = $profile->mentoringRelationshipsAsMentee()
            ->where('status', MentoringRelationshipStatus::Active->value)
            ->count();

        return view('peer.overview', [
            'profile' => $profile,
            'settings' => $settings,
            'latestSchoolRequest' => $profile->schoolRequests->first(),
            'pendingIncoming' => $pendingIncoming,
            'pendingSent' => $pendingSent,
            'activeMentees' => $activeMentees,
            'activeMentors' => $activeMentors,
            'upcomingSessions' => $sessions->upcomingForProfile($profile),
            'recentSessions' => $sessions->recentForProfile($profile),
        ]);
    }
}
