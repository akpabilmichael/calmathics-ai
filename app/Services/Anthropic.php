<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * Thin client around the Anthropic Messages API.
 *
 * All CalMathics AI features (the tutor chat, photo questions and the
 * game question generator) go through this class so the credentials,
 * version header and base URL only live in one place.
 */
class Anthropic
{
    public function isConfigured(): bool
    {
        return filled(config('services.anthropic.api_key'));
    }

    /**
     * Send a request to the /v1/messages endpoint.
     *
     * @param  array<string, mixed>  $payload
     */
    public function messages(array $payload, ?int $timeout = null, bool $retry = false): Response
    {
        $request = Http::withHeaders([
            'x-api-key' => (string) config('services.anthropic.api_key'),
            'anthropic-version' => (string) config('services.anthropic.version', '2023-06-01'),
        ])
            ->acceptJson()
            ->asJson()
            ->connectTimeout(10)
            ->timeout($timeout ?? (int) config('services.anthropic.timeout', 60));

        if ($retry) {
            $request = $request->retry(
                2,
                400,
                function (\Throwable $exception): bool {
                    if ($exception instanceof ConnectionException) {
                        return true;
                    }

                    return $exception instanceof RequestException
                        && (
                            $exception->response->serverError()
                            || $exception->response->status() === 429
                        );
                }
            );
        }

        return $request->post(
            rtrim(
                (string) config('services.anthropic.base_url', 'https://api.anthropic.com/v1'),
                '/'
            ).'/messages',
            $payload
        );
    }

    /**
     * Join the text blocks of a Messages API response.
     *
     * @param  array<string, mixed>  $data
     */
    public function text(array $data): ?string
    {
        $parts = [];

        foreach ($data['content'] ?? [] as $block) {
            if (($block['type'] ?? null) !== 'text') {
                continue;
            }

            $text = trim((string) ($block['text'] ?? ''));

            if ($text !== '') {
                $parts[] = $text;
            }
        }

        return $parts === [] ? null : implode("\n", $parts);
    }

    /**
     * Return the structured input of a specific tool-use block.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>|null
     */
    public function toolInput(array $data, string $toolName): ?array
    {
        foreach ($data['content'] ?? [] as $block) {
            if (($block['type'] ?? null) !== 'tool_use') {
                continue;
            }

            if (($block['name'] ?? null) !== $toolName) {
                continue;
            }

            $input = $block['input'] ?? null;

            if (is_array($input)) {
                return $input;
            }
        }

        return null;
    }
}
