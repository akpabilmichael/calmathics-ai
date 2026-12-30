<?php

use App\Enums\Peer\MentoringRelationshipStatus;
use App\Enums\Peer\SessionStatus;
use App\Models\Peer\Badge;
use App\Models\Peer\BadgeAward;
use App\Models\Peer\Certificate;
use App\Models\Peer\LearningGoal;
use App\Models\Peer\MentoringRelationship;
use App\Models\Peer\MentoringSession;
use App\Models\Peer\PointRule;
use App\Models\Peer\PointTransaction;
use App\Models\Peer\ProgressEvent;
use App\Models\User;
use App\Services\Peer\CertificateService;
use App\Services\Peer\RewardService;
use Database\Seeders\PeerLearningReferenceSeeder;
use Illuminate\Support\Facades\Notification;
use Tests\Support\PeerScene;

beforeEach(function () {
    $this->seed(PeerLearningReferenceSeeder::class);
    $this->scene = PeerScene::create();
    $this->admin = User::factory()->admin()->create();
    Notification::fake();
});

function phase5Relationship(PeerScene $scene, array $overrides = []): MentoringRelationship
{
    return MentoringRelationship::create(array_merge([
        'mentor_id' => $scene->mentorUser->id,
        'mentee_id' => $scene->menteeUser->id,
        'curriculum_subject_id' => $scene->subject->id,
        'status' => MentoringRelationshipStatus::Active,
        'started_at' => now(),
    ], $overrides));
}

function phase5Session(PeerScene $scene, MentoringRelationship $relationship, array $overrides = []): MentoringSession
{
    $start = now()->subHour();

    $session = MentoringSession::create(array_merge([
        'relationship_id' => $relationship->id,
        'mentor_id' => $scene->mentorUser->id,
        'created_by' => $scene->menteeUser->id,
        'curriculum_subject_id' => $scene->subject->id,
        'title' => 'Recognition Physics review',
        'agenda' => 'Review forces and motion.',
        'scheduled_start_at' => $start,
        'scheduled_end_at' => $start->copy()->addHour(),
        'duration_minutes' => 60,
        'format' => 'one_to_one',
        'status' => SessionStatus::Scheduled,
    ], $overrides));

    $session->participants()->create(['user_id' => $scene->mentorUser->id, 'role' => 'mentor']);
    $session->participants()->create(['user_id' => $scene->menteeUser->id, 'role' => 'mentee']);

    return $session;
}

test('confirming a session awards mentor and mentee points exactly once', function () {
    $relationship = phase5Relationship($this->scene);
    $session = phase5Session($this->scene, $relationship);

    $mentorRule = PointRule::query()->where('key', 'session_completed_mentor')->firstOrFail();
    $menteeRule = PointRule::query()->where('key', 'session_completed_mentee')->firstOrFail();

    $this->actingAs($this->scene->mentorUser)
        ->patch(route('peer.sessions.complete', $session))
        ->assertRedirect();

    $this->actingAs($this->scene->menteeUser)
        ->patch(route('peer.sessions.confirm', $session))
        ->assertRedirect();

    expect($this->scene->mentor->fresh()->points_balance)->toBe($mentorRule->points)
        ->and($this->scene->mentee->fresh()->points_balance)->toBe($menteeRule->points)
        ->and(PointTransaction::query()->where('user_id', $this->scene->mentorUser->id)->count())->toBe(1)
        ->and(ProgressEvent::query()->where('user_id', $this->scene->mentorUser->id)->where('type', 'session_completed')->exists())->toBeTrue();

    $awards = app(RewardService::class);

    expect($awards->award($this->scene->mentorUser, 'session_completed_mentor', $session, 'Completed mentoring session: '.$session->title))
        ->toBeNull()
        ->and(PointTransaction::query()->where('user_id', $this->scene->mentorUser->id)->count())->toBe(1);
});

