<?php

use App\Models\Order;
use App\Models\User;

test('guests are sent to the staff login from the admin area', function () {
    $this->get('/admin')->assertRedirect(route('staff.login'));
});

test('the staff login page renders the admin login form', function () {
    $this->get('/staff/login')
        ->assertOk()
        ->assertSee('Staff &amp; Admin Login', false)
        ->assertSee('wire:submit="login"', false)
        ->assertSee('Sign in with your phone');
});

test('admin pages render with the CalMathics admin layout', function (string $uri) {
    $admin = User::factory()->create([
        'role' => 'admin',
        'dial_code' => '+233',
        'phone' => '240000889',
        'phone_verified_at' => now(),
    ]);

    Order::create([
        'order_number' => 'ORD-TEST-001',
        'customer_name' => 'Ama Mensah',
        'customer_phone' => '0240000000',
        'customer_email' => 'ama@example.com',
        'country' => 'Ghana',
        'delivery_address' => 'Tamale, Ghana',
        'product' => 'CalMathics Toolkit',
        'quantity' => 1,
        'amount' => 290,
        'payment_status' => 'paid',
        'order_status' => 'processing',
    ]);

    $this->actingAs($admin)->get($uri)->assertOk();
})->with([
    '/admin',
    '/admin/users',
    '/admin/orders',
    '/admin/orders/1',
]);
