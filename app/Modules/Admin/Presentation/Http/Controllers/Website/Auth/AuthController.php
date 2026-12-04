<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Auth;

use App\Http\Controllers\Controller;
use App\Modules\Admin\Application\Services\Auth\AdminAuthService;
use App\Modules\Admin\Presentation\Http\Requests\Auth\ConfirmPasswordRequest;
use App\Modules\Admin\Presentation\Http\Requests\Auth\ForgotPasswordRequest;
use App\Modules\Admin\Presentation\Http\Requests\Auth\LoginRequest;
use App\Modules\Admin\Presentation\Http\Requests\Auth\VerifyOtpRequest;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class AuthController extends Controller
{
    public function __construct(
        protected AdminAuthService $authService
    ) {}

    public function login(Request $request)
    {
        if ($request->has('timeout')) {
            if (auth()->guard('admin')->check()) {
                $this->authService->logout();
            }
            session()->with([
                'type' => 'warning',
                'message' => __('admin.messages.sessionExpired'),
            ]);
        }

        if (auth()->guard('admin')->check()) {
            return redirect()->route('admin.dashboard.index');
        }

        return Inertia::render('admin/auth/login');
    }

    public function loginPost(LoginRequest $request)
    {
        try {
            $redirectUrl = $this->authService->login(
                $request->only('email', 'password'),
                $request->boolean('remember')
            );

            return redirect()->intended($redirectUrl)->with([
                'type' => 'success',
                'message' => __('admin.messages.success'),
            ]);
        } catch (Exception $e) {
            if ($e instanceof ValidationException) {
                return back()->withInput()->withErrors($e->errors())->with([
                    'type' => 'error',
                    'message' => collect($e->errors())->flatten()->first(),
                ]);
            }

            return back()->withInput()->with([
                'type' => 'error',
                'message' => __('admin.messages.generic'),
            ]);
        }
    }

    public function logout(Request $request)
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

    public function forgotPassword()
    {
        return Inertia::render('admin/auth/forgot-password');
    }

    public function forgotPasswordPost(ForgotPasswordRequest $request)
    {
        $this->authService->sendPasswordResetOtp(
            $request->string('email')->toString()
        );

        return redirect()->route('admin.auth.verifyOtp')->with([
            'type' => 'success',
            'message' => __('admin.messages.ifEmailBelongToAdmin'),
        ]);
    }

    public function verifyOtp()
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

    public function verifyOtpPost(VerifyOtpRequest $request)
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

    public function confirmPassword()
    {
        if (! $this->authService->canResetPassword()) {
            return redirect()->route('admin.auth.forgotPassword')->with([
                'type' => 'error',
                'message' => __('admin.messages.doItAgain'),
            ]);
        }

        return Inertia::render('admin/auth/confirm-password');
    }

    public function confirmPasswordPost(ConfirmPasswordRequest $request)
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

    public function resendOtp()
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
}
