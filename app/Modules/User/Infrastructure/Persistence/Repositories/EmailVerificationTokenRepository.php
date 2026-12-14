<?php

namespace App\Modules\User\Infrastructure\Persistence\Repositories;

use App\Models\EmailVerificationToken;
use App\Models\User;
use App\Modules\User\Application\Contracts\Repositories\EmailVerificationTokenRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class EmailVerificationTokenRepository implements EmailVerificationTokenRepositoryInterface
{
    /**
     * Summary of createToken
     *
     * @return EmailVerificationToken
     */
    public function createToken(User $user, string $hashedOtp, int $expiresInMinutes): Model
    {
        return $user->emailVerificationTokens()->create([
            'token' => $hashedOtp,
            'attempts' => 0,
            'expires_at' => now()->addMinutes($expiresInMinutes),
        ]);
    }

    /**
     * Summary of getLatestValidToken
     *
     * @return object|EmailVerificationToken|null
     */
    public function getLatestValidToken(User $user): ?Model
    {
        return $user->emailVerificationTokens()
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();
    }

    /**
     * Summary of deleteAllTokens
     */
    public function deleteAllTokens(User $user): void
    {
        $user->emailVerificationTokens()->delete();
    }
}
