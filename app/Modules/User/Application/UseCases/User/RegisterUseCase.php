<?php

namespace App\Modules\User\Application\UseCases\User;

use App\Models\User;
use App\Modules\User\Application\DTOs\User\RegisterDTO;
use App\Modules\User\Application\Services\User\RegistrationService;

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
