<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ContentRevision;

use App\Modules\Admin\Application\Services\ContentRevision\ContentRevisionService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteContentRevisionUseCase extends BaseUseCase
{
    public function __construct(protected ContentRevisionService $service) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
