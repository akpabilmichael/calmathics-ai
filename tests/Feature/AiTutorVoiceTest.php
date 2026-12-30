<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

test('a voice note is transcribed for the AI composer', function () {
    config(['services.openai.api_key' => 'test-key']);

    Http::fake([
        '*audio/transcriptions' => Http::response(['text' => 'How do I change degrees to radians?'], 200),
    ]);

    $user = User::factory()->create([
        'dial_code' => '+233',
        'phone' => '240000778',
        'phone_verified_at' => now(),
    ]);

    $response = $this->actingAs($user)->postJson(
        route('ai-tutor.transcribe'),
        [
            'audio' => UploadedFile::fake()->create('voice-note.webm', 120, 'audio/webm'),
        ]
    );

    $response->assertOk()
        ->assertJson([
            'text' => 'How do I change degrees to radians?',
        ]);
});
