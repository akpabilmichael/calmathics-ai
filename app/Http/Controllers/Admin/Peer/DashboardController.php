<?php

namespace App\Http\Controllers\Admin\Peer;

use App\Enums\Peer\ParticipationStatus;
use App\Enums\Peer\SessionStatus;
use App\Http\Controllers\Controller;
use App\Models\CurriculumSubject;
use App\Models\Peer\Certificate;
use App\Models\Peer\MentorApplication;
use App\Models\Peer\MentoringSession;
use App\Models\Peer\PeerProfile;
use App\Models\Peer\Question;
use App\Models\Peer\Report;
use App\Models\Peer\Resource;
use App\Models\Peer\SchoolRequest;
use App\Models\Peer\SchoolVerification;
use App\Models\Peer\StudyGroup;
use App\Models\School;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.peer.dashboard', [
            'totalProfiles' => PeerProfile::query()->count(),
            'activeProfiles' => PeerProfile::query()->active()->count(),
            'approvedMentors' => PeerProfile::query()->mentors()->count(),
            'pendingSchoolRequests' => SchoolRequest::query()->pending()->count(),
            'pendingVerifications' => SchoolVerification::query()->pending()->count(),
            'pendingMentorApplications' => MentorApplication::query()->open()->count(),
            'upcomingSessions' => MentoringSession::query()
                ->whereIn('status', [SessionStatus::Scheduled->value, SessionStatus::AwaitingConfirmation->value])
                ->where('scheduled_start_at', '>=', now()->subHour())
                ->count(),
            'openReports' => Report::query()->open()->count(),
            'totalGroups' => StudyGroup::query()->active()->count(),
            'totalQuestions' => Question::query()->visible()->count(),
            'totalResources' => Resource::query()->visible()->count(),
            'totalSchools' => School::query()->active()->count(),
            'activeSubjects' => CurriculumSubject::query()->active()->count(),
            'pointsAwarded' => (int) PeerProfile::query()->sum('points_balance'),
            'certificatesIssued' => Certificate::query()->issued()->count(),
            'restrictedProfiles' => PeerProfile::query()
                ->whereIn('participation_status', [
                    ParticipationStatus::Restricted->value,
                    ParticipationStatus::Suspended->value,
                ])
                ->count(),
            'recentProfiles' => PeerProfile::query()
                ->with(['user', 'school', 'region'])
                ->latest()
                ->limit(6)
                ->get(),
            'recentSchoolRequests' => SchoolRequest::query()
                ->pending()
                ->with(['user', 'region'])
                ->latest()
                ->limit(5)
                ->get(),
            'recentVerifications' => SchoolVerification::query()
                ->pending()
                ->with(['user', 'profile', 'school'])
                ->latest()
                ->limit(5)
                ->get(),
            'recentApplications' => MentorApplication::query()
                ->open()
                ->with(['user', 'profile', 'subjects.subject'])
                ->latest()
                ->limit(5)
                ->get(),
            'recentReports' => Report::query()
                ->open()
                ->with(['reporter', 'reportedUser'])
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
