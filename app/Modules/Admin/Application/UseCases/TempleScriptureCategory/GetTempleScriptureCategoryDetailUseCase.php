<?php

namespace App\Modules\Admin\Application\UseCases\TempleScriptureCategory;

use App\Modules\Admin\Application\Services\TempleScriptureCategory\TempleScriptureCategoryService;
use App\Modules\Admin\Domain\Entities\TempleScriptureCategory as TempleScriptureCategoryEntity;

class GetTempleScriptureCategoryDetailUseCase
{
    protected TempleScriptureCategoryService $service;

    public function __construct(TempleScriptureCategoryService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): TempleScriptureCategoryEntity
    {
        return $this->service->findByCode($code);
    }
}
