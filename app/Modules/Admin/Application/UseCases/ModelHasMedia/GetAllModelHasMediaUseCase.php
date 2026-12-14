<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\ModelHasMedia;

use App\Modules\Admin\Application\Services\ModelHasMedia\ModelHasMediaService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\ModelHasMedia;

class GetAllModelHasMediaUseCase extends BaseUseCase
{
    public function __construct(
        protected ModelHasMediaService $service
    ) {}

    /**
     * @return array<int, ModelHasMedia>
     */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
