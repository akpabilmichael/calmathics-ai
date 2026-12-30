<?php

use App\Enums\Peer\SchoolRequestStatus;
use App\Enums\Peer\SchoolVerificationStatus;
use App\Enums\Peer\ShsLevel;
use App\Enums\Peer\VerificationStatus;
use App\Models\AcademicProgramme;
use App\Models\CurriculumSubject;
use App\Models\Peer\PeerProfile;
use App\Models\Peer\SchoolRequest;
use App\Models\Peer\SchoolVerification;
use App\Models\Region;
use App\Models\School;
use App\Models\User;
use Database\Seeders\PeerLearningReferenceSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed(PeerLearningReferenceSeeder::class);

    $this->region = Region::query()->where('code', 'GA')->firstOrFail();
    $this->programme = AcademicProgramme::query()->where('slug', 'general_science')->firstOrFail();
    $this->core = CurriculumSubject::query()->where('slug', 'core_mathematics')->firstOrFail();
    $this->physics = CurriculumSubject::query()->where('slug', 'physics')->firstOrFail();
    $this->school = School::factory()->create(['region_id' => $this->region->id]);

    $this->user = User::factory()->verified()->create();
    $this->profile = PeerProfile::factory()->create([
        'user_id' => $this->user->id,
        'region_id' => $this->region->id,
        'school_id' => $this->school->id,
        'academic_programme_id' => $this->programme->id,
        'shs_level' => ShsLevel::Shs1,
    ]);

    $this->profile->subjectInterests()->create([
        'curriculum_subject_id' => $this->core->id,
    ]);
});

test('a student can view their own peer profile', function () {
    $this->actingAs($this->user)
        ->get(route('peer.profile'))
        ->assertOk()
        ->assertSee($this->profile->display_name)
        ->assertSee($this->school->name)
        ->assertSee('School verification');
});

test('profile policies prevent another student from viewing the profile', function () {
    $other = User::factory()->verified()->create();
    $admin = User::factory()->admin()->create();

    expect(Gate::forUser($other)->allows('view', $this->profile))->toBeFalse()
        ->and(Gate::forUser($admin)->allows('view', $this->profile))->toBeTrue();
});

test('a student can update their profile and availability', function () {
    $this->actingAs($this->user)->patch(route('peer.profile.update'), [
        'display_name' => 'Ama Updated',
        'bio' => 'I want to improve my understanding of motion.',
        'school_id' => $this->school->id,
        'region_id' => $this->region->id,
        'shs_level' => 'shs_2',
        'academic_programme_id' => $this->programme->id,
        'availability_days' => ['Tue', 'Thu'],
        'availability_times' => ['morning'],
    ])->assertRedirect(route('peer.profile'));

    $this->profile->refresh();

    expect($this->profile->display_name)->toBe('Ama Updated')
        ->and($this->profile->shs_level)->toBe(ShsLevel::Shs2)
        ->and($this->profile->availability_preferences['days'])->toBe(['Tue', 'Thu']);
});

test('changing school resets school verification', function () {
    $newSchool = School::factory()->create(['region_id' => $this->region->id]);
    $this->profile->update([
        'school_verification_status' => SchoolVerificationStatus::Verified,
        'school_verified_at' => now(),
        'school_verified_by' => User::factory()->admin()->create()->id,
    ]);

    $this->actingAs($this->user)->patch(route('peer.profile.update'), [
        'display_name' => $this->profile->display_name,
        'school_id' => $newSchool->id,
        'region_id' => $this->region->id,
        'shs_level' => 'shs_1',
        'academic_programme_id' => $this->programme->id,
    ])->assertRedirect(route('peer.profile'));

    $this->profile->refresh();

    expect($this->profile->school_id)->toBe($newSchool->id)
        ->and($this->profile->school_verification_status)->toBe(SchoolVerificationStatus::Unverified)
        ->and($this->profile->school_verified_at)->toBeNull();
});

test('changing school closes a pending verification', function () {
    $newSchool = School::factory()->create(['region_id' => $this->region->id]);

    $verification = SchoolVerification::factory()->create([
        'peer_profile_id' => $this->profile->id,
        'user_id' => $this->user->id,
        'school_id' => $this->school->id,
        'status' => VerificationStatus::Pending,
    ]);

    $this->actingAs($this->user)->patch(route('peer.profile.update'), [
        'display_name' => $this->profile->display_name,
        'school_id' => $newSchool->id,
        'region_id' => $this->region->id,
        'shs_level' => 'shs_1',
        'academic_programme_id' => $this->programme->id,
    ])->assertRedirect(route('peer.profile'));

    expect($verification->fresh()->status)->toBe(VerificationStatus::Rejected);
});

test('an admin cannot approve verification for a school the student has left', function () {
    $oldSchool = School::factory()->create(['region_id' => $this->region->id]);

    $verification = SchoolVerification::factory()->create([
        'peer_profile_id' => $this->profile->id,
        'user_id' => $this->user->id,
        'school_id' => $oldSchool->id,
        'status' => VerificationStatus::Pending,
    ]);

    $this->actingAs(User::factory()->admin()->create())
        ->patch(route('admin.peer.verifications.review', $verification), ['decision' => 'approved'])
        ->assertSessionHas('error');

    expect($verification->fresh()->status)->toBe(VerificationStatus::Pending);
});

