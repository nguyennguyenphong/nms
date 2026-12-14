<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleInfo;

use App\Modules\Admin\Application\Services\TempleInfo\TempleInfoService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleInfo as TempleInfoEntity;

class GetTempleInfoDetailUseCase extends BaseUseCase
{
    public function __construct(protected TempleInfoService $service) {}

    public function execute(int $id): TempleInfoEntity
    {
        return $this->service->findById($id);
    }
}
