<?php

use App\Http\Controllers\Admin\Peer\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\Peer\CatalogController as AdminCatalogController;
use App\Http\Controllers\Admin\Peer\DashboardController as AdminPeerDashboardController;
use App\Http\Controllers\Admin\Peer\MentorApplicationController as AdminMentorApplicationController;
use App\Http\Controllers\Admin\Peer\MentorController as AdminMentorController;
use App\Http\Controllers\Admin\Peer\QuestionController as AdminQuestionController;
use App\Http\Controllers\Admin\Peer\ReportController as AdminReportController;
use App\Http\Controllers\Admin\Peer\ResourceController as AdminResourceController;
use App\Http\Controllers\Admin\Peer\RewardController as AdminRewardController;
use App\Http\Controllers\Admin\Peer\SchoolController as AdminSchoolController;
use App\Http\Controllers\Admin\Peer\SchoolRequestController as AdminSchoolRequestController;
use App\Http\Controllers\Admin\Peer\SchoolVerificationController as AdminSchoolVerificationController;
use App\Http\Controllers\Admin\Peer\SessionController as AdminSessionController;
use App\Http\Controllers\Admin\Peer\SettingsController as AdminPeerSettingsController;
use App\Http\Controllers\Admin\Peer\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\Peer\StudyGroupController as AdminStudyGroupController;
use App\Http\Controllers\Peer\AchievementController;
use App\Http\Controllers\Peer\CertificateController;
use App\Http\Controllers\Peer\CommentController;
use App\Http\Controllers\Peer\DashboardController as PeerDashboardController;
use App\Http\Controllers\Peer\LandingController;
use App\Http\Controllers\Peer\LearningGoalController;
use App\Http\Controllers\Peer\MentorApplicationController;
use App\Http\Controllers\Peer\MentorAvailabilityController;
use App\Http\Controllers\Peer\MentorDirectoryController;
use App\Http\Controllers\Peer\MentoringController;
use App\Http\Controllers\Peer\MentorMenteesController;
use App\Http\Controllers\Peer\NotificationController;
use App\Http\Controllers\Peer\OnboardingController;
use App\Http\Controllers\Peer\ProfileController;
use App\Http\Controllers\Peer\QuestionController;
use App\Http\Controllers\Peer\ReportController;
use App\Http\Controllers\Peer\SessionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CalMathics Peer Learning
|--------------------------------------------------------------------------
|
| Free, nationwide academic peer mentoring for SHS students. The module
| reuses the existing CalMathics account, phone verification and admin
| authorisation structures.
|
*/

