<?php

declare(strict_types=1);

namespace App\Modules\Common\Infrastructure\Support\Http;

use Illuminate\Http\Request;

class SafeRedirectResolver
{
    private const AUTH_PATH_SEGMENTS = [
        '/auth/login',
        '/auth/logout',
        '/auth/forgot-password',
        '/auth/verify-otp',
        '/auth/reset-password',
        '/auth/two-factor',
    ];

    public static function buildLoginRedirectUrl(
        Request $request,
        string $loginRouteName = 'admin.auth.login',
        ?string $reason = null
    ): string {
        $params = [];
        $target = self::resolveTargetFromRequest($request);

        if ($target !== null) {
            $params['redirect'] = $target;
        }

        if ($reason !== null && $reason !== '') {
            $params['reason'] = $reason;
        }

        return route($loginRouteName, $params);
    }

    public static function resolveTargetFromRequest(Request $request): ?string
    {
        if ($request->isMethod('GET') || $request->isMethod('HEAD')) {
            return self::sanitizeRedirectTarget($request, $request->getRequestUri());
        }

        $previous = $request->headers->get('referer');

        return self::sanitizeRedirectTarget($request, is_string($previous) ? $previous : null);
    }

    public static function sanitizeRedirectTarget(
        Request $request,
        ?string $candidate,
        ?string $fallback = null
    ): ?string {
        $normalized = self::extractSafeLocalUri($request, $candidate);

        if ($normalized === null || self::isAuthPath($normalized)) {
            return $fallback;
        }

        return $normalized;
    }

    private static function extractSafeLocalUri(Request $request, ?string $candidate): ?string
    {
        if (! is_string($candidate)) {
            return null;
        }

        $trimmed = trim($candidate);
        if ($trimmed === '' || str_contains($trimmed, "\0") || str_contains($trimmed, '\\')) {
            return null;
        }

        if (str_starts_with($trimmed, '/') && ! str_starts_with($trimmed, '//')) {
            return $trimmed;
        }

        $parsed = parse_url($trimmed);
        if (! is_array($parsed) || ! isset($parsed['host'])) {
            return null;
        }

        $scheme = strtolower((string) ($parsed['scheme'] ?? ''));
        if (! in_array($scheme, ['http', 'https'], true) || strcasecmp((string) $parsed['host'], $request->getHost()) !== 0) {
            return null;
        }

        $path = (string) ($parsed['path'] ?? '/');
        $query = isset($parsed['query']) && $parsed['query'] !== '' ? '?'.$parsed['query'] : '';

        return (str_starts_with($path, '/') ? $path : '/'.$path).$query;
    }

    private static function isAuthPath(string $uri): bool
    {
        $path = strtolower((string) (parse_url($uri, PHP_URL_PATH) ?? ''));

        foreach (self::AUTH_PATH_SEGMENTS as $segment) {
            if (str_contains($path, $segment)) {
                return true;
            }
        }

        return false;
    }
}
