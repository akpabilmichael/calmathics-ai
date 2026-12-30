<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a race challenge can store a negative score', function () {
    $user = User::factory()->create([
        'dial_code' => '+233',
        'phone' => '240000099',
        'phone_verified_at' => now(),
    ]);

    $response = $this->actingAs($user)->postJson(route('games.challenge.store'), [
        'game_name' => 'Calculator Race',
        'subject' => 'core_mathematics',
        'class_level' => 'basic_12',
        'score' => -3,
        'total_questions' => 10,
        'difficulty' => 'easy',
    ]);

    $response->assertOk()->assertJsonStructure(['url']);

    $this->assertDatabaseHas('game_challenges', [
        'user_id' => $user->id,
        'game_name' => 'Calculator Race',
        'score' => -3,
    ]);
});
