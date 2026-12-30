<?php

use App\Models\User;
use Livewire\Volt\Volt;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response
        ->assertOk()
        ->assertSee('Sign in with your phone');
});

test('users can authenticate with a verified phone number', function () {
    $user = User::factory()->create([
        'dial_code' => '+233',
        'phone' => '241234567',
        'phone_verified_at' => now(),
        'role' => 'student',
    ]);

    $response = $this->post('/login', [
        'dial_code' => '+233',
        'phone' => '241234567',
    ]);

    $response->assertRedirect(route('learning-resources', absolute: false));

    $this->assertAuthenticatedAs($user);
});

test('users can not authenticate with an unregistered phone number', function () {
    $response = $this->from('/login')->post('/login', [
        'dial_code' => '+233',
        'phone' => '240000000',
    ]);

    $response->assertRedirect(route('phone.register'));

    $this->assertGuest();
});

test('navigation menu can be rendered', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = $this->get('/dashboard');

    $response
        ->assertOk()
        ->assertSee($user->name);
});

test('users can logout', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $component = Volt::test('layout.navigation');

    $component->call('logout');

    $component
        ->assertHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
});
