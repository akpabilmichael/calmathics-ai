<?php

use App\Enums\Peer\SchoolRequestStatus;
use App\Models\AcademicProgramme;
use App\Models\CurriculumSubject;
use App\Models\Peer\AuditLog;
use App\Models\Peer\PeerProfile;
use App\Models\Peer\SchoolRequest;
use App\Models\Peer\Setting;
use App\Models\Region;
use App\Models\School;
use App\Models\User;
use Database\Seeders\PeerLearningReferenceSeeder;

beforeEach(function () {
    $this->seed(PeerLearningReferenceSeeder::class);

    $this->region = Region::query()->where('code', 'GA')->firstOrFail();
    $this->programme = AcademicProgramme::query()->where('slug', 'general_science')->firstOrFail();
    $this->core = CurriculumSubject::query()->where('slug', 'core_mathematics')->firstOrFail();
    $this->admin = User::factory()->admin()->create();
});

test('guests are sent to the staff login from peer learning admin', function () {
    $this->get(route('admin.peer.dashboard'))->assertRedirect(route('staff.login'));
});

test('students cannot access peer learning administration', function () {
    $student = User::factory()->verified()->create();

    $this->actingAs($student)
        ->get(route('admin.peer.dashboard'))
        ->assertForbidden();
});

test('an admin can view the peer learning dashboard', function () {
    $this->actingAs($this->admin)
        ->get(route('admin.peer.dashboard'))
        ->assertOk()
        ->assertSee('Peer Learning administration')
        ->assertSee('School requests')
        ->assertSee('School verification queue');
});

test('an admin can create a school and the action is audited', function () {
    $this->actingAs($this->admin)->post(route('admin.peer.schools.store'), [
        'name' => 'Accra Model Senior High School',
        'region_id' => $this->region->id,
        'district' => 'Accra Metro',
        'ownership' => 'public',
        'gender' => 'mixed',
        'is_active' => '1',
        'is_verified' => '1',
    ])->assertRedirect(route('admin.peer.schools.index'));

    $school = School::query()->where('name', 'Accra Model Senior High School')->firstOrFail();

    expect($school->region_id)->toBe($this->region->id)
        ->and($school->is_active)->toBeTrue()
        ->and($school->is_verified)->toBeTrue()
        ->and(AuditLog::query()->where('action', 'school.created')->exists())->toBeTrue();
});

test('an admin cannot create a duplicate school in the same region', function () {
    School::factory()->create([
        'name' => 'Existing Senior High School',
        'region_id' => $this->region->id,
    ]);

    $this->actingAs($this->admin)->post(route('admin.peer.schools.store'), [
        'name' => 'Existing Senior High School',
        'region_id' => $this->region->id,
        'is_active' => '1',
    ])->assertSessionHasErrors('name');

    expect(School::query()->where('name', 'Existing Senior High School')->count())->toBe(1);
});

test('an admin can update and verify a school directory entry', function () {
    $school = School::factory()->unverified()->create([
        'region_id' => $this->region->id,
        'name' => 'Old Name Senior High',
    ]);

    $this->actingAs($this->admin)->patch(route('admin.peer.schools.update', $school), [
        'name' => 'New Name Senior High',
        'region_id' => $this->region->id,
        'district' => 'Tema',
        'ownership' => 'mission',
        'gender' => 'girls',
        'is_active' => '1',
        'is_verified' => '0',
    ])->assertRedirect(route('admin.peer.schools.index'));

    expect($school->fresh()->name)->toBe('New Name Senior High')
        ->and($school->fresh()->ownership)->toBe('mission');

    $this->actingAs($this->admin)
        ->patch(route('admin.peer.schools.verify', $school))
        ->assertRedirect();

    expect($school->fresh()->is_verified)->toBeTrue();
});

test('approving a school request creates a school and links the requesting profile', function () {
    $user = User::factory()->verified()->create();
    $profile = PeerProfile::factory()->create([
        'user_id' => $user->id,
        'region_id' => $this->region->id,
        'school_id' => null,
    ]);

    $schoolRequest = SchoolRequest::create([
        'user_id' => $user->id,
        'peer_profile_id' => $profile->id,
        'proposed_name' => 'Community Senior High School',
        'region_id' => $this->region->id,
        'district' => 'Ga East',
        'status' => SchoolRequestStatus::Pending,
    ]);

    $this->actingAs($this->admin)->patch(route('admin.peer.school-requests.review', $schoolRequest), [
        'decision' => 'approved',
        'review_notes' => 'Confirmed with the regional list.',
    ])->assertRedirect();

    $schoolRequest->refresh();
    $profile->refresh();

    expect($schoolRequest->status)->toBe(SchoolRequestStatus::Approved)
        ->and($schoolRequest->created_school_id)->not->toBeNull()
        ->and($profile->school_id)->toBe($schoolRequest->created_school_id)
        ->and(AuditLog::query()->where('action', 'school_request.approved')->exists())->toBeTrue();
});

