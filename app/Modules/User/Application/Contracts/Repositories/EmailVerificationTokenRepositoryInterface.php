<?php

namespace App\Modules\User\Application\Contracts\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

interface EmailVerificationTokenRepositoryInterface
{
    /**
     * Create a new OTP token for a specific user.
     */
    public function createToken(User $user, string $hashedOtp, int $expiresInMinutes): Model;

    /**
     * Get the latest valid OTP token for a user.
     */
    public function getLatestValidToken(User $user): ?Model;

    /**
     * Delete all OTP tokens associated with a user.
     */
    public function deleteAllTokens(User $user): void;
}
