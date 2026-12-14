<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Page;

use App\Modules\Admin\Application\Services\Page\PageService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Page as PageEntity;

class GetPageDetailUseCase extends BaseUseCase
{
    public function __construct(
        protected PageService $service
    ) {}

    public function execute(int $id): PageEntity
    {
        return $this->service->findById($id);
    }
}
