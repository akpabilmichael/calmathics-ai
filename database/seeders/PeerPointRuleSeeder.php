<?php

namespace Database\Seeders;

use App\Models\Peer\PointRule;
use Illuminate\Database\Seeder;

class PeerPointRuleSeeder extends Seeder
{
    public function run(): void
    {
        $rules = [
            [
                'key' => 'session_completed_mentor',
                'label' => 'Completed mentoring session',
                'description' => 'Points for a mentor after a session is confirmed by the mentee.',
                'points' => 20,
                'daily_cap' => null,
            ],
            [
                'key' => 'session_completed_mentee',
                'label' => 'Confirmed mentoring session',
                'description' => 'Points for a mentee after confirming a completed session.',
                'points' => 5,
                'daily_cap' => null,
            ],
            [
                'key' => 'feedback_given',
                'label' => 'Session feedback',
                'description' => 'Points for leaving constructive feedback after a session.',
                'points' => 5,
                'daily_cap' => 3,
            ],
            [
                'key' => 'accepted_answer',
                'label' => 'Accepted answer',
                'description' => 'Points when a student\'s answer is accepted by the asker.',
                'points' => 15,
                'daily_cap' => 5,
            ],
            [
                'key' => 'helpful_answer',
                'label' => 'Agreed answer',
                'description' => 'Points when another student agrees with an answer in a public discussion.',
                'points' => 5,
                'daily_cap' => 5,
            ],
        ];

        foreach ($rules as $rule) {
            PointRule::updateOrCreate(
                ['key' => $rule['key']],
                array_merge($rule, ['is_active' => true])
            );
        }
    }
}
