<?php

namespace App\Services;

class MapsEmbedSanitizer
{
    private const ALLOWED_HOSTS = [
        'google.com',
        'www.google.com',
        'maps.google.com',
        'google.co.id',
        'www.google.co.id',
    ];

    public function sanitize(?string $input): ?string
    {
        if ($input === null || trim($input) === '') {
            return null;
        }

        $candidate = trim($input);

        if (stripos($candidate, '<iframe') !== false) {
            if (preg_match('/\bsrc\s*=\s*(["\'])(.*?)\1/i', $candidate, $matches)) {
                $candidate = html_entity_decode(trim($matches[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            } else {
                return null;
            }
        }

        $parts = parse_url($candidate);
        if (! is_array($parts)) {
            return null;
        }

        $scheme = strtolower($parts['scheme'] ?? '');
        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';

        if ($scheme !== 'https') {
            return null;
        }

        if (! in_array($host, self::ALLOWED_HOSTS, true)) {
            return null;
        }

        if ($host !== 'maps.google.com' && ! str_starts_with($path, '/maps')) {
            return null;
        }

        return $candidate;
    }
}
