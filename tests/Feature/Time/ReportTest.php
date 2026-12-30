<?php

use App\Models\School;
use App\Models\Time\TimeReport;
use App\Models\Time\TimeStudentAssessment;
use App\Models\Time\TimeTeacherAssessment;
use App\Models\Time\TimeTeacherParticipant;
use App\Models\Time\TimeTraining;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

function makeTeacherPair(School $school, TimeTraining $training, int $before, int $after): TimeTeacherParticipant
{
    $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $school->name), 0, 3));

    $participant = TimeTeacherParticipant::create([
        'training_id' => $training->id,
        'school_id' => $school->id,
        'participant_code' => $prefix.'-26-'.str_pad((string) $school->id, 4, '0', STR_PAD_LEFT).'-'.strtoupper(fake()->lexify('????')),
        'sex' => 'female',
        'experience_band' => '1-5',
        'previous_training' => false,
        'match_status' => 'matched',
        'pre_completed_at' => now()->subDays(10),
        'post_completed_at' => now()->subDays(2),
    ]);

    foreach (['pre' => $before, 'post' => $after] as $phase => $value) {
        $payload = [
            'participant_id' => $participant->id,
            'school_id' => $school->id,
            'training_id' => $training->id,
            'phase' => $phase,
            'instrument_version' => config('time.version'),
            'calculator_models' => ['fx-991es-plus'],
            'student_access_band' => '51-75',
            'wassce_contribution_band' => '76-100',
            'wassce_section' => 'both',
            'dependence_attitude' => 3,
            'cheating_attitude' => 4,
            'textbook_awareness' => 'seen',
            'training_relevance' => $phase === 'post' ? 5 : null,
            'training_practical' => $phase === 'post' ? 4 : null,
            'training_useful_apps' => $phase === 'post' ? 'Tables of values and statistics.' : null,
            'training_support' => $phase === 'post' ? 'A follow-up school visit.' : null,
            'submitted_at' => $phase === 'pre' ? now()->subDays(10) : now()->subDays(2),
        ];

        foreach (config('time.teacher.competencies') as $competency) {
            $payload[$competency['key']] = $value;
        }

        TimeTeacherAssessment::create($payload);
    }

    return $participant;
}

it('builds, previews and downloads a school report with fallback interpretation', function () {
    config(['services.anthropic.api_key' => null]);

    $admin = User::factory()->admin()->create();
    $school = School::factory()->create();
    $training = TimeTraining::create([
        'school_id' => $school->id,
        'title' => 'TiME training',
        'type' => 'combined',
        'status' => 'completed',
        'starts_at' => now()->subDays(12),
        'teachers_expected' => 10,
        'teachers_attended' => 8,
        'students_target' => 30,
    ]);

    makeTeacherPair($school, $training, 2, 4);

    $studentPayload = [
        'school_id' => $school->id,
        'level' => 'shs2',
        'sex' => 'male',
        'response_code' => 'STU-26-0001-TEST',
        'current_calculator_model' => 'fx-991es-plus',
        'wassce_calculator_model' => 'fx-991es-plus',
        'wassce_section' => 'both',
        'assessment_date' => now()->subDays(3),
        'source' => 'paper_entry',
    ];

    foreach (config('time.student.competencies') as $competency) {
        $studentPayload[$competency['key']] = 3;
    }

    TimeStudentAssessment::create($studentPayload);

    $this->actingAs($admin)
        ->post(route('admin.time.reports.store'), [
            'type' => 'school',
            'school_id' => $school->id,
            'period_start' => now()->subMonth()->toDateString(),
            'period_end' => now()->toDateString(),
            'include_teachers' => '1',
            'include_students' => '1',
        ])
        ->assertRedirect();

    $report = TimeReport::query()->firstOrFail();

    $this->actingAs($admin)
        ->post(route('admin.time.reports.snapshot', $report))
        ->assertRedirect();

    $report->refresh();

    expect($report->data_snapshot)->not->toBeNull()
        ->and($report->data_snapshot['overview']['teachers'])->toBe(1)
        ->and($report->data_snapshot['overview']['matched'])->toBe(1)
        ->and($report->data_snapshot['overview']['students'])->toBe(1)
        ->and($report->data_snapshot['monitoring']['teachers_attended'])->toBe(1);

    $this->actingAs($admin)
        ->get(route('admin.time.reports.preview', $report))
        ->assertOk()
        ->assertSee('Project rationale')
        ->assertSee('Executive summary')
        ->assertSee('Teacher findings')
        ->assertSee('Student findings')
        ->assertSee('Tables of values and statistics.')
        ->assertSee('A follow-up school visit.');

    $this->actingAs($admin)
        ->get(route('admin.time.reports.pdf', $report))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->actingAs($admin)
        ->get(route('admin.time.reports.docx', $report))
        ->assertOk()
        ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

    $this->actingAs($admin)
        ->post(route('admin.time.reports.finalise', $report))
        ->assertSessionHasErrors('finalise');

    $this->actingAs($admin)
        ->post(route('admin.time.reports.ai', $report))
        ->assertRedirect();

    $report->refresh();

    expect($report->ai_sections)->not->toBeNull()
        ->and($report->ai_sections)->toHaveKeys(['executive_summary', 'teacher_findings', 'student_findings', 'conclusion'])
        ->and($report->ai_status)->toBe('fallback');

    $this->actingAs($admin)
        ->post(route('admin.time.reports.finalise', $report))
        ->assertRedirect();

    $report->refresh();

    expect($report->status)->toBe('finalised')
        ->and($report->finalised_at)->not->toBeNull();

    $this->actingAs($admin)
        ->get(route('admin.time.reports.pdf', $report))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('admin.time.reports.docx', $report))
        ->assertOk();

    $report->refresh();
    $docxPath = Storage::disk('local')->path($report->docx_path);
    $zip = new ZipArchive;
    $zip->open($docxPath);
    $documentXml = $zip->getFromName('word/document.xml');
    $zip->close();

    expect($documentXml)->toContain('Key findings');
});

