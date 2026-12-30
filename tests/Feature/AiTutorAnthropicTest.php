<?php

use App\Models\User;
use Illuminate\Support\Facades\Http;

test('the AI tutor replies using the Anthropic messages API', function () {
    config([
        'services.anthropic.api_key' => 'test-key',
        'services.anthropic.model' => 'claude-sonnet-5',
        'services.anthropic.base_url' => 'https://api.anthropic.com/v1',
    ]);

    Http::fake([
        'api.anthropic.com/*' => Http::response([
            'content' => [
                [
                    'type' => 'text',
                    'text' => 'Press [BUTTON:shift] then [BUTTON:mode].',
                ],
            ],
        ], 200),
    ]);

    $user = User::factory()->create([
        'dial_code' => '+233',
        'phone' => '240000779',
        'phone_verified_at' => now(),
    ]);

    $response = $this->actingAs($user)->postJson(
        route('ai-tutor.ask'),
        ['message' => 'How do I change degrees to radians?']
    );

    $response->assertOk()
        ->assertJsonPath('reply', 'Press [BUTTON:shift] then [BUTTON:mode].');

    Http::assertSent(function ($request) {
        return str_contains($request->url(), 'api.anthropic.com/v1/messages')
            && $request->hasHeader('x-api-key', 'test-key')
            && $request->hasHeader('anthropic-version');
    });
});

test('the AI tutor reports when Anthropic is not configured', function () {
    config(['services.anthropic.api_key' => null]);

    $user = User::factory()->create([
        'dial_code' => '+233',
        'phone' => '240000780',
        'phone_verified_at' => now(),
    ]);

    $this->actingAs($user)
        ->postJson(route('ai-tutor.ask'), ['message' => 'What is sin 30?'])
        ->assertStatus(503)
        ->assertJsonPath('code', 'not_configured');
});
