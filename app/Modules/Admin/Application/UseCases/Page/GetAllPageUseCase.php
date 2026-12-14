<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Page;

use App\Modules\Admin\Application\Services\Page\PageService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Page;

class GetAllPageUseCase extends BaseUseCase
{
    public function __construct(
        protected PageService $service
    ) {}

    /**
     * @return array<int, Page>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
