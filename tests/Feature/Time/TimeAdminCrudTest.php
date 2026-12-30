<?php

use App\Models\AcademicProgramme;
use App\Models\School;
use App\Models\Time\TimeReport;
use App\Models\Time\TimeSchoolProfile;
use App\Models\Time\TimeStudentAssessment;
use App\Models\Time\TimeTraining;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('manages TiME schools, training sessions, partners and coordinators', function () {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();
    $school = School::factory()->create();
    $programme = AcademicProgramme::factory()->create();

    $this->actingAs($admin)->get(route('admin.time.schools.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.time.schools.create'))->assertOk();

    $this->actingAs($admin)
        ->post(route('admin.time.schools.store'), [
            'school_id' => $school->id,
            'status' => 'active',
            'pre_assessment_open' => '1',
            'post_assessment_open' => '1',
            'logo' => UploadedFile::fake()->image('school.png', 200, 100),
            'coordinator_name' => 'Ama Coordinator',
            'coordinator_phone' => '0240000000',
            'enrolled_on' => now()->toDateString(),
        ])
        ->assertRedirect(route('admin.time.schools.index'));

    $profile = TimeSchoolProfile::query()->firstOrFail();

    expect($profile->pre_assessment_open)->toBeTrue()
        ->and($profile->post_assessment_open)->toBeTrue()
        ->and($profile->logo_path)->not->toBeNull();

    $this->actingAs($admin)->get(route('admin.time.schools.edit', $profile))->assertOk();

    $this->actingAs($admin)
        ->put(route('admin.time.schools.update', $profile), [
            'name' => $school->name,
            'region_id' => $school->region_id,
            'district' => $school->district,
            'status' => 'paused',
            'coordinator_name' => 'Ama Coordinator',
        ])
        ->assertRedirect(route('admin.time.schools.index'));

    expect($profile->fresh()->status)->toBe('paused');

    $this->actingAs($admin)
        ->patch(route('admin.time.schools.assessment', $profile), ['assessment' => 'pre'])
        ->assertRedirect();

    expect($profile->fresh()->pre_assessment_open)->toBeTrue();

    $this->actingAs($admin)->get(route('admin.time.trainings.create'))->assertOk();

    $this->actingAs($admin)
        ->get(route('admin.time.trainings.create', ['school' => $school->id]))
        ->assertOk()
        ->assertSee('TiME teacher training — '.$school->name)
        ->assertSee('name="school_id"', false);

    $this->actingAs($admin)
        ->post(route('admin.time.trainings.store'), [
            'school_id' => $school->id,
            'title' => 'TiME workshop',
            'type' => 'combined',
            'status' => 'planned',
            'starts_at' => now()->addDay()->format('Y-m-d\TH:i'),
            'teachers_expected' => 12,
            'teachers_attended' => 0,
            'students_target' => 40,
        ])
        ->assertRedirect();

    $training = TimeTraining::query()->firstOrFail();

    $this->actingAs($admin)->get(route('admin.time.trainings.show', $training))->assertOk()->assertSee('TiME workshop');
    $this->actingAs($admin)->get(route('admin.time.trainings.edit', $training))->assertOk();
    $this->actingAs($admin)->get(route('time.training.landing', $training->public_token))->assertOk();

    $this->actingAs($admin)
        ->put(route('admin.time.trainings.update', $training), [
            'school_id' => $school->id,
            'title' => 'TiME workshop updated',
            'type' => 'combined',
            'status' => 'completed',
            'teachers_expected' => 12,
            'teachers_attended' => 10,
            'students_target' => 40,
        ])
        ->assertRedirect(route('admin.time.trainings.show', $training));

    expect($training->fresh()->status)->toBe('completed');

    $this->actingAs($admin)
        ->get(route('admin.time.dashboard'))
        ->assertOk()
        ->assertSee('TiME workshop updated');

    $this->actingAs($admin)->get(route('admin.time.schools.index'))->assertOk()->assertSee($school->name);

    $this->actingAs($admin)->get(route('admin.time.partners.index'))->assertOk();

    $this->actingAs($admin)
        ->post(route('admin.time.partners.store'), [
            'name' => 'Partner One',
            'logo' => UploadedFile::fake()->image('partner.png', 200, 80),
            'website_url' => 'https://example.com',
            'is_active' => '1',
            'sort_order' => 1,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('time_partners', ['name' => 'Partner One']);

    $this->actingAs($admin)->get(route('admin.time.coordinators.index'))->assertOk();

    $this->actingAs($admin)
        ->post(route('admin.time.coordinators.store'), [
            'name' => 'Programme Coordinator',
            'email' => 'coordinator@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('users', [
        'email' => 'coordinator@example.com',
        'role' => 'coordinator',
    ]);

    $this->actingAs($admin)->get(route('admin.time.students.create'))->assertOk();
    $this->actingAs($admin)->get(route('admin.time.students.import'))->assertOk();
    $this->actingAs($admin)->get(route('admin.time.students.batches'))->assertOk();

    $this->actingAs($admin)
        ->post(route('admin.time.students.batches.store'), [
            'school_id' => $school->id,
            'academic_programme_id' => $programme->id,
            'level' => 'shs2',
            'assessment_date' => now()->toDateString(),
            'expected_count' => 25,
        ])
        ->assertRedirect();

    $this->actingAs($admin)->get(route('admin.time.trainings.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.time.students.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.time.teachers.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.time.teachers.export'))->assertOk();
    $this->actingAs($admin)->get(route('admin.time.reports.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.time.reports.create'))->assertOk();
});

it('removes a school from the TiME programme without deleting the school directory record', function () {
    $admin = User::factory()->admin()->create();
    $school = School::factory()->create();

    $profile = TimeSchoolProfile::create([
        'school_id' => $school->id,
        'status' => 'active',
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.time.schools.destroy', $profile))
        ->assertRedirect(route('admin.time.schools.index'));

    $this->assertDatabaseMissing('time_school_profiles', ['id' => $profile->id]);
    $this->assertDatabaseHas('schools', ['id' => $school->id]);
});

it('edits an existing student response and opens report settings', function () {
    $admin = User::factory()->admin()->create();
    $school = School::factory()->create();
    $programme = AcademicProgramme::factory()->create();

    $payload = [
        'school_id' => $school->id,
        'academic_programme_id' => $programme->id,
        'level' => 'shs1',
        'sex' => 'male',
        'response_code' => 'STU-26-0001-EDIT',
        'assessment_date' => now()->toDateString(),
        'source' => 'paper_entry',
    ];

    foreach (config('time.student.competencies') as $competency) {
        $payload[$competency['key']] = 2;
    }

    $assessment = TimeStudentAssessment::create($payload);

    $this->actingAs($admin)->get(route('admin.time.students.edit', $assessment))->assertOk();

    $update = $payload;
    unset($update['response_code'], $update['source']);
    $update['sex'] = 'female';
    foreach (config('time.student.competencies') as $competency) {
        $update[$competency['key']] = 4;
    }

    $this->actingAs($admin)
        ->put(route('admin.time.students.update', $assessment), $update)
        ->assertRedirect(route('admin.time.students.show', $assessment));

    expect($assessment->fresh()->sex)->toBe('female')
        ->and($assessment->fresh()->competency_1)->toBe(4);

    $report = TimeReport::create([
        'type' => 'school',
        'school_id' => $school->id,
        'title' => 'Test report',
        'include_teachers' => true,
        'include_students' => true,
        'status' => 'draft',
        'created_by' => $admin->id,
    ]);

    $this->actingAs($admin)->get(route('admin.time.reports.show', $report))->assertOk();
    $this->actingAs($admin)->get(route('admin.time.reports.edit', $report))->assertOk();
});