test('point rules enforce an idempotency key and a daily cap', function () {
    $rule = PointRule::query()->create([
        'key' => 'phase5_bonus',
        'label' => 'Phase 5 bonus',
        'points' => 10,
        'daily_cap' => 20,
        'is_active' => true,
    ]);

    $source = phase5Relationship($this->scene);

    $service = app(RewardService::class);

    expect($service->award($this->scene->menteeUser, $rule->key, $source, 'First'))->not->toBeNull();
    expect($service->award($this->scene->menteeUser, $rule->key, $source, 'First'))->toBeNull();
    expect($service->award($this->scene->menteeUser, $rule->key, null, 'Second'))->not->toBeNull();
    expect($service->award($this->scene->menteeUser, $rule->key, null, 'Third'))->toBeNull();

    expect(PointTransaction::query()->where('rule_id', $rule->id)->sum('points'))->toBe(20)
        ->and($this->scene->mentee->fresh()->points_balance)->toBe(20);
});

test('an inactive point rule does not award points', function () {
    $rule = PointRule::query()->where('key', 'helpful_answer')->firstOrFail();
    $rule->update(['is_active' => false]);

    $source = phase5Relationship($this->scene);

    expect(app(RewardService::class)->award($this->scene->menteeUser, 'helpful_answer', $source, 'Helpful'))
        ->toBeNull();

    expect(PointTransaction::query()->count())->toBe(0);
});

test('a qualifying student automatically earns a badge once', function () {
    $badge = Badge::query()->where('key', 'first_session')->firstOrFail();

    app(RewardService::class)->award(
        $this->scene->mentorUser,
        'session_completed_mentor',
        phase5Relationship($this->scene),
        'Completed mentoring session'
    );

    expect(BadgeAward::query()->where('badge_id', $badge->id)->where('user_id', $this->scene->mentorUser->id)->count())->toBe(1);

    app(RewardService::class)->award(
        $this->scene->mentorUser,
        'session_completed_mentor',
        phase5Relationship($this->scene),
        'Another completed session'
    );

    expect(BadgeAward::query()->where('badge_id', $badge->id)->where('user_id', $this->scene->mentorUser->id)->count())->toBe(1);
});

test('an admin can issue and revoke a certificate and the public verification reflects status', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.peer.rewards.certificates.issue'), [
            'user_id' => $this->scene->mentorUser->id,
            'type' => 'mentor_hours',
            'title' => 'Mentor Service Certificate',
            'period_start' => now()->startOfYear()->toDateString(),
            'period_end' => now()->toDateString(),
            'sessions_count' => 12,
        ])
        ->assertRedirect();

    $certificate = Certificate::query()->where('user_id', $this->scene->mentorUser->id)->firstOrFail();

    expect($certificate->status->value)->toBe('issued')
        ->and($certificate->certificate_number)->toStartWith('CM-PL-');

    $this->get(route('peer.certificates.verify', $certificate->verification_token))
        ->assertOk()
        ->assertSee('Valid certificate')
        ->assertSee($this->scene->mentor->display_name)
        ->assertSee('Mentor Service Certificate');

    $this->actingAs($this->scene->mentorUser)
        ->get(route('peer.certificates.show', $certificate))
        ->assertOk()
        ->assertSee('Mentor Service Certificate')
        ->assertSee($certificate->certificate_number);

    $this->actingAs($this->admin)
        ->patch(route('admin.peer.rewards.certificates.revoke', $certificate), [
            'reason' => 'Issued in error during testing.',
        ])
        ->assertRedirect();

    expect($certificate->fresh()->status->value)->toBe('revoked');

    $this->get(route('peer.certificates.verify', $certificate->verification_token))
        ->assertOk()
        ->assertSee('Certificate revoked')
        ->assertDontSee('Valid certificate');
});

test('a certificate can be issued without an optional period', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.peer.rewards.certificates.issue'), [
            'user_id' => $this->scene->menteeUser->id,
            'type' => 'participation',
        ])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $certificate = Certificate::query()->where('user_id', $this->scene->menteeUser->id)->firstOrFail();

    expect($certificate->period_start)->toBeNull()
        ->and($certificate->period_end)->toBeNull()
        ->and($certificate->title)->toBe('Participation');
});

test('a certificate is only visible to its owner and administrators', function () {
    $certificate = app(CertificateService::class)->issue($this->scene->mentorUser, $this->admin, [
        'type' => 'participation',
        'title' => 'Participation Certificate',
    ]);

    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.certificates.show', $certificate))
        ->assertForbidden();
});

