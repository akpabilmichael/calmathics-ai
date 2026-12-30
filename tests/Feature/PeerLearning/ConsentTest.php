<?php

use App\Enums\Peer\ParticipationStatus;
use App\Models\Peer\PeerProfile;
use App\Models\Region;
use App\Models\User;
use Database\Seeders\PeerLearningReferenceSeeder;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->seed(PeerLearningReferenceSeeder::class);
    $this->region = Region::query()->where('code', 'GA')->firstOrFail();
});

test('a pending-consent student is sent to the guardian consent page', function () {
    $user = User::factory()->verified()->create();
    $profile = PeerProfile::factory()->minor()->pendingConsent()->create([
        'user_id' => $user->id,
        'region_id' => $this->region->id,
    ]);

    $this->actingAs($user)
        ->get(route('peer.overview'))
        ->assertRedirect(route('peer.consent.show'));

    $this->actingAs($user)
        ->get(route('peer.consent.show'))
        ->assertOk()
        ->assertSee('Guardian consent')
        ->assertSee($profile->display_name);
});

test('recording guardian consent activates participation', function () {
    $user = User::factory()->verified()->create();
    $profile = PeerProfile::factory()->minor()->pendingConsent()->create([
        'user_id' => $user->id,
        'region_id' => $this->region->id,
    ]);

    $this->actingAs($user)->post(route('peer.consent.store'), [
        'guardian_name' => 'Akosua Mensah',
        'guardian_relationship' => 'Mother',
        'guardian_contact' => '0240000002',
        'guardian_consent' => '1',
    ])->assertRedirect(route('peer.overview'));

    $profile->refresh();

    expect($profile->participation_status)->toBe(ParticipationStatus::Active)
        ->and($profile->activeGuardianConsent)->not->toBeNull()
        ->and($profile->activeGuardianConsent->guardian_contact)->toBe('0240000002');
});

test('guardian consent is encrypted at rest', function () {
    $user = User::factory()->verified()->create();
    $profile = PeerProfile::factory()->minor()->pendingConsent()->create([
        'user_id' => $user->id,
        'region_id' => $this->region->id,
    ]);

    $this->actingAs($user)->post(route('peer.consent.store'), [
        'guardian_name' => 'Akosua Mensah',
        'guardian_relationship' => 'Mother',
        'guardian_contact' => '0240000003',
        'guardian_consent' => '1',
    ]);

    $raw = DB::table('peer_guardian_consents')
        ->where('peer_profile_id', $profile->id)
        ->value('guardian_contact');

    expect($raw)->not->toBe('0240000003')
        ->and($profile->fresh()->activeGuardianConsent->guardian_contact)->toBe('0240000003');
});

test('an adult cannot access the guardian consent page', function () {
    $user = User::factory()->verified()->create();
    PeerProfile::factory()->create([
        'user_id' => $user->id,
        'region_id' => $this->region->id,
        'date_of_birth' => now()->subYears(20)->toDateString(),
    ]);

    $this->actingAs($user)
        ->get(route('peer.consent.show'))
        ->assertRedirect(route('peer.overview'));
});
