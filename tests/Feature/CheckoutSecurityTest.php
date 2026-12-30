<?php

use App\Mail\OrderReceived;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

test('checkout calculates the order amount on the server', function () {
    Mail::fake();

    $response = $this->post(route('checkout.store'), [
        'customer_name' => 'Ama Mensah',
        'customer_phone' => '0240000000',
        'customer_email' => 'ama@example.com',
        'country' => 'Ghana',
        'delivery_address' => 'Tamale, Ghana',
        'quantity' => 2,
        'amount' => 1,
        'unit_price' => 1,
    ]);

    $response->assertRedirect();

    $order = Order::firstOrFail();

    expect((float) $order->amount)->toBe(640.0);
    expect($order->payment_status)->toBe('pending');
    Mail::assertSent(OrderReceived::class);
});

test('checkout success and paid pages require a valid signed url', function () {
    $order = Order::create([
        'order_number' => 'CM-TEST-001',
        'customer_name' => 'Ama Mensah',
        'customer_phone' => '0240000000',
        'customer_email' => 'ama@example.com',
        'country' => 'Ghana',
        'delivery_address' => 'Tamale, Ghana',
        'product' => 'CalMathics Toolkit',
        'quantity' => 1,
        'amount' => 290,
        'payment_status' => 'pending',
        'order_status' => 'pending',
    ]);

    $this->get(route('checkout.success', ['order' => $order]))->assertForbidden();
    $this->get(route('checkout.paid', ['order' => $order]))->assertForbidden();
});

test('the redesigned order and payment pages render with signed urls', function () {
    $order = Order::create([
        'order_number' => 'CM-TEST-006',
        'customer_name' => 'Ama Mensah',
        'customer_phone' => '0240000000',
        'customer_email' => 'ama@example.com',
        'country' => 'Ghana',
        'delivery_address' => 'Tamale, Ghana',
        'product' => 'CalMathics Toolkit',
        'quantity' => 1,
        'amount' => 290,
        'payment_status' => 'pending',
        'order_status' => 'pending',
    ]);

    $this->get(URL::temporarySignedRoute(
        'checkout.success',
        now()->addHour(),
        ['order' => $order]
    ))->assertOk()->assertSee('Order received');

    $this->get(URL::temporarySignedRoute(
        'checkout.paid',
        now()->addHour(),
        ['order' => $order]
    ))->assertOk()->assertSee('Payment confirmed');
});

test('a payment with the wrong amount is not marked as paid', function () {
    config([
        'services.paystack.secret_key' => 'test-key',
        'services.paystack.payment_url' => 'https://api.paystack.co',
        'services.paystack.currency' => 'GHS',
    ]);

    Http::fake([
        '*transaction/verify/*' => Http::response([
            'status' => true,
            'data' => [
                'status' => 'success',
                'reference' => 'CM-TEST-002',
                'amount' => 100,
                'currency' => 'GHS',
            ],
        ], 200),
    ]);

    $order = Order::create([
        'order_number' => 'CM-TEST-002',
        'customer_name' => 'Ama Mensah',
        'customer_phone' => '0240000000',
        'customer_email' => 'ama@example.com',
        'country' => 'Ghana',
        'delivery_address' => 'Tamale, Ghana',
        'product' => 'CalMathics Toolkit',
        'quantity' => 1,
        'amount' => 290,
        'payment_status' => 'pending',
        'order_status' => 'pending',
    ]);

    $this->get('/checkout/callback?reference=CM-TEST-002')
        ->assertRedirect('/checkout')
        ->assertSessionHas('payment_error');

    expect($order->fresh()->payment_status)->toBe('failed');
});

test('a verified payment with the correct amount is marked as paid', function () {
    config([
        'services.paystack.secret_key' => 'test-key',
        'services.paystack.payment_url' => 'https://api.paystack.co',
        'services.paystack.currency' => 'GHS',
    ]);

    Http::fake([
        '*transaction/verify/*' => Http::response([
            'status' => true,
            'data' => [
                'status' => 'success',
                'reference' => 'CM-TEST-003',
                'amount' => 29000,
                'currency' => 'GHS',
            ],
        ], 200),
    ]);

    $order = Order::create([
        'order_number' => 'CM-TEST-003',
        'customer_name' => 'Ama Mensah',
        'customer_phone' => '0240000000',
        'customer_email' => 'ama@example.com',
        'country' => 'Ghana',
        'delivery_address' => 'Tamale, Ghana',
        'product' => 'CalMathics Toolkit',
        'quantity' => 1,
        'amount' => 290,
        'payment_status' => 'pending',
        'order_status' => 'pending',
    ]);

    $this->get('/checkout/callback?reference=CM-TEST-003')
        ->assertRedirect();

    expect($order->fresh()->payment_status)->toBe('paid');
    expect($order->fresh()->order_status)->toBe('processing');
});

test('the paystack webhook rejects an invalid signature', function () {
    config(['services.paystack.secret_key' => 'test-key']);

    $order = Order::create([
        'order_number' => 'CM-TEST-004',
        'customer_name' => 'Ama Mensah',
        'customer_phone' => '0240000000',
        'customer_email' => 'ama@example.com',
        'country' => 'Ghana',
        'delivery_address' => 'Tamale, Ghana',
        'product' => 'CalMathics Toolkit',
        'quantity' => 1,
        'amount' => 290,
        'payment_status' => 'pending',
        'order_status' => 'pending',
    ]);

    $payload = json_encode([
        'event' => 'charge.success',
        'data' => [
            'status' => 'success',
            'reference' => 'CM-TEST-004',
            'amount' => 29000,
            'currency' => 'GHS',
        ],
    ]);

    $this->call('POST', '/payments/paystack/webhook', [], [], [], [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_X_PAYSTACK_SIGNATURE' => 'wrong-signature',
    ], $payload)->assertUnauthorized();

    expect($order->fresh()->payment_status)->toBe('pending');
});

test('the paystack webhook accepts a correctly signed matching payment', function () {
    config(['services.paystack.secret_key' => 'test-key']);

    $order = Order::create([
        'order_number' => 'CM-TEST-005',
        'customer_name' => 'Ama Mensah',
        'customer_phone' => '0240000000',
        'customer_email' => 'ama@example.com',
        'country' => 'Ghana',
        'delivery_address' => 'Tamale, Ghana',
        'product' => 'CalMathics Toolkit',
        'quantity' => 1,
        'amount' => 290,
        'payment_status' => 'pending',
        'order_status' => 'pending',
    ]);

    $payload = json_encode([
        'event' => 'charge.success',
        'data' => [
            'status' => 'success',
            'reference' => 'CM-TEST-005',
            'amount' => 29000,
            'currency' => 'GHS',
        ],
    ]);

    $signature = hash_hmac('sha512', $payload, 'test-key');

    $this->call('POST', '/payments/paystack/webhook', [], [], [], [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_X_PAYSTACK_SIGNATURE' => $signature,
    ], $payload)->assertOk();

    expect($order->fresh()->payment_status)->toBe('paid');
    expect($order->fresh()->order_status)->toBe('processing');
});
