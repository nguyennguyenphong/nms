<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\SessionInactivityTimeoutMiddleware;
use App\Http\Middleware\SetLocale;
use App\Modules\Admin\Domain\Exceptions\BusinessException;
use App\Modules\Admin\Domain\Exceptions\NotFoundException;
use App\Modules\Admin\Presentation\Http\Middleware\AdminMiddleware;
use App\Modules\Admin\Presentation\Http\Middleware\EnsurePermission;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Inertia\Inertia;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [
            __DIR__.'/../routes/web.php',
            __DIR__.'/../routes/admin/web.php',
        ],
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withEvents(discover: [])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            SetLocale::class,
            SessionInactivityTimeoutMiddleware::class,
            HandleInertiaRequests::class,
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
                    return route('admin.auth.login');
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

            if ($request->is('admin*') || $request->routeIs('admin.*')) {
                return redirect()->guest(route('admin.auth.login'));
            }

            abort(403, 'Unauthorized action.');
        });

        $exceptions->render(function (ThrottleRequestsException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Too many requests.',
                ], 429);
            }

            if ($request->headers->has('X-Inertia')) {
                return back()->with('toast', [
                    'type' => 'warning',
                    'message' => __('admin.validation.rateLimited'),
                ]);
            }

            return Inertia::render('errors/too-many-requests', [
                'retryAfter' => (int) ($e->getHeaders()['Retry-After'] ?? 60),
            ])->toResponse($request)->setStatusCode(429);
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

        $exceptions->report(function (Throwable $e) {
            logger()->error($e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
        });
    })->create();
