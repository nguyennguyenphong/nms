<?php

namespace App\Modules\Admin\Application\UseCases\TempleTag;

use App\Modules\Admin\Application\Services\TempleTag\TempleTagService;
use App\Modules\Admin\Domain\Entities\TempleTag as TempleTagEntity;

class GetTempleTagDetailUseCase
{
    protected TempleTagService $service;

    public function __construct(TempleTagService $service)
    {
        $this->service = $service;
    }

    public function execute(int $id): TempleTagEntity
    {
        return $this->service->findById($id);
    }
}
