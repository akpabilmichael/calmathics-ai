<?php

namespace App\Support\Peer;

class ContentGuard
{
    /**
     * Return a human-readable reason when student text contains unsafe
     * contact details or non-CalMathics links. Null means the text is safe.
     */
    public function reason(?string $text): ?string
    {
        $text = trim((string) $text);

        if ($text === '') {
            return null;
        }

        if (preg_match('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $text)) {
            return 'Please do not share email addresses in Peer Learning.';
        }

        if (preg_match_all('~(?:https?://|www\.)[^\s]+~i', $text, $matches)) {
            foreach ($matches[0] as $url) {
                $candidate = str_starts_with(mb_strtolower($url), 'www.')
                    ? 'https://'.$url
                    : $url;

                $host = parse_url($candidate, PHP_URL_HOST);

                if (! $host || ! $this->hostIsAllowed($host)) {
                    return 'Please only share links to CalMathics pages.';
                }
            }
        }

        if (preg_match('/(?<!\d)(?:\+?\d[\s().-]?){7,}\d(?!\d)/', $text)) {
            return 'Please do not share phone numbers or social handles in Peer Learning.';
        }

        if (preg_match('/\b(?:whats\s?app|wa\.me|telegram|t\.me|snapchat|instagram|insta|facebook|fb\.com|tiktok|twitter|x\.com)\b/i', $text)) {
            return 'Please do not share phone numbers or social handles in Peer Learning.';
        }

        if (preg_match('/(?<![\w@])@[a-z0-9._]{3,}/i', $text)) {
            return 'Please do not share social handles in Peer Learning.';
        }

        return null;
    }

    public function isSafe(?string $text): bool
    {
        return $this->reason($text) === null;
    }

    protected function hostIsAllowed(string $host): bool
    {
        $host = mb_strtolower(rtrim($host, '.'));

        foreach ((array) config('peer.allowed_link_hosts', []) as $allowed) {
            $allowed = mb_strtolower($allowed);

            if ($host === $allowed || str_ends_with($host, '.'.$allowed)) {
                return true;
            }
        }

        return false;
    }
}
