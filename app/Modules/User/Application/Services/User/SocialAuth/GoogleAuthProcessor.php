<?php

namespace App\Modules\User\Application\Services\User\SocialAuth;

use Laravel\Socialite\Contracts\User as SocialUser;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthProcessor extends SocialAuthService
{
    /**
     * Summary of getProviderName
     */
    protected function getProviderName(): string
    {
        return 'google';
    }

    /**
     * Summary of redirect
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Summary of getSocialUser
     */
    protected function getSocialUser(): SocialUser
    {
        // REMOVED stateless() to protect web application from CSRF attacks
        return Socialite::driver('google')->user();
    }
}
