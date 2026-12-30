<?php

use App\Models\OtpVerification;
use App\Services\SmsService;
use Illuminate\Support\Facades\Http;

test('arkesel sends an e164 recipient with a delivery callback', function () {
    config([
        'services.arkesel.api_key' => 'test-key',
        'services.arkesel.sender_id' => 'CalMathics',
        'services.arkesel.base_url' => 'https://sms.arkesel.com/api/v2',
        'services.arkesel.callback_url' => null,
        'services.arkesel.use_case' => null,
    ]);

    Http::fake([
        '*sms/send' => Http::response([
            'status' => 'success',
            'data' => [
                ['recipient' => '+233240000000', 'id' => 'msg_123'],
            ],
        ], 200),
    ]);

    $messageId = app(SmsService::class)->sendOtp('+233240000000', '123456');

    expect($messageId)->toBe('msg_123');

    Http::assertSent(function ($request) {
        return $request->url() === 'https://sms.arkesel.com/api/v2/sms/send'
            && $request['recipients'] === ['+233240000000']
            && $request['callback_url'] === route('sms.delivery')
            && $request->hasHeader('api-key', 'test-key');
    });
});

test('arkesel delivery reports update the matching otp record', function () {
    $otp = OtpVerification::create([
        'phone' => '+233240000000',
        'sms_message_id' => 'msg_delivery_1',
        'sms_status' => 'SUBMITTED',
        'code' => bcrypt('123456'),
        'purpose' => 'register',
        'expires_at' => now()->addMinutes(5),
    ]);

    $this->get('/webhooks/arkesel/sms?sms_id=msg_delivery_1&status=DELIVERED')
        ->assertOk()
        ->assertJson(['received' => true]);

    expect($otp->fresh()->sms_status)->toBe('DELIVERED');
    expect($otp->fresh()->sms_delivered_at)->not->toBeNull();
});
