<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ModelHasMedia;

use App\Modules\Admin\Application\Services\ModelHasMedia\ModelHasMediaService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;

class DeleteModelHasMediaUseCase extends BaseUseCase
{
    public function __construct(
        protected ModelHasMediaService $service
    ) {}

    public function execute(int $id): bool
    {
        return $this->service->delete($id);
    }
}
