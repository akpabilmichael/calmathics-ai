<?php

namespace Database\Factories;

use App\Models\AcademicProgramme;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<AcademicProgramme>
 */
class AcademicProgrammeFactory extends Factory
{
    protected $model = AcademicProgramme::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true).' Programme';

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
