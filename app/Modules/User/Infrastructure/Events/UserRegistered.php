<?php

namespace App\Modules\User\Infrastructure\Events;

use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserRegistered
{
    use Dispatchable, SerializesModels;

    /**
     * Summary of __construct
     */
    public function __construct(
        public readonly User $user,
        public readonly string $otp
    ) {}
}
