<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Auth;

use App\Modules\Admin\Application\Services\Auth\AdminAuthService;
use App\Modules\Admin\Presentation\Http\Requests\Auth\ConfirmPasswordRequest;
use App\Modules\Admin\Presentation\Http\Requests\Auth\ForgotPasswordRequest;
use App\Modules\Admin\Presentation\Http\Requests\Auth\LoginRequest;
use App\Modules\Admin\Presentation\Http\Requests\Auth\VerifyOtpRequest;
use App\Modules\Common\Infrastructure\Support\Http\SafeRedirectResolver;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Controller for admin authentication and password recovery.
 */
class AuthController extends Controller
{
    public function __construct(
        protected readonly AdminAuthService $authService
    ) {}

    public function login(Request $request): RedirectResponse|Response
    {
        $redirectTo = SafeRedirectResolver::sanitizeRedirectTarget(
            $request,
            $request->query('redirect')
        );

        if ($request->has('timeout') || $request->query('reason') === 'timeout') {
            if (auth()->guard('admin')->check()) {
                $this->authService->logout();
            }
            session()->flash('type', 'warning');
            session()->flash('message', __('admin.messages.sessionExpired'));
        }

        if ($redirectTo !== null) {
            session()->put('url.intended', $redirectTo);
        }

        if (auth()->guard('admin')->check()) {
            return redirect()->to($redirectTo ?? route('admin.dashboard.index'));
        }

        return Inertia::render('admin/auth/login', [
            'redirectTo' => $redirectTo,
        ]);
    }

    public function loginPost(LoginRequest $request): RedirectResponse
    {
        try {
            $defaultRedirect = $this->authService->login(
                $request->only('email', 'password'),
                $request->boolean('remember')
            );

            $safeRedirect = SafeRedirectResolver::sanitizeRedirectTarget(
                $request,
                $request->input('redirect')
            );

            if ($safeRedirect !== null) {
                session()->put('url.intended', $safeRedirect);
            }

            return redirect()->intended($safeRedirect ?? $defaultRedirect)->with([
                'type' => 'success',
                'message' => __('admin.messages.success'),
            ]);
        } catch (Exception $exception) {
            if ($exception instanceof ValidationException) {
                return back()->withInput()->withErrors($exception->errors())->with([
                    'type' => 'error',
                    'message' => collect($exception->errors())->flatten()->first(),
                ]);
            }

            return back()->withInput()->with([
                'type' => 'error',
                'message' => __('admin.messages.generic'),
            ]);
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        $this->authService->logout();

        $locale = app()->getLocale();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put('locale', $locale);

        return redirect()->route('admin.auth.login')->with([
            'type' => 'success',
            'message' => __('admin.messages.success'),
        ]);
    }

    public function forgotPassword(): Response
    {
        return Inertia::render('admin/auth/forgot-password');
    }

    public function forgotPasswordPost(ForgotPasswordRequest $request): RedirectResponse
    {
        $this->authService->sendPasswordResetOtp(
            $request->string('email')->toString()
        );

        return redirect()->route('admin.auth.verifyOtp')->with([
            'type' => 'success',
            'message' => __('admin.messages.ifEmailBelongToAdmin'),
        ]);
    }

    public function verifyOtp(): RedirectResponse|Response
    {
        if (! session('admin_reset_email')) {
            return redirect()->route('admin.auth.forgotPassword')->with([
                'type' => 'error',
                'message' => __('admin.messages.pleaseEnterEmail'),
            ]);
        }

        return Inertia::render('admin/auth/verify-otp', [
            'email' => session('admin_reset_email'),
        ]);
    }

    public function verifyOtpPost(VerifyOtpRequest $request): RedirectResponse
    {
        $email = session('admin_reset_email');
        if (! $email) {
            return redirect()->route('admin.auth.forgotPassword')->with([
                'type' => 'error',
                'message' => __('admin.messages.pleaseEnterEmail'),
            ]);
        }

        $this->authService->verifyOtp($email, $request->string('otp')->toString());

        return redirect()->route('admin.auth.confirmPassword')->with([
            'type' => 'success',
            'message' => __('admin.messages.verifyOtpSuccess'),
        ]);
    }

    public function confirmPassword(): RedirectResponse|Response
    {
        if (! $this->authService->canResetPassword()) {
            return redirect()->route('admin.auth.forgotPassword')->with([
                'type' => 'error',
                'message' => __('admin.messages.doItAgain'),
            ]);
        }

        return Inertia::render('admin/auth/confirm-password');
    }

    public function confirmPasswordPost(ConfirmPasswordRequest $request): RedirectResponse
    {
        $email = session('admin_reset_email');
        if (! $email || ! $this->authService->canResetPassword()) {
            return redirect()->route('admin.auth.forgotPassword')->with([
                'type' => 'error',
                'message' => __('admin.messages.doItAgain'),
            ]);
        }

        $this->authService->resetPassword($email, $request->string('password')->toString());

        return redirect()->route('admin.auth.login')->with([
            'type' => 'success',
            'message' => __('admin.messages.changePasswordSuccess'),
        ]);
    }

    public function resendOtp(): RedirectResponse
    {
        $email = session('admin_reset_email');
        if (! $email) {
            return redirect()->route('admin.auth.forgotPassword')->with([
                'type' => 'error',
                'message' => __('admin.messages.pleaseEnterEmail'),
            ]);
        }

        $this->authService->sendPasswordResetOtp($email);

        return back()->with([
            'type' => 'success',
            'message' => __('admin.messages.resendOtpSuccess'),
        ]);
    }

    public function twoFactorChallenge(): RedirectResponse|Response
    {
        if (! session('admin_2fa_pending_user_id')) {
            return redirect()->route('admin.auth.login');
        }

        return Inertia::render('admin/auth/two-factor-challenge', [
            'email' => (string) session('admin_2fa_email', ''),
            'urls' => [
                'verify' => route('admin.auth.twoFactorChallenge.post'),
                'resend' => route('admin.auth.twoFactorChallenge.resend'),
                'login' => route('admin.auth.login'),
            ],
        ]);
    }

    public function twoFactorChallengePost(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ]);

        try {
            $redirectUrl = $this->authService->verifyTwoFactorChallenge(
                $request->string('otp')->toString()
            );

            return redirect()->intended($redirectUrl)->with([
                'type' => 'success',
                'message' => __('admin.messages.success'),
            ]);
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors())->with([
                'type' => 'error',
                'message' => collect($exception->errors())->flatten()->first(),
            ]);
        }
    }

    public function twoFactorResend(): RedirectResponse
    {
        if (! session('admin_2fa_pending_user_id')) {
            return redirect()->route('admin.auth.login');
        }

        $this->authService->resendTwoFactorOtp();

        return back()->with([
            'type' => 'success',
            'message' => __('admin.messages.resendOtpSuccess'),
        ]);
    }
}