test('rejecting a school request requires a reason', function () {
    $user = User::factory()->verified()->create();
    $schoolRequest = SchoolRequest::create([
        'user_id' => $user->id,
        'proposed_name' => 'Unclear School Name',
        'region_id' => $this->region->id,
        'status' => SchoolRequestStatus::Pending,
    ]);

    $this->actingAs($this->admin)->patch(route('admin.peer.school-requests.review', $schoolRequest), [
        'decision' => 'rejected',
    ])->assertSessionHasErrors('review_notes');

    $this->actingAs($this->admin)->patch(route('admin.peer.school-requests.review', $schoolRequest), [
        'decision' => 'rejected',
        'review_notes' => 'The school could not be verified from the submitted details.',
    ])->assertRedirect();

    expect($schoolRequest->fresh()->status)->toBe(SchoolRequestStatus::Rejected);
});

test('an admin can manage the subject, programme and region catalog', function () {
    $this->actingAs($this->admin)->post(route('admin.peer.catalog.subjects.store'), [
        'name' => 'Additional Mathematics',
        'slug' => 'additional_mathematics',
        'is_active' => '1',
        'sort_order' => 7,
    ])->assertRedirect();

    $subject = CurriculumSubject::query()->where('slug', 'additional_mathematics')->firstOrFail();

    expect($subject->name)->toBe('Additional Mathematics')
        ->and($subject->is_active)->toBeTrue();

    $this->actingAs($this->admin)->patch(route('admin.peer.catalog.subjects.update', $subject), [
        'name' => 'Additional Mathematics',
        'is_active' => '0',
        'sort_order' => 8,
    ])->assertRedirect();

    expect($subject->fresh()->is_active)->toBeFalse();

    $this->actingAs($this->admin)->post(route('admin.peer.catalog.programmes.store'), [
        'name' => 'Sports Science',
        'slug' => 'sports_science',
        'is_active' => '1',
        'sort_order' => 8,
    ])->assertRedirect();

    expect(AcademicProgramme::query()->where('slug', 'sports_science')->exists())->toBeTrue();

    $this->actingAs($this->admin)->patch(route('admin.peer.catalog.regions.update', $this->region), [
        'is_active' => '0',
        'sort_order' => 20,
    ])->assertRedirect();

    expect($this->region->fresh()->is_active)->toBeFalse();
});

test('an admin can update peer learning settings', function () {
    $this->actingAs($this->admin)->patch(route('admin.peer.settings.update'), [
        'minimum_age' => 13,
        'guardian_consent_age' => 18,
        'conduct_policy_version' => '2026-12',
        'default_max_mentees' => 6,
        'request_expiry_days' => 10,
        'auto_hide_report_threshold' => 4,
        'school_verification_required_for_mentors' => '1',
        'feature_mentor_applications' => '1',
    ])->assertRedirect();

    expect(Setting::query()->where('key', 'minimum_age')->first()->value)->toBe(13)
        ->and(Setting::query()->where('key', 'conduct_policy_version')->first()->value)->toBe('2026-12')
        ->and(Setting::query()->where('key', 'feature_mentor_applications')->first()->value)->toBeTrue();
});

test('all peer learning admin screens render', function () {
    $school = School::factory()->create(['region_id' => $this->region->id]);

    $this->actingAs($this->admin)->get(route('admin.peer.schools.index'))->assertOk()->assertSee('School directory');
    $this->actingAs($this->admin)->get(route('admin.peer.schools.create'))->assertOk()->assertSee('Add a school');
    $this->actingAs($this->admin)->get(route('admin.peer.schools.edit', $school))->assertOk()->assertSee('Edit school');
    $this->actingAs($this->admin)->get(route('admin.peer.school-requests.index'))->assertOk()->assertSee('School requests');
    $this->actingAs($this->admin)->get(route('admin.peer.verifications.index'))->assertOk()->assertSee('School verification queue');
    $this->actingAs($this->admin)->get(route('admin.peer.catalog.index'))->assertOk()->assertSee('Subjects, programmes and regions');
    $this->actingAs($this->admin)->get(route('admin.peer.settings.index'))->assertOk()->assertSee('Platform settings');
});

test('a student cannot access the catalog administration', function () {
    $student = User::factory()->verified()->create();

    $this->actingAs($student)
        ->get(route('admin.peer.catalog.index'))
        ->assertForbidden();
});
