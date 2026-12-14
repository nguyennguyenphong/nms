<?php

namespace App\Modules\User\Domain\ValueObjects;

final class OtpCode
{
    /**
     * Generate a random 6-digit OTP code.
     */
    public static function generate(): string
    {
        return (string) random_int(100000, 999999);
    }

    /**
     * Hash the given OTP code using SHA-256.
     */
    public static function hash(string $otp): string
    {
        return hash_hmac('sha256', $otp, config('app.key'));
    }

    /**
     * Verify if the given OTP code and hash match.
     */
    public static function verify(string $otp, string $hash): bool
    {
        return hash_equals(
            self::hash($otp),
            $hash
        );
    }
}
