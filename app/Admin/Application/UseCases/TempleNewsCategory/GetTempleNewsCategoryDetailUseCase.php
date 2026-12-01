<?php

namespace App\Admin\Application\UseCases\TempleNewsCategory;

use App\Admin\Domain\Entities\TempleNewsCategory as TempleNewsCategoryEntity;
use App\Admin\Services\TempleNewsCategory\TempleNewsCategoryService;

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
