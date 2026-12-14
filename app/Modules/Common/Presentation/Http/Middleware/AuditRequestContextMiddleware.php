<?php

declare(strict_types=1);

namespace App\Modules\Common\Presentation\Http\Middleware;

use App\Modules\Admin\Application\Services\SecurityLog\SecurityLogService;
use App\Modules\Common\Infrastructure\Support\Audit\AuditContextResolver;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class AuditRequestContextMiddleware
{
    public function __construct(
        private readonly SecurityLogService $securityLogService,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $requestId = AuditContextResolver::sanitizeCorrelationId($request->header('X-Request-ID'), 64)
            ?: (string) Str::uuid();
        $traceId = AuditContextResolver::sanitizeCorrelationId($request->header('X-Trace-ID'), 128)
            ?: $requestId;
        $spanId = AuditContextResolver::sanitizeCorrelationId($request->header('X-Span-ID'), 64)
            ?: bin2hex(random_bytes(8));

        $request->attributes->set(AuditContextResolver::REQUEST_START_ATTR, hrtime(true));
        $request->attributes->set(AuditContextResolver::REQUEST_ID_ATTR, $requestId);
        $request->attributes->set(AuditContextResolver::TRACE_ID_ATTR, $traceId);
        $request->attributes->set(AuditContextResolver::SPAN_ID_ATTR, $spanId);

        /** @var Response $response */
        $response = $next($request);
        $response->headers->set('X-Request-ID', $requestId);

        return $response;
    }

    public function terminate(Request $request, Response $response): void
    {
        $statusCode = $response->getStatusCode();

        if (! in_array($statusCode, [401, 403], true)) {
            return;
        }

        $eventType = $statusCode === 401 ? 'unauthorized_access' : 'forbidden_access';

        $this->securityLogService->log($eventType, [
            'action' => $statusCode === 401 ? 'UNAUTHORIZED' : 'FORBIDDEN',
            'subsystem' => 'ACCESS_CONTROL',
            'severity' => 'SECURITY_ALERT',
            'status' => 3, // Suspicious
            'status_code' => $statusCode,
            'description' => "Phát hiện truy cập trái phép HTTP {$statusCode} tới {$request->path()}",
            'is_security_event' => true,
        ]);
    }
}
