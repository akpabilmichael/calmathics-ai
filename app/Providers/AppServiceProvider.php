<?php

namespace App\Providers;

use App\Models\Peer\Answer;
use App\Models\Peer\Block;
use App\Models\Peer\Certificate;
use App\Models\Peer\Comment;
use App\Models\Peer\GuardianConsent;
use App\Models\Peer\LearningGoal;
use App\Models\Peer\MentorApplication;
use App\Models\Peer\MentoringRelationship;
use App\Models\Peer\MentoringRequest;
use App\Models\Peer\MentoringSession;
use App\Models\Peer\PeerProfile;
use App\Models\Peer\Question;
use App\Models\Peer\Report;
use App\Models\Peer\Resource;
use App\Models\Peer\SchoolRequest;
use App\Models\Peer\SchoolVerification;
use App\Models\Peer\StudyGroup;
use App\Models\Peer\StudyGroupPost;
use App\Policies\Peer\AnswerPolicy;
use App\Policies\Peer\BlockPolicy;
use App\Policies\Peer\CertificatePolicy;
use App\Policies\Peer\CommentPolicy;
use App\Policies\Peer\GuardianConsentPolicy;
use App\Policies\Peer\LearningGoalPolicy;
use App\Policies\Peer\MentorApplicationPolicy;
use App\Policies\Peer\MentoringRelationshipPolicy;
use App\Policies\Peer\MentoringRequestPolicy;
use App\Policies\Peer\MentoringSessionPolicy;
use App\Policies\Peer\PeerProfilePolicy;
use App\Policies\Peer\QuestionPolicy;
use App\Policies\Peer\ReportPolicy;
use App\Policies\Peer\ResourcePolicy;
use App\Policies\Peer\SchoolRequestPolicy;
use App\Policies\Peer\SchoolVerificationPolicy;
use App\Policies\Peer\StudyGroupPolicy;
use App\Policies\Peer\StudyGroupPostPolicy;
use App\Services\Peer\PeerSettings;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(PeerSettings::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Gate::policy(PeerProfile::class, PeerProfilePolicy::class);
        Gate::policy(GuardianConsent::class, GuardianConsentPolicy::class);
        Gate::policy(SchoolRequest::class, SchoolRequestPolicy::class);
        Gate::policy(SchoolVerification::class, SchoolVerificationPolicy::class);
        Gate::policy(Block::class, BlockPolicy::class);
        Gate::policy(MentorApplication::class, MentorApplicationPolicy::class);
        Gate::policy(MentoringRequest::class, MentoringRequestPolicy::class);
        Gate::policy(MentoringRelationship::class, MentoringRelationshipPolicy::class);
        Gate::policy(MentoringSession::class, MentoringSessionPolicy::class);
        Gate::policy(Report::class, ReportPolicy::class);
        Gate::policy(StudyGroup::class, StudyGroupPolicy::class);
        Gate::policy(StudyGroupPost::class, StudyGroupPostPolicy::class);
        Gate::policy(Question::class, QuestionPolicy::class);
        Gate::policy(Answer::class, AnswerPolicy::class);
        Gate::policy(Comment::class, CommentPolicy::class);
        Gate::policy(Resource::class, ResourcePolicy::class);
        Gate::policy(LearningGoal::class, LearningGoalPolicy::class);
        Gate::policy(Certificate::class, CertificatePolicy::class);

        $peerKey = fn (Request $request) => $request->user()?->id ?: $request->ip();

        RateLimiter::for('peer-join', fn (Request $request) => Limit::perHour(5)->by($peerKey($request)));
        RateLimiter::for('peer-school-request', fn (Request $request) => Limit::perDay(5)->by($peerKey($request)));
        RateLimiter::for('peer-verification', fn (Request $request) => Limit::perDay(3)->by($peerKey($request)));
        RateLimiter::for('peer-application', fn (Request $request) => Limit::perDay(3)->by($peerKey($request)));
        RateLimiter::for('peer-assessment', fn (Request $request) => Limit::perHour(10)->by($peerKey($request)));
        RateLimiter::for('peer-request', fn (Request $request) => Limit::perDay(5)->by($peerKey($request)));
        RateLimiter::for('peer-session', fn (Request $request) => Limit::perDay(20)->by($peerKey($request)));
        RateLimiter::for('peer-message', fn (Request $request) => [
            Limit::perMinute(20)->by('minute|'.$peerKey($request)),
            Limit::perDay(300)->by('day|'.$peerKey($request)),
        ]);
        RateLimiter::for('peer-post', fn (Request $request) => Limit::perDay(20)->by($peerKey($request)));
        RateLimiter::for('peer-report', fn (Request $request) => Limit::perDay(10)->by($peerKey($request)));
        RateLimiter::for('peer-certificate-verify', fn (Request $request) => Limit::perMinute(30)->by($request->ip()));

        /*
         * Teachers often complete questionnaires on the same school network,
         * so these limits protect the endpoint without blocking a class.
         */
        RateLimiter::for('time-submit', fn (Request $request) => [
            Limit::perMinute(30)->by('minute|'.$request->ip()),
            Limit::perDay(500)->by('day|'.$request->ip()),
        ]);
        RateLimiter::for('time-lookup', fn (Request $request) => Limit::perMinute(40)->by($request->ip()));

        RateLimiter::for('ai-tutor', function (Request $request) {
            $key = $request->user()?->id ?: $request->ip();

            return [
                Limit::perMinute(8)
                    ->by('minute|'.$key)
                    ->response(fn (Request $request, array $headers) => response()->json([
                        'error' => 'You are sending questions too quickly. Please wait a moment and try again.',
                        'code' => 'rate_limited',
                    ], 429, $headers)),

                Limit::perDay(60)
                    ->by('day|'.$key)
                    ->response(fn (Request $request, array $headers) => response()->json([
                        'error' => "You have reached today's limit of 60 questions. Your allowance resets tomorrow.",
                        'code' => 'daily_limit',
                    ], 429, $headers)),
            ];
        });

        RateLimiter::for('ai-transcribe', function (Request $request) {
            $key = $request->user()?->id ?: $request->ip();

            return [
                Limit::perMinute(12)
                    ->by('transcribe-minute|'.$key)
                    ->response(fn (Request $request, array $headers) => response()->json([
                        'error' => 'You are recording voice notes too quickly. Please wait a moment and try again.',
                        'code' => 'rate_limited',
                    ], 429, $headers)),

                Limit::perDay(120)
                    ->by('transcribe-day|'.$key)
                    ->response(fn (Request $request, array $headers) => response()->json([
                        'error' => "You have reached today's voice-note limit. Please type your question or try again tomorrow.",
                        'code' => 'daily_limit',
                    ], 429, $headers)),
            ];
        });
    }
}
