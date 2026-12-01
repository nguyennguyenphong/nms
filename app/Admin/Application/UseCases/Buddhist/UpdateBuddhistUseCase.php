<?php

namespace App\Admin\Application\UseCases\Buddhist;

use App\Admin\Application\DTOs\Shared\UpdateResult;
use App\Admin\Application\DTOs\Buddhist\BuddhistDTO;
use App\Admin\Services\Buddhist\BuddhistService;
use Illuminate\Support\Facades\Auth;

class UpdateBuddhistUseCase
{
    public function __construct(private readonly BuddhistService $service) {}

    public function execute(string $code, array $data): UpdateResult
    {
        $dto = BuddhistDTO::forUpdate(
            code: $code,
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->update($dto);
    }
}
