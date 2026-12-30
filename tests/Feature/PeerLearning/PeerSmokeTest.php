<?php

use App\Models\Peer\PeerProfile;
use App\Models\Region;
use App\Models\User;
use Database\Seeders\PeerLearningReferenceSeeder;

beforeEach(function () {
    $this->seed(PeerLearningReferenceSeeder::class);
    $this->region = Region::query()->where('code', 'GA')->firstOrFail();
});

test('the public peer learning landing page renders', function () {
    $this->get(route('peer.landing'))
        ->assertOk()
        ->assertSee('Learn Together')
        ->assertSee('Lift Others')
        ->assertSee('Core Mathematics')
        ->assertSee('No teacher approval required');
});

test('the peer learning safety page renders', function () {
    $this->get(route('peer.guidelines'))
        ->assertOk()
        ->assertSee('Safety, Conduct and Privacy')
        ->assertSee('Reporting and blocking')
        ->assertSee('Under-18s and guardian consent');
});

test('the onboarding page renders for a verified student', function () {
    $user = User::factory()->verified()->create();

    $this->actingAs($user)
        ->get(route('peer.join'))
        ->assertOk()
        ->assertSee('Your CalMathics account')
        ->assertSee('Guardian consent');
});

test('the dashboard, profile and public discussions render for an enrolled student', function () {
    $user = User::factory()->verified()->create();
    PeerProfile::factory()->create([
        'user_id' => $user->id,
        'region_id' => $this->region->id,
    ]);

    $this->actingAs($user)->get(route('peer.overview'))->assertOk()->assertSee('Find a Mentor')->assertSee('Public Discussions');
    $this->actingAs($user)->get(route('peer.profile'))->assertOk()->assertSee('My Profile');
    $this->actingAs($user)->get(route('peer.profile.edit'))->assertOk()->assertSee('Edit Profile');
    $this->actingAs($user)->get(route('peer.questions.index'))->assertOk()->assertSee('Public Discussions');
});

test('the home page features the learning resources', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Learning Resources')
        ->assertSee('One account. Three ways to learn.')
        ->assertSee('CalMathics AI')
        ->assertSee('Learning Games')
        ->assertSee('Peer Learning');
});

test('the global learning resources page renders', function () {
    $this->get(route('learning-resources'))
        ->assertOk()
        ->assertSee('Learning Resources')
        ->assertSee('CalMathics AI')
        ->assertSee('Learning Games')
        ->assertSee('Peer Learning')
        ->assertSee('One CalMathics account for everything');
});

test('the peer navigation focuses on home, mentoring and public discussions', function () {
    $user = User::factory()->verified()->create();
    PeerProfile::factory()->create([
        'user_id' => $user->id,
        'region_id' => $this->region->id,
    ]);

    $this->actingAs($user)
        ->get(route('peer.overview'))
        ->assertOk()
        ->assertSee('Home')
        ->assertSee('Overview')
        ->assertSee('Find a Mentor')
        ->assertSee('Be a Mentor')
        ->assertSee('Public Discussions')
        ->assertDontSee('Study Groups')
        ->assertDontSee('Academic Questions')
        ->assertDontSee('Learning Resources');
});

test('an authenticated student is taken to the peer dashboard instead of the public landing page', function () {
    $user = User::factory()->verified()->create();
    PeerProfile::factory()->create([
        'user_id' => $user->id,
        'region_id' => $this->region->id,
    ]);

    $this->actingAs($user)
        ->get(route('peer.landing'))
        ->assertRedirect(route('peer.overview'));
});
