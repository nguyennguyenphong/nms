<?php

namespace App\Modules\Admin\Application\UseCases\TempleInfo;

use App\Modules\Admin\Application\DTOs\TempleInfo\TempleInfoDTO;
use App\Modules\Admin\Application\Services\TempleInfo\TempleInfoService;
use App\Modules\Admin\Domain\Entities\TempleInfo;
use Illuminate\Support\Facades\Auth;

class CreateTempleInfoUseCase
{
    public function __construct(private readonly TempleInfoService $service) {}

    public function execute(array $data): TempleInfo
    {
        $dto = TempleInfoDTO::forCreate(
            data: $data,
            userId: Auth::id() ? (int) Auth::id() : null,
        );

        return $this->service->create($dto);
    }
}
