<?php

namespace Database\Seeders;

use App\Enums\Peer\BadgeCriteria;
use App\Models\Peer\Badge;
use Illuminate\Database\Seeder;

class PeerBadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            [
                'key' => 'first_session',
                'name' => 'First Steps',
                'description' => 'Completed your first confirmed mentoring session.',
                'icon' => 'seedling',
                'criteria_type' => BadgeCriteria::SessionsCompleted,
                'criteria_value' => 1,
            ],
            [
                'key' => 'five_sessions',
                'name' => 'Study Partner',
                'description' => 'Completed five confirmed mentoring sessions.',
                'icon' => 'handshake',
                'criteria_type' => BadgeCriteria::SessionsCompleted,
                'criteria_value' => 5,
            ],
            [
                'key' => 'ten_sessions',
                'name' => 'Peer Guide',
                'description' => 'Completed ten confirmed mentoring sessions.',
                'icon' => 'compass',
                'criteria_type' => BadgeCriteria::SessionsCompleted,
                'criteria_value' => 10,
            ],
            [
                'key' => 'twenty_five_sessions',
                'name' => 'Mentor Leader',
                'description' => 'Completed twenty-five confirmed mentoring sessions.',
                'icon' => 'crown',
                'criteria_type' => BadgeCriteria::SessionsCompleted,
                'criteria_value' => 25,
            ],
            [
                'key' => 'first_accepted_answer',
                'name' => 'Clear Explanation',
                'description' => 'Had an answer accepted by a fellow student.',
                'icon' => 'check',
                'criteria_type' => BadgeCriteria::AcceptedAnswers,
                'criteria_value' => 1,
            ],
            [
                'key' => 'ten_accepted_answers',
                'name' => 'Trusted Explainer',
                'description' => 'Had ten answers accepted by fellow students.',
                'icon' => 'book',
                'criteria_type' => BadgeCriteria::AcceptedAnswers,
                'criteria_value' => 10,
            ],
            [
                'key' => 'helpful_contributor',
                'name' => 'Helpful Contributor',
                'description' => 'Received ten agreements on public discussion answers.',
                'icon' => 'spark',
                'criteria_type' => BadgeCriteria::HelpfulAnswers,
                'criteria_value' => 10,
            ],
            [
                'key' => 'trusted_mentor',
                'name' => 'Trusted Mentor',
                'description' => 'Maintained a 4.5+ mentor rating after at least three reviews.',
                'icon' => 'star',
                'criteria_type' => BadgeCriteria::Rating,
                'criteria_value' => 45,
            ],
            [
                'key' => 'community_builder',
                'name' => 'Community Builder',
                'description' => 'Contributed ten visible posts to study groups.',
                'icon' => 'users',
                'criteria_type' => BadgeCriteria::GroupPosts,
                'criteria_value' => 10,
            ],
            [
                'key' => 'centurion',
                'name' => 'Century Club',
                'description' => 'Earned 100 Peer Learning points.',
                'icon' => 'medal',
                'criteria_type' => BadgeCriteria::Points,
                'criteria_value' => 100,
            ],
        ];

        foreach ($badges as $index => $badge) {
            Badge::updateOrCreate(
                ['key' => $badge['key']],
                array_merge($badge, [
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ])
            );
        }

        // Study groups are no longer part of Peer Learning.
        Badge::query()->where('key', 'community_builder')->update(['is_active' => false]);
    }
}
