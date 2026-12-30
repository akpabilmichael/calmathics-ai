<?php

namespace Database\Seeders;

use App\Models\AcademicProgramme;
use Illuminate\Database\Seeder;

class AcademicProgrammeSeeder extends Seeder
{
    public function run(): void
    {
        $programmes = [
            ['slug' => 'general_science', 'name' => 'General Science'],
            ['slug' => 'general_arts', 'name' => 'General Arts'],
            ['slug' => 'business', 'name' => 'Business'],
            ['slug' => 'technical', 'name' => 'Technical'],
            ['slug' => 'home_economics', 'name' => 'Home Economics'],
            ['slug' => 'visual_arts', 'name' => 'Visual Arts'],
            ['slug' => 'agricultural_science', 'name' => 'Agricultural Science'],
        ];

        foreach ($programmes as $index => $programme) {
            AcademicProgramme::updateOrCreate(
                ['slug' => $programme['slug']],
                [
                    'name' => $programme['name'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
