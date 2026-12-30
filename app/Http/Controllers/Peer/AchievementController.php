<?php

namespace App\Http\Controllers\Peer;

use App\Enums\Peer\BadgeCriteria;
use App\Http\Controllers\Controller;
use App\Models\CurriculumSubject;
use App\Models\Peer\Answer;
use App\Models\Peer\Badge;
use App\Models\Peer\MentoringSession;
use App\Models\Peer\PeerProfile;
use App\Models\Peer\StudyGroupMember;
use App\Services\Peer\LearningGoalService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function index(Request $request, LearningGoalService $goals): View
    {
        $user = $request->user();
        $profile = $user->peerProfile()->firstOrFail();

        $goals->refreshForUser($user);

        $badges = Badge::query()
            ->active()
            ->ordered()
            ->where('criteria_type', '!=', BadgeCriteria::GroupPosts->value)
            ->with(['awards' => fn ($query) => $query->where('user_id', $user->id)])
            ->get();

        $certificates = $user->peerCertificates()->latest('issued_at')->get();
        $learningGoals = $user->peerLearningGoals()->with('subject')->latest()->get();

        $completedSessionQuery = MentoringSession::query()
            ->where('status', 'completed')
            ->where(function ($query) use ($user) {
                $query->where('mentor_id', $user->id)
                    ->orWhereHas('participants', fn ($query) => $query->where('user_id', $user->id));
            });

        $learningSessions = (clone $completedSessionQuery)->count();
        $subjectsStudied = (clone $completedSessionQuery)
            ->distinct()
            ->count('curriculum_subject_id');

        $groupsJoined = StudyGroupMember::query()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->count();

        $acceptedAnswers = Answer::query()
            ->where('user_id', $user->id)
            ->where('is_accepted', true)
            ->count();

        $helpfulMarks = (int) Answer::query()
            ->where('user_id', $user->id)
            ->sum('helpful_count');

        $pointsLeaderboard = PeerProfile::query()
            ->active()
            ->with('user')
            ->where('points_balance', '>', 0)
            ->orderByDesc('points_balance')
            ->limit(10)
            ->get();

        $mentorLeaderboard = PeerProfile::query()
            ->active()
            ->mentors()
            ->with('user')
            ->orderByDesc('sessions_completed')
            ->orderByDesc('rating_avg')
            ->limit(10)
            ->get();

        $helperLeaderboard = PeerProfile::query()
            ->active()
            ->with('user')
            ->withCount([
                'peerAnswers as accepted_answers_count' => fn ($query) => $query->where('is_accepted', true),
            ])
            ->whereHas('peerAnswers', fn ($query) => $query->where('is_accepted', true))
            ->orderByDesc('accepted_answers_count')
            ->limit(10)
            ->get();

        return view('peer.achievements.index', [
            'profile' => $profile,
            'badges' => $badges,
            'certificates' => $certificates,
            'goals' => $learningGoals,
            'stats' => [
                'points' => $profile->points_balance,
                'mentor_sessions' => $profile->sessions_completed,
                'learning_sessions' => $learningSessions,
                'subjects_studied' => $subjectsStudied,
                'groups_joined' => $groupsJoined,
                'accepted_answers' => $acceptedAnswers,
                'helpful_marks' => $helpfulMarks,
            ],
            'recentActivity' => $user->peerProgressEvents()->with('subject')->latest('occurred_at')->limit(10)->get(),
            'pointsLeaderboard' => $pointsLeaderboard,
            'mentorLeaderboard' => $mentorLeaderboard,
            'helperLeaderboard' => $helperLeaderboard,
            'subjects' => CurriculumSubject::query()->active()->ordered()->get(),
        ]);
    }
}
