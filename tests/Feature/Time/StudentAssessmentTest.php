<?php

use App\Models\AcademicProgramme;
use App\Models\School;
use App\Models\Time\TimeStudentAssessment;
use App\Models\User;
use Illuminate\Http\UploadedFile;

function studentPayload(School $school, AcademicProgramme $programme): array
{
    $payload = [
        'school_id' => $school->id,
        'academic_programme_id' => $programme->id,
        'level' => 'shs2',
        'sex' => 'female',
        'started_level' => 'shs1',
        'still_using_shs1_calculator' => '1',
        'current_calculator_model' => 'fx-991es-plus',
        'wassce_calculator_model' => 'fx-991es-plus',
        'wassce_section' => 'both',
        'assessment_date' => now()->toDateString(),
    ];

    foreach (config('time.student.competencies') as $competency) {
        $payload[$competency['key']] = 3;
    }

    return $payload;
}

it('stores an anonymous student response and generates a response code', function () {
    $admin = User::factory()->admin()->create();
    $school = School::factory()->create();
    $programme = AcademicProgramme::factory()->create();

    $response = $this->actingAs($admin)
        ->post(route('admin.time.students.store'), studentPayload($school, $programme));

    $assessment = TimeStudentAssessment::query()->firstOrFail();

    $response->assertRedirect(route('admin.time.students.show', $assessment));
    expect($assessment->response_code)->toStartWith('STU-')
        ->and($assessment->source)->toBe('paper_entry')
        ->and($assessment->competency_25)->toBe(3);

    $this->actingAs($admin)
        ->get(route('admin.time.students.show', $assessment))
        ->assertOk()
        ->assertSee($assessment->response_code)
        ->assertSee('Self-reported, not observed competency');
});

it('validates and imports a student CSV file', function () {
    $admin = User::factory()->admin()->create();
    $school = School::factory()->create();
    $programme = AcademicProgramme::factory()->create();

    $headers = array_merge([
        'sex',
        'started_level',
        'still_using_shs1_calculator',
        'calculator_fate',
        'current_calculator_model',
        'wassce_calculator_model',
        'wassce_section',
    ], array_map(fn ($competency) => $competency['key'], config('time.student.competencies')));

    $row = ['female', 'shs1', 'yes', '', 'fx-991es-plus', 'fx-991es-plus', 'both'];
    for ($i = 1; $i <= 25; $i++) {
        $row[] = 4;
    }

    $csv = implode(',', $headers)."\n".implode(',', $row);
    $file = UploadedFile::fake()->createWithContent('students.csv', $csv);

    $preview = $this->actingAs($admin)->post(route('admin.time.students.import.preview'), [
        'school_id' => $school->id,
        'academic_programme_id' => $programme->id,
        'level' => 'shs3',
        'assessment_date' => now()->toDateString(),
        'file' => $file,
    ]);

    $preview->assertOk()->assertSee('Import preview')->assertSee('1 valid row');

    $this->actingAs($admin)
        ->post(route('admin.time.students.import.store'))
        ->assertRedirect(route('admin.time.students.index', ['school' => $school->id]));

    expect(TimeStudentAssessment::query()->count())->toBe(1);

    $assessment = TimeStudentAssessment::query()->firstOrFail();
    expect($assessment->source)->toBe('csv')
        ->and($assessment->level)->toBe('shs3')
        ->and($assessment->competency_1)->toBe(4);
});

it('restricts the student paper questionnaire to TiME staff and downloads it as a PDF', function () {
    $this->get(route('time.student.paper.pdf'))
        ->assertRedirect(route('staff.login'));

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('time.student.paper.pdf'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->actingAs($admin)
        ->get(route('time.student.paper.docx'))
        ->assertOk()
        ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
});
