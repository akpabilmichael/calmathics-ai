<?php

namespace App\Services\Peer;

use App\Enums\Peer\GroupMemberRole;
use App\Enums\Peer\GroupMemberStatus;
use App\Enums\Peer\GroupPostType;
use App\Enums\Peer\GroupStatus;
use App\Enums\Peer\GroupVisibility;
use App\Models\Peer\Block;
use App\Models\Peer\PeerProfile;
use App\Models\Peer\StudyGroup;
use App\Models\Peer\StudyGroupInvite;
use App\Models\Peer\StudyGroupMember;
use App\Models\Peer\StudyGroupPost;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StudyGroupService
{
    public function create(PeerProfile $owner, array $data): StudyGroup
    {
        return DB::transaction(function () use ($owner, $data) {
            $group = StudyGroup::create([
                'owner_id' => $owner->user_id,
                'curriculum_subject_id' => $data['subject_id'],
                'name' => $data['name'],
                'slug' => $this->uniqueSlug($data['name']),
                'description' => $data['description'],
                'objectives' => $data['objectives'] ?? null,
                'school_id' => $owner->school_id,
                'region_id' => $owner->region_id,
                'visibility' => $data['visibility'] ?? GroupVisibility::Public->value,
                'status' => GroupStatus::Active,
                'max_members' => $data['max_members'] ?? 30,
                'meeting_schedule' => $data['meeting_schedule'] ?? null,
            ]);

            $group->members()->create([
                'user_id' => $owner->user_id,
                'role' => GroupMemberRole::Owner,
                'status' => GroupMemberStatus::Active,
                'joined_at' => now(),
            ]);

            return $group->load(['owner.peerProfile', 'subject', 'school', 'region']);
        });
    }

    public function join(StudyGroup $group, User $user, ?StudyGroupInvite $invite = null): StudyGroupMember
    {
        if (! $group->status->isActive()) {
            throw ValidationException::withMessages([
                'group' => 'This study group is not open for new members.',
            ]);
        }

        if ($invite && (int) $invite->peer_study_group_id !== (int) $group->id) {
            throw ValidationException::withMessages([
                'group' => 'That invitation does not belong to this group.',
            ]);
        }

        if ($group->visibility === GroupVisibility::InviteOnly && ! $invite?->isValid()) {
            throw ValidationException::withMessages([
                'group' => 'This group is invite only. Use a valid invitation link.',
            ]);
        }

        if ($this->blocked($group->owner_id, $user->id)) {
            throw ValidationException::withMessages([
                'group' => 'You cannot join this group at the moment.',
            ]);
        }

        if ($group->isFull()) {
            throw ValidationException::withMessages([
                'group' => 'This study group has reached its member limit.',
            ]);
        }

        return DB::transaction(function () use ($group, $user, $invite) {
            $membership = $group->members()->where('user_id', $user->id)->first();

            if ($membership && $membership->status === GroupMemberStatus::Active) {
                throw ValidationException::withMessages([
                    'group' => 'You are already a member of this group.',
                ]);
            }

            if ($membership && $membership->status === GroupMemberStatus::Banned) {
                throw ValidationException::withMessages([
                    'group' => 'You cannot rejoin this group. Contact CalMathics if you think this is a mistake.',
                ]);
            }

            if ($invite) {
                $invite->increment('uses_count');
            }

            if ($membership) {
                $membership->update([
                    'role' => GroupMemberRole::Member,
                    'status' => GroupMemberStatus::Active,
                    'joined_at' => now(),
                    'invited_by' => $invite?->created_by,
                ]);

                return $membership->fresh(['user.peerProfile', 'group']);
            }

            return $group->members()->create([
                'user_id' => $user->id,
                'role' => GroupMemberRole::Member,
                'status' => GroupMemberStatus::Active,
                'joined_at' => now(),
                'invited_by' => $invite?->created_by,
            ])->load(['user.peerProfile', 'group']);
        });
    }

    public function leave(StudyGroup $group, User $user): void
    {
        if ($group->isOwner($user)) {
            throw ValidationException::withMessages([
                'group' => 'Group owners cannot leave their own group. Archive the group instead.',
            ]);
        }

        $membership = $group->members()
            ->where('user_id', $user->id)
            ->where('status', GroupMemberStatus::Active->value)
            ->first();

        if (! $membership) {
            throw ValidationException::withMessages([
                'group' => 'You are not an active member of this group.',
            ]);
        }

        $membership->update(['status' => GroupMemberStatus::Left]);
    }

    public function invite(StudyGroup $group, User $actor): StudyGroupInvite
    {
        $this->assertCanModerate($group, $actor);

        return $group->invites()->create([
            'created_by' => $actor->id,
            'token' => Str::random(48),
            'expires_at' => now()->addDays(14),
            'max_uses' => 10,
            'uses_count' => 0,
        ]);
    }

    public function post(StudyGroup $group, User $author, array $data): StudyGroupPost
    {
        if (! $group->status->isActive() || ! $group->isMember($author)) {
            throw ValidationException::withMessages([
                'group' => 'Only active members can post in this group.',
            ]);
        }

        $type = GroupPostType::tryFrom($data['type'] ?? 'discussion') ?? GroupPostType::Discussion;

        if ($type === GroupPostType::Announcement && ! $group->canModerate($author)) {
            throw ValidationException::withMessages([
                'type' => 'Only the group owner or a moderator can post announcements.',
            ]);
        }

        $post = $group->posts()->create([
            'author_id' => $author->id,
            'body' => $data['body'],
            'type' => $type,
            'status' => 'visible',
        ])->load('author.peerProfile');

        app(BadgeService::class)->evaluate($author);
        app(LearningGoalService::class)->refreshForUser($author);

        return $post;
    }

    public function moderatePost(StudyGroupPost $post, User $actor, string $action): StudyGroupPost
    {
        $group = $post->group;

        if (! $group || ! $group->canModerate($actor)) {
            throw ValidationException::withMessages([
                'post' => 'You do not have permission to moderate this post.',
            ]);
        }

        if ($action === 'pin') {
            $post->update(['is_pinned' => ! $post->is_pinned]);
        } elseif ($action === 'hide') {
            $post->update(['status' => 'hidden']);
        } elseif ($action === 'show') {
            $post->update(['status' => 'visible']);
        } else {
            throw ValidationException::withMessages(['post' => 'Unknown moderation action.']);
        }

        return $post->fresh();
    }

    public function archive(StudyGroup $group, User $actor): void
    {
        if (! $group->isOwner($actor) && $actor->role !== 'admin') {
            throw ValidationException::withMessages([
                'group' => 'Only the group owner or CalMathics can archive this group.',
            ]);
        }

        $group->update(['status' => GroupStatus::Archived]);
    }

    public function membershipFor(StudyGroup $group, User $user): ?StudyGroupMember
    {
        return $group->members()->where('user_id', $user->id)->first();
    }

    protected function assertCanModerate(StudyGroup $group, User $actor): void
    {
        if (! $group->canModerate($actor)) {
            throw ValidationException::withMessages([
                'group' => 'Only the group owner or a moderator can do that.',
            ]);
        }
    }

    protected function blocked(int $ownerId, int $userId): bool
    {
        return Block::query()
            ->where(function ($query) use ($ownerId, $userId) {
                $query->where('blocker_id', $ownerId)->where('blocked_id', $userId);
            })
            ->orWhere(function ($query) use ($ownerId, $userId) {
                $query->where('blocker_id', $userId)->where('blocked_id', $ownerId);
            })
            ->exists();
    }

    protected function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'study-group';
        $slug = $base;
        $suffix = 2;

        while (StudyGroup::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
