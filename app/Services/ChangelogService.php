<?php

namespace App\Services;

use Illuminate\Support\Str;

class ChangelogService
{
    /**
     * Parse CHANGELOG.md menjadi daftar rilis terbaru dulu.
     *
     * @return list<array{version: string, date: string|null, body: string}>
     */
    public static function parseReleases(int $limit = 12): array
    {
        $path = base_path('CHANGELOG.md');
        if (! is_file($path)) {
            return [];
        }

        $raw = file_get_contents($path);
        if ($raw === false || trim($raw) === '') {
            return [];
        }

        // Pecah menurut heading ## [versi]
        $parts = preg_split('/^## \[/m', $raw, -1, PREG_SPLIT_NO_EMPTY);
        $out = [];

        foreach ($parts as $chunk) {
            $chunk = trim($chunk);
            if ($chunk === '' || str_starts_with($chunk, 'Unreleased]')) {
                continue;
            }

            if (preg_match('/^([\d.]+)\]\s*(?:-\s*(\d{4}-\d{2}-\d{2}))?\s*\R(.*)/s', $chunk, $m)) {
                $out[] = [
                    'version' => $m[1],
                    'date' => $m[2] ?? null,
                    'body' => trim($m[3]),
                ];
            }
        }

        return array_slice($out, 0, $limit);
    }

    /**
     * Render body aman sebagai HTML ringkas (markdown terbatas).
     */
    public static function bodyToHtml(string $body): string
    {
        $trimmed = trim($body);
        if ($trimmed === '') {
            return '';
        }

        return Str::markdown($trimmed);
    }
}
