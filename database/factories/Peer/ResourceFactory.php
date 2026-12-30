<?php

namespace Database\Factories\Peer;

use App\Enums\Peer\ResourceType;
use App\Models\Peer\Resource;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Peer\Resource>
 */
class ResourceFactory extends Factory
{
    protected $model = Resource::class;

    public function definition(): array
    {
        return [
            'created_by' => User::factory()->admin(),
            'title' => fake()->sentence(5),
            'description' => fake()->paragraph(),
            'type' => ResourceType::Link,
            'url' => 'https://calmathics.com/toolkit',
            'is_approved' => true,
            'is_active' => true,
        ];
    }
}
