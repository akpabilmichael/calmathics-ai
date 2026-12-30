<?php

use App\Enums\Peer\MentorApplicationSubjectStatus;
use App\Enums\Peer\MentoringRelationshipStatus;
use App\Enums\Peer\MentoringRequestStatus;
use App\Enums\Peer\SessionStatus;
use App\Models\Peer\MentorApplication;
use App\Models\Peer\MentoringRelationship;
use App\Models\Peer\MentoringRequest;
use App\Models\Peer\MentoringSession;
use App\Models\Peer\PeerProfile;
use App\Models\Peer\Report;
use App\Models\Peer\SessionMessage;
use App\Models\User;
use Database\Seeders\PeerLearningReferenceSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Tests\Support\PeerScene;

beforeEach(function () {
    $this->seed(PeerLearningReferenceSeeder::class);
    $this->scene = PeerScene::create();
    $this->admin = User::factory()->admin()->create();
    Notification::fake();
});

function peerPendingRequest(PeerScene $scene, array $overrides = []): MentoringRequest
{
    return MentoringRequest::create(array_merge([
        'mentee_id' => $scene->menteeUser->id,
        'mentor_id' => $scene->mentorUser->id,
        'curriculum_subject_id' => $scene->subject->id,
        'topic' => 'Motion and forces',
        'message' => 'Please help me understand how to resolve forces in motion problems.',
        'preferred_format' => 'one_to_one',
        'status' => MentoringRequestStatus::Pending,
    ], $overrides));
}

function peerActiveRelationship(PeerScene $scene, array $overrides = []): MentoringRelationship
{
    return MentoringRelationship::create(array_merge([
        'mentor_id' => $scene->mentorUser->id,
        'mentee_id' => $scene->menteeUser->id,
        'curriculum_subject_id' => $scene->subject->id,
        'status' => MentoringRelationshipStatus::Active,
        'started_at' => now(),
    ], $overrides));
}

function peerScheduledSession(PeerScene $scene, MentoringRelationship $relationship, array $overrides = []): MentoringSession
{
    $start = now()->addDay()->setTime(16, 0);

    $session = MentoringSession::create(array_merge([
        'relationship_id' => $relationship->id,
        'mentor_id' => $scene->mentorUser->id,
        'created_by' => $scene->menteeUser->id,
        'curriculum_subject_id' => $scene->subject->id,
        'title' => 'Physics review',
        'agenda' => 'Resolve forces in motion problems.',
        'scheduled_start_at' => $start,
        'scheduled_end_at' => $start->copy()->addHour(),
        'duration_minutes' => 60,
        'format' => 'one_to_one',
        'status' => SessionStatus::Scheduled,
    ], $overrides));

    $session->participants()->create([
        'user_id' => $scene->mentorUser->id,
        'role' => 'mentor',
    ]);
    $session->participants()->create([
        'user_id' => $scene->menteeUser->id,
        'role' => 'mentee',
    ]);

    return $session;
}

test('a mentor can accept a request and create a relationship', function () {
    $request = peerPendingRequest($this->scene);

    $this->actingAs($this->scene->mentorUser)
        ->patch(route('peer.requests.accept', $request))
        ->assertRedirect();

    expect($request->fresh()->status)->toBe(MentoringRequestStatus::Accepted)
        ->and(MentoringRelationship::query()
            ->where('mentor_id', $this->scene->mentorUser->id)
            ->where('mentee_id', $this->scene->menteeUser->id)
            ->where('status', 'active')
            ->exists())->toBeTrue();
});

test('a mentee cannot accept their own request', function () {
    $request = peerPendingRequest($this->scene);

    $this->actingAs($this->scene->menteeUser)
        ->patch(route('peer.requests.accept', $request))
        ->assertForbidden();
});

test('a mentor can decline a request with a reason', function () {
    $request = peerPendingRequest($this->scene);

    $this->actingAs($this->scene->mentorUser)
        ->patch(route('peer.requests.decline', $request), ['reason' => 'I am at capacity this week.'])
        ->assertRedirect();

    expect($request->fresh()->status)->toBe(MentoringRequestStatus::Declined)
        ->and($request->fresh()->decline_reason)->toBe('I am at capacity this week.');
});

