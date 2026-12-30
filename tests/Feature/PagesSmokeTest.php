<?php

use App\Models\User;

test('public pages render successfully', function (string $uri) {
    $this->get($uri)->assertOk();
})->with([
    '/',
    '/toolkit',
    '/programs',
    '/about',
    '/team',
    '/faq',
    '/privacy',
    '/terms',
    '/cookies',
    '/checkout',
    '/login',
    '/register/phone',
    '/staff/login',
]);

test('authenticated pages render successfully', function (string $uri) {
    $user = User::factory()->create([
        'dial_code' => '+233',
        'phone' => '240000001',
        'phone_verified_at' => now(),
    ]);

    $this->actingAs($user)->get($uri)->assertOk();
})->with([
    '/dashboard',
    '/ai-tutor',
    '/games',
    '/games/calculator-keyboard',
    '/games/find-the-key',
    '/games/calculator-race',
    '/games/calculator-detective',
    '/games/chief-examiner',
]);
