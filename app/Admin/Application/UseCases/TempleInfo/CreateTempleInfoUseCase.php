<?php

namespace App\Admin\Application\UseCases\TempleInfo;

use App\Admin\Application\DTOs\TempleInfo\TempleInfoDTO;
use App\Admin\Domain\Entities\TempleInfo;
use App\Admin\Services\TempleInfo\TempleInfoService;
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
