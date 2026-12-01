<?php

namespace App\Admin\Application\UseCases\TempleInfo;

use App\Admin\Application\DTOs\Shared\UpdateResult;
use App\Admin\Application\DTOs\TempleInfo\TempleInfoDTO;
use App\Admin\Services\TempleInfo\TempleInfoService;
use Illuminate\Support\Facades\Auth;

class UpdateTempleInfoUseCase
{
    public function __construct(private readonly TempleInfoService $service) {}

    public function execute(string $code, array $data): UpdateResult
    {
        $dto = TempleInfoDTO::forUpdate(
            code: $code,
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->update($dto);
    }
}