test('an unknown verification token shows a not found page', function () {
    $this->get(route('peer.certificates.verify', 'not-a-real-token'))
        ->assertOk()
        ->assertSee('Certificate not found');
});

test('a learning goal is created, updated and archived by its owner', function () {
    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.goals.store'), [
            'title' => 'Complete three Physics sessions',
            'subject_id' => $this->scene->subject->id,
            'target_type' => 'sessions',
            'target_value' => 3,
        ])
        ->assertRedirect(route('peer.achievements.index'));

    $goal = LearningGoal::query()->where('user_id', $this->scene->menteeUser->id)->firstOrFail();

    expect($goal->status->value)->toBe('active')
        ->and($goal->target_value)->toBe(3);

    $this->actingAs($this->scene->menteeUser)
        ->patch(route('peer.goals.update', $goal), [
            'title' => 'Complete five Physics sessions',
            'subject_id' => $this->scene->subject->id,
            'target_type' => 'sessions',
            'target_value' => 5,
        ])
        ->assertRedirect();

    expect($goal->fresh()->title)->toBe('Complete five Physics sessions')
        ->and($goal->fresh()->target_value)->toBe(5);

    $this->actingAs($this->scene->menteeUser)
        ->delete(route('peer.goals.destroy', $goal))
        ->assertRedirect();

    expect($goal->fresh()->status->value)->toBe('archived');
});

test('another student cannot update a learning goal', function () {
    $goal = LearningGoal::query()->create([
        'user_id' => $this->scene->menteeUser->id,
        'title' => 'Private goal',
        'target_type' => 'custom',
        'target_value' => 10,
        'current_value' => 1,
        'status' => 'active',
    ]);

    $this->actingAs($this->scene->mentorUser)
        ->patch(route('peer.goals.update', $goal), [
            'title' => 'Hijacked goal',
            'target_type' => 'custom',
            'target_value' => 10,
        ])
        ->assertForbidden();

    expect($goal->fresh()->title)->toBe('Private goal');
});

test('goal progress updates automatically when a session is confirmed', function () {
    $goal = LearningGoal::query()->create([
        'user_id' => $this->scene->mentorUser->id,
        'title' => 'Mentor one session this month',
        'target_type' => 'sessions',
        'target_value' => 1,
        'current_value' => 0,
        'status' => 'active',
    ]);

    $relationship = phase5Relationship($this->scene);
    $session = phase5Session($this->scene, $relationship);

    $this->actingAs($this->scene->mentorUser)
        ->patch(route('peer.sessions.complete', $session));

    $this->actingAs($this->scene->menteeUser)
        ->patch(route('peer.sessions.confirm', $session));

    expect($goal->fresh()->current_value)->toBe(1)
        ->and($goal->fresh()->status->value)->toBe('achieved');
});

test('the achievements page shows points, badges, goals and leaderboards', function () {
    $this->scene->mentor->update(['points_balance' => 120]);

    $this->actingAs($this->scene->mentorUser)
        ->get(route('peer.achievements.index'))
        ->assertOk()
        ->assertSee('Achievements')
        ->assertSee('Learning goals')
        ->assertSee('Badges')
        ->assertSee('Points leaders')
        ->assertSee('Mentor leaders')
        ->assertSee('Answer helpers')
        ->assertSee('120');
});

test('an admin can suspend and reinstate a student, cancelling future sessions', function () {
    $relationship = phase5Relationship($this->scene);
    $session = phase5Session($this->scene, $relationship, [
        'scheduled_start_at' => now()->addDay(),
        'scheduled_end_at' => now()->addDay()->addHour(),
    ]);

    $this->actingAs($this->admin)
        ->patch(route('admin.peer.students.status', $this->scene->mentor), [
            'decision' => 'suspend',
            'reason' => 'Safeguarding review in progress.',
        ])
        ->assertRedirect();

    expect($this->scene->mentor->fresh()->participation_status->value)->toBe('suspended')
        ->and($session->fresh()->status)->toBe(SessionStatus::Cancelled);

    $this->actingAs($this->admin)
        ->patch(route('admin.peer.students.status', $this->scene->mentor), [
            'decision' => 'reinstate',
            'reason' => 'Review completed with no concerns.',
        ])
        ->assertRedirect();

    expect($this->scene->mentor->fresh()->participation_status->value)->toBe('active');
});

