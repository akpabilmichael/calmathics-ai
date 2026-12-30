<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    /**
     * Send an OTP SMS and return the Arkesel message id when accepted.
     */
    public function sendOtp(string $phone, string $code): ?string
    {
        $apiKey = config('services.arkesel.api_key');
        $senderId = config('services.arkesel.sender_id', 'CalMathics');
        $baseUrl = rtrim(config('services.arkesel.base_url', 'https://sms.arkesel.com/api/v2'), '/');

        if (! $apiKey) {
            Log::warning('Arkesel API key not configured');

            if (app()->environment('local')) {
                Log::info('SMS OTP (dev)', [
                    'phone' => $phone,
                    'code' => $code,
                ]);

                return 'local-test';
            }

            return null;
        }

        $payload = [
            'sender' => $senderId,
            'message' => "Your CalMathics verification code is: {$code}. Valid for 5 minutes.",
            'recipients' => [$phone],
        ];

        $callbackUrl = config('services.arkesel.callback_url') ?: route('sms.delivery');

        if ($callbackUrl) {
            $payload['callback_url'] = $callbackUrl;
        }

        $useCase = config('services.arkesel.use_case');

        if ($useCase) {
            $payload['use_case'] = $useCase;
        }

        try {
            $response = Http::withHeaders([
                'api-key' => $apiKey,
            ])
                ->acceptJson()
                ->asJson()
                ->connectTimeout(10)
                ->timeout(20)
                ->post($baseUrl.'/sms/send', $payload);

            $body = $response->json();

            Log::info('Arkesel SMS response', [
                'phone' => $phone,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            if (
                ! $response->successful()
                || ! is_array($body)
                || ($body['status'] ?? null) !== 'success'
            ) {
                return null;
            }

            return $this->extractMessageId($body, $phone);
        } catch (\Throwable $e) {
            Log::error('Arkesel SMS error', [
                'phone' => $phone,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    private function extractMessageId(array $body, string $phone): ?string
    {
        $data = $body['data'] ?? null;

        if (! is_array($data)) {
            return null;
        }

        if (isset($data['id'])) {
            return (string) $data['id'];
        }

        $firstId = null;

        foreach ($data as $item) {
            if (! is_array($item) || empty($item['id'])) {
                continue;
            }

            $firstId ??= (string) $item['id'];

            if (isset($item['recipient']) && $this->samePhone((string) $item['recipient'], $phone)) {
                return (string) $item['id'];
            }
        }

        return $firstId;
    }

    private function samePhone(string $a, string $b): bool
    {
        return preg_replace('/\D+/', '', $a) === preg_replace('/\D+/', '', $b);
    }
}
