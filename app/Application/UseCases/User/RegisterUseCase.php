<?php

namespace App\Application\UseCases\User;

use App\Application\DTOs\User\RegisterDTO;
use App\Models\User;
use App\Services\User\RegistrationService;

class RegisterUseCase
{
    /**
     * Summary of __construct
     */
    public function __construct(
        protected RegistrationService $registrationService
    ) {}

    /**
     * Summary of execute
     */
    public function execute(RegisterDTO $dto): User
    {
        return $this->registrationService->register([
            'username' => $dto->username,
            'email' => $dto->email,
            'password' => $dto->password,
        ]);
    }
}
