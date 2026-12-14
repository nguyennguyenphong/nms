<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ContentRevision;

use App\Modules\Admin\Application\Services\ContentRevision\ContentRevisionService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\ContentRevision;

class GetAllContentRevisionUseCase extends BaseUseCase
{
    public function __construct(protected ContentRevisionService $service) {}

    /**
     * @return array<int, ContentRevision>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
