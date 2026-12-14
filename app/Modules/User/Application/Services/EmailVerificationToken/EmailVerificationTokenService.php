<?php

namespace App\Modules\User\Application\Services\EmailVerificationToken;

use App\Modules\User\Application\Contracts\Repositories\EmailVerificationTokenRepositoryInterface;
use App\Modules\User\Application\Contracts\Repositories\UserRepositoryInterface;
use App\Modules\User\Domain\ValueObjects\OtpCode;
use App\Modules\User\Infrastructure\Events\UserRegistered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EmailVerificationTokenService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository,
        protected EmailVerificationTokenRepositoryInterface $tokenRepository
    ) {}

    /**
     * Match and evaluate client OTP with stored hash token.
     *
     * @throws ValidationException
     */
    public function verifyOtp(string $email, string $otp): void
    {
        $user = $this->userRepository->findByEmail($email);

        if (! $user || $user->email_verified_at) {
            throw ValidationException::withMessages([
                'otp' => 'Mã xác nhận không hợp lệ.',
            ]);
        }

        if ($user->locked_until && $user->locked_until->isFuture()) {
            $minutesLeft = ceil(now()->diffInMinutes($user->locked_until));
            throw ValidationException::withMessages([
                'otp' => "Bạn đã nhập sai quá nhiều lần. Vui lòng thử lại sau {$minutesLeft} phút.",
            ])->status(410);
        }

        $token = $this->tokenRepository->getLatestValidToken($user);

        if (! $token) {
            throw ValidationException::withMessages([
                'otp' => 'Mã xác nhận đã hết hạn.',
            ]);
        }

        // Limit maximum faulty attempts to prevent brute-force attacks
        if ($token->attempts >= 5) {
            $this->userRepository->update($user, [
                'locked_until' => now()->addMinutes(10),
            ]);
            $this->tokenRepository->deleteAllTokens($user);

            throw ValidationException::withMessages([
                'otp' => 'Bạn đã nhập sai quá 5 lần. Tài khoản tạm thời bị khóa, vui lòng thử lại sau 10 phút.',
            ])->status(410);
        }

        if (! OtpCode::verify($otp, $token->token)) {
            $token->increment('attempts');

            if ($token->attempts >= 5) {
                $this->userRepository->update($user, [
                    'locked_until' => now()->addMinutes(10),
                ]);
                $this->tokenRepository->deleteAllTokens($user);

                throw ValidationException::withMessages([
                    'otp' => 'Bạn đã nhập sai quá 5 lần. Tài khoản tạm thời bị khóa, vui lòng thử lại sau 10 phút.',
                ])->status(410);
            }

            throw ValidationException::withMessages([
                'otp' => 'Mã xác nhận không đúng.',
            ]);
        }

        DB::transaction(function () use ($user) {
            $this->userRepository->update($user, [
                'email_verified_at' => now(),
                'status' => 1,
                'locked_until' => null,
            ]);

            $this->tokenRepository->deleteAllTokens($user);
            Auth::login($user, true);
        });
    }

    /**
     * Regenerate a secure OTP payload and fire notification flows.
     *
     * @throws ValidationException
     */
    public function resend(string $email): void
    {
        $user = $this->userRepository->findByEmail($email);

        if (! $user || $user->email_verified_at) {
            return;
        }

        if ($user->locked_until && $user->locked_until->isFuture()) {
            $minutesLeft = ceil(now()->diffInMinutes($user->locked_until));
            throw ValidationException::withMessages([
                'email' => "Tài khoản đang bị tạm khóa. Vui lòng đợi không gian bảo mật sau {$minutesLeft} phút.",
            ]);
        }

        $lastToken = $user->emailVerificationTokens()->latest('id')->first();

        if ($lastToken && $lastToken->created_at->diffInSeconds(now()) < 60) {
            throw ValidationException::withMessages([
                'email' => 'Vui lòng chờ trước khi gửi lại mã.',
            ]);
        }

        $otp = OtpCode::generate();

        DB::transaction(function () use ($user, $otp) {
            $this->tokenRepository->deleteAllTokens($user);
            $this->tokenRepository->createToken($user, OtpCode::hash($otp), 5);
        });

        event(new UserRegistered($user, $otp));
    }
}
