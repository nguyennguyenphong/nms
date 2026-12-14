<?php

declare(strict_types=1);

namespace App\Modules\Common\Presentation\Http\Middleware;

use App\Modules\Common\Infrastructure\Jobs\RecordPublicVisitJob;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPublicVisit
{
    private const BOT_PATTERN = '/bot|crawler|spider|slurp|curl|wget|python-requests|headless|lighthouse|pingdom|uptimerobot/i';

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldTrack($request, $response)) {
            $visitorHash = $this->resolveVisitorHash($request);
            RecordPublicVisitJob::dispatch($visitorHash, now()->toIso8601String());
        }

        return $response;
    }

    private function shouldTrack(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        if ($response->getStatusCode() >= 400 || $response->isRedirection()) {
            return false;
        }

        $adminPrefix = trim((string) config('admin.prefix', 'admin'), '/');
        if (
            ($adminPrefix !== '' && $request->is($adminPrefix.'*'))
            || $request->is('admin*')
            || $request->routeIs('admin.*')
            || $request->is('up', 'broadcasting/*', 'storage/*', 'build/*', 'api/*')
        ) {
            return false;
        }

        if ($request->expectsJson() && $request->header('X-Inertia') !== 'true') {
            return false;
        }

        $userAgent = (string) $request->userAgent();
        if ($userAgent === '' || preg_match(self::BOT_PATTERN, $userAgent) === 1) {
            return false;
        }

        return true;
    }

    private function resolveVisitorHash(Request $request): string
    {
        $identifier = $request->hasSession()
            ? $request->session()->getId()
            : (($request->ip() ?? '0.0.0.0').'|'.substr((string) $request->userAgent(), 0, 255));

        return hash_hmac('sha256', $identifier, (string) config('app.key'));
    }
}
