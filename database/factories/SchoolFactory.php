<?php

namespace Database\Factories;

use App\Models\Region;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<School>
 */
class SchoolFactory extends Factory
{
    protected $model = School::class;

    public function definition(): array
    {
        $name = fake()->unique()->company().' Senior High School';

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.mb_strtolower(Str::random(5)),
            'region_id' => Region::factory(),
            'district' => fake()->city(),
            'ownership' => 'public',
            'gender' => 'mixed',
            'is_active' => true,
            'is_verified' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['is_verified' => false]);
    }
}
