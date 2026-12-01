<?php

namespace App\Modules\Admin\Application\UseCases\Buddhist;

use App\Modules\Admin\Application\DTOs\Buddhist\BuddhistDTO;
use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\Services\Buddhist\BuddhistService;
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