Route::prefix('peer-learning')->name('peer.')->group(function () {
    Route::get('/', [LandingController::class, 'index'])->name('landing');
    Route::get('/guidelines', [LandingController::class, 'guidelines'])->name('guidelines');
    Route::get('/certificates/verify/{token}', [CertificateController::class, 'verify'])
        ->middleware('throttle:peer-certificate-verify')
        ->name('certificates.verify');

    Route::middleware('auth')
        ->get('/public-discussions/{question}/image', [QuestionController::class, 'image'])
        ->name('questions.image');

    Route::middleware(['auth', 'phone.verified'])->group(function () {
        Route::get('/join', [OnboardingController::class, 'show'])->name('join');
        Route::post('/join', [OnboardingController::class, 'store'])
            ->middleware('throttle:peer-join')
            ->name('join.store');

        Route::get('/join/consent', [OnboardingController::class, 'showConsent'])
            ->name('consent.show');
        Route::post('/join/consent', [OnboardingController::class, 'storeConsent'])
            ->middleware('throttle:peer-join')
            ->name('consent.store');

        /*
        | Public Discussions are open to every verified CalMathics account.
        | Asking a question only needs the question itself — no subject form.
        */
        Route::middleware('peer.discussions')->group(function () {
            Route::get('/public-discussions', [QuestionController::class, 'index'])->name('questions.index');
            Route::post('/public-discussions', [QuestionController::class, 'store'])
                ->middleware('throttle:peer-post')
                ->name('questions.store');
            Route::get('/public-discussions/{question}', [QuestionController::class, 'show'])->name('questions.show');
            Route::post('/public-discussions/{question}/answers', [QuestionController::class, 'answer'])
                ->middleware('throttle:peer-post')
                ->name('questions.answers.store');
            Route::patch('/public-discussions/{question}/answers/{answer}/accept', [QuestionController::class, 'accept'])
                ->name('questions.answers.accept');
            Route::post('/answers/{answer}/rate', [QuestionController::class, 'rate'])
                ->name('answers.rate');
            Route::patch('/public-discussions/{question}/status', [QuestionController::class, 'close'])
                ->name('questions.close');
            Route::post('/comments', [CommentController::class, 'store'])
                ->middleware('throttle:peer-post')
                ->name('comments.store');
            Route::post('/reports', [ReportController::class, 'store'])
                ->middleware('throttle:peer-report')
                ->name('reports.store');
        });

        Route::middleware('peer.enrolled')->group(function () {
            Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
            Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::patch('/profile/subjects', [ProfileController::class, 'updateSubjects'])
                ->name('profile.subjects');
            Route::post('/school-requests', [ProfileController::class, 'requestSchool'])
                ->middleware('throttle:peer-school-request')
                ->name('school-requests.store');
            Route::post('/school-verifications', [ProfileController::class, 'submitVerification'])
                ->middleware('throttle:peer-verification')
                ->name('school-verifications.store');
        });

        Route::middleware(['peer.enrolled', 'peer.active'])->group(function () {
            Route::get('/overview', [PeerDashboardController::class, 'index'])->name('overview');

            Route::get('/achievements', [AchievementController::class, 'index'])->name('achievements.index');
            Route::post('/goals', [LearningGoalController::class, 'store'])->name('goals.store');
            Route::patch('/goals/{goal}', [LearningGoalController::class, 'update'])->name('goals.update');
            Route::delete('/goals/{goal}', [LearningGoalController::class, 'destroy'])->name('goals.destroy');
            Route::get('/certificates/{certificate}', [CertificateController::class, 'show'])->name('certificates.show');

            Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
            Route::post('/notifications/read-all', [NotificationController::class, 'markAll'])->name('notifications.read-all');
            Route::get('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');

            Route::get('/mentors', [MentorDirectoryController::class, 'index'])->name('mentors.index');
            Route::get('/mentors/{handle}', [MentorDirectoryController::class, 'show'])->name('mentors.show');
            Route::post('/mentors/{handle}/requests', [MentorDirectoryController::class, 'storeRequest'])
                ->middleware('throttle:peer-request')
                ->name('requests.store');

            Route::get('/mentor/apply', [MentorApplicationController::class, 'apply'])->name('mentor.apply');
            Route::post('/mentor/apply', [MentorApplicationController::class, 'store'])
                ->middleware('throttle:peer-application')
                ->name('mentor.apply.store');
            Route::get('/mentor/application', [MentorApplicationController::class, 'show'])->name('mentor.application');
            Route::patch('/mentor/application/{application}/withdraw', [MentorApplicationController::class, 'withdraw'])
                ->name('mentor.application.withdraw');
            Route::get('/mentor/application/{applicationSubject}/assessment', [MentorApplicationController::class, 'assessmentShow'])
                ->name('mentor.assessment.show');
            Route::post('/mentor/application/{applicationSubject}/assessment', [MentorApplicationController::class, 'assessmentStore'])
                ->middleware('throttle:peer-assessment')
                ->name('mentor.assessment.store');
            Route::get('/mentor/availability', [MentorAvailabilityController::class, 'edit'])->name('mentor.availability');
            Route::put('/mentor/availability', [MentorAvailabilityController::class, 'update'])->name('mentor.availability.update');
            Route::get('/mentor/mentees', [MentorMenteesController::class, 'index'])->name('mentor.mentees');
            Route::patch('/mentor/accepting', [MentorMenteesController::class, 'toggleAccepting'])->name('mentor.accepting');

            Route::get('/mentoring', [MentoringController::class, 'index'])->name('mentoring.index');
            Route::patch('/requests/{mentoringRequest}/accept', [MentoringController::class, 'accept'])->name('requests.accept');
            Route::patch('/requests/{mentoringRequest}/decline', [MentoringController::class, 'decline'])->name('requests.decline');
            Route::patch('/requests/{mentoringRequest}/cancel', [MentoringController::class, 'cancel'])->name('requests.cancel');
            Route::patch('/relationships/{relationship}/end', [MentoringController::class, 'end'])->name('relationships.end');

            Route::post('/relationships/{relationship}/sessions', [SessionController::class, 'store'])
                ->middleware('throttle:peer-session')
                ->name('sessions.store');
            Route::get('/sessions/{session}', [SessionController::class, 'show'])->name('sessions.show');
            Route::post('/sessions/{session}/messages', [SessionController::class, 'message'])
                ->middleware('throttle:peer-message')
                ->name('sessions.messages.store');
            Route::patch('/sessions/{session}/complete', [SessionController::class, 'complete'])->name('sessions.complete');
            Route::patch('/sessions/{session}/confirm', [SessionController::class, 'confirm'])->name('sessions.confirm');
            Route::patch('/sessions/{session}/cancel', [SessionController::class, 'cancel'])->name('sessions.cancel');
            Route::post('/sessions/{session}/feedback', [SessionController::class, 'feedback'])->name('sessions.feedback.store');

            Route::post('/sessions/{session}/resources', [SessionController::class, 'attachResource'])
                ->name('sessions.resources.store');
        });
    });
});

