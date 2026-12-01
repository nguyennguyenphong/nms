<?php

namespace App\Modules\Admin\Application\UseCases\Buddhist;

use App\Modules\Admin\Application\DTOs\Buddhist\BuddhistDTO;
use App\Modules\Admin\Application\Services\Buddhist\BuddhistService;
use App\Modules\Admin\Domain\Entities\Buddhist;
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
