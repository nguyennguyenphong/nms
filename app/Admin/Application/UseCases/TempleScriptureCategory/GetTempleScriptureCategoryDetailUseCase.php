<?php

namespace App\Admin\Application\UseCases\TempleScriptureCategory;

use App\Admin\Domain\Entities\TempleScriptureCategory as TempleScriptureCategoryEntity;
use App\Admin\Services\TempleScriptureCategory\TempleScriptureCategoryService;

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
