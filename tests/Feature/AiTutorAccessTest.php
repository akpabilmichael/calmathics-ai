<?php

use App\Models\User;

it('allows email-only administrators to open CalMathics AI without phone verification', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'phone' => null,
        'dial_code' => null,
        'phone_verified_at' => null,
    ]);

    $this->actingAs($admin)
        ->get('/ai-tutor')
        ->assertOk()
        ->assertSee('CalMathics AI');
});

it('allows coordinators to open CalMathics AI without phone verification', function () {
    $coordinator = User::factory()->create([
        'role' => 'coordinator',
        'phone' => null,
        'dial_code' => null,
        'phone_verified_at' => null,
    ]);

    $this->actingAs($coordinator)
        ->get('/ai-tutor')
        ->assertOk();
});

it('still requires phone verification for ordinary students', function () {
    $student = User::factory()->create([
        'role' => 'student',
        'phone' => '240000001',
        'dial_code' => '+233',
        'phone_verified_at' => null,
    ]);

    $this->actingAs($student)
        ->get('/ai-tutor')
        ->assertRedirect(route('phone.verify'));
});
