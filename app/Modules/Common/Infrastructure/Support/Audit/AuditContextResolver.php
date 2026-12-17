<?php

declare(strict_types=1);

namespace App\Modules\Common\Infrastructure\Support\Audit;

use App\Models\SecurityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Jenssegers\Agent\Agent;

class AuditContextResolver
{
    public const REQUEST_START_ATTR = '_audit_request_start_ns';

    public const REQUEST_ID_ATTR = '_audit_request_id';

    public const TRACE_ID_ATTR = '_audit_trace_id';

    public const SPAN_ID_ATTR = '_audit_span_id';

    private const REDACTED_VALUE = '[REDACTED]';

    /**
     * @var list<string>
     */
    private const SENSITIVE_SUBSTRINGS = [
        'password',
        'secret',
        'token',
        'api_key',
        'private_key',
        'authorization',
        'cookie',
        'otp',
        'cvv',
        'pin',
    ];

    private const SAFE_TRACE_PATTERN = '/\A[A-Za-z0-9\-_.:]{1,128}\z/';

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    public static function resolve(array $overrides = []): array
    {
        $request = app()->bound('request') ? request() : null;
        $user = $overrides['user'] ?? (Auth::guard('admin')->user() ?? Auth::user());

        $requestId = self::resolveRequestId($request);
        $traceId = self::resolveTraceId($request, $requestId);
        $spanId = self::resolveSpanId($request);
        $ipAddress = $overrides['ip_address'] ?? ($request?->ip() ?: '127.0.0.1');
        $defaultUserAgent = app()->runningInConsole() ? 'CLI/Artisan' : 'Unknown';
        $requestUserAgent = $request?->userAgent() ?: $defaultUserAgent;
        $userAgent = $overrides['user_agent'] ?? $requestUserAgent;
        $isConsole = app()->runningInConsole() && ! app()->runningUnitTests();

        $roleSnapshot = self::resolveRoleSnapshot($user);
        $usernameSnapshot = $overrides['username_snapshot']
            ?? $user?->username
            ?? $user?->email
            ?? ($isConsole ? 'system-cli' : 'guest');

        return [
            'user_id' => $overrides['user_id'] ?? $user?->id ?? Auth::id(),
            'username_snapshot' => mb_substr((string) $usernameSnapshot, 0, 100),
            'role_code_snapshot' => mb_substr((string) ($overrides['role_code_snapshot'] ?? $roleSnapshot), 0, 50),
            'impersonated_by' => $overrides['impersonated_by'] ?? self::resolveImpersonatorId($request),
            'ip_address' => $ipAddress,
            'ip_country' => $overrides['ip_country'] ?? self::resolveCountry($request),
            'user_agent' => $userAgent,
            'client_type' => $overrides['client_type'] ?? self::resolveClientType($request, $isConsole),
            'session_id' => $overrides['session_id'] ?? self::resolveSessionId($request),
            'device_id' => $overrides['device_id'] ?? self::resolveDeviceId($request, $ipAddress, $userAgent),
            'device' => $overrides['device'] ?? self::resolveDeviceCode($userAgent),
            'request_id' => $requestId,
            'trace_id' => $traceId,
            'span_id' => $spanId,
            'method' => $overrides['method'] ?? ($isConsole ? 'CLI' : ($request?->method() ?? 'SYSTEM')),
            'url' => mb_substr((string) ($overrides['url'] ?? ($isConsole ? implode(' ', $_SERVER['argv'] ?? ['artisan']) : ($request?->fullUrl() ?? 'internal'))), 0, 500),
            'query_params' => self::sanitizeArray($request?->query() ?? []),
            'duration_ms' => $overrides['duration_ms'] ?? self::resolveDurationMs($request),
            'metadata' => array_filter([
                'app_env' => config('app.env'),
                'php_sapi' => PHP_SAPI,
                ...($overrides['metadata'] ?? []),
            ], static fn (mixed $v): bool => $v !== null),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function sanitizeArray(array $data): array
    {
        $sanitized = [];

        foreach ($data as $key => $value) {
            if (self::isSensitiveKey((string) $key)) {
                $sanitized[$key] = self::REDACTED_VALUE;

                continue;
            }

            $sanitized[$key] = is_array($value) ? self::sanitizeArray($value) : $value;
        }

        return $sanitized;
    }

    private static function formatDiffValue(mixed $value, bool $isSensitive): mixed
    {
        if ($isSensitive) {
            return self::REDACTED_VALUE;
        }

        return is_array($value) ? self::sanitizeArray($value) : $value;
    }

    /**
     * @param  array<string, mixed>  $old
     * @param  array<string, mixed>  $new
     * @return array<string, array{old: mixed, new: mixed}>
     */
    public static function computeDiff(array $old, array $new): array
    {
        if ($old === [] || $new === []) {
            return [];
        }

        $diff = [];
        foreach ($new as $field => $newValue) {
            $oldValue = $old[$field] ?? null;
            if ($oldValue !== $newValue) {
                $isSensitive = self::isSensitiveKey((string) $field);
                $diff[(string) $field] = [
                    'old' => self::formatDiffValue($oldValue, $isSensitive),
                    'new' => self::formatDiffValue($newValue, $isSensitive),
                ];
            }
        }

        return $diff;
    }

    public static function sanitizeCorrelationId(?string $value, int $maxLength = 64): ?string
    {
        if (! is_string($value) || $value === '') {
            return null;
        }

        if (! preg_match(self::SAFE_TRACE_PATTERN, $value)) {
            return null;
        }

        return mb_substr($value, 0, $maxLength);
    }

    private static function isSensitiveKey(string $key): bool
    {
        $normalized = Str::lower($key);

        foreach (self::SENSITIVE_SUBSTRINGS as $needle) {
            if (str_contains($normalized, $needle)) {
                return true;
            }
        }

        return false;
    }

    private static function resolveRoleSnapshot(?object $user): string
    {
        if ($user !== null && method_exists($user, 'getRoleNames')) {
            $role = $user->getRoleNames()->first();
            if (is_string($role) && $role !== '') {
                return Str::upper($role);
            }
        }

        return $user ? 'USER' : 'SYSTEM';
    }

    private static function resolveImpersonatorId(?Request $request): ?int
    {
        if ($request === null || ! $request->hasSession()) {
            return null;
        }

        $impersonator = $request->session()->get('impersonated_by');

        return is_numeric($impersonator) ? (int) $impersonator : null;
    }

    private static function resolveCountry(?Request $request): string
    {
        $country = $request?->header('CF-IPCountry') ?? $request?->header('X-Country-Code');

        return is_string($country) && $country !== '' ? mb_substr($country, 0, 100) : 'UNKNOWN';
    }

    private static function resolveClientType(?Request $request, bool $isConsole): string
    {
        if ($isConsole) {
            return 'SYSTEM';
        }

        $header = Str::upper((string) $request?->header('X-Client-Type', ''));
        if (in_array($header, ['WEB', 'MOBILE_APP', 'DESKTOP_APP', 'API_CLIENT', 'JOB_WORKER', 'SYSTEM'], true)) {
            return $header;
        }

        return $request?->expectsJson() ? 'API_CLIENT' : 'WEB';
    }

    private static function resolveSessionId(?Request $request): ?string
    {
        if ($request === null || ! $request->hasSession()) {
            return null;
        }

        $id = $request->session()->getId();

        return $id !== '' ? mb_substr($id, 0, 128) : null;
    }

    private static function resolveDeviceId(?Request $request, string $ip, string $userAgent): string
    {
        $header = $request?->header('X-Device-ID');
        if (is_string($header) && $header !== '') {
            return mb_substr($header, 0, 128);
        }

        return substr(hash('sha256', $ip.'|'.$userAgent), 0, 32);
    }

    private static function resolveDeviceCode(string $userAgent): int
    {
        $agent = new Agent;
        $agent->setUserAgent($userAgent);

        $deviceCode = SecurityLog::DEVICE_LAPTOP;

        if ($agent->isTablet()) {
            $deviceCode = SecurityLog::DEVICE_IPAD;
        } elseif ($agent->isMobile()) {
            $deviceCode = SecurityLog::DEVICE_MOBILE;
        } elseif ($agent->isDesktop()) {
            $deviceCode = SecurityLog::DEVICE_DESKTOP;
        }

        return $deviceCode;
    }

    private static function resolveRequestId(?Request $request): string
    {
        if ($request === null) {
            return (string) Str::uuid();
        }

        $existing = self::sanitizeCorrelationId(
            $request->attributes->get(self::REQUEST_ID_ATTR) ?? $request->header('X-Request-ID'),
            64
        );
        if ($existing !== null) {
            return $existing;
        }

        $generated = (string) Str::uuid();
        $request->attributes->set(self::REQUEST_ID_ATTR, $generated);

        return $generated;
    }

    private static function resolveTraceId(?Request $request, string $fallbackRequestId): string
    {
        if ($request === null) {
            return $fallbackRequestId;
        }

        $existing = self::sanitizeCorrelationId(
            $request->attributes->get(self::TRACE_ID_ATTR) ?? $request->header('X-Trace-ID'),
            128
        );
        if ($existing !== null) {
            return $existing;
        }

        $request->attributes->set(self::TRACE_ID_ATTR, $fallbackRequestId);

        return $fallbackRequestId;
    }

    private static function resolveSpanId(?Request $request): string
    {
        if ($request === null) {
            return bin2hex(random_bytes(8));
        }

        $existing = self::sanitizeCorrelationId(
            $request->attributes->get(self::SPAN_ID_ATTR) ?? $request->header('X-Span-ID'),
            64
        );
        if ($existing !== null) {
            return $existing;
        }

        $generated = bin2hex(random_bytes(8));
        $request->attributes->set(self::SPAN_ID_ATTR, $generated);

        return $generated;
    }

    private static function resolveDurationMs(?Request $request): ?int
    {
        $startNs = $request?->attributes->get(self::REQUEST_START_ATTR);
        if (! is_int($startNs) && ! is_float($startNs)) {
            return 0;
        }

        return max(0, (int) round((hrtime(true) - $startNs) / 1_000_000));
    }
}
