<?php

namespace App\Modules\User\Application\Services\User\SocialAuth;

use App\Models\User;
use App\Modules\User\Application\Contracts\Repositories\UserRepositoryInterface;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Contracts\User as SocialUser;

abstract class SocialAuthService
{
    /**
     * Summary of __construct
     */
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    /**
     * Summary of getProviderName
     */
    abstract protected function getProviderName(): string;

    /**
     * Summary of getSocialUser
     */
    abstract protected function getSocialUser(): SocialUser;

    /**
     * Summary of redirect
     *
     * @return void
     */
    abstract public function redirect();

    /**
     * Handle the core social authentication logic.
     *
     * @throws Exception
     */
    public function handle(): User
    {
        $socialUser = $this->getSocialUser();
        $email = $socialUser->getEmail();
        $providerIdField = $this->getProviderName().'_id';

        // 1. Find user by unique social provider identity first (Fastest & Safest)
        $user = $this->userRepository->findByProviderId($providerIdField, $socialUser->getId());

        if ($user) {
            // Update avatar if changed
            $this->userRepository->update($user, ['avatar' => $socialUser->getAvatar()]);

            return $user;
        }

        // 2. Find user by email fallback
        $user = $this->userRepository->findByEmail($email);

        if ($user) {
            // SECURITY CHECK: If user exists but doesn't have this social provider linked yet
            if (empty($user->{$providerIdField})) {
                throw new Exception('Email này đã được đăng ký bằng phương thức khác. Vui lòng đăng nhập bằng mật khẩu.');
            }

            return $user;
        }

        // 3. Create completely new user account if nothing found
        return $this->userRepository->create([
            'id' => Str::uuid7(),
            'username' => $socialUser->getName() ?? explode('@', $email)[0],
            'email' => $email,
            $providerIdField => $socialUser->getId(),
            'password' => Hash::make(Str::random(32)),
            'avatar' => $socialUser->getAvatar(),
            'email_verified_at' => now(),
            'status' => 'active',
        ]);
    }
}
