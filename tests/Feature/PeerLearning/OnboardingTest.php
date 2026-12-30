<?php

use App\Enums\Peer\ParticipantType;
use App\Enums\Peer\ParticipationStatus;
use App\Enums\Peer\SchoolRequestStatus;
use App\Models\AcademicProgramme;
use App\Models\CurriculumSubject;
use App\Models\Peer\PeerProfile;
use App\Models\Peer\SchoolRequest;
use App\Models\Region;
use App\Models\School;
use App\Models\User;
use Database\Seeders\PeerLearningReferenceSeeder;

beforeEach(function () {
    $this->seed(PeerLearningReferenceSeeder::class);

    $this->region = Region::query()->where('code', 'GA')->firstOrFail();
    $this->otherRegion = Region::query()->where('code', 'AS')->firstOrFail();
    $this->programme = AcademicProgramme::query()->where('slug', 'general_science')->firstOrFail();
    $this->core = CurriculumSubject::query()->where('slug', 'core_mathematics')->firstOrFail();
    $this->physics = CurriculumSubject::query()->where('slug', 'physics')->firstOrFail();
    $this->school = School::factory()->create(['region_id' => $this->region->id]);
});

function peerOnboardingPayload(array $overrides = []): array
{
    $core = CurriculumSubject::query()->where('slug', 'core_mathematics')->firstOrFail();
    $physics = CurriculumSubject::query()->where('slug', 'physics')->firstOrFail();

    return array_merge([
        'display_name' => 'Ama M.',
        'handle' => 'ama-m',
        'bio' => 'I am learning to solve motion problems.',
        'subject_interests' => [$core->id, $physics->id],
        'learning_needs' => [$physics->id],
        'availability_days' => ['Mon', 'Wed'],
        'availability_times' => ['evening'],
        'conduct' => '1',
    ], $overrides);
}

test('guests are sent to the phone login before onboarding', function () {
    $this->get(route('peer.join'))->assertRedirect(route('login'));
});

test('unverified phone users are sent to phone registration', function () {
    $user = User::factory()->create([
        'dial_code' => '+233',
        'phone' => '240000111',
        'phone_verified_at' => null,
    ]);

    $this->actingAs($user)
        ->get(route('peer.join'))
        ->assertRedirect(route('phone.verify'));
});

test('a verified student can view the onboarding form', function () {
    $user = User::factory()->verified()->create(['name' => 'Ama Mensah']);

    $this->actingAs($user)
        ->get(route('peer.join'))
        ->assertOk()
        ->assertSee('Join Peer Learning')
        ->assertSee('Core Mathematics')
        ->assertSee('Physics');
});

test('an adult student can join peer learning', function () {
    $user = User::factory()->verified()->create(['name' => 'Ama Mensah']);

    $response = $this->actingAs($user)->post(route('peer.join.store'), peerOnboardingPayload([
        'school_id' => $this->school->id,
        'region_id' => $this->region->id,
        'shs_level' => 'shs_1',
        'academic_programme_id' => $this->programme->id,
        'date_of_birth' => now()->subYears(20)->toDateString(),
    ]));

    $response->assertRedirect(route('peer.overview'));

    $profile = PeerProfile::query()->where('user_id', $user->id)->first();

    expect($profile)->not->toBeNull()
        ->and($profile->participation_status)->toBe(ParticipationStatus::Active)
        ->and($profile->participant_type)->toBe(ParticipantType::Student)
        ->and($profile->school_id)->toBe($this->school->id)
        ->and($profile->region_id)->toBe($this->region->id)
        ->and($profile->subjectInterests)->toHaveCount(2)
        ->and($profile->learningNeeds)->toHaveCount(1)
        ->and($profile->activeGuardianConsent)->toBeNull();
});

test('school region is derived from the selected school', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)->post(route('peer.join.store'), peerOnboardingPayload([
        'school_id' => $this->school->id,
        'region_id' => $this->otherRegion->id,
        'shs_level' => 'shs_2',
        'academic_programme_id' => $this->programme->id,
        'date_of_birth' => now()->subYears(19)->toDateString(),
    ]));

    $profile = PeerProfile::query()->where('user_id', $user->id)->firstOrFail();

    expect($profile->region_id)->toBe($this->region->id);
});

test('a minor with guardian consent joins successfully and consent is encrypted', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)->post(route('peer.join.store'), peerOnboardingPayload([
        'school_id' => $this->school->id,
        'region_id' => $this->region->id,
        'shs_level' => 'shs_1',
        'academic_programme_id' => $this->programme->id,
        'date_of_birth' => now()->subYears(15)->toDateString(),
        'guardian_name' => 'Akosua Mensah',
        'guardian_relationship' => 'Mother',
        'guardian_contact' => '0240000001',
        'guardian_consent' => '1',
    ]))->assertRedirect(route('peer.overview'));

    $profile = PeerProfile::query()->where('user_id', $user->id)->firstOrFail();
    $consent = $profile->fresh()->activeGuardianConsent;

    expect($profile->participation_status)->toBe(ParticipationStatus::Active)
        ->and($consent)->not->toBeNull()
        ->and($consent->guardian_contact)->toBe('0240000001');

    $raw = DB::table('peer_guardian_consents')
        ->where('peer_profile_id', $profile->id)
        ->value('guardian_contact');

    expect($raw)->not->toBe('0240000001');
});

