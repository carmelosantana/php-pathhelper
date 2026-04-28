<?php

declare(strict_types=1);

namespace CarmeloSantana\PathHelper;

final class PathHelper
{
    public static function trimTrailingSlash(string $path): string
    {
        $trimmed = rtrim($path, '/\\');

        if ($trimmed === '' && str_starts_with($path, '/')) {
            return '/';
        }

        if (preg_match('/^[A-Za-z]:$/', $trimmed) === 1) {
            return $trimmed . '\\';
        }

        return $trimmed;
    }

    public static function normalizeForComparison(string $path): string
    {
        $normalized = str_replace('\\', '/', $path);

        if (preg_match('/^[A-Z]:/i', $normalized) === 1) {
            $normalized = strtolower($normalized[0]) . substr($normalized, 1);
        }

        return $normalized;
    }

    public static function isAbsolutePath(string $path): bool
    {
        $normalized = self::normalizeForComparison($path);

        return str_starts_with($normalized, '/') || preg_match('/^[a-z]:\//', $normalized) === 1;
    }

    public static function isWithinBasePath(string $path, string $basePath): bool
    {
        $normalizedPath = self::trimTrailingSlash(self::normalizeForComparison($path));
        $normalizedBase = self::trimTrailingSlash(self::normalizeForComparison($basePath));

        return $normalizedPath === $normalizedBase
            || str_starts_with($normalizedPath, $normalizedBase . '/');
    }

    public static function fileUrlToPath(string $url): ?string
    {
        $trimmed = trim($url);
        if ($trimmed === '' || stripos($trimmed, 'file://') !== 0) {
            return null;
        }

        $remainder = str_replace('\\', '/', substr($trimmed, 7));
        if ($remainder === '') {
            return null;
        }

        if (preg_match('#^localhost(?=/|$)#i', $remainder) === 1) {
            $remainder = substr($remainder, 9);
        } elseif (!str_starts_with($remainder, '/') && preg_match('/^[A-Za-z]:\//', $remainder) !== 1) {
            return null;
        }

        $decoded = rawurldecode($remainder);
        if (preg_match('#^/[A-Za-z]:/#', $decoded) === 1) {
            $decoded = substr($decoded, 1);
        }

        return self::normalizeForComparison($decoded);
    }
}