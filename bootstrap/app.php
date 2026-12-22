<?php

use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Middleware\AdminMiddleware;
use App\Modules\Admin\Presentation\Http\Middleware\EnsurePermission;
use App\Modules\Common\Infrastructure\Support\Http\ErrorResponseRenderer;
use App\Modules\Common\Infrastructure\Support\Http\SafeRedirectResolver;
use App\Modules\Common\Presentation\Http\Middleware\AuditRequestContextMiddleware;
use App\Modules\Common\Presentation\Http\Middleware\HandleInertiaRequests;
use App\Modules\Common\Presentation\Http\Middleware\SessionInactivityTimeoutMiddleware;
use App\Modules\Common\Presentation\Http\Middleware\SetLocale;
use App\Modules\Common\Presentation\Http\Middleware\TrackPublicVisit;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [
            __DIR__.'/../routes/web.php',
            __DIR__.'/../routes/admin/web.php',
        ],
        api: __DIR__.'/../routes/api/v1.php',
        apiPrefix: 'api/v1',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withEvents(discover: [])
    ->withMiddleware(function (Middleware $middleware): void {
        $trustedProxies = env('TRUSTED_PROXIES');
        if (is_string($trustedProxies) && trim($trustedProxies) !== '') {
            $proxies = trim($trustedProxies) === '*'
                ? '*'
                : array_values(array_filter(array_map('trim', explode(',', $trustedProxies))));

            $middleware->trustProxies(
                at: $proxies,
                headers: Request::HEADER_X_FORWARDED_FOR
                    | Request::HEADER_X_FORWARDED_HOST
                    | Request::HEADER_X_FORWARDED_PORT
                    | Request::HEADER_X_FORWARDED_PROTO
                    | Request::HEADER_X_FORWARDED_AWS_ELB,
            );
        }

        $middleware->web(append: [
            AuditRequestContextMiddleware::class,
            SetLocale::class,
            SessionInactivityTimeoutMiddleware::class,
            HandleInertiaRequests::class,
            TrackPublicVisit::class,
        ]);

        $middleware->encryptCookies(except: [
            'ckCsrfToken',
        ]);

        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'permission' => EnsurePermission::class,
        ]);

        $middleware->redirectTo(
            guests: function ($request) {
                $adminPrefix = config('admin.prefix', 'admin');
                if ($request->is($adminPrefix.'*') || $request->is('admin*') || $request->routeIs('admin.*')) {
                    return SafeRedirectResolver::buildLoginRedirectUrl($request, 'admin.auth.login');
                }

                return route('accounts.login');
            }
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthenticated.',
                ], 401);
            }

            $adminPrefix = config('admin.prefix', 'admin');
            if ($request->is($adminPrefix.'*') || $request->is('admin*') || $request->routeIs('admin.*')) {
                return redirect()->guest(SafeRedirectResolver::buildLoginRedirectUrl($request, 'admin.auth.login'));
            }

            abort(403, 'Unauthorized action.');
        });

        $exceptions->render(function (
            BusinessException $e,
            Request $request
        ) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()
                ->withInput()
                ->withErrors([
                    'error' => $e->getMessage(),
                ])
                ->with('toast', [
                    'type' => 'danger',
                    'message' => $e->getMessage(),
                ]);
        });

        $exceptions->render(function (
            NotFoundException $e,
            Request $request
        ) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $e->getMessage(),
                ], 404);
            }

            abort(404);
        });

        $exceptions->respond(function (Response $response, Throwable $exception, Request $request) {
            return app(ErrorResponseRenderer::class)->render($response, $exception, $request);
        });

        $exceptions->report(function (Throwable $e) {
            logger()->error($e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
        });
    })->create();
