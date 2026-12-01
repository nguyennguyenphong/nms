<?php

namespace App\Modules\Admin\Application\UseCases\TempleScriptureCategory;

use App\Modules\Admin\Application\Services\TempleScriptureCategory\TempleScriptureCategoryService;

class DeleteTempleScriptureCategoryUseCase
{
    protected TempleScriptureCategoryService $service;

    public function __construct(TempleScriptureCategoryService $service)
    {
        $this->service = $service;
    }

    public function execute(string $code): bool
    {
        return $this->service->delete($code);
    }
}
