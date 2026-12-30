<?php

namespace Database\Factories;

use App\Models\CurriculumSubject;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CurriculumSubject>
 */
class CurriculumSubjectFactory extends Factory
{
    protected $model = CurriculumSubject::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true).' Studies';

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
