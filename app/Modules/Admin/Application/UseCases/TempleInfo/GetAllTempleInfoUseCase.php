<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleInfo;

use App\Modules\Admin\Application\Services\TempleInfo\TempleInfoService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleInfo;

class GetAllTempleInfoUseCase extends BaseUseCase
{
    public function __construct(protected TempleInfoService $service) {}

    /** @return array<int, TempleInfo> */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
