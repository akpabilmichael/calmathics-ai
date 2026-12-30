<?php

use App\Models\School;
use App\Models\Time\TimeSchoolProfile;
use App\Models\Time\TimeTeacherAssessment;
use App\Models\Time\TimeTeacherParticipant;
use App\Models\Time\TimeTraining;
use App\Models\User;

function openTeacherAssessments(School $school): TimeSchoolProfile
{
    return TimeSchoolProfile::create([
        'school_id' => $school->id,
        'status' => 'active',
        'pre_assessment_open' => true,
        'post_assessment_open' => true,
    ]);
}

function teacherPrePayload(School $school, ?TimeTraining $training = null): array
{
    $payload = [
        'school_id' => $school->id,
        'training_id' => $training?->id,
        'sex' => 'male',
        'experience_band' => '6-10',
        'previous_training' => '0',
        'calculator_models' => ['fx-991es-plus', 'phone'],
        'student_access_band' => '51-75',
        'wassce_contribution_band' => '76-100',
        'wassce_section' => 'both',
        'dependence_attitude' => 3,
        'cheating_attitude' => 4,
        'textbook_awareness' => 'seen',
    ];

    foreach (config('time.teacher.competencies') as $competency) {
        $payload[$competency['key']] = 3;
    }

    return $payload;
}

function teacherPostPayload(): array
{
    $payload = [
        'wassce_contribution_band' => '76-100',
        'wassce_section' => 'both',
        'dependence_attitude' => 2,
        'cheating_attitude' => 4,
        'training_relevance' => 5,
        'training_practical' => 4,
        'training_useful_apps' => 'Tables of values and statistics.',
        'training_support' => 'A follow-up visit would help.',
    ];

    foreach (config('time.teacher.competencies') as $competency) {
        $payload[$competency['key']] = 4;
    }

    return $payload;
}

it('generates a participant code and confirmation slip on pre-training submission', function () {
    $school = School::factory()->create();
    openTeacherAssessments($school);

    $response = $this->post(route('time.teacher.pre.store'), teacherPrePayload($school));

    $participant = TimeTeacherParticipant::query()->firstOrFail();

    $response->assertRedirect(route('time.teacher.confirmation', $participant));
    $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $school->name), 0, 3));

    expect($participant->participant_code)->toStartWith($prefix.'-')
        ->and($participant->pre_completed_at)->not->toBeNull()
        ->and($participant->match_status)->toBe('unmatched_pre');

    $this->assertDatabaseHas('time_teacher_assessments', [
        'participant_id' => $participant->id,
        'phase' => 'pre',
        'competency_1' => 3,
    ]);

    $this->get(route('time.teacher.confirmation', $participant))
        ->assertOk()
        ->assertSee($participant->participant_code)
        ->assertSee('Save this code or take a screenshot now');

    $this->get(route('time.teacher.slip', $participant))
        ->assertOk()
        ->assertSee($participant->participant_code);

    $this->get(route('time.teacher.slip.pdf', $participant))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});

it('matches a post-training questionnaire to the pre-training code', function () {
    $school = School::factory()->create();
    openTeacherAssessments($school);
    $training = TimeTraining::create([
        'school_id' => $school->id,
        'title' => 'TiME training',
        'type' => 'combined',
        'status' => 'completed',
        'starts_at' => now()->subDay(),
    ]);

    $this->post(route('time.teacher.pre.store'), teacherPrePayload($school, $training));
    $participant = TimeTeacherParticipant::query()->firstOrFail();

    $this->post(route('time.teacher.post.find'), [
        'participant_code' => $participant->participant_code,
        'school_id' => $school->id,
        'training_id' => $training->id,
    ])->assertRedirect(route('time.teacher.post', $participant));

    $this->get(route('time.teacher.post', $participant))
        ->assertOk()
        ->assertSee('Your post-training responses will be matched');

    $response = $this->post(route('time.teacher.post.store', $participant), teacherPostPayload());

    $response->assertRedirect(route('time.teacher.confirmation', $participant));

    $participant->refresh();

    expect($participant->post_completed_at)->not->toBeNull()
        ->and($participant->match_status)->toBe('matched');

    expect(TimeTeacherAssessment::query()->where('participant_id', $participant->id)->where('phase', 'post')->exists())->toBeTrue();

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.time.teachers.index'))
        ->assertOk()
        ->assertSee($participant->participant_code);

    $this->actingAs($admin)
        ->get(route('admin.time.teachers.show', $participant))
        ->assertOk()
        ->assertSee($participant->participant_code)
        ->assertSee('Eleven competency areas');

    $this->get(route('time.teacher.confirmation', $participant))
        ->assertOk()
        ->assertSee('You do not need to keep')
        ->assertDontSee('Save this code or take a screenshot now')
        ->assertDontSee('Download confirmation slip');
});

