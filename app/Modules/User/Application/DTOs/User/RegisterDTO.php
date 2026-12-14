<?php

namespace App\Modules\User\Application\DTOs\User;

class RegisterDTO
{
    /**
     * Summary of __construct
     */
    public function __construct(
        public string $username,
        public string $email,
        public string $password
    ) {}

    /**
     * Summary of fromRequest
     */
    public static function fromRequest(array $validated): self
    {
        return new self(
            username: $validated['username'],
            email: $validated['email'],
            password: $validated['password']
        );
    }
}
