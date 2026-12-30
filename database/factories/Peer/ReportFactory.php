<?php

namespace Database\Factories\Peer;

use App\Enums\Peer\ReportCategory;
use App\Enums\Peer\ReportPriority;
use App\Enums\Peer\ReportStatus;
use App\Models\Peer\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    protected $model = Report::class;

    public function definition(): array
    {
        return [
            'reporter_id' => User::factory()->verified(),
            'reported_user_id' => User::factory()->verified(),
            'reportable_type' => User::class,
            'reportable_id' => User::factory()->verified(),
            'category' => ReportCategory::Other,
            'details' => fake()->paragraph(),
            'status' => ReportStatus::Open,
            'priority' => ReportPriority::Normal,
        ];
    }
}
