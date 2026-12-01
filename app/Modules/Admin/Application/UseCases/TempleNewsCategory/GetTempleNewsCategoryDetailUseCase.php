<?php

namespace App\Modules\Admin\Application\UseCases\TempleNewsCategory;

use App\Modules\Admin\Application\Services\TempleNewsCategory\TempleNewsCategoryService;
use App\Modules\Admin\Domain\Entities\TempleNewsCategory as TempleNewsCategoryEntity;

class GetTempleNewsCategoryDetailUseCase
{
    public function __construct(
        protected TempleNewsCategoryService $service
    ) {}

    public function execute(string $code): TempleNewsCategoryEntity
    {
        return $this->service->findByCode($code);
    }
}
