<?php

namespace Database\Factories\Peer;

use App\Enums\Peer\SessionFormat;
use App\Enums\Peer\SessionStatus;
use App\Models\CurriculumSubject;
use App\Models\Peer\MentoringSession;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MentoringSession>
 */
class MentoringSessionFactory extends Factory
{
    protected $model = MentoringSession::class;

    public function definition(): array
    {
        $start = now()->addDay()->setTime(16, 0);

        return [
            'mentor_id' => User::factory()->verified(),
            'created_by' => User::factory()->verified(),
            'curriculum_subject_id' => CurriculumSubject::factory(),
            'title' => fake()->sentence(3),
            'agenda' => fake()->paragraph(),
            'scheduled_start_at' => $start,
            'scheduled_end_at' => $start->copy()->addHour(),
            'duration_minutes' => 60,
            'format' => SessionFormat::OneToOne,
            'status' => SessionStatus::Scheduled,
        ];
    }
}
