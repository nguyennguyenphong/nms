<?php

declare(strict_types=1);

namespace App\Support\Http;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ErrorResponseRenderer
{
    /**
     * @var array<int, string>
     */
    private const PAGE_MAP = [
        401 => 'errors/unauthorized',
        403 => 'errors/forbidden',
        404 => 'errors/not-found',
        405 => 'errors/method-not-allowed',
        429 => 'errors/too-many-requests',
        500 => 'errors/server-error',
    ];

    public function render(Response $response, Throwable $exception, Request $request): Response
    {
        $status = $response->getStatusCode();

        if (! array_key_exists($status, self::PAGE_MAP)) {
            return $response;
        }

        $requestId = $this->resolveRequestId($request);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $this->resolveJsonMessage($status, $exception),
                'status' => $status,
                'request_id' => $requestId,
            ], $status, $response->headers->all());
        }

        if ($status === 500 && config('app.debug') && ! app()->runningUnitTests()) {
            return $response;
        }

        $this->hydrateLocaleAndTranslations($request);

        if ($status === 429 && $request->headers->has('X-Inertia')) {
            return back()->with('toast', [
                'type' => 'warning',
                'message' => __('admin.validation.rateLimited'),
            ]);
        }

        $isAdmin = $this->isAdminRequest($request);
        $isAuthenticated = $request->user('admin') !== null || $request->user() !== null;

        $props = [
            'status' => $status,
            'homeUrl' => $this->safeRoute('home.index', '/'),
            'dashboardUrl' => $this->safeRoute('admin.dashboard.index', '/admin/dashboard'),
            'loginUrl' => $isAdmin
                ? $this->safeRoute('admin.auth.login', '/admin/login')
                : $this->safeRoute('login', $this->safeRoute('admin.auth.login', '/dang-nhap')),
            'isAdmin' => $isAdmin,
            'isAuthenticated' => $isAuthenticated,
            'requestId' => $status === 500 ? $requestId : null,
        ];

        if ($status === 405) {
            $allow = (string) $response->headers->get('Allow', '');
            $props['allowedMethods'] = array_values(array_filter(array_map('trim', explode(',', $allow))));
        }

        if ($status === 429) {
            $props['retryAfter'] = (int) ($response->headers->get('Retry-After') ?? 60);
        }

        return Inertia::render(self::PAGE_MAP[$status], $props)
            ->toResponse($request)
            ->setStatusCode($status);
    }

    private function hydrateLocaleAndTranslations(Request $request): void
    {
        $supportedLocales = array_keys(config('app.locales', []));
        $locale = null;

        if ($request->hasSession()) {
            $sessionLocale = $request->session()->get('locale');
            if (is_string($sessionLocale) && in_array($sessionLocale, $supportedLocales, true)) {
                $locale = $sessionLocale;
            }
        }

        if ($locale === null) {
            $cookieLocale = $request->cookie('locale');
            if (is_string($cookieLocale) && in_array($cookieLocale, $supportedLocales, true)) {
                $locale = $cookieLocale;
            }
        }

        if ($locale !== null) {
            app()->setLocale($locale);
        }

        Inertia::share([
            'locale' => app()->getLocale(),
            'translations' => [
                'admin' => trans('admin'),
            ],
        ]);
    }

    private function isAdminRequest(Request $request): bool
    {
        $adminPrefix = trim((string) config('admin.prefix', 'admin'), '/');

        return $request->is($adminPrefix.'*')
            || $request->is('admin*')
            || $request->routeIs('admin.*');
    }

    private function safeRoute(string $name, string $fallback): string
    {
        try {
            return route($name);
        } catch (Throwable) {
            return $fallback;
        }
    }

    private function resolveRequestId(Request $request): string
    {
        $headerId = $request->headers->get('X-Request-Id');

        return is_string($headerId) && trim($headerId) !== ''
            ? trim($headerId)
            : (string) Str::uuid();
    }

    private function resolveJsonMessage(int $status, Throwable $exception): string
    {
        return match ($status) {
            401 => 'Unauthenticated.',
            403 => $exception->getMessage() ?: 'Forbidden.',
            404 => $exception->getMessage() ?: 'Not found.',
            405 => 'Method not allowed.',
            429 => 'Too many requests.',
            default => 'Internal server error.',
        };
    }
}