test('a mentor cannot exceed their mentee limit', function () {
    $this->scene->mentor->update(['max_mentees' => 1]);

    $otherUser = User::factory()->verified()->create();
    PeerProfile::factory()->create(['user_id' => $otherUser->id, 'region_id' => $this->scene->region->id]);

    peerActiveRelationship($this->scene, ['mentee_id' => $otherUser->id]);
    $request = peerPendingRequest($this->scene);

    $this->actingAs($this->scene->mentorUser)
        ->patch(route('peer.requests.accept', $request))
        ->assertSessionHasErrors('request');

    expect($request->fresh()->status)->toBe(MentoringRequestStatus::Pending);
});

test('a mentee can cancel a pending request', function () {
    $request = peerPendingRequest($this->scene);

    $this->actingAs($this->scene->menteeUser)
        ->patch(route('peer.requests.cancel', $request))
        ->assertRedirect();

    expect($request->fresh()->status)->toBe(MentoringRequestStatus::Cancelled);
});

test('a participant can schedule a structured session', function () {
    $relationship = peerActiveRelationship($this->scene);

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.sessions.store', $relationship), [
            'title' => 'Motion review',
            'agenda' => 'Work through projectile motion examples.',
            'scheduled_start_at' => now()->addDays(2)->setTime(16, 0)->format('Y-m-d\TH:i'),
            'duration_minutes' => 60,
            'format' => 'one_to_one',
        ])
        ->assertRedirect();

    $session = MentoringSession::query()->where('relationship_id', $relationship->id)->firstOrFail();

    expect($session->title)->toBe('Motion review')
        ->and($session->participants()->count())->toBe(2)
        ->and($session->status)->toBe(SessionStatus::Scheduled);
});

test('a non-participant cannot schedule a session', function () {
    $relationship = peerActiveRelationship($this->scene);
    $outsider = User::factory()->verified()->create();
    PeerProfile::factory()->create(['user_id' => $outsider->id, 'region_id' => $this->scene->region->id]);

    $this->actingAs($outsider)
        ->post(route('peer.sessions.store', $relationship), [
            'title' => 'Unauthorised',
            'scheduled_start_at' => now()->addDays(2)->setTime(16, 0)->format('Y-m-d\TH:i'),
            'duration_minutes' => 60,
        ])
        ->assertForbidden();
});

test('a session cannot be scheduled in the past', function () {
    $relationship = peerActiveRelationship($this->scene);

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.sessions.store', $relationship), [
            'title' => 'Past session',
            'scheduled_start_at' => now()->subDay()->format('Y-m-d\TH:i'),
            'duration_minutes' => 60,
        ])
        ->assertSessionHasErrors('scheduled_start_at');
});

test('only participants can view a session', function () {
    $relationship = peerActiveRelationship($this->scene);
    $session = peerScheduledSession($this->scene, $relationship);

    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.sessions.show', $session))
        ->assertOk()
        ->assertSee('Session messages');

    $outsider = User::factory()->verified()->create();
    PeerProfile::factory()->create(['user_id' => $outsider->id, 'region_id' => $this->scene->region->id]);

    $this->actingAs($outsider)
        ->get(route('peer.sessions.show', $session))
        ->assertForbidden();
});

test('session messages are moderated for contact details', function () {
    $relationship = peerActiveRelationship($this->scene);
    $session = peerScheduledSession($this->scene, $relationship);

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.sessions.messages.store', $session), [
            'body' => 'Call me on 0241234567 to discuss.',
        ])
        ->assertSessionHasErrors('body');

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.sessions.messages.store', $session), [
            'body' => 'Please explain how to resolve the vertical component.',
        ])
        ->assertRedirect();

    expect($session->messages()->count())->toBe(1);
});

test('the mentor completes and the mentee confirms a session', function () {
    $relationship = peerActiveRelationship($this->scene);
    $session = peerScheduledSession($this->scene, $relationship, [
        'scheduled_start_at' => now()->subHour(),
        'scheduled_end_at' => now()->subMinutes(30),
    ]);
    $before = $this->scene->mentor->sessions_completed;

    $this->actingAs($this->scene->mentorUser)
        ->patch(route('peer.sessions.complete', $session))
        ->assertRedirect();

    expect($session->fresh()->status)->toBe(SessionStatus::AwaitingConfirmation);

    $this->actingAs($this->scene->menteeUser)
        ->patch(route('peer.sessions.confirm', $session))
        ->assertRedirect();

    expect($session->fresh()->status)->toBe(SessionStatus::Completed)
        ->and($this->scene->mentor->fresh()->sessions_completed)->toBe($before + 1);
});

