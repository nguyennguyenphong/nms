<?php

namespace App\Admin\Application\UseCases\Buddhist;

use App\Admin\Application\DTOs\Buddhist\BuddhistDTO;
use App\Admin\Domain\Entities\Buddhist;
use App\Admin\Services\Buddhist\BuddhistService;
use Illuminate\Support\Facades\Auth;

class CreateBuddhistUseCase
{
    public function __construct(private readonly BuddhistService $service) {}

    public function execute(array $data): Buddhist
    {
        $dto = BuddhistDTO::forCreate(
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null
        );

        return $this->service->create($dto);
    }
}
