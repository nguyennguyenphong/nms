<?php

namespace App\Modules\User\Application\Services\User;

use App\Models\User;
use App\Modules\User\Application\Contracts\Repositories\EmailVerificationTokenRepositoryInterface;
use App\Modules\User\Application\Contracts\Repositories\UserRepositoryInterface;
use App\Modules\User\Domain\ValueObjects\OtpCode;
use App\Modules\User\Infrastructure\Events\UserRegistered;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RegistrationService
{
    /**
     * Summary of __construct
     */
    public function __construct(
        protected UserRepositoryInterface $userRepository,
        protected EmailVerificationTokenRepositoryInterface $tokenRepository
    ) {}

    /**
     * Handle the core orchestration for user self-registration.
     *
     * @throws ValidationException
     */
    public function register(array $data): User
    {
        $otp = OtpCode::generate();

        $user = DB::transaction(function () use ($data, $otp) {
            $existingUser = $this->userRepository->findByEmail($data['email']);

            if ($existingUser) {
                if ($existingUser->email_verified_at) {
                    throw ValidationException::withMessages([
                        'email' => 'Email này đã được sử dụng. Vui lòng đăng nhập.',
                    ]);
                }

                $lastToken = $existingUser->emailVerificationTokens()->latest()->first();
                if ($lastToken && $lastToken->created_at->diffInSeconds(now()) < 15) { // Chặn trong 15 giây
                    throw ValidationException::withMessages([
                        'email' => 'Hệ thống đang xử lý, vui lòng đợi trong giây lát.',
                    ]);
                }

                if (in_array($existingUser->status, [3, 4])) {
                    throw ValidationException::withMessages([
                        'email' => 'Tài khoản này hiện không thể sử dụng.',
                    ]);
                }

                $this->tokenRepository->deleteAllTokens($existingUser);
                $this->tokenRepository->createToken($existingUser, OtpCode::hash($otp), 5);

                return $existingUser;
            }

            $newUser = $this->userRepository->create([
                'id' => Str::uuid7(),
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            $this->tokenRepository->createToken($newUser, OtpCode::hash($otp), 5);

            return $newUser;
        });

        // Trigger event outside DB transaction boundary to prevent locked race conditions
        event(new UserRegistered($user, $otp));

        return $user;
    }
}