test('a mentee cannot mark the session complete on behalf of the mentor', function () {
    $relationship = peerActiveRelationship($this->scene);
    $session = peerScheduledSession($this->scene, $relationship);

    $this->actingAs($this->scene->menteeUser)
        ->patch(route('peer.sessions.complete', $session))
        ->assertForbidden();
});

test('mentee feedback updates the mentor rating', function () {
    $relationship = peerActiveRelationship($this->scene);
    $session = peerScheduledSession($this->scene, $relationship, [
        'status' => SessionStatus::Completed,
        'mentor_confirmed_at' => now()->subHour(),
        'mentee_confirmed_at' => now(),
        'completed_at' => now(),
    ]);

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.sessions.feedback.store', $session), [
            'rating' => 5,
            'helpful' => '1',
            'comments' => 'Very clear explanation.',
        ])
        ->assertRedirect();

    expect($this->scene->mentor->fresh()->rating_count)->toBe(1)
        ->and((float) $this->scene->mentor->fresh()->rating_avg)->toBe(5.0);
});

test('a session participant can report a message and an admin can resolve it', function () {
    $relationship = peerActiveRelationship($this->scene);
    $session = peerScheduledSession($this->scene, $relationship);

    $message = SessionMessage::create([
        'session_id' => $session->id,
        'sender_id' => $this->scene->mentorUser->id,
        'body' => 'This message will be reported.',
        'moderated_status' => 'visible',
    ]);

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.reports.store'), [
            'reportable_type' => 'message',
            'reportable_id' => $message->id,
            'category' => 'inappropriate_content',
            'details' => 'This message made me uncomfortable.',
        ])
        ->assertRedirect();

    $report = Report::query()->where('reporter_id', $this->scene->menteeUser->id)->firstOrFail();

    $this->actingAs($this->admin)
        ->get(route('admin.peer.reports.show', $report))
        ->assertOk()
        ->assertSee('This message will be reported.');

    $this->actingAs($this->admin)
        ->patch(route('admin.peer.reports.resolve', $report), [
            'decision' => 'resolved',
            'notes' => 'Message hidden and student warned.',
        ])
        ->assertRedirect(route('admin.peer.reports.index'));

    expect($report->fresh()->status->value)->toBe('resolved');
});

