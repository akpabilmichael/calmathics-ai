<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PeerLearningReferenceSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RegionSeeder::class,
            AcademicProgrammeSeeder::class,
            PeerSubjectSeeder::class,
            PeerSettingsSeeder::class,
            PeerPointRuleSeeder::class,
            PeerBadgeSeeder::class,
        ]);
    }
}
