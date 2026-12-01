<?php

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Auth;

use App\Modules\Admin\Presentation\Http\Requests\Auth\ConfirmPasswordRequest;
use App\Modules\Admin\Presentation\Http\Requests\Auth\ForgotPasswordRequest;
use App\Modules\Admin\Presentation\Http\Requests\Auth\LoginRequest;
use App\Modules\Admin\Presentation\Http\Requests\Auth\VerifyOtpRequest;
use App\Modules\Admin\Application\Services\Auth\AdminAuthService;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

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
                'message' => 'Phiên làm việc đã hết hạn do không có thao tác trong một khoảng thời gian. Vui lòng đăng nhập lại.',
            ]);
        }

        if (auth()->guard('admin')->check()) {
            return redirect()->route('admin.dashboard.index');
        }

        return view('pages.admin.auth.login');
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
                'message' => 'Đăng nhập thành công!',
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
                'message' => 'Lỗi. Vui lòng thử lại',
            ]);
        }
    }

    public function logout(Request $request)
    {
        $this->authService->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.auth.login')->with('toast', [
            'type' => 'success',
            'message' => 'Đăng xuất thành công!',
        ]);
    }

    public function forgotPassword()
    {
        return view('pages.admin.auth.forgot-password');
    }

    public function forgotPasswordPost(ForgotPasswordRequest $request)
    {
        try {
            $this->authService->sendPasswordResetOtp($request->email);

            return redirect()->route('admin.auth.verifyOtp')->with('toast', [
                'type' => 'success',
                'message' => 'Mã xác thực OTP đã được gửi đến email của bạn.',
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
                'message' => 'Lỗi. Vui lòng thử lại',
            ]);
        }
    }

    public function verifyOtp()
    {
        if (! session('admin_reset_email')) {
            return redirect()->route('admin.auth.forgotPassword')->with('toast', [
                'type' => 'error',
                'message' => 'Vui lòng nhập email khôi phục mật khẩu trước.',
            ]);
        }

        return view('pages.admin.auth.verify-otp');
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

        try {
            $this->authService->verifyOtp($email, $request->otp);

            return redirect()->route('admin.auth.confirmPassword')->with('toast', [
                'type' => 'success',
                'message' => 'Mã OTP chính xác. Vui lòng đặt mật khẩu mới.',
            ]);
        } catch (Exception $e) {
            if ($e instanceof ValidationException) {
                return back()->withInput()->withErrors($e->errors())->with('toast', [
                    'type' => 'error',
                    'message' => collect($e->errors())->flatten()->first(),
                ]);
            }

            return back()->with('toast', [
                'type' => 'error',
                'message' => 'Lỗi. Vui lòng thử lại',
            ]);
        }
    }

    public function confirmPassword()
    {
        if (! session('admin_reset_email') || ! session('admin_reset_otp_verified')) {
            return redirect()->route('admin.auth.forgotPassword')->with('toast', [
                'type' => 'error',
                'message' => 'Vui lòng thực hiện lại quy trình khôi phục mật khẩu.',
            ]);
        }

        return view('pages.admin.auth.confirm-password');
    }

    public function confirmPasswordPost(ConfirmPasswordRequest $request)
    {
        $email = session('admin_reset_email');
        if (! $email || ! session('admin_reset_otp_verified')) {
            return redirect()->route('admin.auth.forgotPassword')->with('toast', [
                'type' => 'error',
                'message' => 'Vui lòng thực hiện lại quy trình khôi phục mật khẩu.',
            ]);
        }

        try {
            $this->authService->resetPassword($email, $request->password);

            return redirect()->route('admin.auth.login')->with('toast', [
                'type' => 'success',
                'message' => 'Đổi mật khẩu thành công. Vui lòng đăng nhập với mật khẩu mới.',
            ]);
        } catch (Exception $e) {
            if ($e instanceof ValidationException) {
                return back()->withInput()->withErrors($e->errors())->with('toast', [
                    'type' => 'error',
                    'message' => collect($e->errors())->flatten()->first(),
                ]);
            }

            return back()->with('toast', [
                'type' => 'error',
                'message' => 'Lỗi. Vui lòng thử lại',
            ]);
        }
    }

    public function resendOtp(Request $request)
    {
        $email = session('admin_reset_email');
        if (! $email) {
            return redirect()->route('admin.auth.forgotPassword')->with('toast', [
                'type' => 'error',
                'message' => 'Vui lòng nhập email khôi phục mật khẩu trước.',
            ]);
        }

        try {
            $this->authService->sendPasswordResetOtp($email);

            return back()->with('toast', [
                'type' => 'success',
                'message' => 'Mã xác thực OTP mới đã được gửi đến email của bạn.',
            ]);
        } catch (Exception $e) {
            return back()->with('toast', [
                'type' => 'error',
                'message' => 'Lỗi. Vui lòng thử lại',
            ]);
        }
    }
}
