<?php

namespace App\Modules\Admin\Application\UseCases\TempleInfo;

use App\Modules\Admin\Application\DTOs\Shared\UpdateResult;
use App\Modules\Admin\Application\DTOs\TempleInfo\TempleInfoDTO;
use App\Modules\Admin\Application\Services\TempleInfo\TempleInfoService;
use Illuminate\Support\Facades\Auth;

class UpdateTempleInfoUseCase
{
    public function __construct(private readonly TempleInfoService $service) {}

    public function execute(int $id, array $data): UpdateResult
    {
        $dto = TempleInfoDTO::forUpdate(
            id: $id,
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->update($dto);
    }
}
