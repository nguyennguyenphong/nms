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
            session()->flash('toast', [
                'type' => 'warning',
                'message' => __('admin.login.session_expired'),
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

            return redirect()->intended($redirectUrl)->with('toast', [
                'type' => 'success',
                'message' => __('admin.login.toast.success'),
            ]);
        } catch (Exception $e) {
            if ($e instanceof ValidationException) {
                return back()->withInput()->withErrors($e->errors())->with('toast', [
                    'type' => 'error',
                    'message' => collect($e->errors())->flatten()->first(),
                ]);
            }

            return back()->withInput()->with('toast', [
                'type' => 'error',
                'message' => __('admin.login.errors.generic'),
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

        return redirect()->route('admin.auth.login')->with('toast', [
            'type' => 'success',
            'message' => __('admin.header.logout_success'),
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

        return redirect()->route('admin.auth.verifyOtp')->with('toast', [
            'type' => 'success',
            'message' => 'Nếu email thuộc tài khoản quản trị, mã xác thực sẽ được gửi đến địa chỉ đó.',
        ]);
    }

    public function verifyOtp()
    {
        if (! session('admin_reset_email')) {
            return redirect()->route('admin.auth.forgotPassword')->with('toast', [
                'type' => 'error',
                'message' => 'Vui lòng nhập email khôi phục mật khẩu trước.',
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
            return redirect()->route('admin.auth.forgotPassword')->with('toast', [
                'type' => 'error',
                'message' => 'Vui lòng nhập email khôi phục mật khẩu trước.',
            ]);
        }

        $this->authService->verifyOtp($email, $request->string('otp')->toString());

        return redirect()->route('admin.auth.confirmPassword')->with('toast', [
            'type' => 'success',
            'message' => 'Mã OTP chính xác. Vui lòng đặt mật khẩu mới.',
        ]);
    }

    public function confirmPassword()
    {
        if (! $this->authService->canResetPassword()) {
            return redirect()->route('admin.auth.forgotPassword')->with('toast', [
                'type' => 'error',
                'message' => 'Vui lòng thực hiện lại quy trình khôi phục mật khẩu.',
            ]);
        }

        return Inertia::render('admin/auth/confirm-password');
    }

    public function confirmPasswordPost(ConfirmPasswordRequest $request)
    {
        $email = session('admin_reset_email');
        if (! $email || ! $this->authService->canResetPassword()) {
            return redirect()->route('admin.auth.forgotPassword')->with('toast', [
                'type' => 'error',
                'message' => 'Vui lòng thực hiện lại quy trình khôi phục mật khẩu.',
            ]);
        }

        $this->authService->resetPassword($email, $request->string('password')->toString());

        return redirect()->route('admin.auth.login')->with('toast', [
            'type' => 'success',
            'message' => 'Đổi mật khẩu thành công. Vui lòng đăng nhập với mật khẩu mới.',
        ]);
    }

    public function resendOtp()
    {
        $email = session('admin_reset_email');
        if (! $email) {
            return redirect()->route('admin.auth.forgotPassword')->with('toast', [
                'type' => 'error',
                'message' => 'Vui lòng nhập email khôi phục mật khẩu trước.',
            ]);
        }

        $this->authService->sendPasswordResetOtp($email);

        return back()->with('toast', [
            'type' => 'success',
            'message' => 'Nếu email thuộc tài khoản quản trị, mã xác thực mới sẽ được gửi đến địa chỉ đó.',
        ]);
    }
}
