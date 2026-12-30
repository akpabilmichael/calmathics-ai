<?php

namespace Database\Seeders;

use App\Models\CurriculumSubject;
use Illuminate\Database\Seeder;

class PeerSubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            ['slug' => 'core_mathematics', 'name' => 'Core Mathematics'],
            ['slug' => 'further_mathematics', 'name' => 'Further Mathematics'],
            ['slug' => 'physics', 'name' => 'Physics'],
            ['slug' => 'chemistry', 'name' => 'Chemistry'],
            ['slug' => 'biology', 'name' => 'Biology'],
            ['slug' => 'economics', 'name' => 'Economics'],
        ];

        foreach ($subjects as $index => $subject) {
            CurriculumSubject::updateOrCreate(
                ['slug' => $subject['slug']],
                [
                    'name' => $subject['name'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