test('an admin can adjust student points and the change is audited', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.peer.students.points.adjust', $this->scene->mentee), [
            'points' => 25,
            'reason' => 'Community moderation recognition.',
        ])
        ->assertRedirect();

    expect($this->scene->mentee->fresh()->points_balance)->toBe(25)
        ->and(PointTransaction::query()
            ->where('user_id', $this->scene->menteeUser->id)
            ->where('awarded_by', $this->admin->id)
            ->exists())->toBeTrue();

    $this->actingAs($this->admin)
        ->get(route('admin.peer.audit.index'))
        ->assertOk()
        ->assertSee('student.points_adjusted');
});

test('the admin students, rewards and audit screens render', function () {
    $this->actingAs($this->admin)
        ->get(route('admin.peer.students.index'))
        ->assertOk()
        ->assertSee('Students and mentors')
        ->assertSee($this->scene->mentor->display_name);

    $this->actingAs($this->admin)
        ->get(route('admin.peer.students.show', $this->scene->mentor))
        ->assertOk()
        ->assertSee('Moderate participation')
        ->assertSee('Recent point transactions');

    $this->actingAs($this->admin)
        ->get(route('admin.peer.rewards.index'))
        ->assertOk()
        ->assertSee('Point rules')
        ->assertSee('Create a badge')
        ->assertSee('Issue a certificate');

    $this->actingAs($this->admin)
        ->get(route('admin.peer.audit.index'))
        ->assertOk()
        ->assertSee('Administration audit log');
});

test('an admin can create and update a badge', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.peer.rewards.badges.store'), [
            'key' => 'phase5_new_badge',
            'name' => 'Phase 5 New Badge',
            'description' => 'Created during the Phase 5 test.',
            'criteria_type' => 'points',
            'criteria_value' => 50,
            'is_active' => '1',
            'sort_order' => 99,
        ])
        ->assertRedirect();

    $badge = Badge::query()->where('key', 'phase5_new_badge')->firstOrFail();

    expect($badge->name)->toBe('Phase 5 New Badge')
        ->and($badge->criteria_value)->toBe(50);

    $this->actingAs($this->admin)
        ->patch(route('admin.peer.rewards.badges.update', $badge), [
            'name' => 'Phase 5 Updated Badge',
            'description' => 'Updated during the Phase 5 test.',
            'criteria_type' => 'points',
            'criteria_value' => 75,
            'is_active' => '1',
            'sort_order' => 98,
        ])
        ->assertRedirect();

    expect($badge->fresh()->name)->toBe('Phase 5 Updated Badge')
        ->and($badge->fresh()->criteria_value)->toBe(75);
});

test('an admin can update a point rule and the change is audited', function () {
    $rule = PointRule::query()->where('key', 'feedback_given')->firstOrFail();

    $this->actingAs($this->admin)
        ->patch(route('admin.peer.rewards.rules.update', $rule), [
            'label' => 'Session feedback (reviewed)',
            'points' => 6,
            'daily_cap' => 2,
            'is_active' => '1',
        ])
        ->assertRedirect();

    expect($rule->fresh()->points)->toBe(6)
        ->and($rule->fresh()->daily_cap)->toBe(2);

    $this->actingAs($this->admin)
        ->get(route('admin.peer.audit.index'))
        ->assertOk()
        ->assertSee('reward.rule_updated');
});

test('the peer dashboard focuses on mentoring and public discussions', function () {
    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.overview'))
        ->assertOk()
        ->assertDontSee('Coming next')
        ->assertSee('Find a Mentor')
        ->assertSee('Be a Mentor')
        ->assertSee('Public Discussions');
});

test('non administrators cannot access rewards administration', function () {
    $this->actingAs($this->scene->mentorUser)
        ->get(route('admin.peer.rewards.index'))
        ->assertForbidden();

    $this->actingAs($this->scene->mentorUser)
        ->get(route('admin.peer.students.index'))
        ->assertForbidden();

    $this->actingAs($this->scene->mentorUser)
        ->get(route('admin.peer.audit.index'))
        ->assertForbidden();
});
