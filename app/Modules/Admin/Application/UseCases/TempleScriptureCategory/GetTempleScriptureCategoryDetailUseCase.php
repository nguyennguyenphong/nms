<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\TempleScriptureCategory;

use App\Modules\Admin\Application\Services\TempleScriptureCategory\TempleScriptureCategoryService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\TempleScriptureCategory as TempleScriptureCategoryEntity;

class GetTempleScriptureCategoryDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected TempleScriptureCategoryService $service
    ) {}

    public function execute(int $id): TempleScriptureCategoryEntity
    {
        return $this->service->findById($id);
    }
}