test('a student can update their subjects', function () {
    $this->actingAs($this->user)->patch(route('peer.profile.subjects'), [
        'subject_interests' => [$this->physics->id],
        'learning_needs' => [$this->core->id],
    ])->assertRedirect(route('peer.profile'));

    $this->profile->refresh();

    expect($this->profile->subjectInterests()->pluck('curriculum_subject_id')->all())->toBe([$this->physics->id])
        ->and($this->profile->learningNeeds()->pluck('curriculum_subject_id')->all())->toBe([$this->core->id]);
});

test('a student can upload a school verification document', function () {
    Storage::fake('local');

    $this->actingAs($this->user)->post(route('peer.school-verifications.store'), [
        'evidence' => UploadedFile::fake()->image('school-id.jpg', 800, 600),
    ])->assertRedirect(route('peer.profile'));

    $verification = SchoolVerification::query()->where('peer_profile_id', $this->profile->id)->firstOrFail();

    expect($verification->status)->toBe(VerificationStatus::Pending)
        ->and($verification->evidence_path)->not->toBeNull()
        ->and($this->profile->fresh()->school_verification_status)->toBe(SchoolVerificationStatus::Pending);

    Storage::disk('local')->assertExists($verification->evidence_path);
});

test('a student cannot submit two verifications while one is pending', function () {
    Storage::fake('local');

    SchoolVerification::factory()->create([
        'peer_profile_id' => $this->profile->id,
        'user_id' => $this->user->id,
        'school_id' => $this->school->id,
        'status' => VerificationStatus::Pending,
    ]);

    $this->actingAs($this->user)->post(route('peer.school-verifications.store'), [
        'evidence' => UploadedFile::fake()->image('school-id.jpg'),
    ])->assertSessionHasErrors('evidence');

    expect(SchoolVerification::query()->where('peer_profile_id', $this->profile->id)->count())->toBe(1);
});

test('an admin can approve a school verification', function () {
    $admin = User::factory()->admin()->create();
    $verification = SchoolVerification::factory()->create([
        'peer_profile_id' => $this->profile->id,
        'user_id' => $this->user->id,
        'school_id' => $this->school->id,
        'status' => VerificationStatus::Pending,
    ]);

    $this->actingAs($admin)->patch(route('admin.peer.verifications.review', $verification), [
        'decision' => 'approved',
        'review_notes' => 'Document matches the school record.',
    ])->assertRedirect();

    $verification->refresh();
    $this->profile->refresh();

    expect($verification->status)->toBe(VerificationStatus::Approved)
        ->and($verification->reviewed_by)->toBe($admin->id)
        ->and($this->profile->school_verification_status)->toBe(SchoolVerificationStatus::Verified)
        ->and($this->profile->school_verified_by)->toBe($admin->id);
});

test('a non-admin cannot review a school verification', function () {
    $verification = SchoolVerification::factory()->create([
        'peer_profile_id' => $this->profile->id,
        'user_id' => $this->user->id,
        'school_id' => $this->school->id,
        'status' => VerificationStatus::Pending,
    ]);

    $this->actingAs($this->user)
        ->patch(route('admin.peer.verifications.review', $verification), ['decision' => 'approved'])
        ->assertForbidden();
});

test('verification evidence is private to administrators', function () {
    Storage::fake('local');

    $path = 'peer/verifications/'.$this->user->id.'/evidence.pdf';
    Storage::disk('local')->put($path, 'private evidence');

    $verification = SchoolVerification::factory()->create([
        'peer_profile_id' => $this->profile->id,
        'user_id' => $this->user->id,
        'school_id' => $this->school->id,
        'evidence_path' => $path,
        'original_filename' => 'evidence.pdf',
    ]);

    $this->actingAs($this->user)
        ->get(route('admin.peer.verifications.evidence', $verification))
        ->assertForbidden();

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.peer.verifications.evidence', $verification))
        ->assertOk();
});

test('a student can request an unlisted school from their profile', function () {
    $this->actingAs($this->user)->post(route('peer.school-requests.store'), [
        'proposed_name' => 'Riverside Senior High School',
        'region_id' => $this->region->id,
        'district' => 'Accra Metro',
    ])->assertRedirect(route('peer.profile'));

    $request = SchoolRequest::query()->where('user_id', $this->user->id)->firstOrFail();

    expect($request->status)->toBe(SchoolRequestStatus::Pending)
        ->and($request->proposed_name)->toBe('Riverside Senior High School');
});

test('contact details in a profile update are rejected', function () {
    $this->actingAs($this->user)->patch(route('peer.profile.update'), [
        'display_name' => $this->profile->display_name,
        'bio' => 'WhatsApp me on 0241234567.',
        'school_id' => $this->school->id,
        'region_id' => $this->region->id,
        'shs_level' => 'shs_1',
        'academic_programme_id' => $this->programme->id,
    ])->assertSessionHasErrors('bio');
});
