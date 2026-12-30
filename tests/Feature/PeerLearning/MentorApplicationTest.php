<?php

use App\Enums\Peer\MentorApplicationStatus;
use App\Enums\Peer\MentorApplicationSubjectStatus;
use App\Enums\Peer\MentorStatus;
use App\Enums\Peer\SchoolVerificationStatus;
use App\Models\CurriculumSubject;
use App\Models\GameQuestion;
use App\Models\Peer\MentorApplication;
use App\Models\Peer\MentorSubject;
use App\Models\User;
use Database\Seeders\PeerLearningReferenceSeeder;
use Tests\Support\PeerScene;

beforeEach(function () {
    $this->seed(PeerLearningReferenceSeeder::class);
    $this->scene = PeerScene::create();
    $this->admin = User::factory()->admin()->create();
});

function mentorApplicationPayload(array $overrides = []): array
{
    return array_merge([
        'motivation' => 'I want to help other students understand Physics and build confidence.',
        'academic_strengths' => 'I am strong in motion, forces and problem solving.',
        'experience' => 'I have supported classmates in study groups.',
        'subjects' => [CurriculumSubject::query()->where('slug', 'physics')->value('id')],
        'availability_days' => ['Mon', 'Wed'],
        'availability_times' => ['evening'],
        'mentor_conduct' => '1',
    ], $overrides);
}

test('a student can submit a mentor application', function () {
    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.mentor.apply.store'), mentorApplicationPayload())
        ->assertRedirect(route('peer.mentor.application'));

    $application = MentorApplication::query()->where('user_id', $this->scene->menteeUser->id)->firstOrFail();

    expect($application->status)->toBe(MentorApplicationStatus::Submitted)
        ->and($application->subjects)->toHaveCount(1)
        ->and($this->scene->mentee->fresh()->mentor_status)->toBe(MentorStatus::Applicant);
});

test('an approved mentor cannot apply again', function () {
    $this->actingAs($this->scene->mentorUser)
        ->post(route('peer.mentor.apply.store'), mentorApplicationPayload())
        ->assertSessionHasErrors('application');
});

test('an admin approves a subject and the student becomes a mentor', function () {
    $this->scene->mentee->update([
        'school_verification_status' => SchoolVerificationStatus::Verified,
        'school_verified_at' => now(),
    ]);

    $application = MentorApplication::factory()->create([
        'user_id' => $this->scene->menteeUser->id,
        'peer_profile_id' => $this->scene->mentee->id,
    ]);

    $applicationSubject = $application->subjects()->create([
        'curriculum_subject_id' => $this->scene->subject->id,
        'status' => MentorApplicationSubjectStatus::Requested,
    ]);

    $this->actingAs($this->admin)->patch(
        route('admin.peer.applications.subjects.review', [$application, $applicationSubject]),
        ['decision' => 'approved', 'score' => 85, 'notes' => 'Strong subject knowledge.']
    )->assertRedirect();

    expect($application->fresh()->status)->toBe(MentorApplicationStatus::Approved)
        ->and($applicationSubject->fresh()->status)->toBe(MentorApplicationSubjectStatus::Approved)
        ->and(MentorSubject::query()
            ->where('user_id', $this->scene->menteeUser->id)
            ->where('curriculum_subject_id', $this->scene->subject->id)
            ->where('status', 'approved')
            ->exists())->toBeTrue()
        ->and($this->scene->mentee->fresh()->mentor_status)->toBe(MentorStatus::Approved);
});

test('school verification is required for mentor approval unless overridden', function () {
    $application = MentorApplication::factory()->create([
        'user_id' => $this->scene->menteeUser->id,
        'peer_profile_id' => $this->scene->mentee->id,
    ]);

    $applicationSubject = $application->subjects()->create([
        'curriculum_subject_id' => $this->scene->subject->id,
        'status' => MentorApplicationSubjectStatus::Requested,
    ]);

    $this->actingAs($this->admin)->patch(
        route('admin.peer.applications.subjects.review', [$application, $applicationSubject]),
        ['decision' => 'approved', 'score' => 80]
    )->assertSessionHasErrors('override_school_verification');

    $this->actingAs($this->admin)->patch(
        route('admin.peer.applications.subjects.review', [$application, $applicationSubject]),
        ['decision' => 'approved', 'score' => 80, 'override_school_verification' => '1', 'notes' => 'Override approved after review.']
    )->assertRedirect();

    expect($this->scene->mentee->fresh()->mentor_status)->toBe(MentorStatus::Approved);
});

test('rejecting every subject rejects the application', function () {
    $application = MentorApplication::factory()->create([
        'user_id' => $this->scene->menteeUser->id,
        'peer_profile_id' => $this->scene->mentee->id,
    ]);

    $applicationSubject = $application->subjects()->create([
        'curriculum_subject_id' => $this->scene->subject->id,
        'status' => MentorApplicationSubjectStatus::Requested,
    ]);

    $this->actingAs($this->admin)->patch(
        route('admin.peer.applications.subjects.review', [$application, $applicationSubject]),
        ['decision' => 'rejected', 'notes' => 'Assessment did not meet the pass mark.']
    )->assertRedirect();

    expect($application->fresh()->status)->toBe(MentorApplicationStatus::Rejected)
        ->and($this->scene->mentee->fresh()->mentor_status)->toBe(MentorStatus::Rejected);
});

test('a subject assessment can be taken and scored automatically', function () {
    foreach (range(1, 5) as $index) {
        GameQuestion::create([
            'game_type' => 'calculator_detective',
            'subject' => 'physics',
            'class_level' => 'shs_1',
            'topic' => 'Motion',
            'difficulty' => 'easy',
            'question' => 'Physics question '.$index,
            'options' => ['Correct answer', 'Wrong B', 'Wrong C', 'Wrong D'],
            'correct_answer' => 'Correct answer',
            'is_active' => true,
        ]);
    }

    $application = MentorApplication::factory()->create([
        'user_id' => $this->scene->menteeUser->id,
        'peer_profile_id' => $this->scene->mentee->id,
    ]);

    $applicationSubject = $application->subjects()->create([
        'curriculum_subject_id' => $this->scene->subject->id,
        'status' => MentorApplicationSubjectStatus::Requested,
    ]);

    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.mentor.assessment.show', $applicationSubject))
        ->assertOk()
        ->assertSee('Physics question 1');

    $answers = GameQuestion::query()->pluck('id')->mapWithKeys(fn ($id) => [$id => '0'])->all();

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.mentor.assessment.store', $applicationSubject), ['answers' => $answers])
        ->assertRedirect(route('peer.mentor.application'));

    expect($applicationSubject->fresh()->status)->toBe(MentorApplicationSubjectStatus::AssessmentCompleted)
        ->and((float) $applicationSubject->fresh()->score)->toBe(100.0)
        ->and($application->fresh()->status)->toBe(MentorApplicationStatus::UnderReview);
});

test('the mentor application pages render for the applicant', function () {
    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.mentor.apply'))
        ->assertOk()
        ->assertSee('Become a Peer Mentor');

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.mentor.apply.store'), mentorApplicationPayload());

    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.mentor.application'))
        ->assertOk()
        ->assertSee('Subject assessments');
});
