<?php

use App\Models\School;
use App\Models\Time\TimePartner;
use App\Models\Time\TimeReport;
use App\Models\Time\TimeSchoolProfile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('places selected partner logos on the report preview cover', function () {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();
    $school = School::factory()->create();

    $schoolLogo = UploadedFile::fake()->image('school.png', 160, 160);
    Storage::disk('public')->put('time/schools/school.png', file_get_contents($schoolLogo->getRealPath()));

    TimeSchoolProfile::create([
        'school_id' => $school->id,
        'status' => 'active',
        'logo_path' => 'time/schools/school.png',
    ]);

    $logo = UploadedFile::fake()->image('partner.png', 200, 80);
    Storage::disk('public')->put('time/partners/partner.png', file_get_contents($logo->getRealPath()));

    $partner = TimePartner::create([
        'name' => 'Partner One',
        'logo_path' => 'time/partners/partner.png',
        'is_active' => true,
        'sort_order' => 1,
    ]);

    $report = TimeReport::create([
        'type' => 'school',
        'school_id' => $school->id,
        'title' => 'Partner cover test',
        'include_teachers' => false,
        'include_students' => false,
        'partner_ids' => [$partner->id],
        'status' => 'draft',
        'created_by' => $admin->id,
    ]);

    $this->actingAs($admin)
        ->post(route('admin.time.reports.snapshot', $report))
        ->assertRedirect();

    $this->actingAs($admin)
        ->get(route('admin.time.reports.preview', $report))
        ->assertOk()
        ->assertSee('In partnership with')
        ->assertSee('Partner One');

    $this->actingAs($admin)
        ->get(route('admin.time.reports.pdf', $report))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->actingAs($admin)
        ->get(route('admin.time.reports.docx', $report))
        ->assertOk();
});
