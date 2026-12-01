<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $adminUser = $request->user('admin');

        return [
            ...parent::share($request),
            'locale' => app()->getLocale(),
            'localeOptions' => collect(config('app.locales', []))
                ->map(fn (string $label, string $locale) => [
                    'value' => $locale,
                    'label' => $label,
                ])
                ->values()
                ->all(),
            'translations' => [
                'admin' => trans('admin'),
            ],
            'admin' => [
                'user' => $adminUser ? [
                    'username' => $adminUser->username,
                    'email' => $adminUser->email,
                ] : null,
                'routes' => [
                    'dashboard' => route('admin.dashboard.index'),
                    'news' => route('admin.temple-news.index'),
                    'newsCreate' => route('admin.temple-news.create'),
                    'events' => route('admin.temple-event.index'),
                    'retreats' => route('admin.retreat.index'),
                    'logout' => route('admin.auth.logout'),
                    'authLogin' => route('admin.auth.login'),
                    'authLoginPost' => route('admin.auth.login.post'),
                    'authForgotPassword' => route('admin.auth.forgotPassword'),
                    'authForgotPasswordPost' => route('admin.auth.forgotPassword.post'),
                    'authVerifyOtp' => route('admin.auth.verifyOtp'),
                    'authVerifyOtpPost' => route('admin.auth.verifyOtp.post'),
                    'authConfirmPassword' => route('admin.auth.confirmPassword'),
                    'authConfirmPasswordPost' => route('admin.auth.confirmPassword.post'),
                    'authResendOtp' => route('admin.auth.resendOtp'),
                    'localeSwitch' => route('lang.switch'),
                ],
            ],
            'flash' => [
                'toast' => fn () => $request->session()->get('toast'),
            ],
        ];
    }
}