/*
|--------------------------------------------------------------------------
| Peer Learning administration
|--------------------------------------------------------------------------
*/

Route::prefix('admin/peer-learning')->name('admin.peer.')->middleware('admin')->group(function () {
    Route::get('/', [AdminPeerDashboardController::class, 'index'])->name('dashboard');

    Route::get('/schools', [AdminSchoolController::class, 'index'])->name('schools.index');
    Route::get('/schools/create', [AdminSchoolController::class, 'create'])->name('schools.create');
    Route::post('/schools', [AdminSchoolController::class, 'store'])->name('schools.store');
    Route::get('/schools/{school}/edit', [AdminSchoolController::class, 'edit'])->name('schools.edit');
    Route::patch('/schools/{school}', [AdminSchoolController::class, 'update'])->name('schools.update');
    Route::patch('/schools/{school}/verify', [AdminSchoolController::class, 'verify'])->name('schools.verify');

    Route::get('/school-requests', [AdminSchoolRequestController::class, 'index'])->name('school-requests.index');
    Route::patch('/school-requests/{schoolRequest}', [AdminSchoolRequestController::class, 'review'])
        ->name('school-requests.review');

    Route::get('/verifications', [AdminSchoolVerificationController::class, 'index'])->name('verifications.index');
    Route::patch('/verifications/{verification}', [AdminSchoolVerificationController::class, 'review'])
        ->name('verifications.review');
    Route::get('/verifications/{verification}/evidence', [AdminSchoolVerificationController::class, 'evidence'])
        ->name('verifications.evidence');

    Route::get('/students', [AdminStudentController::class, 'index'])->name('students.index');
    Route::get('/students/{profile}', [AdminStudentController::class, 'show'])->name('students.show');
    Route::patch('/students/{profile}/status', [AdminStudentController::class, 'updateStatus'])->name('students.status');
    Route::post('/students/{profile}/points', [AdminStudentController::class, 'adjustPoints'])->name('students.points.adjust');

    Route::get('/rewards', [AdminRewardController::class, 'index'])->name('rewards.index');
    Route::patch('/rewards/rules/{rule}', [AdminRewardController::class, 'updateRule'])->name('rewards.rules.update');
    Route::post('/rewards/badges', [AdminRewardController::class, 'storeBadge'])->name('rewards.badges.store');
    Route::patch('/rewards/badges/{badge}', [AdminRewardController::class, 'updateBadge'])->name('rewards.badges.update');
    Route::post('/rewards/certificates', [AdminRewardController::class, 'issueCertificate'])->name('rewards.certificates.issue');
    Route::patch('/rewards/certificates/{certificate}/revoke', [AdminRewardController::class, 'revokeCertificate'])
        ->name('rewards.certificates.revoke');

    Route::get('/audit-logs', [AdminAuditLogController::class, 'index'])->name('audit.index');

    Route::get('/applications', [AdminMentorApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [AdminMentorApplicationController::class, 'show'])->name('applications.show');
    Route::patch('/applications/{application}/subjects/{applicationSubject}', [AdminMentorApplicationController::class, 'reviewSubject'])
        ->name('applications.subjects.review');

    Route::get('/mentors', [AdminMentorController::class, 'index'])->name('mentors.index');
    Route::patch('/mentors/{profile}/status', [AdminMentorController::class, 'updateStatus'])->name('mentors.status');

    Route::get('/sessions', [AdminSessionController::class, 'index'])->name('sessions.index');
    Route::get('/sessions/{session}', [AdminSessionController::class, 'show'])->name('sessions.show');
    Route::patch('/sessions/{session}/messages/{message}/hide', [AdminSessionController::class, 'hideMessage'])
        ->name('sessions.messages.hide');

    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/{report}', [AdminReportController::class, 'show'])->name('reports.show');
    Route::patch('/reports/{report}', [AdminReportController::class, 'resolve'])->name('reports.resolve');

    // Legacy study-group moderation remains available for existing reports.
    Route::get('/groups', [AdminStudyGroupController::class, 'index'])->name('groups.index');
    Route::get('/groups/{group}', [AdminStudyGroupController::class, 'show'])->name('groups.show');
    Route::patch('/groups/{group}/status', [AdminStudyGroupController::class, 'updateStatus'])->name('groups.status');
    Route::patch('/groups/{group}/posts/{post}/moderate', [AdminStudyGroupController::class, 'moderatePost'])
        ->name('groups.posts.moderate');

    Route::get('/questions', [AdminQuestionController::class, 'index'])->name('questions.index');
    Route::get('/questions/{question}', [AdminQuestionController::class, 'show'])->name('questions.show');
    Route::patch('/questions/{question}/moderate', [AdminQuestionController::class, 'moderate'])->name('questions.moderate');
    Route::patch('/questions/{question}/answers/{answer}/moderate', [AdminQuestionController::class, 'moderateAnswer'])
        ->name('questions.answers.moderate');
    Route::patch('/comments/{comment}/moderate', [AdminQuestionController::class, 'moderateComment'])
        ->name('comments.moderate');

    Route::get('/resources', [AdminResourceController::class, 'index'])->name('resources.index');
    Route::get('/resources/create', [AdminResourceController::class, 'create'])->name('resources.create');
    Route::post('/resources', [AdminResourceController::class, 'store'])->name('resources.store');
    Route::get('/resources/{resource}/edit', [AdminResourceController::class, 'edit'])->name('resources.edit');
    Route::patch('/resources/{resource}', [AdminResourceController::class, 'update'])->name('resources.update');
    Route::patch('/resources/{resource}/toggle', [AdminResourceController::class, 'toggle'])->name('resources.toggle');

    Route::get('/catalog', [AdminCatalogController::class, 'index'])->name('catalog.index');
    Route::post('/catalog/subjects', [AdminCatalogController::class, 'storeSubject'])->name('catalog.subjects.store');
    Route::patch('/catalog/subjects/{subject}', [AdminCatalogController::class, 'updateSubject'])->name('catalog.subjects.update');
    Route::post('/catalog/programmes', [AdminCatalogController::class, 'storeProgramme'])->name('catalog.programmes.store');
    Route::patch('/catalog/programmes/{programme}', [AdminCatalogController::class, 'updateProgramme'])->name('catalog.programmes.update');
    Route::patch('/catalog/regions/{region}', [AdminCatalogController::class, 'updateRegion'])->name('catalog.regions.update');

    Route::get('/settings', [AdminPeerSettingsController::class, 'index'])->name('settings.index');
    Route::patch('/settings', [AdminPeerSettingsController::class, 'update'])->name('settings.update');
});