it('allows staff to edit participant responses while assessments are closed', function () {
    $school = School::factory()->create();
    $profile = openTeacherAssessments($school);
    $training = TimeTraining::create([
        'school_id' => $school->id,
        'title' => 'Closed assessment training',
        'type' => 'combined',
        'status' => 'completed',
        'starts_at' => now()->subDay(),
    ]);

    $this->post(route('time.teacher.pre.store'), teacherPrePayload($school, $training));
    $participant = TimeTeacherParticipant::query()->firstOrFail();
    $this->post(route('time.teacher.post.store', $participant), teacherPostPayload());

    $profile->update(['pre_assessment_open' => false, 'post_assessment_open' => false]);

    $admin = User::factory()->admin()->create();
    $payload = [
        'sex' => 'female',
        'experience_band' => '11-15',
        'previous_training' => '1',
        'previous_training_details' => 'Previous workshop',
        'pre_calculator_models' => ['fx-991es-plus'],
        'pre_student_access_band' => '26-50',
        'pre_wassce_contribution_band' => '51-75',
        'pre_wassce_section' => 'theory',
        'pre_dependence_attitude' => 2,
        'pre_cheating_attitude' => 2,
        'pre_textbook_awareness' => 'used',
        'post_wassce_contribution_band' => '76-100',
        'post_wassce_section' => 'both',
        'post_dependence_attitude' => 1,
        'post_cheating_attitude' => 5,
        'post_training_relevance' => 5,
        'post_training_practical' => 5,
        'post_training_useful_apps' => 'Tables and statistics.',
        'post_training_support' => 'PLC follow-up.',
    ];

    foreach (config('time.teacher.competencies') as $competency) {
        $payload['pre_'.$competency['key']] = 4;
        $payload['post_'.$competency['key']] = 4;
    }

    $this->actingAs($admin)
        ->get(route('admin.time.teachers.edit', $participant))
        ->assertOk()
        ->assertSee($participant->participant_code);

    $this->actingAs($admin)
        ->put(route('admin.time.teachers.update', $participant), $payload)
        ->assertRedirect(route('admin.time.teachers.show', $participant));

    $participant->refresh();

    expect($participant->sex)->toBe('female')
        ->and($participant->match_status)->toBe('matched')
        ->and($participant->preAssessment->competency_1)->toBe(4)
        ->and($participant->postAssessment->competency_1)->toBe(4);
});

it('restricts blank teacher questionnaire downloads to TiME staff', function () {
    $this->get(route('time.teacher.pre.pdf'))
        ->assertRedirect(route('staff.login'));

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('time.teacher.pre.pdf'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->actingAs($admin)->get(route('time.teacher.pre.docx'))
        ->assertOk()
        ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

    $this->actingAs($admin)->get(route('time.teacher.post.pdf'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->actingAs($admin)->get(route('time.teacher.post.docx'))
        ->assertOk()
        ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
});

it('creates an explicitly unmatched post-only response when the code is unavailable', function () {
    $school = School::factory()->create();
    openTeacherAssessments($school);

    $response = $this->post(route('time.teacher.post.unmatched'), [
        'school_id' => $school->id,
    ]);

    $participant = TimeTeacherParticipant::query()->firstOrFail();

    $response->assertRedirect(route('time.teacher.post', $participant));
    expect($participant->match_status)->toBe('unmatched_post')
        ->and($participant->pre_completed_at)->toBeNull();
});

it('rejects an invalid participant code lookup without creating a record', function () {
    $school = School::factory()->create();
    openTeacherAssessments($school);

    $this->post(route('time.teacher.post.find'), [
        'participant_code' => 'TCH-99-9999-ZZZZ',
        'school_id' => $school->id,
    ])->assertSessionHasErrors('participant_code');

    expect(TimeTeacherParticipant::query()->count())->toBe(0);
});

it('blocks pre-training submission while the school assessment is closed', function () {
    $school = School::factory()->create();

    $this->post(route('time.teacher.pre.store'), teacherPrePayload($school))
        ->assertSessionHasErrors('school_id');

    expect(TimeTeacherParticipant::query()->count())->toBe(0);
});

it('blocks post-training access while the school post assessment is closed', function () {
    $school = School::factory()->create();
    TimeSchoolProfile::create([
        'school_id' => $school->id,
        'status' => 'active',
        'pre_assessment_open' => true,
        'post_assessment_open' => false,
    ]);

    $this->post(route('time.teacher.pre.store'), teacherPrePayload($school));
    $participant = TimeTeacherParticipant::query()->firstOrFail();

    $this->post(route('time.teacher.post.find'), [
        'participant_code' => $participant->participant_code,
        'school_id' => $school->id,
    ])->assertSessionHasErrors('participant_code');

    $this->get(route('time.teacher.post', $participant))
        ->assertOk()
        ->assertSee('Post-training assessment closed');
});

it('recovers a participant code from the same device when exactly one code exists', function () {
    $school = School::factory()->create();
    openTeacherAssessments($school);

    $this->post(route('time.teacher.pre.store'), teacherPrePayload($school));
    $participant = TimeTeacherParticipant::query()->firstOrFail();

    $this->post(route('time.teacher.post.recover'), [
        'school_id' => $school->id,
    ])->assertRedirect(route('time.teacher.post', $participant));
});
