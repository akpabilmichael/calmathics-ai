<?php

use App\Enums\Peer\MentoringRelationshipStatus;
use App\Enums\Peer\MentorStatus;
use App\Enums\Peer\ShsLevel;
use App\Models\Peer\Block;
use App\Models\Peer\MentoringRelationship;
use App\Models\Peer\PeerProfile;
use App\Models\School;
use App\Models\User;
use Database\Seeders\PeerLearningReferenceSeeder;
use Tests\Support\PeerScene;

beforeEach(function () {
    $this->seed(PeerLearningReferenceSeeder::class);
    $this->scene = PeerScene::create();
});

function makeOtherMentor(PeerScene $scene, School $school, array $overrides = []): PeerProfile
{
    $user = User::factory()->verified()->create();
    $profile = PeerProfile::factory()->create(array_merge([
        'user_id' => $user->id,
        'school_id' => $school->id,
        'region_id' => $scene->region->id,
        'academic_programme_id' => $scene->programme->id,
        'shs_level' => ShsLevel::Shs3,
        'mentor_status' => MentorStatus::Approved,
        'is_accepting_requests' => true,
        'max_mentees' => 3,
        'approved_at' => now(),
    ], $overrides));

    $profile->mentorSubjects()->create([
        'user_id' => $user->id,
        'curriculum_subject_id' => $scene->subject->id,
        'status' => 'approved',
        'approved_at' => now(),
    ]);

    return $profile;
}

test('students can discover approved mentors', function () {
    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.mentors.index'))
        ->assertOk()
        ->assertSee($this->scene->mentor->display_name)
        ->assertSee('Physics');
});

test('unapproved mentors are hidden from discovery', function () {
    $this->scene->mentor->update(['mentor_status' => MentorStatus::Applicant]);

    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.mentors.index'))
        ->assertOk()
        ->assertDontSee($this->scene->mentor->display_name);
});

test('blocked mentors are hidden from discovery', function () {
    Block::create([
        'blocker_id' => $this->scene->menteeUser->id,
        'blocked_id' => $this->scene->mentorUser->id,
        'reason' => 'Test block',
    ]);

    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.mentors.index'))
        ->assertOk()
        ->assertDontSee($this->scene->mentor->display_name);
});

test('the cross-school filter prioritises and filters other schools', function () {
    $otherSchool = School::factory()->create(['region_id' => $this->scene->region->id]);
    $otherMentor = makeOtherMentor($this->scene, $otherSchool);

    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.mentors.index', ['cross_school' => 1]))
        ->assertOk()
        ->assertSee($otherMentor->display_name)
        ->assertDontSee($this->scene->mentor->display_name);
});

test('mentors at their mentee limit are hidden', function () {
    $this->scene->mentor->update(['max_mentees' => 1]);

    $otherMentee = User::factory()->verified()->create();
    PeerProfile::factory()->create(['user_id' => $otherMentee->id, 'region_id' => $this->scene->region->id]);

    MentoringRelationship::create([
        'mentor_id' => $this->scene->mentorUser->id,
        'mentee_id' => $otherMentee->id,
        'curriculum_subject_id' => $this->scene->subject->id,
        'status' => MentoringRelationshipStatus::Active,
        'started_at' => now(),
    ]);

    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.mentors.index'))
        ->assertOk()
        ->assertDontSee($this->scene->mentor->display_name);
});

test('a mentor profile renders with approved subjects', function () {
    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.mentors.show', $this->scene->mentor->handle))
        ->assertOk()
        ->assertSee($this->scene->mentor->display_name)
        ->assertSee('Approved subjects')
        ->assertSee('Request mentoring');
});

test('a mentee can send a mentoring request', function () {
    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.requests.store', $this->scene->mentor->handle), [
            'subject_id' => $this->scene->subject->id,
            'topic' => 'Motion and forces',
            'message' => 'Please help me understand how to resolve forces in motion problems.',
            'preferred_format' => 'one_to_one',
            'preferred_times' => 'Weekdays after 4pm',
        ])
        ->assertRedirect(route('peer.mentoring.index'));

    $this->assertDatabaseHas('peer_mentoring_requests', [
        'mentee_id' => $this->scene->menteeUser->id,
        'mentor_id' => $this->scene->mentorUser->id,
        'status' => 'pending',
    ]);
});

test('a duplicate pending request is rejected', function () {
    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.requests.store', $this->scene->mentor->handle), [
            'subject_id' => $this->scene->subject->id,
            'topic' => 'Motion and forces',
            'message' => 'Please help me understand how to resolve forces in motion problems.',
        ]);

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.requests.store', $this->scene->mentor->handle), [
            'subject_id' => $this->scene->subject->id,
            'topic' => 'Motion and forces',
            'message' => 'Please help me understand how to resolve forces in motion problems.',
        ])
        ->assertSessionHasErrors('mentor');
});

test('a request for a subject the mentor is not approved in is rejected', function () {
    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.requests.store', $this->scene->mentor->handle), [
            'subject_id' => $this->scene->secondSubject->id,
            'topic' => 'Algebra',
            'message' => 'Please help me understand quadratic equations and factorisation.',
        ])
        ->assertSessionHasErrors('subject_id');
});

test('a blocked mentee cannot send a mentoring request', function () {
    Block::create([
        'blocker_id' => $this->scene->mentorUser->id,
        'blocked_id' => $this->scene->menteeUser->id,
        'reason' => 'Test block',
    ]);

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.requests.store', $this->scene->mentor->handle), [
            'subject_id' => $this->scene->subject->id,
            'topic' => 'Motion',
            'message' => 'Please help me understand how to resolve forces in motion problems.',
        ])
        ->assertSessionHasErrors('mentor');
});