it('deletes a generated report and its files', function () {
    $admin = User::factory()->admin()->create();
    $school = School::factory()->create();
    $training = TimeTraining::create([
        'school_id' => $school->id,
        'title' => 'Report deletion training',
        'type' => 'combined',
        'status' => 'completed',
        'starts_at' => now()->subDays(10),
    ]);

    makeTeacherPair($school, $training, 2, 4);

    $report = TimeReport::create([
        'type' => 'school',
        'school_id' => $school->id,
        'title' => 'Delete me',
        'include_teachers' => true,
        'include_students' => false,
        'status' => 'data_ready',
        'created_by' => $admin->id,
    ]);

    $this->actingAs($admin)
        ->post(route('admin.time.reports.snapshot', $report))
        ->assertRedirect();

    $this->actingAs($admin)
        ->get(route('admin.time.reports.pdf', $report))
        ->assertOk();

    $report->refresh();
    $pdfPath = Storage::disk('local')->path($report->pdf_path);

    expect(is_file($pdfPath))->toBeTrue();

    $this->actingAs($admin)
        ->delete(route('admin.time.reports.destroy', $report))
        ->assertRedirect(route('admin.time.reports.index'));

    $this->assertDatabaseMissing('time_reports', ['id' => $report->id]);
    expect(is_file($pdfPath))->toBeFalse();
});

it('builds a programme report with a school-level summary', function () {
    config(['services.anthropic.api_key' => null]);

    $admin = User::factory()->admin()->create();
    $schoolA = School::factory()->create();
    $schoolB = School::factory()->create();

    $trainingA = TimeTraining::create([
        'school_id' => $schoolA->id,
        'title' => 'TiME training A',
        'type' => 'combined',
        'status' => 'completed',
        'starts_at' => now()->subDays(12),
    ]);

    $trainingB = TimeTraining::create([
        'school_id' => $schoolB->id,
        'title' => 'TiME training B',
        'type' => 'combined',
        'status' => 'completed',
        'starts_at' => now()->subDays(11),
    ]);

    makeTeacherPair($schoolA, $trainingA, 2, 4);
    makeTeacherPair($schoolB, $trainingB, 3, 4);

    $this->actingAs($admin)
        ->post(route('admin.time.reports.store'), [
            'type' => 'programme',
            'period_start' => now()->subMonth()->toDateString(),
            'period_end' => now()->toDateString(),
            'include_teachers' => '1',
        ])
        ->assertRedirect();

    $report = TimeReport::query()->firstOrFail();

    $this->actingAs($admin)
        ->post(route('admin.time.reports.snapshot', $report))
        ->assertRedirect();

    $this->actingAs($admin)
        ->get(route('admin.time.reports.preview', $report))
        ->assertOk()
        ->assertSee('School-level response summary')
        ->assertSee($schoolA->name)
        ->assertSee($schoolB->name);

    $this->actingAs($admin)
        ->get(route('admin.time.reports.pdf', $report))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('admin.time.reports.docx', $report))
        ->assertOk();
});

it('creates a non-technical report and omits a student section with no responses', function () {
    config(['services.anthropic.api_key' => null]);

    $admin = User::factory()->admin()->create();
    $school = School::factory()->create();
    $training = TimeTraining::create([
        'school_id' => $school->id,
        'title' => 'Non-technical report training',
        'type' => 'combined',
        'status' => 'completed',
        'starts_at' => now()->subDays(10),
    ]);

    makeTeacherPair($school, $training, 2, 4);

    $this->actingAs($admin)
        ->post(route('admin.time.reports.store'), [
            'type' => 'school',
            'school_id' => $school->id,
            'report_basis' => 'both',
            'report_style' => 'non_technical',
            'period_start' => now()->subMonth()->toDateString(),
            'period_end' => now()->toDateString(),
        ])
        ->assertRedirect();

    $report = TimeReport::query()->firstOrFail();

    expect($report->report_style)->toBe('non_technical')
        ->and($report->include_teachers)->toBeTrue()
        ->and($report->include_students)->toBeTrue();

    $this->actingAs($admin)
        ->post(route('admin.time.reports.snapshot', $report))
        ->assertRedirect();

    $this->actingAs($admin)
        ->get(route('admin.time.reports.preview', $report))
        ->assertOk()
        ->assertSee('Non-technical report')
        ->assertSee('Teacher findings')
        ->assertDontSee('Programme objectives')
        ->assertSee('Recommended support')
        ->assertSee('Tables of values and statistics.')
        ->assertSee('A follow-up school visit.')
        ->assertSee('Student assessment was not carried out')
        ->assertDontSee('Student findings');

    $this->actingAs($admin)
        ->get(route('admin.time.reports.pdf', $report))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('admin.time.reports.docx', $report))
        ->assertOk();
});