test('an admin can hide a moderated session message', function () {
    $relationship = peerActiveRelationship($this->scene);
    $session = peerScheduledSession($this->scene, $relationship);

    $message = SessionMessage::create([
        'session_id' => $session->id,
        'sender_id' => $this->scene->mentorUser->id,
        'body' => 'A message that needs hiding.',
        'moderated_status' => 'visible',
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.peer.sessions.show', $session))
        ->assertOk()
        ->assertSee('A message that needs hiding.');

    $this->actingAs($this->admin)
        ->patch(route('admin.peer.sessions.messages.hide', [$session, $message]), [
            'reason' => 'Shared inappropriate content.',
        ])
        ->assertRedirect();

    expect($message->fresh()->moderated_status)->toBe('hidden');
});

test('suspending a mentor cancels future sessions and pauses requests', function () {
    $relationship = peerActiveRelationship($this->scene);
    $session = peerScheduledSession($this->scene, $relationship);

    $this->actingAs($this->admin)
        ->patch(route('admin.peer.mentors.status', $this->scene->mentor), [
            'decision' => 'suspend',
            'reason' => 'Safeguarding review is in progress.',
        ])
        ->assertRedirect();

    expect($this->scene->mentor->fresh()->mentor_status->value)->toBe('suspended')
        ->and($this->scene->mentor->fresh()->is_accepting_requests)->toBeFalse()
        ->and($session->fresh()->status)->toBe(SessionStatus::Cancelled);

    $this->actingAs($this->admin)
        ->patch(route('admin.peer.mentors.status', $this->scene->mentor), [
            'decision' => 'reinstate',
            'reason' => 'Review completed and no concerns found.',
        ])
        ->assertRedirect();

    expect($this->scene->mentor->fresh()->mentor_status->value)->toBe('approved');
});

test('a mentor can update availability and pause requests', function () {
    $this->actingAs($this->scene->mentorUser)
        ->put(route('peer.mentor.availability.update'), [
            'availability_days' => ['Tue'],
            'availability_times' => ['morning'],
        ])
        ->assertRedirect(route('peer.mentor.availability'));

    expect($this->scene->mentor->fresh()->availabilitySlots()->count())->toBe(1)
        ->and($this->scene->mentor->fresh()->availabilitySlots()->first()->day_of_week)->toBe(2)
        ->and($this->scene->mentor->fresh()->availability_preferences['days'])->toBe(['Tue']);

    $this->actingAs($this->scene->mentorUser)
        ->patch(route('peer.mentor.accepting'))
        ->assertRedirect();

    expect($this->scene->mentor->fresh()->is_accepting_requests)->toBeFalse();
});

test('a session can be cancelled by a participant', function () {
    $relationship = peerActiveRelationship($this->scene);
    $session = peerScheduledSession($this->scene, $relationship);

    $this->actingAs($this->scene->menteeUser)
        ->patch(route('peer.sessions.cancel', $session), ['reason' => 'I am unwell today.'])
        ->assertRedirect();

    expect($session->fresh()->status)->toBe(SessionStatus::Cancelled)
        ->and($session->fresh()->cancellation_reason)->toBe('I am unwell today.');
});

test('ending a relationship cancels its future sessions', function () {
    $relationship = peerActiveRelationship($this->scene);
    $session = peerScheduledSession($this->scene, $relationship);

    $this->actingAs($this->scene->mentorUser)
        ->patch(route('peer.relationships.end', $relationship))
        ->assertRedirect();

    expect($relationship->fresh()->status)->toBe(MentoringRelationshipStatus::Ended)
        ->and($session->fresh()->status)->toBe(SessionStatus::Cancelled);
});

test('notifications can be marked as read', function () {
    DB::table('notifications')->insert([
        'id' => (string) Str::uuid(),
        'type' => 'peer_test',
        'notifiable_type' => User::class,
        'notifiable_id' => $this->scene->menteeUser->id,
        'data' => json_encode([
            'title' => 'Test notification',
            'message' => 'A Peer Learning update.',
            'url' => route('peer.overview'),
        ]),
        'read_at' => null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.notifications.index'))
        ->assertOk()
        ->assertSee('Test notification');

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.notifications.read-all'))
        ->assertRedirect();

    expect($this->scene->menteeUser->fresh()->unreadNotifications()->count())->toBe(0);
});

test('the notifications page renders', function () {
    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.notifications.index'))
        ->assertOk()
        ->assertSee('Your notifications');
});

test('peer mentoring administration screens render', function () {
    $application = MentorApplication::factory()->create([
        'user_id' => $this->scene->menteeUser->id,
        'peer_profile_id' => $this->scene->mentee->id,
    ]);
    $application->subjects()->create([
        'curriculum_subject_id' => $this->scene->subject->id,
        'status' => MentorApplicationSubjectStatus::Requested,
    ]);

    $relationship = peerActiveRelationship($this->scene);
    $session = peerScheduledSession($this->scene, $relationship);

    Report::create([
        'reporter_id' => $this->scene->menteeUser->id,
        'reported_user_id' => $this->scene->mentorUser->id,
        'reportable_type' => User::class,
        'reportable_id' => $this->scene->mentorUser->id,
        'category' => 'other',
        'details' => 'A test report.',
        'status' => 'open',
        'priority' => 'normal',
    ]);

    $this->actingAs($this->admin)->get(route('admin.peer.applications.index'))->assertOk()->assertSee('Mentor applications');
    $this->actingAs($this->admin)->get(route('admin.peer.applications.show', $application))->assertOk()->assertSee('Subject decisions');
    $this->actingAs($this->admin)->get(route('admin.peer.mentors.index'))->assertOk()->assertSee('Approved mentors');
    $this->actingAs($this->admin)->get(route('admin.peer.sessions.index'))->assertOk()->assertSee('Session records');
    $this->actingAs($this->admin)->get(route('admin.peer.sessions.show', $session))->assertOk()->assertSee('Moderated messages');
    $this->actingAs($this->admin)->get(route('admin.peer.reports.index'))->assertOk()->assertSee('Report queue');
});

test('the mentoring hub and mentor pages render', function () {
    $relationship = peerActiveRelationship($this->scene);

    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.mentoring.index'))
        ->assertOk()
        ->assertSee('Active mentoring relationships');

    $this->actingAs($this->scene->mentorUser)
        ->get(route('peer.mentor.mentees'))
        ->assertOk()
        ->assertSee('Active mentees');

    $this->actingAs($this->scene->mentorUser)
        ->get(route('peer.mentor.availability'))
        ->assertOk()
        ->assertSee('Current slots');

    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.mentors.index'))
        ->assertOk();

    expect($relationship->fresh()->status)->toBe(MentoringRelationshipStatus::Active);
});
