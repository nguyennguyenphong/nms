<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleInfo;

use App\Modules\Admin\Application\Services\TempleInfo\TempleInfoService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleInfo as TempleInfoEntity;

class GetTempleInfoUseCase extends BaseUseCase
{
    public function __construct(private readonly TempleInfoService $service) {}

    public function execute(): ?TempleInfoEntity
    {
        return $this->service->get();
    }
}
