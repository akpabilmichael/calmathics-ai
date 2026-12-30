<?php

use App\Models\School;
use App\Models\Time\TimeSchoolProfile;
use App\Models\User;

it('allows administrators and coordinators into the TiME dashboard', function () {
    $admin = User::factory()->admin()->create();
    $coordinator = User::factory()->verified()->create(['role' => 'coordinator']);

    $this->actingAs($admin)
        ->get(route('admin.time.dashboard'))
        ->assertOk()
        ->assertSee('Assessment and reporting dashboard');

    $this->actingAs($coordinator)
        ->get(route('admin.time.dashboard'))
        ->assertOk();
});

it('blocks students from the TiME dashboard', function () {
    $student = User::factory()->verified()->create();

    $this->actingAs($student)
        ->get(route('admin.time.dashboard'))
        ->assertForbidden();
});

it('redirects guests to the staff login page', function () {
    $this->get(route('admin.time.dashboard'))
        ->assertRedirect(route('staff.login'));
});

it('opens the public TiME assessment portal without authentication', function () {
    $this->get(route('time.landing'))
        ->assertOk()
        ->assertSee('Teacher assessment portal')
        ->assertDontSee('Download paper questionnaire')
        ->assertDontSee('View paper questionnaire');

    $this->get(route('time.student.paper'))
        ->assertRedirect(route('staff.login'));
});

it('lists registered TiME schools alphabetically and reveals assessment options only after selection', function () {
    $alpha = School::factory()->create(['name' => 'Alpha Academy Senior High School']);
    $beta = School::factory()->create(['name' => 'Beta College Senior High School']);

    TimeSchoolProfile::create([
        'school_id' => $alpha->id,
        'status' => 'active',
        'pre_assessment_open' => true,
        'post_assessment_open' => false,
    ]);

    TimeSchoolProfile::create([
        'school_id' => $beta->id,
        'status' => 'active',
        'pre_assessment_open' => false,
        'post_assessment_open' => false,
    ]);

    $this->get(route('time.landing'))
        ->assertOk()
        ->assertSee('Choose your school')
        ->assertSeeInOrder(['Alpha Academy Senior High School', 'Beta College Senior High School'])
        ->assertDontSee('Section A · Teacher information')
        ->assertDontSee('Start pre-training questionnaire');

    $this->get(route('time.school', $alpha))
        ->assertOk()
        ->assertSee('Pre-training questionnaire')
        ->assertSee('Post-training questionnaire')
        ->assertSee('Open')
        ->assertSee('Closed')
        ->assertSee('training has not yet taken place');
});
