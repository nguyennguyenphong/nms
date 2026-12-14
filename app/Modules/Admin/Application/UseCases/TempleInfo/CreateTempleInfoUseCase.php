<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleInfo;

use App\Modules\Admin\Application\DTOs\TempleInfo\TempleInfoDTO;
use App\Modules\Admin\Application\Services\TempleInfo\TempleInfoService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleInfo;

class CreateTempleInfoUseCase extends BaseUseCase
{
    public function __construct(private readonly TempleInfoService $service) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): TempleInfo
    {
        $dto = TempleInfoDTO::forCreate(
            data: $data,
            userId: $this->resolveAuthId(),
        );

        return $this->service->create($dto);
    }
}
