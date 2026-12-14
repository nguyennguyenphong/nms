<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ContentRevision;

use App\Modules\Admin\Application\Services\ContentRevision\ContentRevisionService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\ContentRevision as ContentRevisionEntity;

class GetContentRevisionDetailUseCase extends BaseUseCase
{
    public function __construct(protected ContentRevisionService $service) {}

    public function execute(int $id): ContentRevisionEntity
    {
        return $this->service->findById($id);
    }
}