test('a minor without guardian consent cannot join', function () {
    $user = User::factory()->verified()->create();

    $payload = peerOnboardingPayload([
        'school_id' => $this->school->id,
        'region_id' => $this->region->id,
        'shs_level' => 'shs_1',
        'academic_programme_id' => $this->programme->id,
        'date_of_birth' => now()->subYears(15)->toDateString(),
    ]);

    $this->actingAs($user)
        ->post(route('peer.join.store'), $payload)
        ->assertSessionHasErrors(['guardian_name', 'guardian_relationship', 'guardian_contact', 'guardian_consent']);

    expect(PeerProfile::query()->where('user_id', $user->id)->exists())->toBeFalse();
});

test('a student below the minimum age is rejected', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)->post(route('peer.join.store'), peerOnboardingPayload([
        'school_id' => $this->school->id,
        'region_id' => $this->region->id,
        'shs_level' => 'pre_shs',
        'date_of_birth' => now()->subYears(8)->toDateString(),
        'guardian_name' => 'Akosua Mensah',
        'guardian_relationship' => 'Mother',
        'guardian_contact' => '0240000001',
        'guardian_consent' => '1',
    ]))->assertSessionHasErrors('date_of_birth');

    expect(PeerProfile::query()->where('user_id', $user->id)->exists())->toBeFalse();
});

test('a teacher joins as a teacher supporter without SHS details', function () {
    $user = User::factory()->teacher()->create(['name' => 'Kofi Mensah']);

    $this->actingAs($user)->post(route('peer.join.store'), peerOnboardingPayload([
        'display_name' => 'Mr Kofi M.',
        'handle' => 'mr-kofi',
        'school_id' => $this->school->id,
        'region_id' => $this->region->id,
    ]))->assertRedirect(route('peer.overview'));

    $profile = PeerProfile::query()->where('user_id', $user->id)->firstOrFail();

    expect($profile->participant_type)->toBe(ParticipantType::TeacherSupporter)
        ->and($profile->shs_level)->toBeNull()
        ->and($profile->date_of_birth)->toBeNull()
        ->and($profile->participation_status)->toBe(ParticipationStatus::Active);
});

test('admin accounts cannot join as participants', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('peer.join'))
        ->assertForbidden();
});

test('an unlisted school request requires a region', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)->post(route('peer.join.store'), peerOnboardingPayload([
        'request_school' => '1',
        'proposed_school_name' => 'New Hope Senior High School',
        'shs_level' => 'shs_1',
        'academic_programme_id' => $this->programme->id,
        'date_of_birth' => now()->subYears(18)->toDateString(),
    ]))->assertSessionHasErrors('region_id');
});

test('a student can request an unlisted school during onboarding', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)->post(route('peer.join.store'), peerOnboardingPayload([
        'request_school' => '1',
        'proposed_school_name' => 'New Hope Senior High School',
        'proposed_school_district' => 'Tamale Metro',
        'region_id' => $this->otherRegion->id,
        'shs_level' => 'shs_1',
        'academic_programme_id' => $this->programme->id,
        'date_of_birth' => now()->subYears(18)->toDateString(),
    ]))->assertRedirect(route('peer.overview'));

    $profile = PeerProfile::query()->where('user_id', $user->id)->firstOrFail();
    $request = SchoolRequest::query()->where('user_id', $user->id)->firstOrFail();

    expect($profile->school_id)->toBeNull()
        ->and($request->status)->toBe(SchoolRequestStatus::Pending)
        ->and($request->proposed_name)->toBe('New Hope Senior High School');
});

test('an existing profile is sent to the dashboard instead of onboarding again', function () {
    $user = User::factory()->verified()->create();
    PeerProfile::factory()->create([
        'user_id' => $user->id,
        'region_id' => $this->region->id,
    ]);

    $this->actingAs($user)
        ->get(route('peer.join'))
        ->assertRedirect(route('peer.overview'));
});

test('contact details in the introduction are rejected', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)->post(route('peer.join.store'), peerOnboardingPayload([
        'school_id' => $this->school->id,
        'region_id' => $this->region->id,
        'shs_level' => 'shs_1',
        'academic_programme_id' => $this->programme->id,
        'date_of_birth' => now()->subYears(20)->toDateString(),
        'bio' => 'Call me on 0241234567 or email me at ama@example.com.',
    ]))->assertSessionHasErrors('bio');
});

test('a handle must be unique', function () {
    PeerProfile::factory()->create(['handle' => 'taken-handle']);

    $user = User::factory()->verified()->create();

    $this->actingAs($user)->post(route('peer.join.store'), peerOnboardingPayload([
        'handle' => 'taken-handle',
        'school_id' => $this->school->id,
        'region_id' => $this->region->id,
        'shs_level' => 'shs_1',
        'academic_programme_id' => $this->programme->id,
        'date_of_birth' => now()->subYears(20)->toDateString(),
    ]))->assertSessionHasErrors('handle');
});
