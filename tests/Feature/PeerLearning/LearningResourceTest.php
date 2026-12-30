<?php

use App\Enums\Peer\MentoringRelationshipStatus;
use App\Enums\Peer\SessionStatus;
use App\Models\Peer\MentoringRelationship;
use App\Models\Peer\MentoringSession;
use App\Models\Peer\Resource;
use App\Models\User;
use Database\Seeders\PeerLearningReferenceSeeder;
use Tests\Support\PeerScene;

beforeEach(function () {
    $this->seed(PeerLearningReferenceSeeder::class);
    $this->scene = PeerScene::create();
    $this->admin = User::factory()->admin()->create();
});

test('an admin can create and approve a learning resource', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.peer.resources.store'), [
            'title' => 'Projectile motion toolkit guide',
            'description' => 'A calculator procedure for projectile motion questions.',
            'type' => 'calculator',
            'url' => '/toolkit',
            'curriculum_subject_id' => $this->scene->subject->id,
            'is_approved' => '1',
            'is_active' => '1',
        ])
        ->assertRedirect(route('admin.peer.resources.index'));

    $resource = Resource::query()->where('title', 'Projectile motion toolkit guide')->firstOrFail();

    expect($resource->is_approved)->toBeTrue()
        ->and($resource->is_active)->toBeTrue()
        ->and($resource->created_by)->toBe($this->admin->id);
});

test('a session participant can attach an approved resource', function () {
    $relationship = MentoringRelationship::create([
        'mentor_id' => $this->scene->mentorUser->id,
        'mentee_id' => $this->scene->menteeUser->id,
        'curriculum_subject_id' => $this->scene->subject->id,
        'status' => MentoringRelationshipStatus::Active,
        'started_at' => now(),
    ]);

    $start = now()->addDay()->setTime(16, 0);
    $session = MentoringSession::create([
        'relationship_id' => $relationship->id,
        'mentor_id' => $this->scene->mentorUser->id,
        'created_by' => $this->scene->menteeUser->id,
        'curriculum_subject_id' => $this->scene->subject->id,
        'title' => 'Physics resource session',
        'scheduled_start_at' => $start,
        'scheduled_end_at' => $start->copy()->addHour(),
        'duration_minutes' => 60,
        'format' => 'one_to_one',
        'status' => SessionStatus::Scheduled,
    ]);
    $session->participants()->create(['user_id' => $this->scene->mentorUser->id, 'role' => 'mentor']);
    $session->participants()->create(['user_id' => $this->scene->menteeUser->id, 'role' => 'mentee']);

    $resource = Resource::create([
        'created_by' => $this->admin->id,
        'title' => 'Motion formulas guide',
        'type' => 'textbook',
        'url' => '/toolkit',
        'is_approved' => true,
        'is_active' => true,
    ]);

    $this->actingAs($this->scene->menteeUser)
        ->post(route('peer.sessions.resources.store', $session), ['resource_id' => $resource->id])
        ->assertRedirect();

    $this->assertDatabaseHas('peer_session_resources', [
        'peer_mentoring_session_id' => $session->id,
        'peer_resource_id' => $resource->id,
    ]);

    $this->actingAs($this->scene->menteeUser)
        ->get(route('peer.sessions.show', $session))
        ->assertOk()
        ->assertSee('Motion formulas guide');
});

test('admin resource pages render and can toggle approval', function () {
    $resource = Resource::create([
        'created_by' => $this->admin->id,
        'title' => 'Toggle resource',
        'type' => 'link',
        'url' => '/toolkit',
        'is_approved' => false,
        'is_active' => true,
    ]);

    $this->actingAs($this->admin)->get(route('admin.peer.resources.index'))->assertOk()->assertSee('Toggle resource');
    $this->actingAs($this->admin)->get(route('admin.peer.resources.create'))->assertOk()->assertSee('Add a learning resource');
    $this->actingAs($this->admin)->get(route('admin.peer.resources.edit', $resource))->assertOk()->assertSee('Edit resource');

    $this->actingAs($this->admin)
        ->patch(route('admin.peer.resources.toggle', $resource), ['field' => 'approved'])
        ->assertRedirect();

    expect($resource->fresh()->is_approved)->toBeTrue();
});
