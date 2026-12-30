<?php

use App\Enums\Peer\GroupStatus;
use App\Models\Peer\Question;
use App\Models\Peer\Report;
use App\Models\Peer\StudyGroup;
use App\Models\Peer\StudyGroupPost;
use App\Models\User;
use App\Services\Peer\StudyGroupService;
use Database\Seeders\PeerLearningReferenceSeeder;
use Tests\Support\PeerScene;

beforeEach(function () {
    $this->seed(PeerLearningReferenceSeeder::class);
    $this->scene = PeerScene::create();
    $this->admin = User::factory()->admin()->create();

    $this->group = app(StudyGroupService::class)->create($this->scene->mentorUser->peerProfile, [
        'subject_id' => $this->scene->subject->id,
        'name' => 'Admin Review Physics Group',
        'description' => 'A group created for admin moderation testing.',
        'visibility' => 'public',
        'max_members' => 10,
    ]);

    $this->post = StudyGroupPost::create([
        'peer_study_group_id' => $this->group->id,
        'author_id' => $this->scene->mentorUser->id,
        'body' => 'A group post for moderation.',
        'type' => 'discussion',
        'status' => 'visible',
    ]);
});

test('an admin can review and suspend a legacy group', function () {
    $this->actingAs($this->admin)->get(route('admin.peer.groups.show', $this->group))->assertOk()->assertSee('A group post for moderation.');

    $this->actingAs($this->admin)
        ->patch(route('admin.peer.groups.status', $this->group), [
            'decision' => 'suspend',
            'reason' => 'Under safeguarding review.',
        ])
        ->assertRedirect();

    expect($this->group->fresh()->status)->toBe(GroupStatus::Suspended);
});

test('an admin can hide a legacy group post', function () {
    $this->actingAs($this->admin)
        ->patch(route('admin.peer.groups.posts.moderate', [$this->group, $this->post]), [
            'action' => 'hide',
        ])
        ->assertRedirect();

    expect($this->post->fresh()->status->value)->toBe('hidden');
});

test('admin report pages render for group and question reports', function () {
    $groupReport = Report::create([
        'reporter_id' => $this->scene->menteeUser->id,
        'reported_user_id' => $this->scene->mentorUser->id,
        'reportable_type' => StudyGroup::class,
        'reportable_id' => $this->group->id,
        'category' => 'other',
        'details' => 'Group report.',
        'status' => 'open',
        'priority' => 'normal',
    ]);

    $question = Question::create([
        'user_id' => $this->scene->mentorUser->id,
        'curriculum_subject_id' => $this->scene->subject->id,
        'title' => 'A question that was reported',
        'body' => 'Question body.',
        'status' => 'open',
    ]);

    $questionReport = Report::create([
        'reporter_id' => $this->scene->menteeUser->id,
        'reported_user_id' => $this->scene->mentorUser->id,
        'reportable_type' => Question::class,
        'reportable_id' => $question->id,
        'category' => 'inappropriate_content',
        'details' => 'Question report.',
        'status' => 'open',
        'priority' => 'normal',
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.peer.reports.show', $groupReport))
        ->assertOk()
        ->assertSee('Admin Review Physics Group');

    $this->actingAs($this->admin)
        ->get(route('admin.peer.reports.show', $questionReport))
        ->assertOk()
        ->assertSee('A question that was reported');
});

test('the peer learning admin dashboard includes discussion statistics', function () {
    $this->actingAs($this->admin)
        ->get(route('admin.peer.dashboard'))
        ->assertOk()
        ->assertSee('Public discussions')
        ->assertSee('Learning resources');
});
