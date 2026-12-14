<?php

declare(strict_types=1);

namespace App\Modules\Admin\Application\UseCases\Taggable;

use App\Modules\Admin\Application\Services\Taggable\TaggableService;
use App\Modules\Admin\Application\UseCases\BaseUseCase;
use App\Modules\Admin\Domain\Entities\Taggable;

class GetAllTaggableUseCase extends BaseUseCase
{
    public function __construct(protected TaggableService $service) {}

    /** @return array<int, Taggable> */
    public function execute(): array
    {
        return $this->service->getAll();
    }
}
