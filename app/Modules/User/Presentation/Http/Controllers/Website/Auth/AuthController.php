<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\Auth;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AuthController extends Controller
{
    /**
     * Show the login page.
     */
    public function login(): Response
    {
        return Inertia::render('user/auth/login');
    }

    /**
     * Show the register page.
     */
    public function register(): Response
    {
        return Inertia::render('user/auth/register');
    }

    /**
     * Show the forgot password page.
     */
    public function forgotPassword(): Response
    {
        return Inertia::render('user/auth/forgot-password');
    }

    /**
     * Show the verify otp page.
     */
    public function verifyOtp(): Response
    {
        return Inertia::render('user/auth/verify-otp');
    }

    /**
     * Handle sending reset link / OTP email.
     */
    public function sendResetLinkEmail(Request $request)
    {
        // Logic gửi mã OTP/link khôi phục mật khẩu ở đây
        // Sau đó chuyển hướng tới trang nhập OTP
        return redirect()->route('password.otp')->with('status', 'Mã OTP đã được gửi tới email của bạn.');
    }

    /**
     * Handle verifying OTP code.
     */
    public function postVerifyOtp(Request $request)
    {
        $otpCode = $request->input('otp_code');
        // Logic kiểm tra mã OTP ở đây...

        // Ví dụ xác thực thành công:
        return redirect()->route('password.reset')->with('status', 'Xác thực OTP thành công. Vui lòng đặt lại mật khẩu.');
    }

    /**
     * Show the reset password page.
     */
    public function resetPassword(): Response
    {
        return Inertia::render('user/auth/reset-password');
    }

    /**
     * Handle resetting password.
     */
    public function postResetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        // Logic cập nhật mật khẩu mới ở đây...

        return redirect()->route('login')->with('status', 'Đặt lại mật khẩu thành công. Vui lòng đăng nhập.');
    }
}
